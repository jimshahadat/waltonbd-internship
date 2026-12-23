<?php

namespace Opencart\Admin\Controller\Extension\AdminTweaks\Tweak;

/**
 * Tweak: Attribute & Attribute Group Name Rules
 *
 * Hooks:
 *  validateGroup     -> admin/controller/catalog/attribute_group.save/before  (duplicate + special characters)
 *  validateAttribute -> admin/controller/catalog/attribute.save/before        (duplicate in group + special characters)
 *  patchForm         -> admin/view/catalog/attribute_group_form/before        (live "similar names" suggestions)
 *  patchForm         -> admin/view/catalog/attribute_form/before
 *
 * AJAX:
 *  suggest -> extension/admin_tweaks/tweak/attribute_rules.suggest
 *
 * When a rule fails, the save request is re-routed to reject(), which answers with the
 * same JSON error format core uses, so the message shows under the name field and
 * nothing is saved. Names that are unchanged on edit are never re-checked, so existing
 * (legacy) names can still be saved with other changes.
 */
class AttributeRules extends \Opencart\System\Library\Extension\AdminTweaks\Tweak {

    private const GROUP_CHARS     = '[$#@!%^*~`<>{}\[\]\\\\;"?=]';
    private const ATTRIBUTE_CHARS = '[$#@!^~`<>{}\\\\]';

    /**
     * JSON answer for reject(), set by a failed validation.
     */
    private static array $rejected = [];

    public function definition(): array {
        $this->loadLanguage();

        return [
            'group'       => 'catalog',
            'title'       => $this->text('title'),
            'description' => $this->text('description'),
            'version'     => '0.1.0',
            'fields'      => [
                'group_duplicate' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_group_duplicate'),
                    'help'    => $this->text('help_duplicate'),
                    'default' => 1,
                ],
                'attribute_duplicate' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_attribute_duplicate'),
                    'help'    => $this->text('help_attribute_duplicate'),
                    'default' => 1,
                ],
                'group_chars' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_group_chars'),
                    'default' => 1,
                ],
                'group_chars_regex' => [
                    'type'    => 'text',
                    'label'   => $this->text('entry_group_chars_regex'),
                    'help'    => $this->text('help_chars_regex'),
                    'default' => self::GROUP_CHARS,
                ],
                'attribute_chars' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_attribute_chars'),
                    'default' => 1,
                ],
                'attribute_chars_regex' => [
                    'type'    => 'text',
                    'label'   => $this->text('entry_attribute_chars_regex'),
                    'help'    => $this->text('help_chars_regex'),
                    'default' => self::ATTRIBUTE_CHARS,
                ],
                'group_first' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_group_first'),
                    'help'    => $this->text('help_group_first'),
                    'default' => 1,
                ],
                'group_list' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_group_list'),
                    'help'    => $this->text('help_group_list'),
                    'default' => 1,
                ],
                'suggest' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_suggest'),
                    'help'    => $this->text('help_suggest'),
                    'default' => 1,
                ],
            ],
            'hooks' => [
                ['trigger' => 'admin/controller/catalog/attribute_group.save/before', 'method' => 'validateGroup'],
                ['trigger' => 'admin/controller/catalog/attribute.save/before', 'method' => 'validateAttribute'],
                ['trigger' => 'admin/view/catalog/attribute_group_form/before', 'method' => 'patchForm'],
                ['trigger' => 'admin/view/catalog/attribute_form/before', 'method' => 'patchForm'],
            ],
        ];
    }

    /**
     * Event: admin/controller/catalog/attribute_group.save/before
     */
    public function validateGroup(string &$route, array &$args): void {
        if (!$this->isActive() || !$this->user->hasPermission('modify', 'catalog/attribute_group')) {
            return;
        }

        $this->loadLanguage();
        $this->load->model($this->route());

        $model = $this->model_extension_admin_tweaks_tweak_attribute_rules;

        $id    = (int)($this->request->post['attribute_group_id'] ?? 0);
        $saved = $id ? $model->getGroupDescriptions($id) : [];

        $errors = [];

        foreach ((array)($this->request->post['attribute_group_description'] ?? []) as $language_id => $value) {
            $name = $this->plain($value['name'] ?? '');

            // Empty / unchanged names: leave to core (and never block legacy names).
            if ($name === '' || (isset($saved[$language_id]) && $name === $this->plain($saved[$language_id]))) {
                continue;
            }

            if ($this->option('group_chars') && ($bad = $this->badChars($name, (string)$this->option('group_chars_regex')))) {
                $errors['name_' . (int)$language_id] = sprintf($this->text('error_chars'), implode(' ', $bad));

                continue;
            }

            if ($this->option('group_duplicate') && ($match = $this->findDuplicate($name, $model->getGroupNames((int)$language_id), $id))) {
                $errors['name_' . (int)$language_id] = sprintf($this->text('error_group_duplicate'), $this->plain($match['name']));
            }
        }

        $this->fail($route, $errors);
    }

    /**
     * Event: admin/controller/catalog/attribute.save/before
     */
    public function validateAttribute(string &$route, array &$args): void {
        if (!$this->isActive() || !$this->user->hasPermission('modify', 'catalog/attribute')) {
            return;
        }

        $this->loadLanguage();
        $this->load->model($this->route());

        $model = $this->model_extension_admin_tweaks_tweak_attribute_rules;

        $id       = (int)($this->request->post['attribute_id'] ?? 0);
        $group_id = (int)($this->request->post['attribute_group_id'] ?? 0);
        $saved    = $id ? $model->getAttributeInfo($id) : [];

        // Moving an attribute to another group re-checks its names against the new group.
        $same_group = $saved && $saved['attribute_group_id'] == $group_id;

        $errors = [];

        foreach ((array)($this->request->post['attribute_description'] ?? []) as $language_id => $value) {
            $name = $this->plain($value['name'] ?? '');

            if ($name === '' || ($same_group && isset($saved['names'][$language_id]) && $name === $this->plain($saved['names'][$language_id]))) {
                continue;
            }

            if ($this->option('attribute_chars') && ($bad = $this->badChars($name, (string)$this->option('attribute_chars_regex')))) {
                $errors['name_' . (int)$language_id] = sprintf($this->text('error_chars'), implode(' ', $bad));

                continue;
            }

            if ($group_id && $this->option('attribute_duplicate') && ($match = $this->findDuplicate($name, $model->getAttributeNames($group_id, (int)$language_id), $id))) {
                $errors['name_' . (int)$language_id] = sprintf($this->text('error_attribute_duplicate'), $this->plain($match['name']));
            }
        }

        $this->fail($route, $errors);
    }

    /**
     * Re-routed save request: answer with the validation errors, save nothing.
     */
    public function reject(): void {
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode(self::$rejected ?: ['error' => ['warning' => 'Invalid request']]));
    }

    /**
     * Validation failed: keep the errors and send the save request to reject() instead of core.
     */
    private function fail(string &$route, array $errors): void {
        if (!$errors) {
            return;
        }

        $errors['warning'] = $this->text('error_warning');

        self::$rejected = ['error' => $errors];

        $route = $this->route() . '.reject';
    }

    /**
     * AJAX: similar existing names while typing.
     * GET: type (group|attribute), name, language_id, exclude_id, attribute_group_id (attribute only)
     */
    public function suggest(): void {
        $json = [];

        $type = ($this->request->get['type'] ?? '') == 'attribute' ? 'attribute' : 'group';
        $name = $this->plain($this->request->get['name'] ?? '');

        if ($this->isActive() && $this->option('suggest') && mb_strlen($name) >= 2 && $this->user->hasPermission('access', 'catalog/' . ($type == 'group' ? 'attribute_group' : 'attribute'))) {
            $this->load->model($this->route());

            $model       = $this->model_extension_admin_tweaks_tweak_attribute_rules;
            $language_id = (int)($this->request->get['language_id'] ?? $this->config->get('config_language_id'));
            $exclude_id  = (int)($this->request->get['exclude_id'] ?? 0);

            if ($type == 'group') {
                $rows  = $model->getGroupNames($language_id);
                $route = 'catalog/attribute_group.form';
                $param = 'attribute_group_id';
            } else {
                $group_id = (int)($this->request->get['attribute_group_id'] ?? 0);
                $rows     = $group_id ? $model->getAttributeNames($group_id, $language_id) : [];
                $route    = 'catalog/attribute.form';
                $param    = 'attribute_id';
            }

            foreach ($this->similar($name, $rows, $exclude_id) as $row) {
                $json[] = [
                    'name'      => $this->plain($row['name']),
                    'duplicate' => $row['duplicate'],
                    'edit'      => $this->url->link($route, 'user_token=' . $this->session->data['user_token'] . '&' . $param . '=' . (int)$row['id'], true),
                ];
            }
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    /**
     * Event: admin/view/catalog/attribute(_group)_form/before
     */
    public function patchForm(string &$route, array &$data, string &$code, string &$output): void {
        if (!$this->isActive()) {
            return;
        }

        $type = $route == 'catalog/attribute_form' ? 'attribute' : 'group';

        $suggest     = (bool)$this->option('suggest');
        $group_first = $type == 'attribute' && $this->option('group_first');
        $group_list  = $type == 'attribute' && $this->option('group_list');

        if (!$suggest && !$group_first && !$group_list) {
            return;
        }

        $this->loadLanguage();

        $patcher = $this->patcher($route, $code);

        if ($suggest) {
            $anchor = '<div id="error-name-{{ language.language_id }}" class="invalid-feedback"></div>';

            if ($patcher->after($anchor, '<div class="at-suggest small mt-1" data-language-id="{{ language.language_id }}"></div>')) {
                $patcher->before('{{ footer }}', $this->script($type));
            }
        }

        if ($group_first) {
            $this->groupFirst($patcher);
        }

        if ($group_list) {
            $this->groupList($patcher);
        }

        $code = $patcher->getCode();

        $data['at_attribute_rules'] = [
            'suggest_url'       => $this->url->link($this->route() . '.suggest', 'user_token=' . $this->session->data['user_token'] . '&type=' . $type),
            'group_list_url'    => $this->url->link($this->route() . '.groupAttributes', 'user_token=' . $this->session->data['user_token']),
            'text_group_list'   => $this->text('text_group_list'),
            'text_group_empty'  => $this->text('text_group_empty'),
            'text_current'      => $this->text('text_current'),
            'text_similar'      => $this->text('text_similar'),
            'text_exists'       => $this->text('text_exists'),
            'text_no_group'     => $this->text('text_no_group'),
            'text_select_group' => $this->text('text_select_group'),
            'text_group_first'  => $this->text('text_group_first'),
        ];
    }

    /**
     * AJAX: every attribute of one group, for the list under the Attribute Group field.
     * GET: attribute_group_id, attribute_id (current, highlighted)
     */
    public function groupAttributes(): void {
        $json = ['total' => 0, 'attributes' => []];

        $group_id = (int)($this->request->get['attribute_group_id'] ?? 0);
        $current  = (int)($this->request->get['attribute_id'] ?? 0);

        if ($group_id && $this->isActive() && $this->option('group_list') && $this->user->hasPermission('access', 'catalog/attribute')) {
            $this->load->model($this->route());

            $rows = $this->model_extension_admin_tweaks_tweak_attribute_rules->getAttributeNames($group_id, (int)$this->config->get('config_language_id'));

            usort($rows, fn ($a, $b) => strnatcasecmp($this->plain($a['name']), $this->plain($b['name'])));

            foreach ($rows as $row) {
                $json['attributes'][] = [
                    'name'    => $this->plain($row['name']),
                    'current' => (int)$row['id'] == $current,
                    'edit'    => $this->url->link('catalog/attribute.form', 'user_token=' . $this->session->data['user_token'] . '&attribute_id=' . (int)$row['id'], true),
                ];
            }

            $json['total'] = count($rows);
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    /**
     * Attribute form: list the selected group's existing attributes under the Attribute Group field.
     */
    private function groupList(\Opencart\System\Library\Extension\AdminTweaks\Patcher $patcher): void {
        // Below the "select group first" hint when present, else right under the group field's error.
        $anchor = $patcher->has('{{ at_attribute_rules.text_group_first }}</div>') ? '{{ at_attribute_rules.text_group_first }}</div>' : '<div id="error-attribute-group" class="invalid-feedback"></div>';

        if (!$patcher->after($anchor, '<div id="at-group-list" class="small mt-2 d-none"></div>')) {
            return;
        }

        $patcher->before('{{ footer }}', '<script type="text/javascript"><!--
(function() {
    var group = $(\'#input-attribute-group\');
    var box = $(\'#at-group-list\');
    var request;

    function esc(text) {
        return $(\'<span/>\').text(text).html();
    }

    function load() {
        var group_id = parseInt(group.val() || 0, 10);

        if (request) {
            request.abort();
        }

        if (!group_id) {
            box.addClass(\'d-none\').html(\'\');

            return;
        }

        request = $.getJSON(\'{{ at_attribute_rules.group_list_url }}\'.replaceAll(\'&amp;\', \'&\') + \'&attribute_group_id=\' + group_id + \'&attribute_id=\' + ($(\'#input-attribute-id\').val() || 0), function(json) {
            var html = \'<div class="text-muted mb-1">\' + esc(\'{{ at_attribute_rules.text_group_list|e(\'js\') }}\'.replace(\'%s\', json.total)) + \'</div>\';

            if (!json.total) {
                html += \'<div class="text-muted fst-italic">{{ at_attribute_rules.text_group_empty|e(\'js\') }}</div>\';
            } else {
                html += \'<div class="border rounded p-2" style="max-height: 160px; overflow-y: auto;">\';

                $.each(json.attributes, function(i, item) {
                    html += \'<a href="\' + item.edit + \'" target="_blank" class="badge text-decoration-none me-1 mb-1 \' + (item.current ? \'bg-primary\' : \'bg-light text-dark border\') + \'"\' + (item.current ? \' title="{{ at_attribute_rules.text_current|e(\'js\') }}"\' : \'\') + \'>\' + esc(item.name) + \'</a>\';
                });

                html += \'</div>\';
            }

            box.html(html).removeClass(\'d-none\');
        });
    }

    group.on(\'change\', load);

    load();
})();
//--></script>');
    }

    /**
     * Attribute form: move Attribute Group above Attribute Name, label the empty option and
     * keep the name fields locked until a group is selected.
     */
    private function groupFirst(\Opencart\System\Library\Extension\AdminTweaks\Patcher $patcher): void {
        $group_row = '#\s*<div class="row mb-3 required">\s*<label for="input-attribute-group".*?<div id="error-attribute-group" class="invalid-feedback"></div>\s*</div>\s*</div>#s';
        $name_row  = '#<div class="row mb-3 required">\s*<label class="col-sm-2 col-form-label">\{\{ entry_name \}\}</label>#';

        if (!preg_match($group_row, $patcher->getCode(), $match) || !preg_match($name_row, $patcher->getCode())) {
            $this->log->write('Admin Tweaks [attribute_rules]: attribute_form.twig rows not found, "Select Attribute Group First" skipped.');

            return;
        }

        $block = trim($match[0]);

        // Move: drop the group row, then put it in front of the name row.
        $patcher->replace($match[0], '');
        $patcher->replaceRegex($name_row, str_replace(['\\', '$'], ['\\\\', '\$'], $block) . "\n          " . '$0');

        $patcher->replace('<option value="0"></option>', '<option value="0">{{ at_attribute_rules.text_select_group }}</option>');
        $patcher->after('<div id="error-attribute-group" class="invalid-feedback"></div>', '<div id="at-group-first-hint" class="form-text text-warning">{{ at_attribute_rules.text_group_first }}</div>');

        $patcher->before('{{ footer }}', '<script type="text/javascript"><!--
(function() {
    var group = $(\'#input-attribute-group\');

    function toggleNames(focus) {
        var empty = !parseInt(group.val() || 0, 10);

        $(\'input[id^="input-name-"]\').prop(\'readonly\', empty).toggleClass(\'bg-light\', empty);
        $(\'#at-group-first-hint\').toggleClass(\'d-none\', !empty);

        if (!empty && focus) {
            $(\'input[id^="input-name-"]\').first().trigger(\'focus\');
        }
    }

    group.on(\'change\', function() {
        toggleNames(true);
    });

    toggleNames(false);
})();
//--></script>');
    }

    /**
     * Comparison key: lower case, letters/digits only, simple plural "s" removed per word.
     * "AC-Input" = "ac input" = "AC Inputs" = "acinput".
     */
    private function key(string $name): string {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($this->plain($name)), -1, PREG_SPLIT_NO_EMPTY);

        foreach ($words as &$word) {
            if (mb_strlen($word) > 3 && preg_match('/[^s]s$/u', $word)) {
                $word = mb_substr($word, 0, -1);
            }
        }

        return implode('', $words);
    }

    private function findDuplicate(string $name, array $rows, int $exclude_id): ?array {
        $key = $this->key($name);

        if ($key === '') {
            return null;
        }

        foreach ($rows as $row) {
            if ((int)$row['id'] != $exclude_id && $this->key($row['name']) === $key) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Up to 8 rows similar to $name: exact key match first, then containment, then close spelling.
     */
    private function similar(string $name, array $rows, int $exclude_id): array {
        $key = $this->key($name);

        if ($key === '') {
            return [];
        }

        $words   = array_filter(preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($name), -1, PREG_SPLIT_NO_EMPTY), fn ($w) => mb_strlen($w) >= 2);
        $results = [];

        foreach ($rows as $row) {
            if ((int)$row['id'] == $exclude_id) {
                continue;
            }

            $row_key = $this->key($row['name']);

            if ($row_key === '') {
                continue;
            }

            if ($row_key === $key) {
                $score = 100;
            } elseif (min(mb_strlen($key), mb_strlen($row_key)) >= 3 && (str_contains($row_key, $key) || str_contains($key, $row_key))) {
                $score = 80;
            } else {
                similar_text($key, $row_key, $percent);

                $lower = mb_strtolower($this->plain($row['name']));
                $hits  = count(array_filter($words, fn ($w) => str_contains($lower, $w)));

                $score = max($percent >= 70 ? $percent - 10 : 0, $words ? 50 * $hits / count($words) : 0);

                if ($score < 40) {
                    continue;
                }
            }

            $results[] = ['id' => $row['id'], 'name' => $row['name'], 'duplicate' => $score == 100, 'score' => $score];
        }

        usort($results, fn ($a, $b) => [$b['score'], $a['name']] <=> [$a['score'], $b['name']]);

        return array_slice($results, 0, 8);
    }

    /**
     * Characters in $name matched by the admin's "not allowed" setting.
     * "[...]" (starts with "[") is used as a regex; anything else, or an invalid regex,
     * is a plain list of characters, e.g. $#@%.
     */
    private function badChars(string $name, string $regex): array {
        if ($regex === '') {
            return [];
        }

        $pattern = '/' . str_replace('/', '\/', $regex) . '/u';

        if ($regex[0] !== '[' || @preg_match($pattern, '') === false) {
            $pattern = '/[' . preg_quote(preg_replace('/\s+/', '', $regex), '/') . ']/u';
        }

        if (!preg_match_all($pattern, $name, $matches)) {
            return [];
        }

        return array_values(array_unique(array_filter($matches[0], fn ($m) => $m !== '')));
    }

    /**
     * Request / DB values are HTML-encoded ("&amp;"); compare and check the real text.
     */
    private function plain(string $value): string {
        return trim(html_entity_decode($value, ENT_QUOTES, 'UTF-8'));
    }

    private function script(string $type): string {
        return '<script type="text/javascript"><!--
(function() {
    var type = \'' . $type . '\';
    var timer;

    function currentId() {
        return $(type == \'group\' ? \'#input-attribute-group-id\' : \'#input-attribute-id\').val() || 0;
    }

    function lookup(input) {
        // input-name-<language_id> -> its own suggestion box
        var box = $(\'.at-suggest[data-language-id="\' + input.id.replace(\'input-name-\', \'\') + \'"]\');

        var name = $.trim($(input).val());

        if (name.length < 2) {
            box.html(\'\');

            return;
        }

        var url = \'{{ at_attribute_rules.suggest_url }}\'.replaceAll(\'&amp;\', \'&\')
            + \'&name=\' + encodeURIComponent(name)
            + \'&language_id=\' + box.attr(\'data-language-id\')
            + \'&exclude_id=\' + currentId();

        if (type == \'attribute\') {
            var group_id = parseInt($(\'#input-attribute-group\').val() || 0, 10);

            if (!group_id) {
                box.html(\'<span class="text-muted">{{ at_attribute_rules.text_no_group }}</span>\');

                return;
            }

            url += \'&attribute_group_id=\' + group_id;
        }

        $.getJSON(url, function(json) {
            if (!json.length) {
                box.html(\'\');

                return;
            }

            var html = \'<span class="text-muted">{{ at_attribute_rules.text_similar }}</span> \';

            $.each(json, function(i, item) {
                var label = $(\'<span/>\').text(item.name).html();

                html += \'<a href="\' + item.edit + \'" target="_blank" class="badge text-decoration-none me-1 \' + (item.duplicate ? \'bg-danger\' : \'bg-light text-dark border\') + \'">\' + label + (item.duplicate ? \' ({{ at_attribute_rules.text_exists }})\' : \'\') + \'</a>\';
            });

            box.html(html);
        });
    }

    $(\'input[id^="input-name-"]\').on(\'input\', function() {
        var input = this;

        clearTimeout(timer);

        timer = setTimeout(function() {
            lookup(input);
        }, 300);
    });

    if (type == \'attribute\') {
        $(\'#input-attribute-group\').on(\'change\', function() {
            $(\'input[id^="input-name-"]\').each(function() {
                lookup(this);
            });
        });
    }
})();
//--></script>';
    }
}

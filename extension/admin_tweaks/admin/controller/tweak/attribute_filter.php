<?php

namespace Opencart\Admin\Controller\Extension\AdminTweaks\Tweak;

/**
 * Tweak: Attribute & Attribute Group Filter
 *
 * Adds a Filter panel (like Catalog > Products) to Catalog > Attributes and
 * Catalog > Attribute Groups.
 *
 * Hooks (per page):
 *  patchPage  -> admin/view/catalog/attribute(_group)/before                   (filter panel + script)
 *  listStart  -> admin/controller/catalog/attribute(_group).getList/before     (list is being built)
 *  listEnd    -> admin/controller/catalog/attribute(_group).getList/after
 *  rows/total -> admin/model/catalog/attribute(_group).get...(s)/before        (route to filtered queries)
 *  patchList  -> admin/view/catalog/attribute(_group)_list/before             (keep filters in sort/page links)
 *
 * Core list queries are only replaced while core getList() runs, so autocomplete
 * and every other caller of these model methods is untouched.
 */
class AttributeFilter extends \Opencart\System\Library\Extension\AdminTweaks\Tweak {

    /**
     * page => [list container id, filter keys]
     */
    private const PAGES = [
        'attribute'       => ['attribute', ['filter_name', 'filter_attribute_group_id']],
        'attribute_group' => ['attribute-group', ['filter_name']],
    ];

    /**
     * Page whose getList() is currently running ('' = none).
     */
    private static string $listing = '';

    public function definition(): array {
        $this->loadLanguage();

        $hooks = [];

        foreach (array_keys(self::PAGES) as $page) {
            $hooks[] = ['trigger' => 'admin/view/catalog/' . $page . '/before', 'method' => 'patchPage'];
            $hooks[] = ['trigger' => 'admin/controller/catalog/' . $page . '.getList/before', 'method' => 'listStart'];
            $hooks[] = ['trigger' => 'admin/controller/catalog/' . $page . '.getList/after', 'method' => 'listEnd'];
            $hooks[] = ['trigger' => 'admin/view/catalog/' . $page . '_list/before', 'method' => 'patchList'];
        }

        $hooks[] = ['trigger' => 'admin/model/catalog/attribute.getAttributes/before', 'method' => 'rows'];
        $hooks[] = ['trigger' => 'admin/model/catalog/attribute.getTotalAttributes/before', 'method' => 'total'];
        $hooks[] = ['trigger' => 'admin/model/catalog/attribute_group.getAttributeGroups/before', 'method' => 'rows'];
        $hooks[] = ['trigger' => 'admin/model/catalog/attribute_group.getTotalAttributeGroups/before', 'method' => 'total'];

        return [
            'group'       => 'catalog',
            'title'       => $this->text('title'),
            'description' => $this->text('description'),
            'version'     => '0.1.0',
            'fields'      => [
                'pages' => [
                    'type'    => 'multiselect',
                    'label'   => $this->text('entry_pages'),
                    'help'    => $this->text('help_pages'),
                    'default' => array_keys(self::PAGES),
                    'options' => [
                        'attribute'       => $this->text('text_attribute'),
                        'attribute_group' => $this->text('text_attribute_group'),
                    ],
                ],
            ],
            'hooks' => $hooks,
        ];
    }

    /**
     * Event: admin/controller/catalog/attribute(_group).getList/before
     */
    public function listStart(string &$route, array &$args): void {
        $page = $this->pageOf($route);

        self::$listing = $this->enabled($page) ? $page : '';
    }

    /**
     * Event: admin/controller/catalog/attribute(_group).getList/after
     */
    public function listEnd(string &$route, array &$args, mixed &$output): void {
        self::$listing = '';
    }

    /**
     * Event: admin/model/catalog/attribute.getAttributes/before, attribute_group.getAttributeGroups/before
     */
    public function rows(string &$route, array &$args): void {
        if (!$this->replaces($route)) {
            return;
        }

        $args[0] = $this->filters(self::$listing) + (array)($args[0] ?? []);

        $route = $this->route() . '.' . substr($route, strrpos($route, '.') + 1);
    }

    /**
     * Event: admin/model/catalog/attribute.getTotalAttributes/before, attribute_group.getTotalAttributeGroups/before
     */
    public function total(string &$route, array &$args): void {
        if (!$this->replaces($route)) {
            return;
        }

        $args = [$this->filters(self::$listing)];

        $route = $this->route() . '.' . substr($route, strrpos($route, '.') + 1);
    }

    /**
     * Event: admin/view/catalog/attribute(_group)_list/before
     * Core builds sort / paging / reload links without filters; append the active ones.
     */
    public function patchList(string &$route, array &$data, string &$code, string &$output): void {
        $page = $this->pageOf(substr($route, 0, -5));

        if (!$this->enabled($page)) {
            return;
        }

        $query = http_build_query($this->filters($page));

        if ($query === '') {
            return;
        }

        $query = '&amp;' . htmlspecialchars($query, ENT_QUOTES, 'UTF-8');

        foreach ($data as $key => $value) {
            if (is_string($value) && ($key == 'action' || str_starts_with($key, 'sort_'))) {
                $data[$key] = $value . $query;
            }
        }

        if (!empty($data['pagination'])) {
            $data['pagination'] = preg_replace('/href="([^"]*)"/', 'href="$1' . $query . '"', $data['pagination']);
        }
    }

    /**
     * Event: admin/view/catalog/attribute(_group)/before
     */
    public function patchPage(string &$route, array &$data, string &$code, string &$output): void {
        $page = $this->pageOf($route);

        if (!$this->enabled($page)) {
            return;
        }

        $this->loadLanguage();

        [$container] = self::PAGES[$page];

        $patcher = $this->patcher($route, $code);

        $pattern = '#<div class="card">\s*<div class="card-header"><i class="fa-solid fa-list"></i> \{\{ text_list \}\}</div>\s*<div id="' . $container . '" class="card-body">\{\{ list \}\}</div>\s*</div>#';

        $replacement = '<div class="row">' . $this->panel($page) . '<div class="col col-lg-9 col-md-12">$0</div></div>';

        if (!$patcher->replaceRegex($pattern, $replacement)) {
            return;
        }

        $patcher->before('{{ footer }}', $this->script($page, $container));

        $code = $patcher->getCode();

        $filters = $this->filters($page);

        $groups = [];

        if ($page == 'attribute') {
            $this->load->model('catalog/attribute_group');

            foreach ($this->model_catalog_attribute_group->getAttributeGroups() as $group) {
                $groups[] = ['attribute_group_id' => $group['attribute_group_id'], 'name' => $group['name']];
            }
        }

        $data['at_attribute_filter'] = [
            'filter_name'               => $filters['filter_name'] ?? '',
            'filter_attribute_group_id' => $filters['filter_attribute_group_id'] ?? '',
            'attribute_groups'          => $groups,
            'text_filter'               => $this->text('text_filter'),
            'text_all'                  => $this->text('text_all'),
            'entry_name'                => $this->text($page == 'attribute' ? 'entry_attribute_name' : 'entry_group_name'),
            'entry_attribute_group'     => $this->text('entry_attribute_group'),
            'button_filter'             => $this->text('button_filter'),
            'button_reset'              => $this->text('button_reset'),
            'list_url'                  => 'index.php?route=catalog/' . $page . '.list&user_token=' . $this->session->data['user_token'],
            'page_url'                  => 'index.php?route=catalog/' . $page . '&user_token=' . $this->session->data['user_token'],
        ];
    }

    /**
     * Active filters for a page, read from the request and cleaned.
     */
    private function filters(string $page): array {
        $filters = [];

        foreach (self::PAGES[$page][1] ?? [] as $key) {
            $value = trim((string)($this->request->get[$key] ?? ''));

            if ($key == 'filter_attribute_group_id') {
                $value = (int)$value ?: '';
            }

            if ($value !== '') {
                $filters[$key] = $value;
            }
        }

        return $filters;
    }

    private function replaces(string $route): bool {
        if (self::$listing === '') {
            return false;
        }

        // attribute.getAttributes while listing attributes, attribute_group.* while listing groups
        return str_starts_with($route, 'catalog/' . self::$listing . '.');
    }

    private function pageOf(string $route): string {
        $page = substr(preg_replace('/\.getList$/', '', $route), strlen('catalog/'));

        return isset(self::PAGES[$page]) ? $page : '';
    }

    private function enabled(string $page): bool {
        return $page !== '' && $this->isActive() && in_array($page, (array)$this->option('pages'), true);
    }

    private function panel(string $page): string {
        $html = '<div id="at-filter-' . $page . '" class="col-lg-3 col-md-12 order-lg-last d-none d-lg-block mb-3">'
            . '<div class="card">'
            . '<div class="card-header"><i class="fa-solid fa-filter"></i> {{ at_attribute_filter.text_filter }}</div>'
            . '<div class="card-body">'
            . '<form id="at-form-filter">'
            . '<div class="mb-3">'
            . '<label for="at-input-filter-name" class="form-label">{{ at_attribute_filter.entry_name }}</label>'
            . '<input type="text" name="filter_name" value="{{ at_attribute_filter.filter_name|e }}" placeholder="{{ at_attribute_filter.entry_name }}" id="at-input-filter-name" class="form-control" autocomplete="off"/>'
            . '</div>';

        if ($page == 'attribute') {
            $html .= '<div class="mb-3">'
                . '<label for="at-input-filter-group" class="form-label">{{ at_attribute_filter.entry_attribute_group }}</label>'
                . '<select name="filter_attribute_group_id" id="at-input-filter-group" class="form-select">'
                . '<option value="">{{ at_attribute_filter.text_all }}</option>'
                . '{% for group in at_attribute_filter.attribute_groups %}'
                . '<option value="{{ group.attribute_group_id }}"{% if group.attribute_group_id ~ \'\' == at_attribute_filter.filter_attribute_group_id ~ \'\' %} selected{% endif %}>{{ group.name }}</option>'
                . '{% endfor %}'
                . '</select>'
                . '</div>';
        }

        return $html
            . '<div class="text-end">'
            . '<button type="button" id="at-button-filter" class="btn btn-light"><i class="fa-solid fa-filter"></i> {{ at_attribute_filter.button_filter }}</button> '
            . '<button type="reset" data-bs-toggle="tooltip" title="{{ at_attribute_filter.button_reset }}" class="btn btn-outline-secondary"><i class="fa-solid fa-filter-circle-xmark"></i></button>'
            . '</div>'
            . '</form>'
            . '</div>'
            . '</div>'
            . '</div>';
    }

    private function script(string $page, string $container): string {
        return '<script type="text/javascript"><!--
$(\'#at-button-filter\').on(\'click\', function() {
    var url = \'\';

    $(\'#at-form-filter\').find(\'input[name], select[name]\').each(function() {
        var value = $.trim($(this).val() || \'\');

        if (value !== \'\') {
            url += \'&\' + $(this).attr(\'name\') + \'=\' + encodeURIComponent(value);
        }
    });

    window.history.pushState({}, null, \'{{ at_attribute_filter.page_url }}\' + url);

    $(\'#' . $container . '\').load(\'{{ at_attribute_filter.list_url }}\' + url);
});

$(\'#at-form-filter\').on(\'submit\', function(e) {
    e.preventDefault();

    $(\'#at-button-filter\').trigger(\'click\');
});

$(\'#at-form-filter\').on(\'reset\', function() {
    setTimeout(function() {
        $(\'#at-input-filter-name\').val(\'\');
        $(\'#at-input-filter-group\').val(\'\');
        $(\'#at-button-filter\').trigger(\'click\');
    }, 10);
});
//--></script>';
    }
}

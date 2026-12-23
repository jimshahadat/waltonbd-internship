<?php

namespace Opencart\Admin\Controller\Extension\AdminTweaks\Tweak;

/**
 * Tweak: User Status Column
 *
 * Hooks:
 *  patchList -> admin/view/user/user_list/before  (adds Status column + toggle script)
 *
 * AJAX:
 *  toggle    -> extension/admin_tweaks/tweak/user_status.toggle
 */
class UserStatus extends \Opencart\System\Library\Extension\AdminTweaks\Tweak {

    /**
     * Core user_list.twig anchors for each column position: [header anchor, cell anchor, insert mode].
     */
    private const POSITIONS = [
        'after_username'   => ['{{ column_username }}</a></th>', '<td>{{ user.username }}</td>', 'after'],
        'after_user_group' => ['{{ column_user_group }}</a></th>', '<td>{{ user.user_group }}</td>', 'after'],
        'before_action'    => ['<th class="text-end">{{ column_action }}</th>', '<td class="text-end"><a href="{{ user.edit }}"', 'before'],
    ];

    public function definition(): array {
        $this->loadLanguage();

        $this->load->model('user/user_group');

        $user_groups = [];

        foreach ($this->model_user_user_group->getUserGroups() as $user_group) {
            $user_groups[$user_group['user_group_id']] = $user_group['name'];
        }

        return [
            'group'       => 'users',
            'title'       => $this->text('title'),
            'description' => $this->text('description'),
            'version'     => '0.1.0',
            'fields'      => [
                'display' => [
                    'type'    => 'select',
                    'label'   => $this->text('entry_display'),
                    'help'    => $this->text('help_display'),
                    'default' => 'badge',
                    'options' => [
                        'badge'  => $this->text('text_badge'),
                        'switch' => $this->text('text_switch'),
                    ],
                ],
                'position' => [
                    'type'    => 'select',
                    'label'   => $this->text('entry_position'),
                    'help'    => $this->text('help_position'),
                    'default' => 'after_user_group',
                    'options' => [
                        'after_username'   => $this->text('text_after_username'),
                        'after_user_group' => $this->text('text_after_user_group'),
                        'before_action'    => $this->text('text_before_action'),
                    ],
                ],
                'toggle_groups' => [
                    'type'    => 'multiselect',
                    'label'   => $this->text('entry_toggle_groups'),
                    'help'    => $this->text('help_toggle_groups'),
                    'default' => [],
                    'options' => $user_groups,
                ],
            ],
            'hooks' => [
                ['trigger' => 'admin/view/user/user_list/before', 'method' => 'patchList'],
            ],
        ];
    }

    /**
     * Event: admin/view/user/user_list/before
     */
    public function patchList(string &$route, array &$data, string &$code, string &$output): void {
        if (!$this->isActive()) {
            return;
        }

        $this->loadLanguage();

        $position = (string)$this->option('position');

        [$th_anchor, $td_anchor, $mode] = self::POSITIONS[$position] ?? self::POSITIONS['after_user_group'];

        $patcher = $this->patcher($route, $code);

        $th = '<th class="text-center">{{ at_user_status.column_status }}</th>';

        $td = '<td class="text-center">'
            . '{% if at_user_status.display == \'switch\' %}'
            . '<div class="form-check form-switch d-inline-block mb-0">'
            . '<input type="checkbox" class="form-check-input at-user-status-toggle" data-user-id="{{ user.user_id }}"{% if user.status %} checked{% endif %}{% if not at_user_status.can_toggle or user.user_id == at_user_status.self_id %} disabled{% endif %}/>'
            . '</div>'
            . '{% elseif user.status %}<span class="badge bg-success">{{ at_user_status.text_enabled }}</span>'
            . '{% else %}<span class="badge bg-secondary">{{ at_user_status.text_disabled }}</span>{% endif %}'
            . '</td>';

        // Header and cell must both patch, otherwise the table columns would shift.
        if (!$patcher->has($th_anchor) || !$patcher->has($td_anchor)) {
            $this->log->write('Admin Tweaks [user_status]: ' . $route . '.twig anchors for position "' . $position . '" not found, Status column skipped.');

            return;
        }

        $patcher->$mode($th_anchor, $th);
        $patcher->$mode($td_anchor, $td);

        if ($this->option('display') == 'switch') {
            $patcher->after('</form>', $this->script());
        }

        $code = $patcher->getCode();

        $data['at_user_status'] = [
            'display'       => $this->option('display'),
            'can_toggle'    => $this->canToggle(),
            'self_id'       => (int)$this->user->getId(),
            'column_status' => $this->text('column_status'),
            'text_enabled'  => $this->text('text_enabled'),
            'text_disabled' => $this->text('text_disabled'),
            'toggle_url'    => $this->url->link($this->route() . '.toggle', 'user_token=' . $this->session->data['user_token'], true),
        ];
    }

    /**
     * AJAX: enable / disable a user from the list.
     */
    public function toggle(): void {
        $this->loadLanguage();

        $json = [];

        $user_id = (int)($this->request->post['user_id'] ?? 0);
        $status  = !empty($this->request->post['status']);

        if ($this->request->server['REQUEST_METHOD'] != 'POST' || !$this->isActive() || $this->option('display') != 'switch') {
            $json['error'] = $this->text('error_inactive');
        } elseif (!$this->canToggle()) {
            $json['error'] = $this->text('error_permission');
        } elseif ($user_id == $this->user->getId()) {
            $json['error'] = $this->text('error_self');
        }

        if (!$json) {
            $this->load->model($this->route());

            $user_info = $this->model_extension_admin_tweaks_tweak_user_status->getUser($user_id);

            if (!$user_info) {
                $json['error'] = $this->text('error_user');
            }
        }

        if (!$json) {
            $this->model_extension_admin_tweaks_tweak_user_status->editStatus($user_id, $status);

            $json['success'] = sprintf($this->text($status ? 'text_success_enabled' : 'text_success_disabled'), $user_info['username']);
            $json['status']  = (int)$status;
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    private function canToggle(): bool {
        if (!$this->user->hasPermission('modify', 'user/user') || !$this->user->hasPermission('modify', $this->route())) {
            return false;
        }

        $groups = (array)$this->option('toggle_groups');

        return !$groups || in_array((string)$this->user->getGroupId(), array_map('strval', $groups), true);
    }

    private function script(): string {
        return <<<'TWIG'
<script type="text/javascript"><!--
$(document).off('change.atUserStatus').on('change.atUserStatus', '.at-user-status-toggle', function() {
    var element = $(this);
    var status = element.prop('checked') ? 1 : 0;

    $.ajax({
        url: '{{ at_user_status.toggle_url }}',
        type: 'post',
        data: {user_id: element.attr('data-user-id'), status: status},
        dataType: 'json',
        beforeSend: function() {
            element.prop('disabled', true);
        },
        complete: function() {
            element.prop('disabled', false);
        },
        success: function(json) {
            $('.alert-dismissible').remove();

            if (json['error']) {
                element.prop('checked', !status);

                $('#alert').prepend('<div class="alert alert-danger alert-dismissible"><i class="fa-solid fa-circle-exclamation"></i> ' + json['error'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
            }

            if (json['success']) {
                element.closest('tr').toggleClass('table-active opacity-50', !json['status']);

                $('#alert').prepend('<div class="alert alert-success alert-dismissible"><i class="fa-solid fa-circle-check"></i> ' + json['success'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            element.prop('checked', !status);

            console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
        }
    });
});
//--></script>
TWIG;
    }
}

<?php

namespace Opencart\Admin\Controller\Extension\AdminTweaks\Module;

/**
 * Admin Tweaks — settings page
 *
 * Lists every discovered tweak grouped into tabs, with an enable switch and
 * the tweak's own option fields. Saving stores everything in oc_setting
 * (code module_admin_tweaks) and rebuilds the extension's events.
 */
class AdminTweaks extends \Opencart\System\Engine\Controller {

    private const ROUTE = 'extension/admin_tweaks/module/admin_tweaks';

    public function index(): void {
        $this->load->language(self::ROUTE);
        $this->document->setTitle($this->language->get('heading_title'));

        $token = 'user_token=' . $this->session->data['user_token'];

        $data['breadcrumbs'] = [
            ['text' => $this->language->get('text_home'),      'href' => $this->url->link('common/dashboard', $token)],
            ['text' => $this->language->get('text_extension'), 'href' => $this->url->link('marketplace/extension', $token . '&type=module')],
            ['text' => $this->language->get('heading_title'),  'href' => $this->url->link(self::ROUTE, $token)],
        ];

        $data['save'] = $this->url->link(self::ROUTE . '.save', $token);
        $data['back'] = $this->url->link('marketplace/extension', $token . '&type=module');

        $data['module_admin_tweaks_status'] = (int)$this->config->get('module_admin_tweaks_status');

        $this->load->model('extension/admin_tweaks/module/admin_tweaks');

        $saved = $this->config->get('module_admin_tweaks_tweaks');
        $saved = is_array($saved) ? $saved : [];

        $data['groups'] = [];

        foreach ($this->model_extension_admin_tweaks_module_admin_tweaks->getTweaks() as $id => $tweak) {
            $group = $tweak['group'];

            if (!isset($data['groups'][$group])) {
                $label = $this->language->get('group_' . $group);

                $data['groups'][$group] = [
                    'code'   => $group,
                    'name'   => $label != 'group_' . $group ? $label : ucfirst(str_replace('_', ' ', $group)),
                    'tweaks' => [],
                ];
            }

            $fields = [];

            foreach ($tweak['fields'] as $key => $field) {
                $value = array_key_exists($key, $saved[$id]['options'] ?? []) ? $saved[$id]['options'][$key] : $field['default'];

                $fields[] = $this->load->view('extension/admin_tweaks/module/admin_tweaks_field', [
                    'id'    => 'input-' . str_replace('_', '-', $id . '-' . $key),
                    'name'  => 'tweaks[' . $id . '][options][' . $key . ']',
                    'value' => $value,
                ] + $field);
            }

            $data['groups'][$group]['tweaks'][] = [
                'id'          => $id,
                'title'       => $tweak['title'],
                'description' => $tweak['description'],
                'version'     => $tweak['version'],
                'status'      => (int)!empty($saved[$id]['status']),
                'fields'      => $fields,
            ];
        }

        $data['groups'] = array_values($data['groups']);

        $data['header']      = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer']      = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view(self::ROUTE, $data));
    }

    public function save(): void {
        $this->load->language(self::ROUTE);

        $json = [];

        if (!$this->user->hasPermission('modify', self::ROUTE)) {
            $json['error']['warning'] = $this->language->get('error_permission');
        }

        if (!$json) {
            $this->load->model('extension/admin_tweaks/module/admin_tweaks');
            $this->load->model('setting/setting');

            $status   = (bool)($this->request->post['module_admin_tweaks_status'] ?? 0);
            $settings = $this->model_extension_admin_tweaks_module_admin_tweaks->sanitize((array)($this->request->post['tweaks'] ?? []));

            $this->model_setting_setting->editSetting('module_admin_tweaks', [
                'module_admin_tweaks_status' => (int)$status,
                'module_admin_tweaks_tweaks' => $settings,
            ]);

            $this->model_extension_admin_tweaks_module_admin_tweaks->syncEvents($status, $settings);

            // Tweak AJAX routes need access/modify for the group managing the tweaks.
            $this->model_extension_admin_tweaks_module_admin_tweaks->grantPermissions($this->user->getGroupId());

            $json['success'] = $this->language->get('text_success');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function install(): void {
        $this->load->model('extension/admin_tweaks/module/admin_tweaks');
        $this->load->model('setting/setting');

        $this->model_setting_setting->editSetting('module_admin_tweaks', [
            'module_admin_tweaks_status' => 0,
            'module_admin_tweaks_tweaks' => [],
        ]);

        $this->model_extension_admin_tweaks_module_admin_tweaks->grantPermissions($this->user->getGroupId());
    }

    public function uninstall(): void {
        $this->load->model('extension/admin_tweaks/module/admin_tweaks');
        $this->model_extension_admin_tweaks_module_admin_tweaks->uninstall();

        $this->load->model('setting/setting');
        $this->model_setting_setting->deleteSetting('module_admin_tweaks');
    }
}

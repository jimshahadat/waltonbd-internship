<?php

namespace Opencart\Admin\Controller\Extension\WaltonbdEta\Module;

/**
 * Walton ETA History - admin settings hub.
 *
 * In this first step the page only exposes a Status toggle and confirms the
 * install ran (tables created). Links to the Model Manager and Restricted
 * Category managers are added in later steps as those pages are built.
 */
class WaltonbdEta extends \Opencart\System\Engine\Controller {
    public function index(): void {
        $this->load->language('extension/waltonbd_eta/module/waltonbd_eta');

        $this->document->setTitle($this->language->get('heading_title'));

        $data['breadcrumbs'] = [];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module')
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/waltonbd_eta/module/waltonbd_eta', 'user_token=' . $this->session->data['user_token'])
        ];

        $data['save'] = $this->url->link('extension/waltonbd_eta/module/waltonbd_eta.save', 'user_token=' . $this->session->data['user_token']);
        $data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module');

        $data['module_waltonbd_eta_status'] = $this->config->get('module_waltonbd_eta_status');

        $data['model_manager_link'] = $this->url->link('extension/waltonbd_eta/eta/eta_model_manager', 'user_token=' . $this->session->data['user_token']);

        $data['restricted_category_link'] = $this->url->link('extension/waltonbd_eta/eta/restricted_category', 'user_token=' . $this->session->data['user_token']);

        $data['user_token'] = $this->session->data['user_token'];

        $data['header']      = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer']      = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/waltonbd_eta/module/waltonbd_eta', $data));
    }

    public function save(): void {
        $this->load->language('extension/waltonbd_eta/module/waltonbd_eta');

        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/waltonbd_eta/module/waltonbd_eta')) {
            $json['error'] = $this->language->get('error_permission');
        }

        if (!$json) {
            $this->load->model('setting/setting');

            $this->model_setting_setting->editSetting('module_waltonbd_eta', $this->request->post);

            $json['success'] = $this->language->get('text_success');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function install(): void {
        $this->load->model('extension/waltonbd_eta/module/waltonbd_eta');

        $this->model_extension_waltonbd_eta_module_waltonbd_eta->install();
    }

    public function uninstall(): void {
        $this->load->model('extension/waltonbd_eta/module/waltonbd_eta');

        $this->model_extension_waltonbd_eta_module_waltonbd_eta->uninstall();
    }
}

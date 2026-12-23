<?php

namespace Opencart\Admin\Controller\Extension\UserProductAcl\Module;

class UserProductAcl extends \Opencart\System\Engine\Controller {

    public function index(): void {
        $this->load->language('extension/user_product_acl/module/user_product_acl');
        $this->document->setTitle($this->language->get('heading_title'));

        $data['breadcrumbs'] = [
            ['text' => $this->language->get('text_home'),      'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])],
            ['text' => $this->language->get('text_extension'),  'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module')],
            ['text' => $this->language->get('heading_title'),   'href' => $this->url->link('extension/user_product_acl/module/user_product_acl', 'user_token=' . $this->session->data['user_token'])],
        ];

        $data['save']   = $this->url->link('extension/user_product_acl/module/user_product_acl.save',  'user_token=' . $this->session->data['user_token']);
        $data['back']   = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module');
        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/user_product_acl/module/user_product_acl', $data));
    }

    public function save(): void {
        $this->load->language('extension/user_product_acl/module/user_product_acl');
        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/user_product_acl/module/user_product_acl')) {
            $json['error']['warning'] = $this->language->get('error_permission');
        }

        if (!$json) {
            $json['success'] = $this->language->get('text_success');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function install(): void {
        $this->load->model('extension/user_product_acl/module/user_product_acl');
        $this->model_extension_user_product_acl_module_user_product_acl->install();
    }

    public function uninstall(): void {
        $this->load->model('extension/user_product_acl/module/user_product_acl');
        $this->model_extension_user_product_acl_module_user_product_acl->uninstall();
    }
}

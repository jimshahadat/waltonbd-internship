<?php

namespace Opencart\Admin\Controller\Extension\BbPriceFilter\Module;

class BbPriceFilter extends \Opencart\System\Engine\Controller
{
    /**
     * Index
     *
     * Minimal info + Status toggle page shown under Extensions > Modules.
     *
     * @return void
     */
    public function index(): void
    {
        $this->load->language('extension/bb_price_filter/module/bb_price_filter');

        $this->document->setTitle($this->language->get('heading_title'));

        if (isset($this->request->get['store_id'])) {
            $store_id = (int)$this->request->get['store_id'];
        } else {
            $store_id = 0;
        }

        $data['breadcrumbs'] = [];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token='.$this->session->data['user_token'])
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/bb_price_filter/module/bb_price_filter', 'user_token='.$this->session->data['user_token'])
        ];

        $data['save'] = $this->url->link('extension/bb_price_filter/module/bb_price_filter.save', 'user_token='.$this->session->data['user_token'].'&store_id='.$store_id);
        $data['back'] = $this->url->link('marketplace/extension', 'user_token='.$this->session->data['user_token'].'&type=module');

        $data['module_bb_price_filter_status'] = $this->config->get('module_bb_price_filter_status');

        $data['user_token'] = $this->session->data['user_token'];

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/bb_price_filter/module/bb_price_filter', $data));
    }

    public function save(): void
    {
        $this->load->language('extension/bb_price_filter/module/bb_price_filter');

        if (isset($this->request->get['store_id'])) {
            $store_id = (int)$this->request->get['store_id'];
        } else {
            $store_id = 0;
        }

        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/bb_price_filter/module/bb_price_filter')) {
            $json['error'] = $this->language->get('error_permission');
        }

        $is_blueberry_active = ($this->config->get('config_theme') === 'blueberry')
            && ((string)$this->config->get('theme_blueberry_status') === '1');

        $is_enabling_extension = isset($this->request->post['module_bb_price_filter_status'])
            && ((string)$this->request->post['module_bb_price_filter_status'] === '1');

        if ($is_enabling_extension && !$is_blueberry_active) {
            $json['error'] = $this->language->get('error_blueberry_extension');
        }

        if (!$json) {
            $this->load->model('setting/setting');

            $this->model_setting_setting->editSetting('module_bb_price_filter', $this->request->post, $store_id);

            $json['success'] = $this->language->get('text_success');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    /**
     * Install
     *
     * @return void
     */
    public function install(): void
    {
        $this->load->model('extension/bb_price_filter/module/bb_price_filter');

        $this->model_extension_bb_price_filter_module_bb_price_filter->install();
    }

    /**
     * Uninstall
     *
     * @return void
     */
    public function uninstall(): void
    {
        $this->load->model('extension/bb_price_filter/module/bb_price_filter');

        $this->model_extension_bb_price_filter_module_bb_price_filter->uninstall();
    }
}

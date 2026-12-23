<?php

namespace Opencart\Admin\Controller\Extension\AttributeSortOrder\Module;

class AttributeSortOrder extends \Opencart\System\Engine\Controller
{
    /**
     * Index
     *
     * Minimal info page shown when clicking this item under Extensions > Modules.
     *
     * @return void
     */
    public function index(): void
    {
        $this->load->language('extension/attribute_sort_order/module/attribute_sort_order');
        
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
            'href' => $this->url->link('extension/attribute_sort_order/module/attribute_sort_order', 'user_token='.$this->session->data['user_token'])
        ];
        
        $data['save'] = $this->url->link('extension/attribute_sort_order/module/attribute_sort_order.save', 'user_token='.$this->session->data['user_token'].'&store_id='.$store_id);
        $data['back'] = $this->url->link('marketplace/extension', 'user_token='.$this->session->data['user_token'].'&type=module');
        
        $data['module_attribute_sort_order_status'] = $this->config->get('module_attribute_sort_order_status');
        
        $data['user_token'] = $this->session->data['user_token'];
        
        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');
        
        $this->response->setOutput($this->load->view('extension/attribute_sort_order/module/attribute_sort_order', $data));
    }
    
    public function save(): void
    {
        $this->load->language('extension/attribute_sort_order/module/attribute_sort_order');
        
        if (isset($this->request->get['store_id'])) {
            $store_id = (int)$this->request->get['store_id'];
        } else {
            $store_id = 0;
        }
        
        $json = [];
        
        if (!$this->user->hasPermission('modify', 'extension/attribute_sort_order/module/attribute_sort_order')) {
            $json['error'] = $this->language->get('error_permission');
        }
        
        $is_blueberry_active = ($this->config->get('config_theme') === 'blueberry')
            && ((string)$this->config->get('theme_blueberry_status') === '1');

        $is_enabling_extension = isset($this->request->post['module_attribute_sort_order_status'])
            && ((string)$this->request->post['module_attribute_sort_order_status'] === '1');

        if ($is_enabling_extension && !$is_blueberry_active) {
            $json['error'] = $this->language->get('error_blueberry_extension');
        }
        
        if (!$json) {
            $this->load->model('setting/setting');
            
            $this->model_setting_setting->editSetting('module_attribute_sort_order', $this->request->post, $store_id);
            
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
        $this->load->model('extension/attribute_sort_order/module/attribute_sort_order');
        
        $this->model_extension_attribute_sort_order_module_attribute_sort_order->install();
    }
    
    /**
     * Uninstall
     *
     * @return void
     */
    public function uninstall(): void
    {
        $this->load->model('extension/attribute_sort_order/module/attribute_sort_order');
        
        $this->model_extension_attribute_sort_order_module_attribute_sort_order->uninstall();
    }
    
    /**
     * Event: admin/view/catalog/product_form/after
     */
    public function injectForm(string &$route, array &$data, mixed &$output): void
    {
        if (!is_string($output)) {
            return;
        }
        
        $product_id = isset($this->request->get['product_id']) ? (int)$this->request->get['product_id'] : 0;
        
        $meta = [];
        $attribute_group_sort = [];
        
        if ($product_id) {
            $this->load->model('extension/attribute_sort_order/module/attribute_sort_order');
            
            $meta = $this->model_extension_attribute_sort_order_module_attribute_sort_order->getAttributeMeta($product_id);
            
            $attribute_group_sort = $this->model_extension_attribute_sort_order_module_attribute_sort_order->getGroupSort($product_id);
        }
        
        // Small inline bootstrap: only the dynamic data, nothing else.
        $data_js = '<script>'
            .'window.BB_ATTR_SORT_META = '.json_encode($meta ?: new \stdClass()).';'
            .'window.BB_ATTR_SORT_GSORT = '.json_encode($attribute_group_sort ?: new \stdClass()).';'
            .'</script>';
        
        $asset_url = HTTP_CATALOG.'extension/attribute_sort_order/admin/view/javascript/attribute_sort_order.js';
        
        $asset_tag = '<script src="'.$asset_url.'?v='.filemtime(DIR_EXTENSION.'attribute_sort_order/admin/view/javascript/attribute_sort_order.js').'"></script>';
        
        $inject = $data_js.$asset_tag;
        
        if (str_contains($output, '</body>')) {
            $output = str_replace('</body>', $inject.'</body>', $output);
        } else {
            $output .= $inject;
        }
    }
    
    
    /**
     * Event: admin/model/catalog/product.addProduct/after
     *        admin/model/catalog/product.editProduct/after
     */
    public function saveAttribute(string &$route, array &$args, mixed &$output): void
    {
        // addProduct: product ID is returned in $output
        // editProduct: product ID is the first argument
        $product_id = match ($route) {
            'catalog/product.addProduct' => (int)$output,
            'catalog/product.editProduct' => (int)($args[0] ?? 0),
            default => 0,
        };
        
        if (!$product_id) {
            return;
        }
        
        if (empty($this->request->post)) {
            return;
        }
        
        $this->load->model('extension/attribute_sort_order/module/attribute_sort_order');
        
        $this->model_extension_attribute_sort_order_module_attribute_sort_order
            ->saveSort($product_id, $this->request->post);
    }
    
}

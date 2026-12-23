<?php
namespace Opencart\Admin\Controller\Extension\CategoryMenuVisibility\Module;

class CategoryMenuVisibility extends \Opencart\System\Engine\Controller {
	/**
	 * Index
	 *
	 * Minimal info page shown when clicking this item under Extensions > Other.
	 *
	 * @return void
	 */
	public function index(): void {
  
		$this->load->language('extension/category_menu_visibility/module/category_menu_visibility');

		$this->document->setTitle($this->language->get('heading_title'));
        
        if (isset($this->request->get['store_id'])) {
            $store_id = (int)$this->request->get['store_id'];
        } else {
            $store_id = 0;
        }
        
		$data['breadcrumbs'] = [];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
		];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/category_menu_visibility/module/category_menu_visibility', 'user_token=' . $this->session->data['user_token'])
		];
        
        $data['save'] = $this->url->link('extension/category_menu_visibility/module/category_menu_visibility.save', 'user_token='.$this->session->data['user_token'].'&store_id='.$store_id);
        $data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module');
        
        $data['module_category_menu_visibility_status'] = $this->config->get('module_category_menu_visibility_status');
        
		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/category_menu_visibility/module/category_menu_visibility', $data));
	}
    
    public function save(): void
    {
        $this->load->language('extension/category_menu_visibility/module/category_menu_visibility');
        
        if (isset($this->request->get['store_id'])) {
            $store_id = (int)$this->request->get['store_id'];
        } else {
            $store_id = 0;
        }
       
        $json = [];
        
        if (!$this->user->hasPermission('modify', 'extension/category_menu_visibility/module/category_menu_visibility')) {
            $json['error'] = $this->language->get('error_permission');
        }
        
        if (!$json) {
            $this->load->model('setting/setting');
            
            $this->model_setting_setting->editSetting('module_category_menu_visibility', $this->request->post, $store_id);
            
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
	public function install(): void {
		$this->load->model('extension/category_menu_visibility/module/category_menu_visibility');

		$this->model_extension_category_menu_visibility_module_category_menu_visibility->install();
	}

	/**
	 * Uninstall
	 *
	 * @return void
	 */
	public function uninstall(): void {
		$this->load->model('extension/category_menu_visibility/module/category_menu_visibility');

		$this->model_extension_category_menu_visibility_module_category_menu_visibility->uninstall();
	}

	/**
	 * Form
	 *
	 * Event: admin/view/catalog/category_form/after
	 * Injects the two switch fields right before the Status field, using the
	 * saved values for the category currently being edited (if any).
	 *
	 * @param string               $route
	 * @param array<string, mixed> $data
	 * @param string               $output
	 *
	 * @return void
	 */
	public function injectCategoryForm(string &$route, array &$data, string &$output): void {
        
        if ($this->config->get('module_category_menu_visibility_status')) {
            $this->load->language('extension/category_menu_visibility/module/category_menu_visibility');
            
            if (!empty($this->request->get['category_id'])) {
                $this->load->model('extension/category_menu_visibility/module/category_menu_visibility');
                
                $category_menu_info = $this->model_extension_category_menu_visibility_module_category_menu_visibility->getCategoryMenuVisibility((int)$this->request->get['category_id']);
            } else {
                $category_menu_info = [];
            }
            
//            $inner_menu_status = !empty($category_menu_info['inner_menu_status']);
            $mega_menu_status = !empty($category_menu_info['mega_menu_status']);
            
            $html = '<div class="row mb-3">';
//            $html .= '<label class="col-sm-2 col-form-label">' . $this->language->get('entry_show_inner_menu') . '</label>';
//            $html .= '<div class="col-sm-10"><div class="form-check form-switch form-switch-lg">';
//            $html .= '<input type="hidden" name="inner_menu_status" value="0"/>';
//            $html .= '<input type="checkbox" name="inner_menu_status" value="1" id="input-inner-menu-status" class="form-check-input"' . ($inner_menu_status ? ' checked' : '') . '/>';
//            $html .= '</div></div>';
//            $html .= '</div>';
//            $html .= '<div class="row mb-3">';
            $html .= '<label class="col-sm-2 col-form-label">' . $this->language->get('entry_show_in_mega_menu') . '</label>';
            $html .= '<div class="col-sm-10"><div class="form-check form-switch form-switch-lg">';
            $html .= '<input type="hidden" name="mega_menu_status" value="0"/>';
            $html .= '<input type="checkbox" name="mega_menu_status" value="1" id="input-mega_menu_status-status" class="form-check-input"' . ($mega_menu_status ? ' checked' : '') . '/>';
            $html .= '</div></div>';
            $html .= '</div>';
            
            // Insert right before the Status field's row, identified by the stable
            // (language independent) markup of its hidden input.
            $anchor = 'name="status" value="0"';
            $anchor_pos = strpos($output, $anchor);
            
            if ($anchor_pos !== false) {
                $row_pos = strrpos(substr($output, 0, $anchor_pos), '<div class="row mb-3">');
                
                if ($row_pos !== false) {
                    $output = substr($output, 0, $row_pos) . $html . substr($output, $row_pos);
                }
            }
        }
		
	}

    public function saveCategory(string &$route, array &$args, mixed &$output): void {
        // addCategory: category ID is returned in $output
        // editCategory: category ID is the first argument
        $category_id = match ($route) {
            'catalog/category.addCategory'  => (int)$output,
            'catalog/category.editCategory' => (int)($args[0] ?? 0),
            default                         => 0,
        };
        
        // Data is always the last argument
        $data = end($args) ?: [];
        
        if (!$category_id) {
            return;
        }
        
        $this->load->model('extension/category_menu_visibility/module/category_menu_visibility');
        
        $this->model_extension_category_menu_visibility_module_category_menu_visibility
            ->saveCategoryMenuVisibility($category_id, $data);
    }
}

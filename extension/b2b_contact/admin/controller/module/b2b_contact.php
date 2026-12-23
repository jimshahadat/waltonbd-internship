<?php

namespace Opencart\Admin\Controller\Extension\B2bContact\Module;

/**
 * Class B2bContact
 *
 * @package Opencart\Admin\Controller\Extension\B2bContact\Module
 */
class B2bContact extends \Opencart\System\Engine\Controller {
	/**
	 * Index
	 *
	 * Settings page plus the contact information manager.
	 *
	 * @return void
	 */
	public function index(): void {
		$this->load->language('extension/b2b_contact/module/b2b_contact');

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
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module')
		];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/b2b_contact/module/b2b_contact', 'user_token=' . $this->session->data['user_token'])
		];

		$data['save'] = $this->url->link('extension/b2b_contact/module/b2b_contact.save', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $store_id);
		$data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module');

		$data['contact_list']   = $this->url->link('extension/b2b_contact/module/b2b_contact.list', 'user_token=' . $this->session->data['user_token']);
		$data['contact_get']    = $this->url->link('extension/b2b_contact/module/b2b_contact.getContact', 'user_token=' . $this->session->data['user_token']);
		$data['contact_save']   = $this->url->link('extension/b2b_contact/module/b2b_contact.saveContact', 'user_token=' . $this->session->data['user_token']);
		$data['contact_delete'] = $this->url->link('extension/b2b_contact/module/b2b_contact.deleteContact', 'user_token=' . $this->session->data['user_token']);

		$data['module_b2b_contact_status'] = $this->config->get('module_b2b_contact_status');

		$data['list'] = $this->getList();

		$data['user_token'] = $this->session->data['user_token'];

		$data['header']      = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer']      = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/b2b_contact/module/b2b_contact', $data));
	}

	/**
	 * Save
	 *
	 * Saves the module settings.
	 *
	 * @return void
	 */
	public function save(): void {
		$this->load->language('extension/b2b_contact/module/b2b_contact');

		if (isset($this->request->get['store_id'])) {
			$store_id = (int)$this->request->get['store_id'];
		} else {
			$store_id = 0;
		}

		$json = [];

		if (!$this->user->hasPermission('modify', 'extension/b2b_contact/module/b2b_contact')) {
			$json['error'] = $this->language->get('error_permission');
		}

		if (!$json) {
			$this->load->model('setting/setting');

			$this->model_setting_setting->editSetting('module_b2b_contact', $this->request->post, $store_id);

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
		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$this->model_extension_b2b_contact_module_b2b_contact->install();
	}

	/**
	 * Uninstall
	 *
	 * @return void
	 */
	public function uninstall(): void {
		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$this->model_extension_b2b_contact_module_b2b_contact->uninstall();
	}

	/**
	 * List
	 *
	 * @return void
	 */
	public function list(): void {
		$this->load->language('extension/b2b_contact/module/b2b_contact');

		$this->response->setOutput($this->getList());
	}

	/**
	 * Get List
	 *
	 * @return string
	 */
	public function getList(): string {
		if (isset($this->request->get['page'])) {
			$page = max(1, (int)$this->request->get['page']);
		} else {
			$page = 1;
		}

		$limit = 10;

		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$data['contacts'] = [];

		$results = $this->model_extension_b2b_contact_module_b2b_contact->getContacts([
			'start' => ($page - 1) * $limit,
			'limit' => $limit
		]);

		foreach ($results as $result) {
			$data['contacts'][] = [
				'b2b_contact_id'  => $result['b2b_contact_id'],
				'label'           => $result['label'],
				'note'            => $result['note'] ?? '',
				'contact_details' => $result['contact_details'],
				'sort_order'      => $result['sort_order'],
				'status'          => $result['status'] ? $this->language->get('text_enabled') : $this->language->get('text_disabled'),
				'enabled'         => (bool)$result['status'],
				'date_modified'   => date($this->language->get('date_format_short'), strtotime($result['date_modified']))
			];
		}

		$contact_total = $this->model_extension_b2b_contact_module_b2b_contact->getTotalContacts();

		$data['pagination'] = $this->load->controller('common/pagination', [
			'total' => $contact_total,
			'page'  => $page,
			'limit' => $limit,
			'url'   => $this->url->link('extension/b2b_contact/module/b2b_contact.list', 'user_token=' . $this->session->data['user_token'] . '&page={page}')
		]);

		$data['results'] = sprintf($this->language->get('text_pagination'), $contact_total ? (($page - 1) * $limit) + 1 : 0, ((($page - 1) * $limit) > ($contact_total - $limit)) ? $contact_total : ((($page - 1) * $limit) + $limit), $contact_total, ceil($contact_total / $limit));

		$data['user_token'] = $this->session->data['user_token'];

		return $this->load->view('extension/b2b_contact/module/b2b_contact_list', $data);
	}

	/**
	 * Get Contact
	 *
	 * Returns a single contact, used to populate the edit form.
	 *
	 * @return void
	 */
	public function getContact(): void {
		$this->load->language('extension/b2b_contact/module/b2b_contact');

		$json = [];

		$b2b_contact_id = (int)($this->request->get['b2b_contact_id'] ?? 0);

		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$contact_info = $this->model_extension_b2b_contact_module_b2b_contact->getContact($b2b_contact_id);

		if (!$contact_info) {
			$json['error'] = $this->language->get('error_contact');
		} else {
			// Stored values are HTML encoded by the framework request handler.
			// The edit form fills its inputs through JavaScript, which does no
			// decoding of its own, so it has to happen here. Without it every
			// save would encode the value once more.
			foreach (['label', 'note', 'contact_details'] as $field) {
				$contact_info[$field] = html_entity_decode((string)($contact_info[$field] ?? ''), ENT_QUOTES, 'UTF-8');
			}

			$json['contact'] = $contact_info;
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	/**
	 * Save Contact
	 *
	 * @return void
	 */
	public function saveContact(): void {
		$this->load->language('extension/b2b_contact/module/b2b_contact');

		$json = [];

		if (!$this->user->hasPermission('modify', 'extension/b2b_contact/module/b2b_contact')) {
			$json['error']['warning'] = $this->language->get('error_permission');
		}

		$b2b_contact_id  = (int)($this->request->post['b2b_contact_id'] ?? 0);
		$label           = trim((string)($this->request->post['label'] ?? ''));
		$contact_details = trim((string)($this->request->post['contact_details'] ?? ''));

		if (!oc_validate_length($label, 1, 255)) {
			$json['error']['label'] = $this->language->get('error_label');
		}

		if ($contact_details === '') {
			$json['error']['contact_details'] = $this->language->get('error_contact_details');
		}

		if ($json && !isset($json['error']['warning'])) {
			$json['error']['warning'] = $this->language->get('error_warning');
		}

		if (!$json) {
			$this->load->model('extension/b2b_contact/module/b2b_contact');

			$contact_data = [
				'label'           => $label,
				'note'            => trim((string)($this->request->post['note'] ?? '')),
				'contact_details' => $contact_details,
				'sort_order'      => (int)($this->request->post['sort_order'] ?? 0),
				'status'          => !empty($this->request->post['status'])
			];

			if (!$b2b_contact_id) {
				$json['b2b_contact_id'] = $this->model_extension_b2b_contact_module_b2b_contact->addContact($contact_data);
			} else {
				$this->model_extension_b2b_contact_module_b2b_contact->editContact($b2b_contact_id, $contact_data);

				$json['b2b_contact_id'] = $b2b_contact_id;
			}

			$json['success'] = $this->language->get('text_success_contact');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	/**
	 * Delete Contact
	 *
	 * @return void
	 */
	public function deleteContact(): void {
		$this->load->language('extension/b2b_contact/module/b2b_contact');

		$json = [];

		if (!$this->user->hasPermission('modify', 'extension/b2b_contact/module/b2b_contact')) {
			$json['error'] = $this->language->get('error_permission');
		}

		$selected = (array)($this->request->post['selected'] ?? []);

		if (isset($this->request->post['b2b_contact_id'])) {
			$selected[] = (int)$this->request->post['b2b_contact_id'];
		}

		if (!$selected) {
			$json['error'] = $this->language->get('error_contact');
		}

		if (!$json) {
			$this->load->model('extension/b2b_contact/module/b2b_contact');

			foreach ($selected as $b2b_contact_id) {
				$this->model_extension_b2b_contact_module_b2b_contact->deleteContact((int)$b2b_contact_id);
			}

			$json['success'] = $this->language->get('text_success_delete');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	/**
	 * Autocomplete Product
	 *
	 * Products of the category currently being edited (including its children),
	 * used by the exclusion field on the category form.
	 *
	 * @return void
	 */
	public function autocompleteProduct(): void {
		$json = [];

		if ($this->user->hasPermission('access', 'catalog/category')) {
			$this->load->model('extension/b2b_contact/module/b2b_contact');

			$category_id = (int)($this->request->get['category_id'] ?? 0);
			$filter_name = (string)($this->request->get['filter_name'] ?? '');

			if ($category_id) {
				$results = $this->model_extension_b2b_contact_module_b2b_contact->getProductsByCategory($category_id, $filter_name);
			} else {
				$results = $this->model_extension_b2b_contact_module_b2b_contact->getProducts($filter_name);
			}

			foreach ($results as $result) {
				$json[] = [
					'product_id' => $result['product_id'],
					'name'       => html_entity_decode($result['name'], ENT_QUOTES, 'UTF-8'),
					'model'      => $result['model']
				];
			}
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	/**
	 * Get Contact Checklist
	 *
	 * The scrollable list of contact checkboxes shared by the category form and
	 * the product form. Labels and notes come out of the database already
	 * HTML encoded by the framework request handler, so they are written as they
	 * are rather than escaped a second time.
	 *
	 * @param array<int, array<string, mixed>> $contacts
	 * @param array<int, int>                  $selected
	 *
	 * @return string
	 */
	private function getContactChecklist(array $contacts, array $selected): string {
		$html = '<div class="form-control" style="height: 250px; overflow: auto;">';

		if (!$contacts) {
			return $html . '<div class="text-muted">' . $this->language->get('text_no_contact') . '</div></div>';
		}

		foreach ($contacts as $contact) {
			$contact_id = (int)$contact['b2b_contact_id'];

			$html .= '<div class="form-check">';
			$html .= '<input type="checkbox" name="b2b_contact[]" value="' . $contact_id . '" id="input-b2b-contact-' . $contact_id . '" class="form-check-input"' . (in_array($contact_id, $selected, true) ? ' checked' : '') . '/>';
			$html .= ' <label for="input-b2b-contact-' . $contact_id . '" class="form-check-label">' . $contact['label'];

			$note = trim((string)($contact['note'] ?? ''));

			if ($note !== '') {
				$html .= ' <span class="fst-italic" style="color: #6f42c1;">(' . $note . ')</span>';
			}

			if (!$contact['status']) {
				$html .= ' <span class="badge bg-warning">' . $this->language->get('text_disabled') . '</span>';
			}

			$html .= '</label>';
			$html .= '</div>';
		}

		return $html . '</div>';
	}

	/**
	 * Inject Product Form
	 *
	 * Event: admin/view/catalog/product_form/after
	 *
	 * Adds a "B2B" tab holding only the contact selection. Anything picked here
	 * replaces whatever the product categories would otherwise provide.
	 *
	 * @param string               $route
	 * @param array<string, mixed> $data
	 * @param string               $output
	 *
	 * @return void
	 */
	public function injectProductForm(string &$route, array &$data, string &$output): void {
		$this->load->language('extension/b2b_contact/module/b2b_contact');
		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$product_id = (int)($this->request->get['product_id'] ?? 0);

		if ($product_id) {
			$selected_contacts = $this->model_extension_b2b_contact_module_b2b_contact->getProductContacts($product_id);
		} else {
			$selected_contacts = [];
		}

		$contacts = $this->model_extension_b2b_contact_module_b2b_contact->getContacts();

		$tab = '<li class="nav-item"><a href="#tab-b2b" data-bs-toggle="tab" class="nav-link">' . $this->language->get('tab_b2b') . '</a></li>';

		$html  = '<div id="tab-b2b" class="tab-pane">';
		$html .= '<input type="hidden" name="b2b_form" value="1"/>';

		if (!$this->config->get('module_b2b_contact_status')) {
			$html .= '<div class="alert alert-warning"><i class="fa-solid fa-circle-exclamation"></i> ' . $this->language->get('text_module_disabled') . '</div>';
		}

		$html .= '<div class="row mb-3">';
		$html .= '<label class="col-sm-2 col-form-label">' . $this->language->get('entry_contact') . '</label>';
		$html .= '<div class="col-sm-10">';
		$html .= $this->getContactChecklist($contacts, $selected_contacts);
		$html .= '<div class="form-text">' . $this->language->get('help_product_contact') . '</div>';
		$html .= '</div>';
		$html .= '</div>';

		$html .= '</div>';

		$this->spliceTab($output, $tab, $html, 'name="product_id"');
	}

	/**
	 * Splice Tab
	 *
	 * Adds the nav item to the end of the form's main tab bar and the pane as
	 * the last child of its tab content. The pane is located through the hidden
	 * id input that directly follows the tab content, which keeps the insert
	 * correct even when another extension has already added a tab of its own.
	 *
	 * @param string $output
	 * @param string $tab
	 * @param string $pane
	 * @param string $anchor
	 *
	 * @return void
	 */
	private function spliceTab(string &$output, string $tab, string $pane, string $anchor): void {
		$nav_pos = strpos($output, '<ul class="nav nav-tabs">');

		if ($nav_pos !== false) {
			$nav_end = strpos($output, '</ul>', $nav_pos);

			if ($nav_end !== false) {
				$output = substr_replace($output, $tab, $nav_end, 0);
			}
		}

		$anchor_pos = strpos($output, $anchor);

		if ($anchor_pos !== false) {
			$close_pos = strrpos(substr($output, 0, $anchor_pos), '</div>');

			if ($close_pos !== false) {
				$output = substr_replace($output, $pane, $close_pos, 0);
			}
		}
	}

	/**
	 * Inject Category Form
	 *
	 * Event: admin/view/catalog/category_form/after
	 *
	 * Adds a "B2B" tab holding the contact selection, the child category scope
	 * and the excluded product list.
	 *
	 * @param string               $route
	 * @param array<string, mixed> $data
	 * @param string               $output
	 *
	 * @return void
	 */
	public function injectCategoryForm(string &$route, array &$data, string &$output): void {
		$this->load->language('extension/b2b_contact/module/b2b_contact');
		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$category_id = (int)($this->request->get['category_id'] ?? 0);

		if ($category_id) {
			$category_info      = $this->model_extension_b2b_contact_module_b2b_contact->getCategory($category_id);
			$selected_contacts  = $this->model_extension_b2b_contact_module_b2b_contact->getCategoryContacts($category_id);
			$excluded_products  = $this->model_extension_b2b_contact_module_b2b_contact->getCategoryExcludes($category_id);
		} else {
			$category_info     = [];
			$selected_contacts = [];
			$excluded_products = [];
		}

		$apply_to_children = !empty($category_info['apply_to_children']);

		$contacts = $this->model_extension_b2b_contact_module_b2b_contact->getContacts();

		// Tab
		$tab = '<li class="nav-item"><a href="#tab-b2b" data-bs-toggle="tab" class="nav-link">' . $this->language->get('tab_b2b') . '</a></li>';

		// Pane
		$html  = '<div id="tab-b2b" class="tab-pane">';
		$html .= '<input type="hidden" name="b2b_form" value="1"/>';

		if (!$this->config->get('module_b2b_contact_status')) {
			$html .= '<div class="alert alert-warning"><i class="fa-solid fa-circle-exclamation"></i> ' . $this->language->get('text_module_disabled') . '</div>';
		}

		// Contact information
		$html .= '<div class="row mb-3">';
		$html .= '<label class="col-sm-2 col-form-label">' . $this->language->get('entry_contact') . '</label>';
		$html .= '<div class="col-sm-10">';
		$html .= $this->getContactChecklist($contacts, $selected_contacts);
		$html .= '<div class="form-text">' . $this->language->get('help_contact') . '</div>';
		$html .= '</div>';
		$html .= '</div>';

		// Apply to
		$html .= '<div class="row mb-3">';
		$html .= '<label for="input-b2b-apply-to-children" class="col-sm-2 col-form-label">' . $this->language->get('entry_apply_to') . '</label>';
		$html .= '<div class="col-sm-10">';
		$html .= '<select name="b2b_apply_to_children" id="input-b2b-apply-to-children" class="form-select">';
		$html .= '<option value="0"' . (!$apply_to_children ? ' selected' : '') . '>' . $this->language->get('text_this_category') . '</option>';
		$html .= '<option value="1"' . ($apply_to_children ? ' selected' : '') . '>' . $this->language->get('text_this_and_children') . '</option>';
		$html .= '</select>';
		$html .= '<div class="form-text">' . $this->language->get('help_apply_to') . '</div>';
		$html .= '</div>';
		$html .= '</div>';

		// Excluded products
		$html .= '<div class="row mb-3">';
		$html .= '<label for="input-b2b-product" class="col-sm-2 col-form-label">' . $this->language->get('entry_exclude_product') . '</label>';
		$html .= '<div class="col-sm-10">';
		$html .= '<input type="text" name="b2b_product" value="" placeholder="' . $this->language->get('entry_exclude_product') . '" id="input-b2b-product" data-oc-target="autocomplete-b2b-product" class="form-control" autocomplete="off"/>';
		$html .= '<ul id="autocomplete-b2b-product" class="dropdown-menu"></ul>';
		$html .= '<div class="form-control p-0" style="height: 150px; overflow: auto;">';
		$html .= '<table id="b2b-exclude-product" class="table m-0"><tbody>';

		foreach ($excluded_products as $product) {
			$product_id = (int)$product['product_id'];
			$name       = $product['name'] !== null ? (string)$product['name'] : ('#' . $product_id);

			$html .= '<tr id="b2b-exclude-product-' . $product_id . '">';
			$html .= '<td>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '<input type="hidden" name="b2b_exclude_product[]" value="' . $product_id . '"/></td>';
			$html .= '<td class="text-end"><button type="button" class="btn btn-danger btn-sm"><i class="fa-solid fa-minus-circle"></i></button></td>';
			$html .= '</tr>';
		}

		$html .= '</tbody></table>';
		$html .= '</div>';
		$html .= '<div class="form-text">' . $this->language->get('help_exclude_product') . '</div>';
		$html .= '</div>';
		$html .= '</div>';

		$html .= '</div>';

		// Script
		$html .= '<script type="text/javascript"><!--' . "\n";
		$html .= "\$('#input-b2b-product').autocomplete({" . "\n";
		$html .= "    'source': function(request, response) {" . "\n";
		$html .= "        \$.ajax({" . "\n";
		$html .= "            url: 'index.php?route=extension/b2b_contact/module/b2b_contact.autocompleteProduct&user_token=" . $this->session->data['user_token'] . "&category_id=" . $category_id . "&filter_name=' + encodeURIComponent(request)," . "\n";
		$html .= "            dataType: 'json'," . "\n";
		$html .= "            success: function(json) {" . "\n";
		$html .= "                response(\$.map(json, function(item) {" . "\n";
		$html .= "                    return {label: item['name'], value: item['product_id']};" . "\n";
		$html .= "                }));" . "\n";
		$html .= "            }" . "\n";
		$html .= "        });" . "\n";
		$html .= "    }," . "\n";
		$html .= "    'select': function(item) {" . "\n";
		$html .= "        \$('#input-b2b-product').val('');" . "\n";
		$html .= "        \$('#b2b-exclude-product-' + item['value']).remove();" . "\n";
		$html .= "        var html = '<tr id=\"b2b-exclude-product-' + item['value'] + '\">';" . "\n";
		$html .= "        html += '  <td>' + item['label'] + '<input type=\"hidden\" name=\"b2b_exclude_product[]\" value=\"' + item['value'] + '\"/></td>';" . "\n";
		$html .= "        html += '  <td class=\"text-end\"><button type=\"button\" class=\"btn btn-danger btn-sm\"><i class=\"fa-solid fa-minus-circle\"></i></button></td>';" . "\n";
		$html .= "        html += '</tr>';" . "\n";
		$html .= "        \$('#b2b-exclude-product tbody').append(html);" . "\n";
		$html .= "    }" . "\n";
		$html .= "});" . "\n";
		$html .= "\$('#b2b-exclude-product').on('click', '.btn', function() {" . "\n";
		$html .= "    \$(this).closest('tr').remove();" . "\n";
		$html .= "});" . "\n";
		$html .= '//--></script>';

		$this->spliceTab($output, $tab, $html, 'name="category_id"');
	}

	/**
	 * Save Category
	 *
	 * Event: admin/model/catalog/category.addCategory/after
	 * Event: admin/model/catalog/category.editCategory/after
	 *
	 * @param string             $route
	 * @param array<int, mixed>  $args
	 * @param mixed              $output
	 *
	 * @return void
	 */
	public function saveCategory(string &$route, array &$args, mixed &$output): void {
		// addCategory returns the new id, editCategory takes it as first argument.
		$category_id = match ($route) {
			'catalog/category.addCategory'  => (int)$output,
			'catalog/category.editCategory' => (int)($args[0] ?? 0),
			default                         => 0
		};

		if (!$category_id) {
			return;
		}

		// The posted data is always the last argument.
		$data = end($args) ?: [];

		// Only touch the B2B data when the request actually came from the
		// category form, so other save paths do not wipe the configuration.
		if (empty($data['b2b_form'])) {
			return;
		}

		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$this->model_extension_b2b_contact_module_b2b_contact->saveCategory($category_id, $data);
	}

	/**
	 * Save Product
	 *
	 * Event: admin/model/catalog/product.addProduct/after
	 * Event: admin/model/catalog/product.editProduct/after
	 *
	 * @param string            $route
	 * @param array<int, mixed> $args
	 * @param mixed             $output
	 *
	 * @return void
	 */
	public function saveProduct(string &$route, array &$args, mixed &$output): void {
		// addProduct returns the new id, editProduct takes it as first argument.
		$product_id = match ($route) {
			'catalog/product.addProduct'  => (int)$output,
			'catalog/product.editProduct' => (int)($args[0] ?? 0),
			default                       => 0
		};

		if (!$product_id) {
			return;
		}

		// The posted data is always the last argument.
		$data = end($args) ?: [];

		// Only touch the B2B data when the request actually came from the
		// product form, so other save paths do not wipe the configuration.
		if (empty($data['b2b_form'])) {
			return;
		}

		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$this->model_extension_b2b_contact_module_b2b_contact->saveProduct($product_id, $data);
	}

	/**
	 * Delete Product
	 *
	 * Event: admin/model/catalog/product.deleteProduct/after
	 *
	 * @param string            $route
	 * @param array<int, mixed> $args
	 * @param mixed             $output
	 *
	 * @return void
	 */
	public function deleteProduct(string &$route, array &$args, mixed &$output): void {
		$product_id = (int)($args[0] ?? 0);

		if (!$product_id) {
			return;
		}

		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$this->model_extension_b2b_contact_module_b2b_contact->deleteProduct($product_id);
	}

	/**
	 * Delete Category
	 *
	 * Event: admin/model/catalog/category.deleteCategory/after
	 *
	 * @param string            $route
	 * @param array<int, mixed> $args
	 * @param mixed             $output
	 *
	 * @return void
	 */
	public function deleteCategory(string &$route, array &$args, mixed &$output): void {
		$category_id = (int)($args[0] ?? 0);

		if (!$category_id) {
			return;
		}

		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$this->model_extension_b2b_contact_module_b2b_contact->deleteCategory($category_id);
	}
}

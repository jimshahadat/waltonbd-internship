<?php

namespace Opencart\Admin\Controller\Extension\ExtraTab\Module;

/**
 * Class ExtraTab
 *
 * @package Opencart\Admin\Controller\Extension\ExtraTab\Module
 */
class ExtraTab extends \Opencart\System\Engine\Controller {
	/**
	 * Index
	 *
	 * Settings page plus the extra tab manager.
	 *
	 * @return void
	 */
	public function index(): void {
		$this->load->language('extension/extra_tab/module/extra_tab');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->document->addScript('view/javascript/ckeditor/ckeditor.js');
		$this->document->addScript('view/javascript/ckeditor/adapters/jquery.js');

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
			'href' => $this->url->link('extension/extra_tab/module/extra_tab', 'user_token=' . $this->session->data['user_token'])
		];

		$data['save'] = $this->url->link('extension/extra_tab/module/extra_tab.save', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $store_id);
		$data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module');

		$data['tab_list']   = $this->url->link('extension/extra_tab/module/extra_tab.list', 'user_token=' . $this->session->data['user_token']);
		$data['tab_get']    = $this->url->link('extension/extra_tab/module/extra_tab.getTab', 'user_token=' . $this->session->data['user_token']);
		$data['tab_save']   = $this->url->link('extension/extra_tab/module/extra_tab.saveTab', 'user_token=' . $this->session->data['user_token']);
		$data['tab_delete'] = $this->url->link('extension/extra_tab/module/extra_tab.deleteTab', 'user_token=' . $this->session->data['user_token']);

		$data['module_extra_tab_status'] = $this->config->get('module_extra_tab_status');

		$data['ckeditor'] = $this->language->get('ckeditor') ?: 'en';

		$data['list'] = $this->getList();

		$data['user_token'] = $this->session->data['user_token'];

		$data['header']      = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer']      = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/extra_tab/module/extra_tab', $data));
	}

	/**
	 * Save
	 *
	 * Saves the module settings.
	 *
	 * @return void
	 */
	public function save(): void {
		$this->load->language('extension/extra_tab/module/extra_tab');

		if (isset($this->request->get['store_id'])) {
			$store_id = (int)$this->request->get['store_id'];
		} else {
			$store_id = 0;
		}

		$json = [];

		if (!$this->user->hasPermission('modify', 'extension/extra_tab/module/extra_tab')) {
			$json['error'] = $this->language->get('error_permission');
		}

		if (!$json) {
			$this->load->model('setting/setting');

			$this->model_setting_setting->editSetting('module_extra_tab', $this->request->post, $store_id);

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
		$this->load->model('extension/extra_tab/module/extra_tab');

		$this->model_extension_extra_tab_module_extra_tab->install();
	}

	/**
	 * Uninstall
	 *
	 * @return void
	 */
	public function uninstall(): void {
		$this->load->model('extension/extra_tab/module/extra_tab');

		$this->model_extension_extra_tab_module_extra_tab->uninstall();
	}

	/**
	 * List
	 *
	 * @return void
	 */
	public function list(): void {
		$this->load->language('extension/extra_tab/module/extra_tab');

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

		$this->load->model('extension/extra_tab/module/extra_tab');

		$data['tabs'] = [];

		$results = $this->model_extension_extra_tab_module_extra_tab->getTabs([
			'start' => ($page - 1) * $limit,
			'limit' => $limit
		]);

		foreach ($results as $result) {
			$data['tabs'][] = [
				'extra_tab_id' => $result['extra_tab_id'],
				'name'         => $result['name'],
				'note'         => $result['note'],
				'input_type'   => $result['input_type'] == 'user' ? ($this->language->get('text_user') . ' - ' . $this->getContentTypeText($result['content_type'])) : $this->language->get('text_template'),
				'sort_order'   => $result['sort_order'],
				'status'       => $result['status'] ? $this->language->get('text_enabled') : $this->language->get('text_disabled'),
				'enabled'      => (bool)$result['status']
			];
		}

		$total = $this->model_extension_extra_tab_module_extra_tab->getTotalTabs();

		$data['pagination'] = $this->load->controller('common/pagination', [
			'total' => $total,
			'page'  => $page,
			'limit' => $limit,
			'url'   => $this->url->link('extension/extra_tab/module/extra_tab.list', 'user_token=' . $this->session->data['user_token'] . '&page={page}')
		]);

		$data['results'] = sprintf($this->language->get('text_pagination'), $total ? (($page - 1) * $limit) + 1 : 0, ((($page - 1) * $limit) > ($total - $limit)) ? $total : ((($page - 1) * $limit) + $limit), $total, ceil($total / $limit));

		$data['user_token'] = $this->session->data['user_token'];

		return $this->load->view('extension/extra_tab/module/extra_tab_list', $data);
	}

	/**
	 * Get Tab
	 *
	 * Returns a single extra tab, used to populate the edit form.
	 *
	 * @return void
	 */
	public function getTab(): void {
		$this->load->language('extension/extra_tab/module/extra_tab');

		$json = [];

		$this->load->model('extension/extra_tab/module/extra_tab');

		$tab_info = $this->model_extension_extra_tab_module_extra_tab->getTab((int)($this->request->get['extra_tab_id'] ?? 0));

		if (!$tab_info) {
			$json['error'] = $this->language->get('error_tab');
		} else {
			// Stored values are HTML encoded by the framework request handler and
			// the edit form is filled through JavaScript, so decode them here.
			foreach (['name', 'note', 'details'] as $field) {
				$tab_info[$field] = html_entity_decode((string)$tab_info[$field], ENT_QUOTES, 'UTF-8');
			}

			$json['tab'] = $tab_info;
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	/**
	 * Save Tab
	 *
	 * @return void
	 */
	public function saveTab(): void {
		$this->load->language('extension/extra_tab/module/extra_tab');

		$json = [];

		if (!$this->user->hasPermission('modify', 'extension/extra_tab/module/extra_tab')) {
			$json['error']['warning'] = $this->language->get('error_permission');
		}

		$extra_tab_id = (int)($this->request->post['extra_tab_id'] ?? 0);
		$name         = trim((string)($this->request->post['name'] ?? ''));
		$note         = trim((string)($this->request->post['note'] ?? ''));
		$details      = trim((string)($this->request->post['details'] ?? ''));
		$input_type   = (string)($this->request->post['input_type'] ?? 'template');
		$content_type = (string)($this->request->post['content_type'] ?? 'others');

		// The values arrive HTML encoded, so the length is checked on the real text.
		$name_length = mb_strlen(html_entity_decode($name, ENT_QUOTES, 'UTF-8'));
		$note_length = mb_strlen(html_entity_decode($note, ENT_QUOTES, 'UTF-8'));

		if ($name_length < 1 || $name_length > 50) {
			$json['error']['name'] = $this->language->get('error_name');
		}

		if ($note_length > 50) {
			$json['error']['note'] = $this->language->get('error_note');
		}

		if (!in_array($input_type, ['template', 'user'], true)) {
			$json['error']['input_type'] = $this->language->get('error_input_type');
		}

		// Content type only applies to a "User can modify" tab; a Template tab is
		// always stored as "others" so it is never mistaken for a structured one.
		if ($input_type !== 'user') {
			$content_type = 'others';
		} elseif (!in_array($content_type, ['youtube', 'manual', 'warranty', 'others'], true)) {
			$json['error']['content_type'] = $this->language->get('error_content_type');
		}

		// Details are required for a template only; a "User can modify" tab uses
		// them as the optional starting text of each product's editor.
		if ($input_type === 'template' && trim(strip_tags(html_entity_decode($details, ENT_QUOTES, 'UTF-8'), '<img><iframe><video>')) === '') {
			$json['error']['details'] = $this->language->get('error_details');
		}

		if ($json && !isset($json['error']['warning'])) {
			$json['error']['warning'] = $this->language->get('error_warning');
		}

		if (!$json) {
			$this->load->model('extension/extra_tab/module/extra_tab');

			$tab_data = [
				'name'       => $name,
				'note'       => $note,
				'details'      => $details,
				'input_type'   => $input_type,
				'content_type' => $content_type,
				'sort_order' => (int)($this->request->post['sort_order'] ?? 0),
				'status'     => !empty($this->request->post['status'])
			];

			if (!$extra_tab_id) {
				$json['extra_tab_id'] = $this->model_extension_extra_tab_module_extra_tab->addTab($tab_data);
			} else {
				$this->model_extension_extra_tab_module_extra_tab->editTab($extra_tab_id, $tab_data);

				$json['extra_tab_id'] = $extra_tab_id;
			}

			$json['success'] = $this->language->get('text_success_tab');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	/**
	 * Delete Tab
	 *
	 * @return void
	 */
	public function deleteTab(): void {
		$this->load->language('extension/extra_tab/module/extra_tab');

		$json = [];

		if (!$this->user->hasPermission('modify', 'extension/extra_tab/module/extra_tab')) {
			$json['error'] = $this->language->get('error_permission');
		}

		$selected = (array)($this->request->post['selected'] ?? []);

		if (isset($this->request->post['extra_tab_id'])) {
			$selected[] = (int)$this->request->post['extra_tab_id'];
		}

		if (!$selected) {
			$json['error'] = $this->language->get('error_tab');
		}

		if (!$json) {
			$this->load->model('extension/extra_tab/module/extra_tab');

			foreach ($selected as $extra_tab_id) {
				$this->model_extension_extra_tab_module_extra_tab->deleteTab((int)$extra_tab_id);
			}

			$json['success'] = $this->language->get('text_success_delete');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	/**
	 * Autocomplete Product
	 *
	 * Products of the category being edited (including its children), used by
	 * the exclusion field on the category form.
	 *
	 * @return void
	 */
	public function autocompleteProduct(): void {
		$json = [];

		if ($this->user->hasPermission('access', 'catalog/category')) {
			$this->load->model('extension/extra_tab/module/extra_tab');

			$category_id = (int)($this->request->get['category_id'] ?? 0);
			$filter_name = (string)($this->request->get['filter_name'] ?? '');

			if ($category_id) {
				$results = $this->model_extension_extra_tab_module_extra_tab->getProductsByCategory($category_id, $filter_name);
			} else {
				$results = $this->model_extension_extra_tab_module_extra_tab->getProducts($filter_name);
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
	 * Get Tab Label
	 *
	 * Name and optional note as shown next to a checkbox. Both come out of the
	 * database already HTML encoded, so they are written as they are.
	 *
	 * @param array<string, mixed> $tab
	 *
	 * @return string
	 */
	private function getTabLabel(array $tab): string {
		$html = $tab['name'];

		$note = trim((string)($tab['note'] ?? ''));

		if ($note !== '') {
			$html .= ' <span class="fst-italic" style="color: #6f42c1;">(' . $note . ')</span>';
		}

		if (!$tab['status']) {
			$html .= ' <span class="badge bg-warning">' . $this->language->get('text_disabled') . '</span>';
		}

		return $html;
	}

	/**
	 * Get Tab Checklist
	 *
	 * The scrollable list of checkboxes shared by the category and product forms.
	 *
	 * @param array<int, array<string, mixed>> $tabs
	 * @param array<int, int>                  $selected
	 * @param string                           $name
	 * @param bool                             $show_type
	 *
	 * @return string
	 */
	private function getTabChecklist(array $tabs, array $selected, string $name, bool $show_type): string {
		$html = '<div class="form-control" style="height: 200px; overflow: auto;">';

		if (!$tabs) {
			return $html . '<div class="text-muted">' . $this->language->get($show_type ? 'text_no_tab' : 'text_no_template') . '</div></div>';
		}

		foreach ($tabs as $tab) {
			$tab_id = (int)$tab['extra_tab_id'];

			$html .= '<div class="form-check">';
			$html .= '<input type="checkbox" name="' . $name . '[]" value="' . $tab_id . '" id="input-' . $name . '-' . $tab_id . '" class="form-check-input"' . (in_array($tab_id, $selected, true) ? ' checked' : '') . '/>';
			$html .= ' <label for="input-' . $name . '-' . $tab_id . '" class="form-check-label">' . $this->getTabLabel($tab);

			if ($show_type) {
				$html .= ' <span class="badge bg-secondary">' . $this->language->get($tab['input_type'] == 'user' ? 'text_user' : 'text_template') . '</span>';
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
	 * Adds an "Extra Tab" tab holding the template override and one editor for
	 * every "User can modify" tab reaching the product.
	 *
	 * @param string               $route
	 * @param array<string, mixed> $data
	 * @param string               $output
	 *
	 * @return void
	 */
	public function injectProductForm(string &$route, array &$data, string &$output): void {
		$this->load->language('extension/extra_tab/module/extra_tab');
		$this->load->model('extension/extra_tab/module/extra_tab');

		$product_id = (int)($this->request->get['product_id'] ?? 0);

		$template_tabs = $this->model_extension_extra_tab_module_extra_tab->getTabs(['filter_type' => 'template']);
		$user_tabs     = $this->model_extension_extra_tab_module_extra_tab->getTabs(['filter_type' => 'user']);

		if ($product_id) {
			$overrides  = $this->model_extension_extra_tab_module_extra_tab->getProductOverrides($product_id);
			$contents   = $this->model_extension_extra_tab_module_extra_tab->getProductContents($product_id);
			$items      = $this->model_extension_extra_tab_module_extra_tab->getProductItems($product_id);
			$applicable = $this->model_extension_extra_tab_module_extra_tab->getApplicableTabIds($product_id);

			$user_tabs = array_filter($user_tabs, fn(array $tab): bool => in_array((int)$tab['extra_tab_id'], $applicable, true));
		} else {
			// The categories of a new product are not saved yet, so every editor is offered.
			$overrides = [];
			$contents  = [];
			$items     = [];
		}

		$language = $data['ckeditor'] ?? ($this->language->get('ckeditor') ?: 'en');

		$tab = '<li class="nav-item"><a href="#tab-extra-tab" data-bs-toggle="tab" class="nav-link">' . $this->language->get('tab_extra_tab') . '</a></li>';

		$html  = '<div id="tab-extra-tab" class="tab-pane">';
		$html .= '<input type="hidden" name="extra_tab_form" value="1"/>';

		if (!$this->config->get('module_extra_tab_status')) {
			$html .= '<div class="alert alert-warning"><i class="fa-solid fa-circle-exclamation"></i> ' . $this->language->get('text_module_disabled') . '</div>';
		}

		// Template override
		$html .= '<div class="row mb-3">';
		$html .= '<label class="col-sm-2 col-form-label">' . $this->language->get('entry_template_tab') . '</label>';
		$html .= '<div class="col-sm-10">';
		$html .= $this->getTabChecklist($template_tabs, $overrides, 'extra_tab_override', false);
		$html .= '<div class="form-text">' . $this->language->get('help_product_template') . '</div>';
		$html .= '</div>';
		$html .= '</div>';

		// One field group per "User can modify" tab, shaped by its content type.
		foreach ($user_tabs as $user_tab) {
			$tab_id = (int)$user_tab['extra_tab_id'];

			$html .= '<div class="row mb-3">';
			$html .= '<label class="col-sm-2 col-form-label">' . $this->getTabLabel($user_tab) . '</label>';
			$html .= '<div class="col-sm-10">';
			$html .= '<input type="hidden" name="extra_tab_rendered[]" value="' . $tab_id . '"/>';

			switch ($user_tab['content_type']) {
				case 'youtube':
					$html .= $this->getItemFields($tab_id, $items[$tab_id] ?? [], 'entry_video_title', 'entry_video_url', 'https://www.youtube.com/embed/vKUvQ_6H1Rk');
					break;

				case 'manual':
					$html .= $this->getItemFields($tab_id, $items[$tab_id] ?? [], 'entry_manual_title', 'entry_manual_url', 'https://...');
					break;

				case 'warranty':
					$html .= $this->getWarrantyFields($tab_id, $contents[$tab_id] ?? []);
					break;

				default:
					// The admin details are only the starting text, used until the
					// product has been saved with its own content (even an emptied one).
					$content = array_key_exists($tab_id, $contents) ? (string)$contents[$tab_id]['content'] : $user_tab['details'];

					$html .= '<textarea name="extra_tab_content[' . $tab_id . ']" id="input-extra-tab-content-' . $tab_id . '" data-oc-toggle="ckeditor" data-lang="' . $language . '" class="form-control">' . $content . '</textarea>';
			}

			$html .= '</div>';
			$html .= '</div>';
		}

		if (!$product_id && $user_tabs) {
			$html .= '<div class="form-text">' . $this->language->get('text_save_first') . '</div>';
		}

		$html .= '</div>';

		// Delegated so it also covers every row-add button, added once regardless
		// of how many item-based tabs are shown.
		$html .= '<script type="text/javascript"><!--' . "\n";
		$html .= "\$(document).on('click', '.extra-tab-item-add', function() {" . "\n";
		$html .= "    var wrapper = \$(this).closest('.col-sm-10');" . "\n";
		$html .= "    var index = new Date().getTime();" . "\n";
		$html .= "    \$(wrapper).find('tbody').append(wrapper.data('rowTemplate').replaceAll('__INDEX__', index));" . "\n";
		$html .= "});" . "\n";
		$html .= "\$(document).on('click', '.extra-tab-item-remove', function() {" . "\n";
		$html .= "    \$(this).closest('tr').remove();" . "\n";
		$html .= "});" . "\n";
		$html .= '//--></script>';

		$this->spliceTab($output, $tab, $html, 'name="product_id"');
	}

	/**
	 * Get Item Fields
	 *
	 * The repeatable title/url rows used by a YouTube Video or User Manual tab.
	 *
	 * @param int                               $tab_id
	 * @param array<int, array<string, mixed>>  $items
	 * @param string                             $title_key
	 * @param string                             $url_key
	 * @param string                             $url_placeholder
	 *
	 * @return string
	 */
	private function getItemFields(int $tab_id, array $items, string $title_key, string $url_key, string $url_placeholder): string {
		$html  = '<div class="form-control p-2" style="overflow: auto;">';
		$html .= '<table id="extra-tab-item-' . $tab_id . '" class="table table-sm m-0"><tbody>';

		foreach ($items as $item) {
			$html .= $this->getItemRow($tab_id, (string)($item['title'] ?? ''), (string)($item['url'] ?? ''), $title_key, $url_key, $url_placeholder);
		}

		$html .= '</tbody></table>';
		$html .= '</div>';
		$html .= '<button type="button" data-tab-id="' . $tab_id . '" class="btn btn-primary btn-sm mt-2 extra-tab-item-add"><i class="fa-solid fa-plus"></i> ' . $this->language->get('button_add_row') . '</button>';

		$html .= '<script type="text/javascript"><!--' . "\n";
		$html .= "\$('#extra-tab-item-" . $tab_id . "').closest('.col-sm-10').data('rowTemplate', " . json_encode($this->getItemRow($tab_id, '', '', $title_key, $url_key, $url_placeholder, '__INDEX__')) . ");\n";
		$html .= '//--></script>';

		return $html;
	}

	/**
	 * Get Item Row
	 *
	 * @param int    $tab_id
	 * @param string $title
	 * @param string $url
	 * @param string $title_key
	 * @param string $url_key
	 * @param string $url_placeholder
	 * @param string $index Kept as a literal token in a row template meant for JavaScript to clone.
	 *
	 * @return string
	 */
	private function getItemRow(int $tab_id, string $title, string $url, string $title_key, string $url_key, string $url_placeholder, string $index = ''): string {
		$html  = '<tr>';
		$html .= '<td><input type="text" name="extra_tab_item[' . $tab_id . '][' . $index . '][title]" value="' . $title . '" placeholder="' . $this->language->get($title_key) . '" class="form-control form-control-sm"/></td>';
		$html .= '<td><input type="text" name="extra_tab_item[' . $tab_id . '][' . $index . '][url]" value="' . $url . '" placeholder="' . $url_placeholder . '" class="form-control form-control-sm"/></td>';
		$html .= '<td class="text-end"><button type="button" class="btn btn-danger btn-sm extra-tab-item-remove"><i class="fa-solid fa-minus-circle"></i></button></td>';
		$html .= '</tr>';

		return $html;
	}

	/**
	 * Get Warranty Fields
	 *
	 * @param int                   $tab_id
	 * @param array<string, mixed>  $content
	 *
	 * @return string
	 */
	private function getWarrantyFields(int $tab_id, array $content): string {
		$year    = (string)($content['warranty_year'] ?? '');
		$details = (string)($content['warranty_details'] ?? '');

		$html  = '<div class="row mb-2">';
		$html .= '<label for="input-extra-tab-warranty-year-' . $tab_id . '" class="col-sm-3 col-form-label">' . $this->language->get('entry_warranty_year') . '</label>';
		$html .= '<div class="col-sm-9">';
		$html .= '<select name="extra_tab_warranty[' . $tab_id . '][year]" id="input-extra-tab-warranty-year-' . $tab_id . '" class="form-select">';
		$html .= '<option value=""></option>';

		for ($i = 1; $i <= 12; $i++) {
			$label = $i == 1 ? $this->language->get('text_year') : $this->language->get('text_years');
			$html .= '<option value="' . $i . ' ' . $label . '"' . ($year === $i . ' ' . $label ? ' selected' : '') . '>' . $i . ' ' . $label . '</option>';
		}

		$html .= '<option value="' . $this->language->get('text_no_warranty') . '"' . ($year === $this->language->get('text_no_warranty') ? ' selected' : '') . '>' . $this->language->get('text_no_warranty') . '</option>';
		$html .= '</select>';
		$html .= '</div>';
		$html .= '</div>';

		$html .= '<div class="row">';
		$html .= '<label for="input-extra-tab-warranty-details-' . $tab_id . '" class="col-sm-3 col-form-label">' . $this->language->get('entry_warranty_details') . '</label>';
		$html .= '<div class="col-sm-9">';
		$html .= '<textarea name="extra_tab_warranty[' . $tab_id . '][details]" id="input-extra-tab-warranty-details-' . $tab_id . '" rows="4" class="form-control">' . $details . '</textarea>';
		$html .= '</div>';
		$html .= '</div>';

		return $html;
	}

	/**
	 * Get Content Type Text
	 *
	 * @param string $content_type
	 *
	 * @return string
	 */
	private function getContentTypeText(string $content_type): string {
		return $this->language->get(match ($content_type) {
			'youtube'  => 'text_youtube',
			'manual'   => 'text_manual',
			'warranty' => 'text_warranty',
			default    => 'text_others'
		});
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
	 * Adds an "Extra Tab" tab holding the tab selection, the child category scope
	 * and the excluded product list.
	 *
	 * @param string               $route
	 * @param array<string, mixed> $data
	 * @param string               $output
	 *
	 * @return void
	 */
	public function injectCategoryForm(string &$route, array &$data, string &$output): void {
		$this->load->language('extension/extra_tab/module/extra_tab');
		$this->load->model('extension/extra_tab/module/extra_tab');

		$category_id = (int)($this->request->get['category_id'] ?? 0);

		if ($category_id) {
			$category_info     = $this->model_extension_extra_tab_module_extra_tab->getCategory($category_id);
			$selected_tabs     = $this->model_extension_extra_tab_module_extra_tab->getCategoryTabs($category_id);
			$excluded_products = $this->model_extension_extra_tab_module_extra_tab->getCategoryExcludes($category_id);
		} else {
			$category_info     = [];
			$selected_tabs     = [];
			$excluded_products = [];
		}

		$apply_to_children = !empty($category_info['apply_to_children']);

		$tabs = $this->model_extension_extra_tab_module_extra_tab->getTabs();

		// Tab
		$tab = '<li class="nav-item"><a href="#tab-extra-tab" data-bs-toggle="tab" class="nav-link">' . $this->language->get('tab_extra_tab') . '</a></li>';

		// Pane
		$html  = '<div id="tab-extra-tab" class="tab-pane">';
		$html .= '<input type="hidden" name="extra_tab_form" value="1"/>';

		if (!$this->config->get('module_extra_tab_status')) {
			$html .= '<div class="alert alert-warning"><i class="fa-solid fa-circle-exclamation"></i> ' . $this->language->get('text_module_disabled') . '</div>';
		}

		// Extra tabs
		$html .= '<div class="row mb-3">';
		$html .= '<label class="col-sm-2 col-form-label">' . $this->language->get('entry_tab') . '</label>';
		$html .= '<div class="col-sm-10">';
		$html .= $this->getTabChecklist($tabs, $selected_tabs, 'extra_tab', true);
		$html .= '<div class="form-text">' . $this->language->get('help_tab') . '</div>';
		$html .= '</div>';
		$html .= '</div>';

		// Apply to
		$html .= '<div class="row mb-3">';
		$html .= '<label for="input-extra-tab-apply-to-children" class="col-sm-2 col-form-label">' . $this->language->get('entry_apply_to') . '</label>';
		$html .= '<div class="col-sm-10">';
		$html .= '<select name="extra_tab_apply_to_children" id="input-extra-tab-apply-to-children" class="form-select">';
		$html .= '<option value="0"' . (!$apply_to_children ? ' selected' : '') . '>' . $this->language->get('text_this_category') . '</option>';
		$html .= '<option value="1"' . ($apply_to_children ? ' selected' : '') . '>' . $this->language->get('text_this_and_children') . '</option>';
		$html .= '</select>';
		$html .= '<div class="form-text">' . $this->language->get('help_apply_to') . '</div>';
		$html .= '</div>';
		$html .= '</div>';

		// Excluded products
		$html .= '<div class="row mb-3">';
		$html .= '<label for="input-extra-tab-product" class="col-sm-2 col-form-label">' . $this->language->get('entry_exclude_product') . '</label>';
		$html .= '<div class="col-sm-10">';
		$html .= '<input type="text" name="extra_tab_product" value="" placeholder="' . $this->language->get('entry_exclude_product') . '" id="input-extra-tab-product" data-oc-target="autocomplete-extra-tab-product" class="form-control" autocomplete="off"/>';
		$html .= '<ul id="autocomplete-extra-tab-product" class="dropdown-menu"></ul>';
		$html .= '<div class="form-control p-0" style="height: 150px; overflow: auto;">';
		$html .= '<table id="extra-tab-exclude-product" class="table m-0"><tbody>';

		foreach ($excluded_products as $product) {
			$product_id = (int)$product['product_id'];
			$name       = $product['name'] !== null ? (string)$product['name'] : ('#' . $product_id);

			$html .= '<tr id="extra-tab-exclude-product-' . $product_id . '">';
			$html .= '<td>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '<input type="hidden" name="extra_tab_exclude_product[]" value="' . $product_id . '"/></td>';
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
		$html .= "\$('#input-extra-tab-product').autocomplete({" . "\n";
		$html .= "    'source': function(request, response) {" . "\n";
		$html .= "        \$.ajax({" . "\n";
		$html .= "            url: 'index.php?route=extension/extra_tab/module/extra_tab.autocompleteProduct&user_token=" . $this->session->data['user_token'] . "&category_id=" . $category_id . "&filter_name=' + encodeURIComponent(request)," . "\n";
		$html .= "            dataType: 'json'," . "\n";
		$html .= "            success: function(json) {" . "\n";
		$html .= "                response(\$.map(json, function(item) {" . "\n";
		$html .= "                    return {label: item['name'], value: item['product_id']};" . "\n";
		$html .= "                }));" . "\n";
		$html .= "            }" . "\n";
		$html .= "        });" . "\n";
		$html .= "    }," . "\n";
		$html .= "    'select': function(item) {" . "\n";
		$html .= "        \$('#input-extra-tab-product').val('');" . "\n";
		$html .= "        \$('#extra-tab-exclude-product-' + item['value']).remove();" . "\n";
		$html .= "        var html = '<tr id=\"extra-tab-exclude-product-' + item['value'] + '\">';" . "\n";
		$html .= "        html += '  <td>' + item['label'] + '<input type=\"hidden\" name=\"extra_tab_exclude_product[]\" value=\"' + item['value'] + '\"/></td>';" . "\n";
		$html .= "        html += '  <td class=\"text-end\"><button type=\"button\" class=\"btn btn-danger btn-sm\"><i class=\"fa-solid fa-minus-circle\"></i></button></td>';" . "\n";
		$html .= "        html += '</tr>';" . "\n";
		$html .= "        \$('#extra-tab-exclude-product tbody').append(html);" . "\n";
		$html .= "    }" . "\n";
		$html .= "});" . "\n";
		$html .= "\$('#extra-tab-exclude-product').on('click', '.btn', function() {" . "\n";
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
	 * @param string            $route
	 * @param array<int, mixed> $args
	 * @param mixed             $output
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

		// Only touch the data when the request actually came from the category
		// form, so other save paths do not wipe the configuration.
		if (empty($data['extra_tab_form'])) {
			return;
		}

		$this->load->model('extension/extra_tab/module/extra_tab');

		$this->model_extension_extra_tab_module_extra_tab->saveCategory($category_id, $data);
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

		// Only touch the data when the request actually came from the product form.
		if (empty($data['extra_tab_form'])) {
			return;
		}

		$this->load->model('extension/extra_tab/module/extra_tab');

		$this->model_extension_extra_tab_module_extra_tab->saveProduct($product_id, $data);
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

		$this->load->model('extension/extra_tab/module/extra_tab');

		$this->model_extension_extra_tab_module_extra_tab->deleteProduct($product_id);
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

		$this->load->model('extension/extra_tab/module/extra_tab');

		$this->model_extension_extra_tab_module_extra_tab->deleteCategory($category_id);
	}
}

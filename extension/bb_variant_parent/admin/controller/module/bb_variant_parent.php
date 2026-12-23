<?php
namespace Opencart\Admin\Controller\Extension\BbVariantParent\Module;

/**
 * Class BbVariantParent
 *
 * Adds a "Variant Of (Parent Product)" picker to the product edit form's
 * Links tab (Extensions > Modules). Picking an existing main product there
 * and saving links the product being edited as a variant of it - setting
 * only product.master_id, with none of core OpenCart's Add-Variant field
 * inheritance. A product that already has its own variants can't be linked
 * under another product (no nested variants).
 *
 * @package Opencart\Admin\Controller\Extension\BbVariantParent\Module
 */
class BbVariantParent extends \Opencart\System\Engine\Controller {
	/**
	 * Index
	 *
	 * Minimal info + Status toggle page shown under Extensions > Modules.
	 *
	 * @return void
	 */
	public function index(): void {
		$this->load->language('extension/bb_variant_parent/module/bb_variant_parent');

		$this->document->setTitle($this->language->get('heading_title'));

		$store_id = isset($this->request->get['store_id']) ? (int)$this->request->get['store_id'] : 0;

		$data['breadcrumbs'] = [];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
		];

		$data['breadcrumbs'][] = [
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/bb_variant_parent/module/bb_variant_parent', 'user_token=' . $this->session->data['user_token'])
		];

		$data['save'] = $this->url->link('extension/bb_variant_parent/module/bb_variant_parent.save', 'user_token=' . $this->session->data['user_token'] . '&store_id=' . $store_id);
		$data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module');

		$data['module_bb_variant_parent_status'] = $this->config->get('module_bb_variant_parent_status');

		$data['user_token'] = $this->session->data['user_token'];

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/bb_variant_parent/module/bb_variant_parent', $data));
	}

	public function save(): void {
		$this->load->language('extension/bb_variant_parent/module/bb_variant_parent');

		$store_id = isset($this->request->get['store_id']) ? (int)$this->request->get['store_id'] : 0;

		$json = [];

		if (!$this->user->hasPermission('modify', 'extension/bb_variant_parent/module/bb_variant_parent')) {
			$json['error'] = $this->language->get('error_permission');
		}

		if (!$json) {
			$this->load->model('setting/setting');

			$this->model_setting_setting->editSetting('module_bb_variant_parent', $this->request->post, $store_id);

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function install(): void {
		$this->load->model('extension/bb_variant_parent/module/bb_variant_parent');

		$this->model_extension_bb_variant_parent_module_bb_variant_parent->install();
	}

	public function uninstall(): void {
		$this->load->model('extension/bb_variant_parent/module/bb_variant_parent');

		$this->model_extension_bb_variant_parent_module_bb_variant_parent->uninstall();
	}

	/**
	 * AJAX: extension/bb_variant_parent/module/bb_variant_parent.autocomplete
	 * Searches existing main products only (master_id = 0), excluding
	 * whichever product is currently open in the form.
	 */
	public function autocomplete(): void {
		$this->load->model('extension/bb_variant_parent/module/bb_variant_parent');

		$filter_name = isset($this->request->get['filter_name']) ? (string)$this->request->get['filter_name'] : '';
		$exclude_id  = isset($this->request->get['exclude_id']) ? (int)$this->request->get['exclude_id'] : 0;

		$json = $this->model_extension_bb_variant_parent_module_bb_variant_parent->searchMainProducts($filter_name, $exclude_id, 10);

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	/**
	 * Event: admin/view/catalog/product_form/before
	 *
	 * Core only fills text_variant (the "override the master product"
	 * notice) when master_id arrives via the Add-Variant URL parameter -
	 * opening an existing variant product normally (product_id only) leaves
	 * it blank even though the warning box itself still renders. Fill it in
	 * whenever the product actually has a master, regardless of how the
	 * page was reached.
	 */
	public function injectFormData(string &$route, array &$data, string &$code, mixed &$output): void {
		if (!$this->isEnabled() || empty($data['master_id']) || !empty($data['text_variant'])) {
			return;
		}

		$url = $this->url->link('catalog/product.form', 'user_token=' . $this->session->data['user_token'] . '&product_id=' . $data['master_id']);

		$data['text_variant'] = sprintf($this->language->get('text_variant'), $url, $url);
	}

	/**
	 * Event: admin/view/catalog/product_form/after
	 */
	public function injectForm(string &$route, array &$data, mixed &$output): void {
		if (!$this->isEnabled() || !is_string($output)) {
			return;
		}

		$product_id = isset($this->request->get['product_id']) ? (int)$this->request->get['product_id'] : 0;

		// Only meaningful once the product actually exists - a brand-new,
		// unsaved product has no product_id yet to check/link.
		if (!$product_id) {
			return;
		}

		$this->load->model('extension/bb_variant_parent/module/bb_variant_parent');

		$has_children = $this->model_extension_bb_variant_parent_module_bb_variant_parent->hasChildren($product_id);
		$parent       = $this->model_extension_bb_variant_parent_module_bb_variant_parent->getParentInfo($product_id);

		$user_token = $this->session->data['user_token'] ?? '';

		$js = <<<'BBJS'
<script>
(function ($) {
	"use strict";

	function ready(fn) {
		if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
	}

	ready(function () {
		var $anchor = $('#input-related').closest('.row.mb-3');

		if (!$anchor.length || $('#bb-variant-parent-row').length) {
			return;
		}

		var hasChildren = __BB_HAS_CHILDREN__;
		var parentId = __BB_PARENT_ID__;
		var parentName = __BB_PARENT_NAME__;
		var productId = __BB_PRODUCT_ID__;
		var userToken = __BB_USER_TOKEN__;

		var html;

		if (hasChildren) {
			html =
				'<div class="row mb-3" id="bb-variant-parent-row">' +
				'<label class="col-sm-2 col-form-label">Variant Of (Parent Product)</label>' +
				'<div class="col-sm-10">' +
				'<div class="alert alert-warning mb-0"><i class="fa-solid fa-triangle-exclamation"></i> This product already has its own variants, so it can\'t also be made a variant of another product.</div>' +
				'</div>' +
				'</div>';

			$anchor.after(html);

			return;
		}

		html =
			'<div class="row mb-3" id="bb-variant-parent-row">' +
			'<label class="col-sm-2 col-form-label" for="bb-variant-parent-input">Variant Of (Parent Product)</label>' +
			'<div class="col-sm-10">' +
			'<div class="input-group">' +
			'<input type="text" id="bb-variant-parent-input" class="form-control" placeholder="Search a main product by name..." autocomplete="off" data-oc-target="bb-variant-parent-autocomplete" value="' + parentName.replace(/"/g, '&quot;') + '"/>' +
			'<button type="button" id="bb-variant-parent-clear" class="btn btn-outline-danger" title="Remove link - keep this as its own main product"><i class="fa-solid fa-xmark"></i></button>' +
			'</div>' +
			'<ul id="bb-variant-parent-autocomplete" class="dropdown-menu"></ul>' +
			'<input type="hidden" name="bb_variant_parent_id" id="bb-variant-parent-hidden" value="' + parentId + '"/>' +
			'<div class="form-text">Pick another existing main product to make this product a variant of it, then save. Leave empty to keep this as its own main product. Only the variant link is set - nothing else about either product is changed.</div>' +
			'</div>' +
			'</div>';

		$anchor.after(html);

		$('#bb-variant-parent-input').autocomplete({
			'source': function (request, response) {
				$.ajax({
					url: 'index.php?route=extension/bb_variant_parent/module/bb_variant_parent.autocomplete&user_token=' + userToken + '&exclude_id=' + productId + '&filter_name=' + encodeURIComponent(request),
					dataType: 'json',
					success: function (json) {
						response($.map(json, function (item) {
							return { label: item['name'], value: item['product_id'] };
						}));
					}
				});
			},
			'select': function (item) {
				$('#bb-variant-parent-input').val(item['label']);
				$('#bb-variant-parent-hidden').val(item['value']);
			}
		});

		$('#bb-variant-parent-clear').on('click', function () {
			$('#bb-variant-parent-input').val('');
			$('#bb-variant-parent-hidden').val('0');
		});

		// If saving actually changed which parent this product is a variant
		// of, the page needs a real reload - not just the AJAX success toast
		// - so core's own {% if master_id %} override-toggle fields (which
		// are only rendered when master_id was already set at page load)
		// show up for the new parent. No reload if this field was left
		// unchanged, so unrelated saves stay on the same page as usual.
		var initialParentId = String(parentId);

		$(document).ajaxSuccess(function (event, xhr, settings) {
			if (!settings.url || settings.url.indexOf('route=catalog/product.save') === -1) {
				return;
			}

			var currentParentId = String($('#bb-variant-parent-hidden').val() || '0');

			if (currentParentId !== initialParentId) {
				window.setTimeout(function () {
					window.location.reload();
				}, 600);
			}
		});
	});
})(jQuery);
</script>
BBJS;

		$js = str_replace('__BB_HAS_CHILDREN__', $has_children ? 'true' : 'false', $js);
		$js = str_replace('__BB_PARENT_ID__', (string)($parent['product_id'] ?? 0), $js);
		$js = str_replace('__BB_PARENT_NAME__', json_encode($parent['name'] ?? ''), $js);
		$js = str_replace('__BB_PRODUCT_ID__', (string)$product_id, $js);
		$js = str_replace('__BB_USER_TOKEN__', json_encode($user_token), $js);

		if (strpos($output, '</body>') !== false) {
			$output = str_replace('</body>', $js . '</body>', $output);
		} else {
			$output .= $js;
		}
	}

	/**
	 * Event: admin/model/catalog/product.editProduct/after
	 */
	public function saveEdit(string &$route, array &$args, mixed &$output): void {
		$product_id = isset($args[0]) ? (int)$args[0] : 0;

		$this->store($product_id);
	}

	/**
	 * Event: admin/model/catalog/product.addProduct/after
	 */
	public function saveAdd(string &$route, array &$args, mixed &$output): void {
		$product_id = (int)$output;

		$this->store($product_id);
	}

	protected function store(int $product_id): void {
		if (!$this->isEnabled() || !$product_id || !isset($this->request->post['bb_variant_parent_id'])) {
			return;
		}

		$parent_id = (int)$this->request->post['bb_variant_parent_id'];

		$this->load->model('extension/bb_variant_parent/module/bb_variant_parent');

		$this->model_extension_bb_variant_parent_module_bb_variant_parent->setParent($product_id, $parent_id);
	}

	private function isEnabled(): bool {
		return (bool)$this->config->get('module_bb_variant_parent_status');
	}
}

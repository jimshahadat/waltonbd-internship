<?php
namespace Opencart\Admin\Controller\Extension\BbProductRibbon\Module;

class BbProductRibbon extends \Opencart\System\Engine\Controller {
	private string $route = 'extension/bb_product_ribbon/module/bb_product_ribbon';

	public function index(): void {
		$this->load->language($this->route);
		$this->document->setTitle($this->language->get('heading_title'));

		$data['breadcrumbs'] = [
			[
				'text' => $this->language->get('text_home'),
				'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
			],
			[
				'text' => $this->language->get('text_extension'),
				'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module')
			],
			[
				'text' => $this->language->get('heading_title'),
				'href' => $this->url->link($this->route, 'user_token=' . $this->session->data['user_token'])
			]
		];

		$data['save']           = $this->url->link($this->route . '.save', 'user_token=' . $this->session->data['user_token'], true);
		$data['back']           = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module');
		$data['option_url']     = $this->url->link($this->route . '.option', 'user_token=' . $this->session->data['user_token']);
		$data['module_bb_product_ribbon_status'] = (bool)$this->config->get('module_bb_product_ribbon_status');

		$this->load->model($this->route);
		$data['options']        = $this->model_extension_bb_product_ribbon_module_bb_product_ribbon->getOptions();

		$data['user_token']  = $this->session->data['user_token'];
		$data['header']      = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer']      = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/bb_product_ribbon/module/bb_product_ribbon', $data));
	}

	public function save(): void {
		$this->load->language($this->route);
		$json = [];

		if (!$this->user->hasPermission('modify', $this->route)) {
			$json['error']['warning'] = $this->language->get('error_permission');
		}

		if (!$json) {
			$this->load->model('setting/setting');
			$this->model_setting_setting->editSetting('module_bb_product_ribbon', [
				'module_bb_product_ribbon_status' => (int)($this->request->post['module_bb_product_ribbon_status'] ?? 0)
			]);
			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function option(): void {
		$this->load->language($this->route);
		$this->document->setTitle($this->language->get('heading_title_option'));

		$data['breadcrumbs'] = [
			[
				'text' => $this->language->get('text_home'),
				'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
			],
			[
				'text' => $this->language->get('text_extension'),
				'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module')
			],
			[
				'text' => $this->language->get('heading_title'),
				'href' => $this->url->link($this->route, 'user_token=' . $this->session->data['user_token'])
			],
			[
				'text' => $this->language->get('heading_title_option'),
				'href' => $this->url->link($this->route . '.option', 'user_token=' . $this->session->data['user_token'])
			]
		];

		$data['add']    = $this->url->link($this->route . '.optionForm', 'user_token=' . $this->session->data['user_token']);
		$data['delete'] = $this->url->link($this->route . '.optionDelete', 'user_token=' . $this->session->data['user_token'], true);
		$data['back']   = $this->url->link($this->route, 'user_token=' . $this->session->data['user_token']);

		$this->load->model($this->route);
		$raw = $this->model_extension_bb_product_ribbon_module_bb_product_ribbon->getOptions();

		$data['options'] = [];
		foreach ($raw as $opt) {
			$opt['edit'] = $this->url->link($this->route . '.optionForm', 'user_token=' . $this->session->data['user_token'] . '&option_id=' . $opt['option_id']);
			$data['options'][] = $opt;
		}

		$data['user_token']  = $this->session->data['user_token'];
		$data['header']      = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer']      = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/bb_product_ribbon/module/bb_product_ribbon_option', $data));
	}

	public function optionForm(): void {
		$this->load->language($this->route);
		$this->document->setTitle($this->language->get('heading_title_option'));

		$data['breadcrumbs'] = [
			[
				'text' => $this->language->get('text_home'),
				'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
			],
			[
				'text' => $this->language->get('text_extension'),
				'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module')
			],
			[
				'text' => $this->language->get('heading_title'),
				'href' => $this->url->link($this->route, 'user_token=' . $this->session->data['user_token'])
			],
			[
				'text' => $this->language->get('heading_title_option'),
				'href' => $this->url->link($this->route . '.option', 'user_token=' . $this->session->data['user_token'])
			]
		];

		$data['save'] = $this->url->link($this->route . '.optionSave', 'user_token=' . $this->session->data['user_token'], true);
		$data['back'] = $this->url->link($this->route . '.option', 'user_token=' . $this->session->data['user_token']);

		$data['text_form'] = !isset($this->request->get['option_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

		$option_info = [];

		if (isset($this->request->get['option_id'])) {
			$this->load->model($this->route);
			$option_info = $this->model_extension_bb_product_ribbon_module_bb_product_ribbon->getOption((int)$this->request->get['option_id']);
		}

		$data['option_id']   = $option_info['option_id'] ?? 0;
		$data['value']       = $option_info['value'] ?? '';
		$data['label']       = $option_info['label'] ?? '';
		$data['bg_color']    = $option_info['bg_color'] ?? '#000000';
		$data['text_color']  = $option_info['text_color'] ?? '#ffffff';
		$data['sort_order']  = $option_info['sort_order'] ?? 0;
		$data['status']      = $option_info['status'] ?? 1;

		$data['user_token']  = $this->session->data['user_token'];
		$data['header']      = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer']      = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/bb_product_ribbon/module/bb_product_ribbon_option_form', $data));
	}

	public function optionSave(): void {
		$this->load->language($this->route);
		$json = [];

		if (!$this->user->hasPermission('modify', $this->route)) {
			$json['error']['warning'] = $this->language->get('error_permission');
		}

		$value = trim($this->request->post['value'] ?? '');
		$label = trim($this->request->post['label'] ?? '');

		if (!$value) {
			$json['error']['value'] = $this->language->get('error_value');
		}

		if (!$label) {
			$json['error']['label'] = $this->language->get('error_label');
		}

		if (!$json) {
			$this->load->model($this->route);

			$option_data = [
				'value'      => $value,
				'label'      => $label,
				'bg_color'   => $this->request->post['bg_color'] ?? '#000000',
				'text_color' => $this->request->post['text_color'] ?? '#ffffff',
				'sort_order' => (int)($this->request->post['sort_order'] ?? 0),
				'status'     => (int)($this->request->post['status'] ?? 0)
			];

			$option_id = (int)($this->request->post['option_id'] ?? 0);

			if (!$option_id) {
				$json['option_id'] = $this->model_extension_bb_product_ribbon_module_bb_product_ribbon->addOption($option_data);
			} else {
				$this->model_extension_bb_product_ribbon_module_bb_product_ribbon->editOption($option_id, $option_data);
				$json['option_id'] = $option_id;
			}

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function optionDelete(): void {
		$this->load->language($this->route);
		$json = [];

		if (!$this->user->hasPermission('modify', $this->route)) {
			$json['error'] = $this->language->get('error_permission');
		}

		if (!$json) {
			$this->load->model($this->route);

			foreach ((array)($this->request->post['selected'] ?? []) as $option_id) {
				$this->model_extension_bb_product_ribbon_module_bb_product_ribbon->deleteOption((int)$option_id);
			}

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	public function install(): void {
		$this->load->model($this->route);
		$this->model_extension_bb_product_ribbon_module_bb_product_ribbon->install();
	}

	public function uninstall(): void {
		$this->load->model($this->route);
		$this->model_extension_bb_product_ribbon_module_bb_product_ribbon->uninstall();
	}

	// ── Product form event ───────────────────────────────────────────────────

	public function injectForm(string &$route, array &$data, mixed &$output): void {
		if (!is_string($output)) {
			return;
		}

		$product_id = isset($this->request->get['product_id']) ? (int)$this->request->get['product_id'] : 0;
		$meta = [];

		if ($product_id) {
			$this->load->model($this->route);
			$meta = $this->model_extension_bb_product_ribbon_module_bb_product_ribbon->getRibbon($product_id);
		}

		$this->load->model($this->route);
		$options_raw = $this->model_extension_bb_product_ribbon_module_bb_product_ribbon->getOptions(['status' => 1]);

		$options = [];
		foreach ($options_raw as $opt) {
			$options[$opt['value']] = $opt['label'];
		}

		$js = <<<'BBJS'
<script>
(function () {
	function ready(fn) {
		if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
	}
	ready(function () {
		var options = __BB_OPTIONS__;
		var meta    = __BB_META__;

		function escapeHtml(s) {
			return String(s).replace(/[&<>"]/g, function (c) {
				return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
			});
		}

		function buildOptions(selected) {
			var html = '<option value="">-- Select Ribbon --</option>';
			for (var value in options) {
				if (!options.hasOwnProperty(value)) { continue; }
				html += '<option value="' + escapeHtml(value) + '"' + (value === selected ? ' selected' : '') + '>' + escapeHtml(options[value]) + '</option>';
			}
			return html;
		}

		var textareas = document.querySelectorAll('textarea[id^="input-description-"]');
		Array.prototype.forEach.call(textareas, function (textarea) {
			var languageId = textarea.id.replace('input-description-', '');
			if (!languageId || document.getElementById('input-product-ribbon-' + languageId)) { return; }
			var row = textarea.closest('.row');
			if (!row) { return; }
			var selected = meta[languageId] || '';
			var div = document.createElement('div');
			div.className = 'row mb-3';
			div.innerHTML =
				'<label class="col-sm-2 col-form-label" for="input-product-ribbon-' + languageId + '">Product Ribbon</label>' +
				'<div class="col-sm-10">' +
				'<select name="product_description[' + languageId + '][product_ribbon]" id="input-product-ribbon-' + languageId + '" class="form-select">' +
				buildOptions(selected) +
				'</select>' +
				'</div>';
			row.parentNode.insertBefore(div, row.nextSibling);
		});
	});
})();
</script>
BBJS;

		$js = str_replace('__BB_OPTIONS__', json_encode($options ?: new \stdClass()), $js);
		$js = str_replace('__BB_META__', json_encode($meta ?: new \stdClass()), $js);

		if (strpos($output, '</body>') !== false) {
			$output = str_replace('</body>', $js . '</body>', $output);
		} else {
			$output .= $js;
		}
	}

	public function saveEdit(string &$route, array &$args, mixed &$output): void {
		$this->store(isset($args[0]) ? (int)$args[0] : 0);
	}

	public function saveAdd(string &$route, array &$args, mixed &$output): void {
		$this->store((int)$output);
	}

	protected function store(int $product_id): void {
		if (!$product_id) {
			return;
		}
		$this->load->model($this->route);
		$this->model_extension_bb_product_ribbon_module_bb_product_ribbon->saveRibbon($product_id, $this->request->post);
	}
}

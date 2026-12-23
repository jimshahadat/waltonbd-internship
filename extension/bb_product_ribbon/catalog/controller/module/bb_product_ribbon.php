<?php
namespace Opencart\Catalog\Controller\Extension\BbProductRibbon\Module;

class BbProductRibbon extends \Opencart\System\Engine\Controller {
	/**
	 * Event: catalog/view/product/thumb/before
	 * Injects ribbon bg_color and text_color into template $data so thumb.twig
	 * can render inline styles without any hardcoded Tailwind class mapping.
	 */
	public function beforeThumb(string &$route, array &$data, string &$code): void {
		if (empty($data['product_ribbon'])) {
			return;
		}

		$this->load->model('extension/bb_product_ribbon/module/bb_product_ribbon');

		$option = $this->model_extension_bb_product_ribbon_module_bb_product_ribbon->getOptionByValue($data['product_ribbon']);

		if ($option) {
			$data['ribbon_bg_color']   = $option['bg_color'];
			$data['ribbon_text_color'] = $option['text_color'];
		}
	}
}

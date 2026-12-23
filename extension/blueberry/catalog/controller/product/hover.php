<?php
namespace Opencart\Catalog\Controller\Extension\Blueberry\Product;

/**
 * Blueberry - Product thumb hover image.
 *
 * Event: catalog/view/product/thumb/before
 *
 * Sets `hover_thumb` to the product's FIRST additional image (Edit Product >
 * Image tab > Additional Images, ordered by sort_order), resized to the
 * product-image dimensions. If the product has no additional image, hover_thumb
 * is left unset so thumb.twig ({% if hover_thumb %}) shows nothing on hover.
 *
 * Covers every listing page that renders product/thumb: category, sub-category,
 * filter, search, related, manufacturer, special, and home carousels.
 */
class Hover extends \Opencart\System\Engine\Controller {
	public function index(string &$route, array &$data, string &$code): void {
		if (empty($data['product_id'])) {
			return;
		}

		$product_id = (int)$data['product_id'];

		$this->load->model('catalog/product');
		$this->load->model('tool/image');

		$images = $this->model_catalog_product->getImages($product_id);

		if (empty($images)) {
			return;
		}

		$image = $images[0]['image'] ?? '';

		if (!$image || !is_file(DIR_IMAGE . $image)) {
			return;
		}

		$width  = (int)$this->config->get('config_image_product_width') ?: 300;
		$height = (int)$this->config->get('config_image_product_height') ?: 300;

		$data['hover_thumb'] = $this->model_tool_image->resize($image, $width, $height);
	}
}

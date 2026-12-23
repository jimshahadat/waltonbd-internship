<?php

namespace Opencart\Catalog\Controller\Extension\B2bContact\Module;

/**
 * Class B2bContact
 *
 * @package Opencart\Catalog\Controller\Extension\B2bContact\Module
 */
class B2bContact extends \Opencart\System\Engine\Controller {
	/**
	 * Product
	 *
	 * Event: catalog/view/product/product/before
	 *
	 * Adds the B2B contact information resolved for the product being viewed.
	 * An empty list tells the theme to hide the B2B option in the "Buy From"
	 * popup.
	 *
	 * @param string               $route
	 * @param array<string, mixed> $data
	 *
	 * @return void
	 */
	public function product(string &$route, array &$data): void {
		$data['b2b_contacts'] = [];

		if (!$this->config->get('module_b2b_contact_status')) {
			return;
		}

		$product_id = (int)($this->request->get['product_id'] ?? 0);

		if (!$product_id) {
			return;
		}

		$this->load->model('extension/b2b_contact/module/b2b_contact');

		$results = $this->model_extension_b2b_contact_module_b2b_contact->getProductContacts($product_id);

		foreach ($results as $result) {
			$data['b2b_contacts'][] = [
				'b2b_contact_id'  => $result['b2b_contact_id'],
				'label'           => $result['label'],
				'contact_details' => $this->format((string)$result['contact_details'])
			];
			// The note is deliberately not passed through: it is an admin only
			// reference and must never reach the storefront.
		}
	}

	/**
	 * Format
	 *
	 * Contact details are entered in a plain textarea and stored HTML encoded by
	 * the framework request handler, so they are decoded first. Markup typed by
	 * the admin is then kept as it is; anything else is escaped again, its line
	 * breaks turned into <br/> and its e-mail addresses into mailto links.
	 *
	 * @param string $contact_details
	 *
	 * @return string
	 */
	private function format(string $contact_details): string {
		$contact_details = trim(html_entity_decode($contact_details, ENT_QUOTES, 'UTF-8'));

		if (strip_tags($contact_details) !== $contact_details) {
			return $contact_details;
		}

		$contact_details = htmlspecialchars($contact_details, ENT_QUOTES, 'UTF-8');

		$contact_details = preg_replace('/[^\s<>"]+@[^\s<>"]+\.[a-z]{2,}/i', '<a href="mailto:$0">$0</a>', $contact_details);

		return nl2br($contact_details);
	}
}

<?php
namespace Opencart\Admin\Model\Extension\BbVariantParent\Module;

/**
 * Class BbVariantParent
 *
 * Lets an admin retroactively link an already-existing, standalone main
 * product as a variant of another already-existing main product, from the
 * product edit form's Links tab. Core OpenCart 4.1 only supports creating
 * brand-new variant products under a master (Add Variant); it has no path
 * for converting two pre-existing separate products. This extension adds
 * that path without going through core's addVariant()/editVariant() field
 * inheritance - only the product.master_id column is ever touched.
 *
 * Events:
 *   - admin/view/catalog/product_form/before        -> injectFormData (fills in the missing warning notice)
 *   - admin/view/catalog/product_form/after         -> injectForm (adds the picker)
 *   - admin/model/catalog/product.addProduct/after  -> saveAdd
 *   - admin/model/catalog/product.editProduct/after -> saveEdit
 *
 * @package Opencart\Admin\Model\Extension\BbVariantParent\Module
 */
class BbVariantParent extends \Opencart\System\Engine\Model {
	/**
	 * Install
	 *
	 * @return void
	 */
	public function install(): void {
		$this->load->model('setting/event');

		foreach (['bb_variant_parent_form', 'bb_variant_parent_form_data', 'bb_variant_parent_add', 'bb_variant_parent_edit'] as $code) {
			$this->model_setting_event->deleteEventByCode($code);
		}

		$this->model_setting_event->addEvent([
			'code'        => 'bb_variant_parent_form',
			'description' => 'Variant Parent Linker - inject the parent-product picker into the product form.',
			'trigger'     => 'admin/view/catalog/product_form/after',
			'action'      => 'extension/bb_variant_parent/module/bb_variant_parent.injectForm',
			'status'      => 1,
			'sort_order'  => 0
		]);

		$this->model_setting_event->addEvent([
			'code'        => 'bb_variant_parent_form_data',
			'description' => 'Variant Parent Linker - fill in the "override the master product" notice when core leaves it blank.',
			'trigger'     => 'admin/view/catalog/product_form/before',
			'action'      => 'extension/bb_variant_parent/module/bb_variant_parent.injectFormData',
			'status'      => 1,
			'sort_order'  => 0
		]);

		$this->model_setting_event->addEvent([
			'code'        => 'bb_variant_parent_add',
			'description' => 'Variant Parent Linker - apply the chosen parent when a product is added.',
			'trigger'     => 'admin/model/catalog/product.addProduct/after',
			'action'      => 'extension/bb_variant_parent/module/bb_variant_parent.saveAdd',
			'status'      => 1,
			'sort_order'  => 0
		]);

		$this->model_setting_event->addEvent([
			'code'        => 'bb_variant_parent_edit',
			'description' => 'Variant Parent Linker - apply the chosen parent when a product is edited.',
			'trigger'     => 'admin/model/catalog/product.editProduct/after',
			'action'      => 'extension/bb_variant_parent/module/bb_variant_parent.saveEdit',
			'status'      => 1,
			'sort_order'  => 0
		]);

		// Default the module Status to ON, so this keeps working exactly as
		// before immediately after install (no manual toggle needed). Only
		// set it if nothing is stored yet, so a re-install never overrides
		// an admin's own OFF choice.
		if ($this->config->get('module_bb_variant_parent_status') === null) {
			$this->load->model('setting/setting');

			$this->model_setting_setting->editSetting('module_bb_variant_parent', [
				'module_bb_variant_parent_status' => 1
			]);
		}

		$this->load->model('setting/extension');

		if (!$this->model_setting_extension->getInstallByCode('bb_variant_parent')) {
			$this->model_setting_extension->addInstall([
				'extension_id'          => 0,
				'extension_download_id' => 0,
				'name'                  => 'Variant Parent Linker',
				'description'           => 'Variant Parent Linker extension (admin-side autoload registration).',
				'code'                  => 'bb_variant_parent',
				'version'               => '1.0.0',
				'author'                => 'Blueberry',
				'link'                  => '',
				'status'                => 1
			]);
		}
	}

	/**
	 * Uninstall
	 *
	 * @return void
	 */
	public function uninstall(): void {
		$this->load->model('setting/event');

		foreach (['bb_variant_parent_form', 'bb_variant_parent_form_data', 'bb_variant_parent_add', 'bb_variant_parent_edit'] as $code) {
			$this->model_setting_event->deleteEventByCode($code);
		}

		// Note: no schema is added by this extension (master_id/variant are
		// native OC 4.1 product columns), so there is nothing to drop, and
		// any links already made are left in place.
	}

	/**
	 * Does this product already have its own variants (is it itself a
	 * master)? If so, it can't also be made a variant of something else.
	 *
	 * @param int $product_id
	 *
	 * @return bool
	 */
	public function hasChildren(int $product_id): bool {
		if (!$product_id) {
			return false;
		}

		$query = $this->db->query("SELECT `product_id` FROM `" . DB_PREFIX . "product` WHERE `master_id` = '" . (int)$product_id . "' LIMIT 1");

		return (bool)$query->num_rows;
	}

	/**
	 * Current parent (if any) for the picker's initial state.
	 *
	 * @param int $product_id
	 *
	 * @return array{product_id: int, name: string}|null
	 */
	public function getParentInfo(int $product_id): ?array {
		if (!$product_id) {
			return null;
		}

		$language_id = (int)$this->config->get('config_language_id');

		$query = $this->db->query("SELECT `p`.`master_id`, `pd`.`name` FROM `" . DB_PREFIX . "product` `p` LEFT JOIN `" . DB_PREFIX . "product_description` `pd` ON (`pd`.`product_id` = `p`.`master_id` AND `pd`.`language_id` = '" . (int)$language_id . "') WHERE `p`.`product_id` = '" . (int)$product_id . "'");

		if (!$query->num_rows || !$query->row['master_id']) {
			return null;
		}

		return [
			'product_id' => (int)$query->row['master_id'],
			'name'       => (string)$query->row['name']
		];
	}

	/**
	 * Autocomplete search: existing main products only (master_id = 0),
	 * excluding the product currently being edited.
	 *
	 * @param string $filter_name
	 * @param int    $exclude_product_id
	 * @param int    $limit
	 *
	 * @return array<int, array{product_id: int, name: string}>
	 */
	public function searchMainProducts(string $filter_name, int $exclude_product_id, int $limit = 10): array {
		$language_id = (int)$this->config->get('config_language_id');

		$sql = "SELECT `p`.`product_id`, `pd`.`name` FROM `" . DB_PREFIX . "product` `p` LEFT JOIN `" . DB_PREFIX . "product_description` `pd` ON (`pd`.`product_id` = `p`.`product_id` AND `pd`.`language_id` = '" . (int)$language_id . "') WHERE `p`.`master_id` = '0'";

		if ($exclude_product_id) {
			$sql .= " AND `p`.`product_id` != '" . (int)$exclude_product_id . "'";
		}

		if ($filter_name !== '') {
			$sql .= " AND `pd`.`name` LIKE '%" . $this->db->escape($filter_name) . "%'";
		}

		$sql .= " ORDER BY `pd`.`name` ASC LIMIT " . (int)$limit;

		$query = $this->db->query($sql);

		$products = [];

		foreach ($query->rows as $row) {
			$products[] = [
				'product_id' => (int)$row['product_id'],
				'name'       => (string)$row['name']
			];
		}

		return $products;
	}

	/**
	 * Links (or unlinks, if $parent_id is 0) $product_id as a variant of
	 * $parent_id. Only ever touches product.master_id - no field
	 * inheritance, no other table is changed.
	 *
	 * @param int $product_id
	 * @param int $parent_id
	 *
	 * @return bool true if applied, false if rejected by a safety check
	 */
	public function setParent(int $product_id, int $parent_id): bool {
		if (!$product_id || $product_id === $parent_id) {
			return false;
		}

		// This product must not already be somebody else's master - no
		// nested (grandparent -> parent -> child) variants.
		if ($this->hasChildren($product_id)) {
			return false;
		}

		if ($parent_id) {
			$query = $this->db->query("SELECT `product_id` FROM `" . DB_PREFIX . "product` WHERE `product_id` = '" . (int)$parent_id . "' AND `master_id` = '0'");

			if (!$query->num_rows) {
				return false;
			}
		}

		$current_query = $this->db->query("SELECT `master_id` FROM `" . DB_PREFIX . "product` WHERE `product_id` = '" . (int)$product_id . "'");
		$current_parent_id = $current_query->num_rows ? (int)$current_query->row['master_id'] : 0;

		$this->db->query("UPDATE `" . DB_PREFIX . "product` SET `master_id` = '" . (int)$parent_id . "' WHERE `product_id` = '" . (int)$product_id . "'");

		// Newly linked (or re-parented) to a different master: default every
		// override toggle to on, so this product's own existing data isn't
		// silently replaced by the new master's data the next time somebody
		// saves the form - the toggles otherwise start unchecked because
		// they didn't even exist in the form on the save that created the
		// link (master_id was still 0 at that point).
		if ($parent_id && $parent_id !== $current_parent_id) {
			$this->setFullOverride($product_id);
		}

		return true;
	}

	/**
	 * Marks every field this core admin form can override as overridden, so
	 * none of this product's own data gets replaced by its new master's data
	 * on the next save.
	 *
	 * @param int $product_id
	 *
	 * @return void
	 */
	public function setFullOverride(int $product_id): void {
		$language_ids = [];

		$query = $this->db->query("SELECT `language_id` FROM `" . DB_PREFIX . "language` WHERE `status` = '1'");

		foreach ($query->rows as $row) {
			$language_ids[(string)(int)$row['language_id']] = [
				'name'              => 1,
				'description'       => 1,
				'meta_title'        => 1,
				'meta_description'  => 1,
				'meta_keyword'      => 1,
				'tag'               => 1
			];
		}

		$override = [
			'product_description' => $language_ids,
			'model'                => 1,
			'product_code'         => 1,
			'price'                => 1,
			'tax_class_id'         => 1,
			'minimum'              => 1,
			'subtract'             => 1,
			'stock_status_id'      => 1,
			'location'             => 1,
			'date_available'       => 1,
			'shipping'             => 1,
			'length'               => 1,
			'width'                => 1,
			'height'               => 1,
			'length_class_id'      => 1,
			'weight'               => 1,
			'weight_class_id'      => 1,
			'status'               => 1,
			'sort_order'           => 1,
			'manufacturer'         => 1,
			'product_category'     => 1,
			'product_filter'       => 1,
			'product_store'        => 1,
			'product_download'     => 1,
			'product_related'      => 1,
			'product_attribute'    => 1,
			'product_subscription' => 1,
			'product_discount'     => 1,
			'image'                => 1,
			'product_image'        => 1,
			'points'               => 1,
			'product_reward'       => 1,
			'product_layout'       => 1
		];

		$this->db->query("UPDATE `" . DB_PREFIX . "product` SET `override` = '" . $this->db->escape(json_encode($override)) . "' WHERE `product_id` = '" . (int)$product_id . "'");
	}
}

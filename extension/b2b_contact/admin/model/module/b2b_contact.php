<?php

namespace Opencart\Admin\Model\Extension\B2bContact\Module;

/**
 * Class B2bContact
 *
 * @package Opencart\Admin\Model\Extension\B2bContact\Module
 */
class B2bContact extends \Opencart\System\Engine\Model {
	/**
	 * Install
	 *
	 * Creates the tables and registers the events used by the extension. It is
	 * safe to run again on an existing installation: tables and columns are only
	 * added when missing, so re-installing upgrades without losing any data.
	 *
	 * @return void
	 */
	public function install(): void {
		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "b2b_contact` (
				`b2b_contact_id` int(11) NOT NULL AUTO_INCREMENT,
				`label` varchar(255) NOT NULL DEFAULT '',
				`note` varchar(255) NOT NULL DEFAULT '',
				`contact_details` text NOT NULL,
				`sort_order` int(3) NOT NULL DEFAULT '0',
				`status` tinyint(1) NOT NULL DEFAULT '1',
				`date_added` datetime NOT NULL,
				`date_modified` datetime NOT NULL,
				PRIMARY KEY (`b2b_contact_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		// Upgrade path for installations created before the note field existed.
		$columns = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . "b2b_contact`");

		if (!in_array('note', array_column($columns->rows, 'Field'), true)) {
			$this->db->query("
				ALTER TABLE `" . DB_PREFIX . "b2b_contact`
				ADD `note` varchar(255) NOT NULL DEFAULT '' AFTER `label`
			");
		}

		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "b2b_product_contact` (
				`product_id` int(11) NOT NULL,
				`b2b_contact_id` int(11) NOT NULL,
				PRIMARY KEY (`product_id`,`b2b_contact_id`),
				KEY `b2b_contact_id` (`b2b_contact_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "b2b_category` (
				`category_id` int(11) NOT NULL,
				`apply_to_children` tinyint(1) NOT NULL DEFAULT '0',
				PRIMARY KEY (`category_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "b2b_category_contact` (
				`category_id` int(11) NOT NULL,
				`b2b_contact_id` int(11) NOT NULL,
				PRIMARY KEY (`category_id`,`b2b_contact_id`),
				KEY `b2b_contact_id` (`b2b_contact_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "b2b_category_exclude` (
				`category_id` int(11) NOT NULL,
				`product_id` int(11) NOT NULL,
				PRIMARY KEY (`category_id`,`product_id`),
				KEY `product_id` (`product_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		// Remove existing events first, so the install is safe to repeat.
		$this->uninstallEvents();

		$this->load->model('setting/event');

		// Category Form
		$this->model_setting_event->addEvent([
			'code'        => 'b2b_contact.category.form',
			'description' => 'Adds the "B2B" tab to the category form.',
			'trigger'     => 'admin/view/catalog/category_form/after',
			'action'      => 'extension/b2b_contact/module/b2b_contact.injectCategoryForm',
			'status'      => 1,
			'sort_order'  => 0
		]);

		// Add Category
		$this->model_setting_event->addEvent([
			'code'        => 'b2b_contact.category.add',
			'description' => 'Save B2B settings after creating a category.',
			'trigger'     => 'admin/model/catalog/category.addCategory/after',
			'action'      => 'extension/b2b_contact/module/b2b_contact.saveCategory',
			'status'      => 1,
			'sort_order'  => 0
		]);

		// Edit Category
		$this->model_setting_event->addEvent([
			'code'        => 'b2b_contact.category.edit',
			'description' => 'Save B2B settings after updating a category.',
			'trigger'     => 'admin/model/catalog/category.editCategory/after',
			'action'      => 'extension/b2b_contact/module/b2b_contact.saveCategory',
			'status'      => 1,
			'sort_order'  => 0
		]);

		// Delete Category
		$this->model_setting_event->addEvent([
			'code'        => 'b2b_contact.category.delete',
			'description' => 'Remove B2B settings when a category is deleted.',
			'trigger'     => 'admin/model/catalog/category.deleteCategory/after',
			'action'      => 'extension/b2b_contact/module/b2b_contact.deleteCategory',
			'status'      => 1,
			'sort_order'  => 0
		]);

		// Product Form
		$this->model_setting_event->addEvent([
			'code'        => 'b2b_contact.product.form',
			'description' => 'Adds the "B2B" tab to the product form.',
			'trigger'     => 'admin/view/catalog/product_form/after',
			'action'      => 'extension/b2b_contact/module/b2b_contact.injectProductForm',
			'status'      => 1,
			'sort_order'  => 0
		]);

		// Add Product
		$this->model_setting_event->addEvent([
			'code'        => 'b2b_contact.product.add',
			'description' => 'Save the B2B contact override after creating a product.',
			'trigger'     => 'admin/model/catalog/product.addProduct/after',
			'action'      => 'extension/b2b_contact/module/b2b_contact.saveProduct',
			'status'      => 1,
			'sort_order'  => 0
		]);

		// Edit Product
		$this->model_setting_event->addEvent([
			'code'        => 'b2b_contact.product.edit',
			'description' => 'Save the B2B contact override after updating a product.',
			'trigger'     => 'admin/model/catalog/product.editProduct/after',
			'action'      => 'extension/b2b_contact/module/b2b_contact.saveProduct',
			'status'      => 1,
			'sort_order'  => 0
		]);

		// Delete Product
		$this->model_setting_event->addEvent([
			'code'        => 'b2b_contact.product.delete',
			'description' => 'Remove the B2B contact override when a product is deleted.',
			'trigger'     => 'admin/model/catalog/product.deleteProduct/after',
			'action'      => 'extension/b2b_contact/module/b2b_contact.deleteProduct',
			'status'      => 1,
			'sort_order'  => 0
		]);

		// Product Page
		$this->model_setting_event->addEvent([
			'code'        => 'b2b_contact.product.view',
			'description' => 'Adds the resolved B2B contact information to the product page.',
			'trigger'     => 'catalog/view/product/product/before',
			'action'      => 'extension/b2b_contact/module/b2b_contact.product',
			'status'      => 1,
			'sort_order'  => 0
		]);
	}

	/**
	 * Uninstall
	 *
	 * The tables are intentionally preserved so no configuration is lost.
	 *
	 * @return void
	 */
	public function uninstall(): void {
		$this->uninstallEvents();
	}

	/**
	 * Uninstall Events
	 *
	 * @return void
	 */
	private function uninstallEvents(): void {
		$this->load->model('setting/event');

		$codes = [
			'b2b_contact.category.form',
			'b2b_contact.category.add',
			'b2b_contact.category.edit',
			'b2b_contact.category.delete',
			'b2b_contact.product.form',
			'b2b_contact.product.add',
			'b2b_contact.product.edit',
			'b2b_contact.product.delete',
			'b2b_contact.product.view'
		];

		foreach ($codes as $code) {
			$this->model_setting_event->deleteEventByCode($code);
		}
	}

	/**
	 * Add Contact
	 *
	 * @param array<string, mixed> $data
	 *
	 * @return int
	 */
	public function addContact(array $data): int {
		$this->db->query("
			INSERT INTO `" . DB_PREFIX . "b2b_contact`
			SET `label` = '" . $this->db->escape((string)$data['label']) . "',
				`note` = '" . $this->db->escape((string)($data['note'] ?? '')) . "',
				`contact_details` = '" . $this->db->escape((string)$data['contact_details']) . "',
				`sort_order` = '" . (int)($data['sort_order'] ?? 0) . "',
				`status` = '" . (int)!empty($data['status']) . "',
				`date_added` = NOW(),
				`date_modified` = NOW()
		");

		return (int)$this->db->getLastId();
	}

	/**
	 * Edit Contact
	 *
	 * @param int                  $b2b_contact_id
	 * @param array<string, mixed> $data
	 *
	 * @return void
	 */
	public function editContact(int $b2b_contact_id, array $data): void {
		$this->db->query("
			UPDATE `" . DB_PREFIX . "b2b_contact`
			SET `label` = '" . $this->db->escape((string)$data['label']) . "',
				`note` = '" . $this->db->escape((string)($data['note'] ?? '')) . "',
				`contact_details` = '" . $this->db->escape((string)$data['contact_details']) . "',
				`sort_order` = '" . (int)($data['sort_order'] ?? 0) . "',
				`status` = '" . (int)!empty($data['status']) . "',
				`date_modified` = NOW()
			WHERE `b2b_contact_id` = '" . (int)$b2b_contact_id . "'
		");
	}

	/**
	 * Delete Contact
	 *
	 * @param int $b2b_contact_id
	 *
	 * @return void
	 */
	public function deleteContact(int $b2b_contact_id): void {
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_contact` WHERE `b2b_contact_id` = '" . (int)$b2b_contact_id . "'");
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_category_contact` WHERE `b2b_contact_id` = '" . (int)$b2b_contact_id . "'");
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_product_contact` WHERE `b2b_contact_id` = '" . (int)$b2b_contact_id . "'");
	}

	/**
	 * Get Contact
	 *
	 * @param int $b2b_contact_id
	 *
	 * @return array<string, mixed>
	 */
	public function getContact(int $b2b_contact_id): array {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "b2b_contact` WHERE `b2b_contact_id` = '" . (int)$b2b_contact_id . "'");

		return $query->row;
	}

	/**
	 * Get Contacts
	 *
	 * @param array<string, mixed> $data
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getContacts(array $data = []): array {
		$sql = "SELECT * FROM `" . DB_PREFIX . "b2b_contact`";

		if (!empty($data['filter_status'])) {
			$sql .= " WHERE `status` = '1'";
		}

		$sql .= " ORDER BY `sort_order` ASC, `label` ASC";

		if (isset($data['start']) || isset($data['limit'])) {
			$start = max(0, (int)($data['start'] ?? 0));
			$limit = (int)($data['limit'] ?? 10);

			if ($limit < 1) {
				$limit = 10;
			}

			$sql .= " LIMIT " . $start . "," . $limit;
		}

		$query = $this->db->query($sql);

		return $query->rows;
	}

	/**
	 * Get Total Contacts
	 *
	 * @return int
	 */
	public function getTotalContacts(): int {
		$query = $this->db->query("SELECT COUNT(*) AS `total` FROM `" . DB_PREFIX . "b2b_contact`");

		return (int)$query->row['total'];
	}

	/**
	 * Get Category
	 *
	 * @param int $category_id
	 *
	 * @return array<string, mixed>
	 */
	public function getCategory(int $category_id): array {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "b2b_category` WHERE `category_id` = '" . (int)$category_id . "'");

		return $query->row;
	}

	/**
	 * Get Category Contacts
	 *
	 * @param int $category_id
	 *
	 * @return array<int, int>
	 */
	public function getCategoryContacts(int $category_id): array {
		$query = $this->db->query("SELECT `b2b_contact_id` FROM `" . DB_PREFIX . "b2b_category_contact` WHERE `category_id` = '" . (int)$category_id . "'");

		return array_map('intval', array_column($query->rows, 'b2b_contact_id'));
	}

	/**
	 * Get Category Excludes
	 *
	 * Excluded products together with their name, so the form can render them.
	 *
	 * @param int $category_id
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getCategoryExcludes(int $category_id): array {
		$query = $this->db->query("
			SELECT `bce`.`product_id`, `pd`.`name`
			FROM `" . DB_PREFIX . "b2b_category_exclude` `bce`
			LEFT JOIN `" . DB_PREFIX . "product_description` `pd` ON (`pd`.`product_id` = `bce`.`product_id` AND `pd`.`language_id` = '" . (int)$this->config->get('config_language_id') . "')
			WHERE `bce`.`category_id` = '" . (int)$category_id . "'
			ORDER BY `pd`.`name` ASC
		");

		return $query->rows;
	}

	/**
	 * Save Category
	 *
	 * @param int                  $category_id
	 * @param array<string, mixed> $data
	 *
	 * @return void
	 */
	public function saveCategory(int $category_id, array $data): void {
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_category` WHERE `category_id` = '" . (int)$category_id . "'");
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_category_contact` WHERE `category_id` = '" . (int)$category_id . "'");
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_category_exclude` WHERE `category_id` = '" . (int)$category_id . "'");

		$contacts = array_unique(array_map('intval', (array)($data['b2b_contact'] ?? [])));
		$excludes = array_unique(array_map('intval', (array)($data['b2b_exclude_product'] ?? [])));

		// No contact assigned means this category has no B2B rule at all, so the
		// B2B option stays hidden for its products.
		if (!$contacts) {
			return;
		}

		$this->db->query("
			INSERT INTO `" . DB_PREFIX . "b2b_category`
			SET `category_id` = '" . (int)$category_id . "',
				`apply_to_children` = '" . (int)!empty($data['b2b_apply_to_children']) . "'
		");

		foreach ($contacts as $b2b_contact_id) {
			if (!$b2b_contact_id) {
				continue;
			}

			$this->db->query("
				INSERT INTO `" . DB_PREFIX . "b2b_category_contact`
				SET `category_id` = '" . (int)$category_id . "',
					`b2b_contact_id` = '" . (int)$b2b_contact_id . "'
			");
		}

		foreach ($excludes as $product_id) {
			if (!$product_id) {
				continue;
			}

			$this->db->query("
				INSERT INTO `" . DB_PREFIX . "b2b_category_exclude`
				SET `category_id` = '" . (int)$category_id . "',
					`product_id` = '" . (int)$product_id . "'
			");
		}
	}

	/**
	 * Delete Category
	 *
	 * @param int $category_id
	 *
	 * @return void
	 */
	public function deleteCategory(int $category_id): void {
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_category` WHERE `category_id` = '" . (int)$category_id . "'");
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_category_contact` WHERE `category_id` = '" . (int)$category_id . "'");
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_category_exclude` WHERE `category_id` = '" . (int)$category_id . "'");
	}

	/**
	 * Get Product Contacts
	 *
	 * The contacts assigned directly to a product, which override whatever its
	 * categories provide.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, int>
	 */
	public function getProductContacts(int $product_id): array {
		$query = $this->db->query("SELECT `b2b_contact_id` FROM `" . DB_PREFIX . "b2b_product_contact` WHERE `product_id` = '" . (int)$product_id . "'");

		return array_map('intval', array_column($query->rows, 'b2b_contact_id'));
	}

	/**
	 * Save Product
	 *
	 * @param int                  $product_id
	 * @param array<string, mixed> $data
	 *
	 * @return void
	 */
	public function saveProduct(int $product_id, array $data): void {
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_product_contact` WHERE `product_id` = '" . (int)$product_id . "'");

		$contacts = array_unique(array_map('intval', (array)($data['b2b_contact'] ?? [])));

		foreach ($contacts as $b2b_contact_id) {
			if (!$b2b_contact_id) {
				continue;
			}

			$this->db->query("
				INSERT INTO `" . DB_PREFIX . "b2b_product_contact`
				SET `product_id` = '" . (int)$product_id . "',
					`b2b_contact_id` = '" . (int)$b2b_contact_id . "'
			");
		}
	}

	/**
	 * Delete Product
	 *
	 * @param int $product_id
	 *
	 * @return void
	 */
	public function deleteProduct(int $product_id): void {
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_product_contact` WHERE `product_id` = '" . (int)$product_id . "'");
		$this->db->query("DELETE FROM `" . DB_PREFIX . "b2b_category_exclude` WHERE `product_id` = '" . (int)$product_id . "'");
	}

	/**
	 * Get Products By Category
	 *
	 * Products inside the given category, optionally including every child
	 * category, used by the product exclusion autocomplete.
	 *
	 * @param int    $category_id
	 * @param string $filter_name
	 * @param bool   $children
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getProductsByCategory(int $category_id, string $filter_name = '', bool $children = true): array {
		$sql = "
			SELECT DISTINCT `p`.`product_id`, `pd`.`name`, `p`.`model`
			FROM `" . DB_PREFIX . "product` `p`
			LEFT JOIN `" . DB_PREFIX . "product_description` `pd` ON (`pd`.`product_id` = `p`.`product_id`)
			INNER JOIN `" . DB_PREFIX . "product_to_category` `p2c` ON (`p2c`.`product_id` = `p`.`product_id`)
		";

		if ($children) {
			$sql .= " INNER JOIN `" . DB_PREFIX . "category_path` `cp` ON (`cp`.`category_id` = `p2c`.`category_id`)";
			$sql .= " WHERE `cp`.`path_id` = '" . (int)$category_id . "'";
		} else {
			$sql .= " WHERE `p2c`.`category_id` = '" . (int)$category_id . "'";
		}

		$sql .= " AND `pd`.`language_id` = '" . (int)$this->config->get('config_language_id') . "'";

		if ($filter_name !== '') {
			$sql .= " AND `pd`.`name` LIKE '" . $this->db->escape('%' . $filter_name . '%') . "'";
		}

		$sql .= " ORDER BY `pd`.`name` ASC LIMIT 0,20";

		$query = $this->db->query($sql);

		return $query->rows;
	}

	/**
	 * Get Products
	 *
	 * Fallback used when the category has not been saved yet and therefore has
	 * no products to scope the autocomplete to.
	 *
	 * @param string $filter_name
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getProducts(string $filter_name = ''): array {
		$sql = "
			SELECT `p`.`product_id`, `pd`.`name`, `p`.`model`
			FROM `" . DB_PREFIX . "product` `p`
			LEFT JOIN `" . DB_PREFIX . "product_description` `pd` ON (`pd`.`product_id` = `p`.`product_id`)
			WHERE `pd`.`language_id` = '" . (int)$this->config->get('config_language_id') . "'
		";

		if ($filter_name !== '') {
			$sql .= " AND `pd`.`name` LIKE '" . $this->db->escape('%' . $filter_name . '%') . "'";
		}

		$sql .= " ORDER BY `pd`.`name` ASC LIMIT 0,20";

		$query = $this->db->query($sql);

		return $query->rows;
	}
}

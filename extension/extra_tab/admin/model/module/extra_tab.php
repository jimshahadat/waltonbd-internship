<?php

namespace Opencart\Admin\Model\Extension\ExtraTab\Module;

/**
 * Class ExtraTab
 *
 * @package Opencart\Admin\Model\Extension\ExtraTab\Module
 */
class ExtraTab extends \Opencart\System\Engine\Model {
	/**
	 * Install
	 *
	 * Creates the tables and registers the events used by the extension. It is
	 * safe to run again on an existing installation: tables are only created when
	 * missing, so re-installing never loses any data.
	 *
	 * @return void
	 */
	public function install(): void {
		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "extra_tab` (
				`extra_tab_id` int(11) NOT NULL AUTO_INCREMENT,
				`name` varchar(255) NOT NULL DEFAULT '',
				`note` varchar(255) NOT NULL DEFAULT '',
				`details` mediumtext NOT NULL,
				`input_type` varchar(10) NOT NULL DEFAULT 'template',
				`content_type` varchar(20) NOT NULL DEFAULT 'others',
				`sort_order` int(3) NOT NULL DEFAULT '0',
				`status` tinyint(1) NOT NULL DEFAULT '1',
				`date_added` datetime NOT NULL,
				`date_modified` datetime NOT NULL,
				PRIMARY KEY (`extra_tab_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		// Upgrade path for installations created before content_type existed.
		$columns = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . "extra_tab`");

		if (!in_array('content_type', array_column($columns->rows, 'Field'), true)) {
			$this->db->query("
				ALTER TABLE `" . DB_PREFIX . "extra_tab`
				ADD `content_type` varchar(20) NOT NULL DEFAULT 'others' AFTER `input_type`
			");
		}

		// Template tabs picked on a single product, replacing the category ones.
		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "extra_tab_product` (
				`product_id` int(11) NOT NULL,
				`extra_tab_id` int(11) NOT NULL,
				PRIMARY KEY (`product_id`,`extra_tab_id`),
				KEY `extra_tab_id` (`extra_tab_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		// Content written on a single product for a "User can modify" tab.
		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "extra_tab_product_content` (
				`product_id` int(11) NOT NULL,
				`extra_tab_id` int(11) NOT NULL,
				`content` mediumtext NOT NULL,
				`warranty_year` varchar(20) NOT NULL DEFAULT '',
				`warranty_details` mediumtext NOT NULL,
				PRIMARY KEY (`product_id`,`extra_tab_id`),
				KEY `extra_tab_id` (`extra_tab_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		// Upgrade path for installations created before the warranty fields existed.
		$columns = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . "extra_tab_product_content`");
		$fields  = array_column($columns->rows, 'Field');

		if (!in_array('warranty_year', $fields, true)) {
			$this->db->query("
				ALTER TABLE `" . DB_PREFIX . "extra_tab_product_content`
				ADD `warranty_year` varchar(20) NOT NULL DEFAULT '' AFTER `content`
			");
		}

		if (!in_array('warranty_details', $fields, true)) {
			$this->db->query("
				ALTER TABLE `" . DB_PREFIX . "extra_tab_product_content`
				ADD `warranty_details` mediumtext NOT NULL AFTER `warranty_year`
			");
		}

		// Repeatable entries (title + url) of a "User can modify" tab set to
		// YouTube Video or User Manual on a single product.
		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "extra_tab_product_item` (
				`extra_tab_product_item_id` int(11) NOT NULL AUTO_INCREMENT,
				`product_id` int(11) NOT NULL,
				`extra_tab_id` int(11) NOT NULL,
				`title` varchar(255) NOT NULL DEFAULT '',
				`url` varchar(500) NOT NULL DEFAULT '',
				`sort_order` int(3) NOT NULL DEFAULT '0',
				PRIMARY KEY (`extra_tab_product_item_id`),
				KEY `product_tab` (`product_id`,`extra_tab_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "extra_tab_category` (
				`category_id` int(11) NOT NULL,
				`apply_to_children` tinyint(1) NOT NULL DEFAULT '0',
				PRIMARY KEY (`category_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "extra_tab_category_tab` (
				`category_id` int(11) NOT NULL,
				`extra_tab_id` int(11) NOT NULL,
				PRIMARY KEY (`category_id`,`extra_tab_id`),
				KEY `extra_tab_id` (`extra_tab_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "extra_tab_category_exclude` (
				`category_id` int(11) NOT NULL,
				`product_id` int(11) NOT NULL,
				PRIMARY KEY (`category_id`,`product_id`),
				KEY `product_id` (`product_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
		");

		// Remove existing events first, so the install is safe to repeat.
		$this->uninstallEvents();

		$this->load->model('setting/event');

		$events = [
			['extra_tab.category.form',   'Adds the "Extra Tab" tab to the category form.',            'admin/view/catalog/category_form/after',           'injectCategoryForm'],
			['extra_tab.category.add',    'Save Extra Tab settings after creating a category.',        'admin/model/catalog/category.addCategory/after',   'saveCategory'],
			['extra_tab.category.edit',   'Save Extra Tab settings after updating a category.',        'admin/model/catalog/category.editCategory/after',  'saveCategory'],
			['extra_tab.category.delete', 'Remove Extra Tab settings when a category is deleted.',     'admin/model/catalog/category.deleteCategory/after', 'deleteCategory'],
			['extra_tab.product.form',    'Adds the "Extra Tab" tab to the product form.',             'admin/view/catalog/product_form/after',            'injectProductForm'],
			['extra_tab.product.add',     'Save the Extra Tab data after creating a product.',         'admin/model/catalog/product.addProduct/after',     'saveProduct'],
			['extra_tab.product.edit',    'Save the Extra Tab data after updating a product.',         'admin/model/catalog/product.editProduct/after',    'saveProduct'],
			['extra_tab.product.delete',  'Remove the Extra Tab data when a product is deleted.',      'admin/model/catalog/product.deleteProduct/after',  'deleteProduct'],
			['extra_tab.product.view',    'Adds the extra tabs to the product page.',                  'catalog/view/product/product/after',               'product']
		];

		foreach ($events as $event) {
			$this->model_setting_event->addEvent([
				'code'        => $event[0],
				'description' => $event[1],
				'trigger'     => $event[2],
				'action'      => 'extension/extra_tab/module/extra_tab.' . $event[3],
				'status'      => 1,
				'sort_order'  => 0
			]);
		}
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
			'extra_tab.category.form',
			'extra_tab.category.add',
			'extra_tab.category.edit',
			'extra_tab.category.delete',
			'extra_tab.product.form',
			'extra_tab.product.add',
			'extra_tab.product.edit',
			'extra_tab.product.delete',
			'extra_tab.product.view'
		];

		foreach ($codes as $code) {
			$this->model_setting_event->deleteEventByCode($code);
		}
	}

	/**
	 * Add Tab
	 *
	 * @param array<string, mixed> $data
	 *
	 * @return int
	 */
	public function addTab(array $data): int {
		$this->db->query("
			INSERT INTO `" . DB_PREFIX . "extra_tab`
			SET `name` = '" . $this->db->escape((string)$data['name']) . "',
				`note` = '" . $this->db->escape((string)($data['note'] ?? '')) . "',
				`details` = '" . $this->db->escape((string)($data['details'] ?? '')) . "',
				`input_type` = '" . $this->db->escape((string)$data['input_type']) . "',
				`content_type` = '" . $this->db->escape((string)($data['content_type'] ?? 'others')) . "',
				`sort_order` = '" . (int)($data['sort_order'] ?? 0) . "',
				`status` = '" . (int)!empty($data['status']) . "',
				`date_added` = NOW(),
				`date_modified` = NOW()
		");

		return (int)$this->db->getLastId();
	}

	/**
	 * Edit Tab
	 *
	 * @param int                  $extra_tab_id
	 * @param array<string, mixed> $data
	 *
	 * @return void
	 */
	public function editTab(int $extra_tab_id, array $data): void {
		$this->db->query("
			UPDATE `" . DB_PREFIX . "extra_tab`
			SET `name` = '" . $this->db->escape((string)$data['name']) . "',
				`note` = '" . $this->db->escape((string)($data['note'] ?? '')) . "',
				`details` = '" . $this->db->escape((string)($data['details'] ?? '')) . "',
				`input_type` = '" . $this->db->escape((string)$data['input_type']) . "',
				`content_type` = '" . $this->db->escape((string)($data['content_type'] ?? 'others')) . "',
				`sort_order` = '" . (int)($data['sort_order'] ?? 0) . "',
				`status` = '" . (int)!empty($data['status']) . "',
				`date_modified` = NOW()
			WHERE `extra_tab_id` = '" . (int)$extra_tab_id . "'
		");
	}

	/**
	 * Delete Tab
	 *
	 * @param int $extra_tab_id
	 *
	 * @return void
	 */
	public function deleteTab(int $extra_tab_id): void {
		foreach (['extra_tab', 'extra_tab_product', 'extra_tab_product_content', 'extra_tab_product_item', 'extra_tab_category_tab'] as $table) {
			$this->db->query("DELETE FROM `" . DB_PREFIX . $table . "` WHERE `extra_tab_id` = '" . (int)$extra_tab_id . "'");
		}
	}

	/**
	 * Get Tab
	 *
	 * @param int $extra_tab_id
	 *
	 * @return array<string, mixed>
	 */
	public function getTab(int $extra_tab_id): array {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "extra_tab` WHERE `extra_tab_id` = '" . (int)$extra_tab_id . "'");

		return $query->row;
	}

	/**
	 * Get Tabs
	 *
	 * @param array<string, mixed> $data
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getTabs(array $data = []): array {
		$sql = "SELECT * FROM `" . DB_PREFIX . "extra_tab`";

		$where = [];

		if (!empty($data['filter_type'])) {
			$where[] = "`input_type` = '" . $this->db->escape((string)$data['filter_type']) . "'";
		}

		if ($where) {
			$sql .= " WHERE " . implode(' AND ', $where);
		}

		$sql .= " ORDER BY `sort_order` ASC, `name` ASC";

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
	 * Get Total Tabs
	 *
	 * @return int
	 */
	public function getTotalTabs(): int {
		$query = $this->db->query("SELECT COUNT(*) AS `total` FROM `" . DB_PREFIX . "extra_tab`");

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
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "extra_tab_category` WHERE `category_id` = '" . (int)$category_id . "'");

		return $query->row;
	}

	/**
	 * Get Category Tabs
	 *
	 * @param int $category_id
	 *
	 * @return array<int, int>
	 */
	public function getCategoryTabs(int $category_id): array {
		$query = $this->db->query("SELECT `extra_tab_id` FROM `" . DB_PREFIX . "extra_tab_category_tab` WHERE `category_id` = '" . (int)$category_id . "'");

		return array_map('intval', array_column($query->rows, 'extra_tab_id'));
	}

	/**
	 * Get Category Excludes
	 *
	 * @param int $category_id
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getCategoryExcludes(int $category_id): array {
		$query = $this->db->query("
			SELECT `e`.`product_id`, `pd`.`name`
			FROM `" . DB_PREFIX . "extra_tab_category_exclude` `e`
			LEFT JOIN `" . DB_PREFIX . "product_description` `pd` ON (`pd`.`product_id` = `e`.`product_id` AND `pd`.`language_id` = '" . (int)$this->config->get('config_language_id') . "')
			WHERE `e`.`category_id` = '" . (int)$category_id . "'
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
		$this->deleteCategory($category_id);

		$tabs     = array_unique(array_map('intval', (array)($data['extra_tab'] ?? [])));
		$excludes = array_unique(array_map('intval', (array)($data['extra_tab_exclude_product'] ?? [])));

		// No tab assigned means this category has no rule at all.
		if (!array_filter($tabs)) {
			return;
		}

		$this->db->query("
			INSERT INTO `" . DB_PREFIX . "extra_tab_category`
			SET `category_id` = '" . (int)$category_id . "',
				`apply_to_children` = '" . (int)!empty($data['extra_tab_apply_to_children']) . "'
		");

		foreach ($tabs as $extra_tab_id) {
			if ($extra_tab_id) {
				$this->db->query("
					INSERT INTO `" . DB_PREFIX . "extra_tab_category_tab`
					SET `category_id` = '" . (int)$category_id . "',
						`extra_tab_id` = '" . (int)$extra_tab_id . "'
				");
			}
		}

		foreach ($excludes as $product_id) {
			if ($product_id) {
				$this->db->query("
					INSERT INTO `" . DB_PREFIX . "extra_tab_category_exclude`
					SET `category_id` = '" . (int)$category_id . "',
						`product_id` = '" . (int)$product_id . "'
				");
			}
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
		foreach (['extra_tab_category', 'extra_tab_category_tab', 'extra_tab_category_exclude'] as $table) {
			$this->db->query("DELETE FROM `" . DB_PREFIX . $table . "` WHERE `category_id` = '" . (int)$category_id . "'");
		}
	}

	/**
	 * Get Product Overrides
	 *
	 * The template tabs assigned directly to a product.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, int>
	 */
	public function getProductOverrides(int $product_id): array {
		$query = $this->db->query("SELECT `extra_tab_id` FROM `" . DB_PREFIX . "extra_tab_product` WHERE `product_id` = '" . (int)$product_id . "'");

		return array_map('intval', array_column($query->rows, 'extra_tab_id'));
	}

	/**
	 * Get Product Contents
	 *
	 * The "Others" content and the two Warranty fields saved on a product for its
	 * "User can modify" tabs.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, array<string, mixed>> Rows keyed by extra tab id.
	 */
	public function getProductContents(int $product_id): array {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "extra_tab_product_content` WHERE `product_id` = '" . (int)$product_id . "'");

		$contents = [];

		foreach ($query->rows as $row) {
			$contents[(int)$row['extra_tab_id']] = $row;
		}

		return $contents;
	}

	/**
	 * Get Product Items
	 *
	 * The repeatable title/url entries saved on a product for its YouTube Video
	 * and User Manual tabs.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, array<int, array<string, mixed>>> Rows keyed by extra tab id.
	 */
	public function getProductItems(int $product_id): array {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "extra_tab_product_item` WHERE `product_id` = '" . (int)$product_id . "' ORDER BY `sort_order` ASC, `extra_tab_product_item_id` ASC");

		$items = [];

		foreach ($query->rows as $row) {
			$items[(int)$row['extra_tab_id']][] = $row;
		}

		return $items;
	}

	/**
	 * Get Product Category Ids
	 *
	 * @param int $product_id
	 *
	 * @return array<int, int>
	 */
	public function getProductCategoryIds(int $product_id): array {
		$query = $this->db->query("SELECT `category_id` FROM `" . DB_PREFIX . "product_to_category` WHERE `product_id` = '" . (int)$product_id . "'");

		return array_map('intval', array_column($query->rows, 'category_id'));
	}

	/**
	 * Get Applicable Tab Ids
	 *
	 * Every tab reaching the product through its categories: a rule applies when
	 * the product sits directly in the category, or when the category is an
	 * ancestor of one of the product categories and applies to child categories.
	 * Products excluded from a rule are left out of it.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, int>
	 */
	public function getApplicableTabIds(int $product_id): array {
		$query = $this->db->query("
			SELECT DISTINCT `ct`.`extra_tab_id`
			FROM `" . DB_PREFIX . "product_to_category` `p2c`
			INNER JOIN `" . DB_PREFIX . "category_path` `cp` ON (`cp`.`category_id` = `p2c`.`category_id`)
			INNER JOIN `" . DB_PREFIX . "extra_tab_category` `ec` ON (`ec`.`category_id` = `cp`.`path_id`)
			INNER JOIN `" . DB_PREFIX . "extra_tab_category_tab` `ct` ON (`ct`.`category_id` = `ec`.`category_id`)
			WHERE `p2c`.`product_id` = '" . (int)$product_id . "'
			AND (`cp`.`path_id` = `p2c`.`category_id` OR `ec`.`apply_to_children` = '1')
			AND NOT EXISTS (
				SELECT 1 FROM `" . DB_PREFIX . "extra_tab_category_exclude` `ex`
				WHERE `ex`.`category_id` = `ec`.`category_id` AND `ex`.`product_id` = '" . (int)$product_id . "'
			)
		");

		return array_map('intval', array_column($query->rows, 'extra_tab_id'));
	}

	/**
	 * Get Tab Content Types
	 *
	 * @param array<int, int> $extra_tab_ids
	 *
	 * @return array<int, string> Content type keyed by extra tab id.
	 */
	private function getTabContentTypes(array $extra_tab_ids): array {
		$extra_tab_ids = array_filter(array_unique(array_map('intval', $extra_tab_ids)));

		if (!$extra_tab_ids) {
			return [];
		}

		$query = $this->db->query("SELECT `extra_tab_id`, `content_type` FROM `" . DB_PREFIX . "extra_tab` WHERE `extra_tab_id` IN (" . implode(',', $extra_tab_ids) . ")");

		$types = [];

		foreach ($query->rows as $row) {
			$types[(int)$row['extra_tab_id']] = (string)$row['content_type'];
		}

		return $types;
	}

	/**
	 * Save Product
	 *
	 * Template overrides are always replaced. The data of a "User can modify" tab
	 * is only touched for the tabs whose field actually appeared on the form, and
	 * is written to the table matching its content type: the repeatable entries
	 * table for YouTube Video and User Manual, otherwise the single content row.
	 *
	 * @param int                  $product_id
	 * @param array<string, mixed> $data
	 *
	 * @return void
	 */
	public function saveProduct(int $product_id, array $data): void {
		$this->db->query("DELETE FROM `" . DB_PREFIX . "extra_tab_product` WHERE `product_id` = '" . (int)$product_id . "'");

		foreach (array_unique(array_map('intval', (array)($data['extra_tab_override'] ?? []))) as $extra_tab_id) {
			if ($extra_tab_id) {
				$this->db->query("
					INSERT INTO `" . DB_PREFIX . "extra_tab_product`
					SET `product_id` = '" . (int)$product_id . "',
						`extra_tab_id` = '" . (int)$extra_tab_id . "'
				");
			}
		}

		$rendered = array_filter(array_unique(array_map('intval', (array)($data['extra_tab_rendered'] ?? []))));

		if (!$rendered) {
			return;
		}

		$types    = $this->getTabContentTypes($rendered);
		$contents = (array)($data['extra_tab_content'] ?? []);
		$warranty = (array)($data['extra_tab_warranty'] ?? []);
		$items    = (array)($data['extra_tab_item'] ?? []);

		foreach ($rendered as $extra_tab_id) {
			$type = $types[$extra_tab_id] ?? 'others';

			$this->db->query("DELETE FROM `" . DB_PREFIX . "extra_tab_product_content` WHERE `product_id` = '" . (int)$product_id . "' AND `extra_tab_id` = '" . (int)$extra_tab_id . "'");
			$this->db->query("DELETE FROM `" . DB_PREFIX . "extra_tab_product_item` WHERE `product_id` = '" . (int)$product_id . "' AND `extra_tab_id` = '" . (int)$extra_tab_id . "'");

			if ($type === 'youtube' || $type === 'manual') {
				$sort_order = 0;

				foreach ((array)($items[$extra_tab_id] ?? []) as $item) {
					$url = trim((string)($item['url'] ?? ''));

					if ($url === '') {
						continue;
					}

					$this->db->query("
						INSERT INTO `" . DB_PREFIX . "extra_tab_product_item`
						SET `product_id` = '" . (int)$product_id . "',
							`extra_tab_id` = '" . (int)$extra_tab_id . "',
							`title` = '" . $this->db->escape(trim((string)($item['title'] ?? ''))) . "',
							`url` = '" . $this->db->escape($url) . "',
							`sort_order` = '" . (int)$sort_order++ . "'
					");
				}
			} elseif ($type === 'warranty') {
				// An empty pair is kept as a row on purpose: it records that the
				// warranty was cleared, so the admin default is not filled in again.
				$this->db->query("
					INSERT INTO `" . DB_PREFIX . "extra_tab_product_content`
					SET `product_id` = '" . (int)$product_id . "',
						`extra_tab_id` = '" . (int)$extra_tab_id . "',
						`content` = '',
						`warranty_year` = '" . $this->db->escape(trim((string)($warranty[$extra_tab_id]['year'] ?? ''))) . "',
						`warranty_details` = '" . $this->db->escape(trim((string)($warranty[$extra_tab_id]['details'] ?? ''))) . "'
				");
			} else {
				// "others" (a value kept even when empty, for the same reason as above).
				$this->db->query("
					INSERT INTO `" . DB_PREFIX . "extra_tab_product_content`
					SET `product_id` = '" . (int)$product_id . "',
						`extra_tab_id` = '" . (int)$extra_tab_id . "',
						`content` = '" . $this->db->escape((string)($contents[$extra_tab_id] ?? '')) . "',
						`warranty_year` = '',
						`warranty_details` = ''
				");
			}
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
		foreach (['extra_tab_product', 'extra_tab_product_content', 'extra_tab_product_item', 'extra_tab_category_exclude'] as $table) {
			$this->db->query("DELETE FROM `" . DB_PREFIX . $table . "` WHERE `product_id` = '" . (int)$product_id . "'");
		}
	}

	/**
	 * Get Products By Category
	 *
	 * @param int    $category_id
	 * @param string $filter_name
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getProductsByCategory(int $category_id, string $filter_name = ''): array {
		$sql = "
			SELECT DISTINCT `p`.`product_id`, `pd`.`name`, `p`.`model`
			FROM `" . DB_PREFIX . "product` `p`
			LEFT JOIN `" . DB_PREFIX . "product_description` `pd` ON (`pd`.`product_id` = `p`.`product_id`)
			INNER JOIN `" . DB_PREFIX . "product_to_category` `p2c` ON (`p2c`.`product_id` = `p`.`product_id`)
			INNER JOIN `" . DB_PREFIX . "category_path` `cp` ON (`cp`.`category_id` = `p2c`.`category_id`)
			WHERE `cp`.`path_id` = '" . (int)$category_id . "'
			AND `pd`.`language_id` = '" . (int)$this->config->get('config_language_id') . "'
		";

		if ($filter_name !== '') {
			$sql .= " AND `pd`.`name` LIKE '" . $this->db->escape('%' . $filter_name . '%') . "'";
		}

		$sql .= " ORDER BY `pd`.`name` ASC LIMIT 0,20";

		return $this->db->query($sql)->rows;
	}

	/**
	 * Get Products
	 *
	 * Fallback used when the category has not been saved yet.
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

		return $this->db->query($sql)->rows;
	}
}

<?php
namespace Opencart\Admin\Model\Extension\BbProductRibbon\Module;

class BbProductRibbon extends \Opencart\System\Engine\Model {

	private array $defaults = [
		['value' => 'Upcoming',        'label' => 'Upcoming',        'bg_color' => '#3b82f6', 'text_color' => '#ffffff', 'sort_order' => 1],
		['value' => 'available',       'label' => 'AVAILABLE',       'bg_color' => '#22c55e', 'text_color' => '#ffffff', 'sort_order' => 2],
		['value' => 'Available (New)', 'label' => 'Available (New)', 'bg_color' => '#16a34a', 'text_color' => '#ffffff', 'sort_order' => 3],
		['value' => '5 Star Rating',   'label' => '5 Star Rating',   'bg_color' => '#facc15', 'text_color' => '#000000', 'sort_order' => 4],
		['value' => 'Exchange Price',  'label' => 'Exchange Price',  'bg_color' => '#a855f7', 'text_color' => '#ffffff', 'sort_order' => 5],
		['value' => 'New Arrival',     'label' => 'New Arrival',     'bg_color' => '#ec4899', 'text_color' => '#ffffff', 'sort_order' => 6],
		['value' => 'Limited',         'label' => 'Limited',         'bg_color' => '#f97316', 'text_color' => '#ffffff', 'sort_order' => 7],
		['value' => 'Stock Out',       'label' => 'Stock Out',       'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'sort_order' => 8],
		['value' => 'Export Only',     'label' => 'Export Only',     'bg_color' => '#6366f1', 'text_color' => '#ffffff', 'sort_order' => 9],
		['value' => 'Stock Limited',   'label' => 'Stock Limited',   'bg_color' => '#f59e0b', 'text_color' => '#ffffff', 'sort_order' => 10],
	];

	public function install(): void {
		// product_ribbon_option table
		$this->db->query("
			CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "product_ribbon_option` (
				`option_id`  INT(11) NOT NULL AUTO_INCREMENT,
				`value`      VARCHAR(100) NOT NULL,
				`label`      VARCHAR(100) NOT NULL,
				`bg_color`   VARCHAR(20) NOT NULL DEFAULT '#000000',
				`text_color` VARCHAR(20) NOT NULL DEFAULT '#ffffff',
				`sort_order` INT(11) NOT NULL DEFAULT '0',
				`status`     TINYINT(1) NOT NULL DEFAULT '1',
				PRIMARY KEY (`option_id`),
				UNIQUE KEY `uq_value` (`value`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
		");

		// Seed defaults if table is empty
		$check = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "product_ribbon_option`");
		if ((int)$check->row['total'] === 0) {
			foreach ($this->defaults as $d) {
				$this->db->query("
					INSERT IGNORE INTO `" . DB_PREFIX . "product_ribbon_option`
					(`value`, `label`, `bg_color`, `text_color`, `sort_order`, `status`) VALUES
					('" . $this->db->escape($d['value']) . "',
					 '" . $this->db->escape($d['label']) . "',
					 '" . $this->db->escape($d['bg_color']) . "',
					 '" . $this->db->escape($d['text_color']) . "',
					 " . (int)$d['sort_order'] . ", 1)
				");
			}
		}

		// product_description.product_ribbon column
		$cols = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . "product_description`");
		if (!in_array('product_ribbon', array_column($cols->rows, 'Field'))) {
			$this->db->query("ALTER TABLE `" . DB_PREFIX . "product_description` ADD `product_ribbon` VARCHAR(100) NULL DEFAULT NULL AFTER `description`");
		}

		// Events
		$this->load->model('setting/event');

		$events = [
			'bb_product_ribbon_form' => [
				'trigger' => 'admin/view/catalog/product_form/after',
				'action'  => 'extension/bb_product_ribbon/module/bb_product_ribbon.injectForm',
				'desc'    => 'Injects Product Ribbon dropdown into product form.'
			],
			'bb_product_ribbon_add' => [
				'trigger' => 'admin/model/catalog/product.addProduct/after',
				'action'  => 'extension/bb_product_ribbon/module/bb_product_ribbon.saveAdd',
				'desc'    => 'Saves Product Ribbon on product add.'
			],
			'bb_product_ribbon_edit' => [
				'trigger' => 'admin/model/catalog/product.editProduct/after',
				'action'  => 'extension/bb_product_ribbon/module/bb_product_ribbon.saveEdit',
				'desc'    => 'Saves Product Ribbon on product edit.'
			],
			'bb_product_ribbon_thumb' => [
				'trigger' => 'catalog/view/product/thumb/before',
				'action'  => 'extension/bb_product_ribbon/module/bb_product_ribbon.beforeThumb',
				'desc'    => 'Injects ribbon color into product thumb template data.'
			],
		];

		foreach ($events as $code => $ev) {
			$this->model_setting_event->deleteEventByCode($code);
			$this->model_setting_event->addEvent([
				'code'        => $code,
				'description' => $ev['desc'],
				'trigger'     => $ev['trigger'],
				'action'      => $ev['action'],
				'status'      => 1,
				'sort_order'  => 0
			]);
		}
	}

	public function uninstall(): void {
		$this->load->model('setting/event');
		foreach (['bb_product_ribbon_form', 'bb_product_ribbon_add', 'bb_product_ribbon_edit', 'bb_product_ribbon_thumb'] as $code) {
			$this->model_setting_event->deleteEventByCode($code);
		}
		// Table and column intentionally kept to preserve data
	}

	// ── Options CRUD ─────────────────────────────────────────────────────────

	public function getOptions(array $filter = []): array {
		$sql = "SELECT * FROM `" . DB_PREFIX . "product_ribbon_option` WHERE 1";

		if (isset($filter['status'])) {
			$sql .= " AND `status` = " . (int)$filter['status'];
		}

		$sql .= " ORDER BY `sort_order` ASC, `option_id` ASC";

		return $this->db->query($sql)->rows;
	}

	public function getOption(int $option_id): array {
		$q = $this->db->query("SELECT * FROM `" . DB_PREFIX . "product_ribbon_option` WHERE `option_id` = " . $option_id);
		return $q->row;
	}

	public function addOption(array $data): int {
		$this->db->query("
			INSERT INTO `" . DB_PREFIX . "product_ribbon_option`
			(`value`, `label`, `bg_color`, `text_color`, `sort_order`, `status`)
			VALUES (
				'" . $this->db->escape($data['value']) . "',
				'" . $this->db->escape($data['label']) . "',
				'" . $this->db->escape($data['bg_color']) . "',
				'" . $this->db->escape($data['text_color']) . "',
				" . (int)$data['sort_order'] . ",
				" . (int)$data['status'] . "
			)
		");
		return $this->db->getLastId();
	}

	public function editOption(int $option_id, array $data): void {
		$this->db->query("
			UPDATE `" . DB_PREFIX . "product_ribbon_option` SET
				`value`      = '" . $this->db->escape($data['value']) . "',
				`label`      = '" . $this->db->escape($data['label']) . "',
				`bg_color`   = '" . $this->db->escape($data['bg_color']) . "',
				`text_color` = '" . $this->db->escape($data['text_color']) . "',
				`sort_order` = " . (int)$data['sort_order'] . ",
				`status`     = " . (int)$data['status'] . "
			WHERE `option_id` = " . $option_id
		);
	}

	public function deleteOption(int $option_id): void {
		$this->db->query("DELETE FROM `" . DB_PREFIX . "product_ribbon_option` WHERE `option_id` = " . $option_id);
	}

	// ── Product ribbon CRUD ──────────────────────────────────────────────────

	public function getRibbon(int $product_id): array {
		$q = $this->db->query("SELECT `language_id`, `product_ribbon` FROM `" . DB_PREFIX . "product_description` WHERE `product_id` = " . $product_id);
		$data = [];
		foreach ($q->rows as $row) {
			$data[(string)$row['language_id']] = (string)$row['product_ribbon'];
		}
		return $data;
	}

	public function saveRibbon(int $product_id, array $post): void {
		if (!$product_id || empty($post['product_description'])) {
			return;
		}
		foreach ($post['product_description'] as $language_id => $value) {
			$language_id = (int)$language_id;
			if (!$language_id) {
				continue;
			}
			$ribbon = isset($value['product_ribbon']) ? (string)$value['product_ribbon'] : '';
			$this->db->query("UPDATE `" . DB_PREFIX . "product_description` SET `product_ribbon` = '" . $this->db->escape($ribbon) . "' WHERE `product_id` = " . $product_id . " AND `language_id` = " . $language_id);
		}
	}
}

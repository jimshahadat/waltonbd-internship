<?php
namespace Opencart\Catalog\Model\Extension\BbProductRibbon\Module;

class BbProductRibbon extends \Opencart\System\Engine\Model {

	public function getOptionByValue(string $value): array {
		$q = $this->db->query("
			SELECT `bg_color`, `text_color`
			FROM `" . DB_PREFIX . "product_ribbon_option`
			WHERE `value` = '" . $this->db->escape($value) . "'
			AND `status` = 1
			LIMIT 1
		");
		return $q->row;
	}
}

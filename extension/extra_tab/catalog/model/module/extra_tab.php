<?php

namespace Opencart\Catalog\Model\Extension\ExtraTab\Module;

/**
 * Class ExtraTab
 *
 * @package Opencart\Catalog\Model\Extension\ExtraTab\Module
 */
class ExtraTab extends \Opencart\System\Engine\Model {
	/**
	 * Get Category Tabs
	 *
	 * Every enabled tab reaching the product through its categories. A rule
	 * applies when the product sits directly in the category, or when the category
	 * is an ancestor of one of the product categories and its rule is marked as
	 * applying to child categories too. A product excluded from a rule is left out
	 * of that rule only.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getCategoryTabs(int $product_id): array {
		$query = $this->db->query("
			SELECT DISTINCT `et`.`extra_tab_id`, `et`.`name`, `et`.`details`, `et`.`input_type`, `et`.`content_type`, `et`.`sort_order`
			FROM `" . DB_PREFIX . "product_to_category` `p2c`
			INNER JOIN `" . DB_PREFIX . "category_path` `cp` ON (`cp`.`category_id` = `p2c`.`category_id`)
			INNER JOIN `" . DB_PREFIX . "extra_tab_category` `ec` ON (`ec`.`category_id` = `cp`.`path_id`)
			INNER JOIN `" . DB_PREFIX . "extra_tab_category_tab` `ct` ON (`ct`.`category_id` = `ec`.`category_id`)
			INNER JOIN `" . DB_PREFIX . "extra_tab` `et` ON (`et`.`extra_tab_id` = `ct`.`extra_tab_id`)
			WHERE `p2c`.`product_id` = '" . (int)$product_id . "'
			AND `et`.`status` = '1'
			AND (`cp`.`path_id` = `p2c`.`category_id` OR `ec`.`apply_to_children` = '1')
			AND NOT EXISTS (
				SELECT 1 FROM `" . DB_PREFIX . "extra_tab_category_exclude` `ex`
				WHERE `ex`.`category_id` = `ec`.`category_id` AND `ex`.`product_id` = '" . (int)$product_id . "'
			)
		");

		return $query->rows;
	}

	/**
	 * Get Product Overrides
	 *
	 * Template tabs picked on the product form itself.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getProductOverrides(int $product_id): array {
		$query = $this->db->query("
			SELECT DISTINCT `et`.`extra_tab_id`, `et`.`name`, `et`.`details`, `et`.`input_type`, `et`.`sort_order`
			FROM `" . DB_PREFIX . "extra_tab_product` `ep`
			INNER JOIN `" . DB_PREFIX . "extra_tab` `et` ON (`et`.`extra_tab_id` = `ep`.`extra_tab_id`)
			WHERE `ep`.`product_id` = '" . (int)$product_id . "'
			AND `et`.`status` = '1'
			AND `et`.`input_type` = 'template'
		");

		return $query->rows;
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
}

<?php

namespace Opencart\Catalog\Model\Extension\B2bContact\Module;

/**
 * Class B2bContact
 *
 * @package Opencart\Catalog\Model\Extension\B2bContact\Module
 */
class B2bContact extends \Opencart\System\Engine\Model {
	/**
	 * Get Category Ids
	 *
	 * Every category holding a B2B rule that applies to the given product. A
	 * rule applies when the product sits directly in that category, or when the
	 * category is an ancestor of one of the product categories and its rule is
	 * marked as applying to child categories too.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, int>
	 */
	public function getCategoryIds(int $product_id): array {
		$query = $this->db->query("
			SELECT DISTINCT `bc`.`category_id`
			FROM `" . DB_PREFIX . "product_to_category` `p2c`
			INNER JOIN `" . DB_PREFIX . "category_path` `cp` ON (`cp`.`category_id` = `p2c`.`category_id`)
			INNER JOIN `" . DB_PREFIX . "b2b_category` `bc` ON (`bc`.`category_id` = `cp`.`path_id`)
			WHERE `p2c`.`product_id` = '" . (int)$product_id . "'
			AND (`cp`.`path_id` = `p2c`.`category_id` OR `bc`.`apply_to_children` = '1')
		");

		return array_map('intval', array_column($query->rows, 'category_id'));
	}

	/**
	 * Is Excluded
	 *
	 * @param int             $product_id
	 * @param array<int, int> $category_ids
	 *
	 * @return bool
	 */
	public function isExcluded(int $product_id, array $category_ids): bool {
		if (!$category_ids) {
			return false;
		}

		$query = $this->db->query("
			SELECT `product_id`
			FROM `" . DB_PREFIX . "b2b_category_exclude`
			WHERE `product_id` = '" . (int)$product_id . "'
			AND `category_id` IN (" . implode(',', array_map('intval', $category_ids)) . ")
			LIMIT 1
		");

		return (bool)$query->num_rows;
	}

	/**
	 * Get Contacts
	 *
	 * @param array<int, int> $category_ids
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getContacts(array $category_ids): array {
		if (!$category_ids) {
			return [];
		}

		$query = $this->db->query("
			SELECT DISTINCT `bc`.`b2b_contact_id`, `bc`.`label`, `bc`.`contact_details`, `bc`.`sort_order`
			FROM `" . DB_PREFIX . "b2b_category_contact` `bcc`
			INNER JOIN `" . DB_PREFIX . "b2b_contact` `bc` ON (`bc`.`b2b_contact_id` = `bcc`.`b2b_contact_id`)
			WHERE `bcc`.`category_id` IN (" . implode(',', array_map('intval', $category_ids)) . ")
			AND `bc`.`status` = '1'
			ORDER BY `bc`.`sort_order` ASC, `bc`.`label` ASC
		");

		return $query->rows;
	}

	/**
	 * Get Product Overrides
	 *
	 * Contact information assigned to the product itself on the product form.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getProductOverrides(int $product_id): array {
		$query = $this->db->query("
			SELECT DISTINCT `bc`.`b2b_contact_id`, `bc`.`label`, `bc`.`contact_details`, `bc`.`sort_order`
			FROM `" . DB_PREFIX . "b2b_product_contact` `bpc`
			INNER JOIN `" . DB_PREFIX . "b2b_contact` `bc` ON (`bc`.`b2b_contact_id` = `bpc`.`b2b_contact_id`)
			WHERE `bpc`.`product_id` = '" . (int)$product_id . "'
			AND `bc`.`status` = '1'
			ORDER BY `bc`.`sort_order` ASC, `bc`.`label` ASC
		");

		return $query->rows;
	}

	/**
	 * Get Product Contacts
	 *
	 * Resolved contact information for a product. Contact information picked on
	 * the product itself wins outright; otherwise the categories decide, and the
	 * result is empty when no rule reaches the product or it has been excluded.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, array<string, mixed>>
	 */
	public function getProductContacts(int $product_id): array {
		if (!$product_id) {
			return [];
		}

		$overrides = $this->getProductOverrides($product_id);

		if ($overrides) {
			return $overrides;
		}

		$category_ids = $this->getCategoryIds($product_id);

		if (!$category_ids) {
			return [];
		}

		if ($this->isExcluded($product_id, $category_ids)) {
			return [];
		}

		return $this->getContacts($category_ids);
	}
}

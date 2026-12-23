<?php

namespace Opencart\Admin\Model\Extension\AdminTweaks\Tweak;

class CategoryColumns extends \Opencart\System\Engine\Model {

    /**
     * Products directly assigned to each category (same rule as the product list
     * "filter_category_id" filter), keyed by category_id.
     */
    public function getProductCounts(array $category_ids): array {
        $category_ids = array_unique(array_filter(array_map('intval', $category_ids)));

        if (!$category_ids) {
            return [];
        }

        $query = $this->db->query("SELECT `p2c`.`category_id`, COUNT(DISTINCT `p2c`.`product_id`) AS `total` FROM `" . DB_PREFIX . "product_to_category` `p2c` INNER JOIN `" . DB_PREFIX . "product` `p` ON (`p`.`product_id` = `p2c`.`product_id`) WHERE `p2c`.`category_id` IN (" . implode(',', $category_ids) . ") GROUP BY `p2c`.`category_id`");

        $counts = [];

        foreach ($query->rows as $row) {
            $counts[(int)$row['category_id']] = (int)$row['total'];
        }

        return $counts;
    }
}

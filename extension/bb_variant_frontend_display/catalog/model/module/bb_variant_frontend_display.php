<?php

namespace Opencart\Catalog\Model\Extension\BbVariantFrontendDisplay\Module;

/**
 * All the "what is a variant / what belongs to it" query logic for the
 * category listing display feature, independent of the theme.
 */
class BbVariantFrontendDisplay extends \Opencart\System\Engine\Model
{
    /**
     * The option-value combination (from the `variant` JSON column) for the
     * master product and every one of its variants, so the storefront
     * product page can group variants by option (Color, Watt, ...) and
     * resolve a specific product_id from a chosen combination.
     *
     * @param  int  $master_id
     *
     * @return array<int, array{product_id: int, variant: array<int, int>, price: float, tax_class_id: int}>
     */
    public function getVariantsCombos(int $master_id): array
    {
        $query = $this->db->query("SELECT `product_id`, `variant`, `price`, `tax_class_id` FROM `".DB_PREFIX."product` WHERE (`product_id` = '".(int)$master_id."' OR `master_id` = '".(int)$master_id."') AND `status` = '1'");

        $combos = [];

        foreach ($query->rows as $row) {
            $combos[] = [
                'product_id' => (int)$row['product_id'],
                'variant' => $row['variant'] ? json_decode($row['variant'], true) : [],
                'price' => (float)$row['price'],
                'tax_class_id' => (int)$row['tax_class_id']
            ];
        }

        return $combos;
    }

    /**
     * Variant min/max price range for a batch of (already master-only)
     * product IDs, so each category tile can show a price range when its
     * variants aren't all priced the same.
     *
     * @param  array<int, int>  $product_ids
     *
     * @return array<int, array{variant_min_price: float, variant_max_price: float}>
     */
    public function getVariantInfo(array $product_ids): array
    {
        $ids = array_filter(array_map('intval', $product_ids));

        if (!$ids) {
            return [];
        }

        $sql = "SELECT `p`.`product_id`, "
            ."(SELECT MIN(`pv1`.`price`) FROM `".DB_PREFIX."product` `pv1` WHERE `pv1`.`product_id` = `p`.`product_id` OR `pv1`.`master_id` = `p`.`product_id`) AS `variant_min_price`, "
            ."(SELECT MAX(`pv2`.`price`) FROM `".DB_PREFIX."product` `pv2` WHERE `pv2`.`product_id` = `p`.`product_id` OR `pv2`.`master_id` = `p`.`product_id`) AS `variant_max_price` "
            ."FROM `".DB_PREFIX."product` `p` WHERE `p`.`product_id` IN (".implode(',', $ids).")";

        $query = $this->db->query($sql);

        $data = [];

        foreach ($query->rows as $row) {
            $data[(int)$row['product_id']] = [
                'variant_min_price' => $row['variant_min_price'] !== null ? (float)$row['variant_min_price'] : 0,
                'variant_max_price' => $row['variant_max_price'] !== null ? (float)$row['variant_max_price'] : 0
            ];
        }

        return $data;
    }
}

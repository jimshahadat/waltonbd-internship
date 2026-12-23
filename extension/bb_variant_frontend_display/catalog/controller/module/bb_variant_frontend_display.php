<?php

namespace Opencart\Catalog\Controller\Extension\BbVariantFrontendDisplay\Module;

/**
 * Storefront display for product variants: option swatches on the product
 * page (plain-navigation switching, cascading availability, price range),
 * and variant-aware price range + variant/child hiding on category
 * listings. Wired in purely through events - no theme file carries this
 * extension's query logic (the product.twig markup/JS that consumes
 * variant_groups/variant_combos already exists in the theme).
 */
class BbVariantFrontendDisplay extends \Opencart\System\Engine\Controller
{
    /**
     * Event: catalog/view/product/product/before
     *
     * Builds the option-swatch groups (variant_groups) and the per-combo
     * href/price list (variant_combos) for the product page, and - when
     * landing on the master's own page with differently priced variants -
     * overrides price/special with a min-max range.
     */
    public function injectProductVariantData(string &$route, array &$data, string &$code, mixed &$output): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        $product_id = isset($this->request->get['product_id']) ? (int)$this->request->get['product_id'] : 0;

        if (!$product_id) {
            return;
        }

        $this->load->model('catalog/product');

        $product_info = $this->model_catalog_product->getProduct($product_id);

        if (!$product_info) {
            return;
        }

        $master_id = $product_info['master_id'] ? (int)$product_info['master_id'] : $product_id;

        $this->load->model('extension/bb_variant_frontend_display/module/bb_variant_frontend_display');

        $variant_combos = $this->model_extension_bb_variant_frontend_display_module_bb_variant_frontend_display->getVariantsCombos($master_id);

        $data['variant_groups'] = [];

        $this->applyMasterPriceRange($data, $product_info, $variant_combos);

        // Only a real variant/master product needs the option catalog
        // (Color, Watt, ...) and the per-combo formatted price - skip both
        // entirely for plain (non-variant) products.
        if (count($variant_combos) <= 1) {
            return;
        }

        $variant_combos = $this->enrichCombos($variant_combos);

        $data['variant_combos'] = $variant_combos;
        $data['variant_groups'] = $this->buildVariantGroups($master_id, $product_info, $variant_combos);
    }

    /**
     * Event: catalog/model/extension/bb_price_filter/module/bb_price_filter.getProducts/before
     * Event: catalog/model/extension/bb_price_filter/module/bb_price_filter.getTotalProducts/before
     *
     * Excludes variant/child products (master_id != 0) at the SQL level -
     * before bb_price_filter applies its LIMIT/OFFSET - by injecting
     * filter_master_id into the query args. This has to happen here rather
     * than by filtering rows out of the result afterwards: filtering after
     * LIMIT/OFFSET has already been applied to a mixed master+variant row
     * set means a page can end up with fewer items than its own limit (or
     * come back completely empty) whenever a page's raw slice happens to
     * contain mostly/only variant rows.
     */
    public function injectMasterOnlyFilter(string &$route, array &$args): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        $args[0]['filter_master_id'] = 0;
    }

    /**
     * Event: catalog/model/extension/bb_price_filter/module/bb_price_filter.getProducts/after
     *
     * Rows are already master-only by the time this runs (see
     * injectMasterOnlyFilter above) - this only attaches each master's
     * variant price range for the category tile.
     */
    public function filterCategoryProducts(string &$route, array &$args, mixed &$output): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        if (!is_array($output) || !$output) {
            return;
        }

        $product_ids = array_column($output, 'product_id');

        if (!$product_ids) {
            return;
        }

        $this->load->model('extension/bb_variant_frontend_display/module/bb_variant_frontend_display');

        $info = $this->model_extension_bb_variant_frontend_display_module_bb_variant_frontend_display->getVariantInfo($product_ids);

        foreach ($output as &$row) {
            $product_id = (int)$row['product_id'];

            if (isset($info[$product_id])) {
                $row['variant_min_price'] = $info[$product_id]['variant_min_price'];
                $row['variant_max_price'] = $info[$product_id]['variant_max_price'];
            }
        }
        unset($row);
    }

    private function isEnabled(): bool
    {
        return $this->config->get('config_theme') === 'blueberry'
            && $this->config->get('theme_blueberry_status')
            && $this->config->get('module_bb_variant_frontend_display_status');
    }

    /**
     * Landing directly on the master's own page (no specific variant chosen
     * yet): if its variants aren't all priced the same, show a "min - max"
     * range instead of the master's own static price.
     */
    private function applyMasterPriceRange(array &$data, array $product_info, array $variant_combos): void
    {
        if ($product_info['master_id'] || count($variant_combos) <= 1 || empty($data['price'])) {
            return;
        }

        $variant_prices = array_column($variant_combos, 'price');
        $min_price = min($variant_prices);
        $max_price = max($variant_prices);

        if ($min_price === $max_price) {
            return;
        }

        $data['price'] = $this->currency->format($this->tax->calculate($min_price, $product_info['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency'])
            .' - '
            .$this->currency->format($this->tax->calculate($max_price, $product_info['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']);

        $data['special'] = false;
    }

    /**
     * Each variant's page link (for a plain navigation on swatch click - no
     * AJAX) plus, when prices are visible, a formatted price per variant so
     * the last option group's swatches can show an exact price once earlier
     * groups are chosen.
     *
     * @param  array<int, array<string, mixed>>  $variant_combos
     *
     * @return array<int, array<string, mixed>>
     */
    private function enrichCombos(array $variant_combos): array
    {
        $show_price = $this->customer->isLogged() || !$this->config->get('config_customer_price');

        foreach ($variant_combos as &$combo) {
            $combo['href'] = $this->url->link('product/product', 'language='.$this->config->get('config_language').'&product_id='.$combo['product_id']);

            if ($show_price) {
                $combo['price_formatted'] = $this->currency->format($this->tax->calculate($combo['price'], $combo['tax_class_id'], $this->config->get('config_tax')), $this->session->data['currency']);
            }
        }
        unset($combo);

        return $variant_combos;
    }

    /**
     * Option swatches grouped by option (Color, Watt, ...), each value
     * flagged active/inactive against the current combo, values only
     * included when at least one variant actually uses them.
     *
     * @param  int  $master_id
     * @param  array<string, mixed>  $product_info
     * @param  array<int, array<string, mixed>>  $variant_combos
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildVariantGroups(int $master_id, array $product_info, array $variant_combos): array
    {
        $this->load->model('tool/image');

        $product_options = $this->model_catalog_product->getOptions($master_id);

        $existing = [];

        foreach ($variant_combos as $combo) {
            foreach ($combo['variant'] as $option_id => $value_id) {
                $existing[$option_id][$value_id] = true;
            }
        }

        $current_combo = $product_info['variant'] ?: [];

        $variant_groups = [];

        foreach ($product_options as $option) {
            if (!isset($existing[$option['product_option_id']])) {
                continue;
            }

            $group_values = [];

            foreach ($option['product_option_value'] as $option_value) {
                if (!isset($existing[$option['product_option_id']][$option_value['product_option_value_id']])) {
                    continue;
                }

                if ($option_value['image'] && is_file(DIR_IMAGE.html_entity_decode($option_value['image'], ENT_QUOTES, 'UTF-8'))) {
                    $swatch_image = $this->model_tool_image->resize($option_value['image'], 40, 40);
                } else {
                    $swatch_image = '';
                }

                $group_values[] = [
                    'product_option_value_id' => (int)$option_value['product_option_value_id'],
                    'name' => $option_value['name'],
                    'image' => $swatch_image,
                    'active' => (isset($current_combo[$option['product_option_id']]) && (int)$current_combo[$option['product_option_id']] === (int)$option_value['product_option_value_id'])
                ];
            }

            // Natural sort so numeric-ish values (3W, 5W, 10W, 20W...) come
            // out in ascending numeric order, not string order.
            usort($group_values, function ($a, $b) {
                return strnatcasecmp($a['name'], $b['name']);
            });

            if ($group_values) {
                $variant_groups[] = [
                    'product_option_id' => (int)$option['product_option_id'],
                    'name' => $option['name'],
                    'value' => $group_values
                ];
            }
        }

        return $variant_groups;
    }
}

<?php

namespace Opencart\Catalog\Controller\Extension\BbPriceFilter\Module;

/**
 * Sidebar zero-count hiding for the core "filter" and "category" sidebar
 * modules, price-aware: a filter/sub-category is only shown if at least
 * one product matches it under the currently active price_min/price_max
 * (in addition to whatever category/filter is already active). Wired in
 * purely through events - no theme file has to know this extension exists.
 */
class BbPriceFilter extends \Opencart\System\Engine\Controller
{
    /**
     * Event: catalog/view/extension/opencart/module/filter/before
     */
    public function filterZeroCount(string &$route, array &$args, mixed &$output): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        if (empty($args['filter_groups'])) {
            return;
        }

        $price_min = $this->getPriceParam('price_min');
        $price_max = $this->getPriceParam('price_max');

        $category_id = 0;

        if (isset($this->request->get['path'])) {
            $parts = explode('_', (string)$this->request->get['path']);
            $category_id = (int)end($parts);
        }

        $this->load->model('extension/bb_price_filter/module/bb_price_filter');

        $new_groups = [];

        foreach ($args['filter_groups'] as $group) {
            $new_filters = [];

            foreach ($group['filter'] as $filter) {
                $count = $this->model_extension_bb_price_filter_module_bb_price_filter->getTotalProducts([
                    'filter_category_id' => $category_id,
                    'filter_filter' => $filter['filter_id'],
                    'filter_price_min' => $price_min,
                    'filter_price_max' => $price_max
                ]);

                if ($count > 0) {
                    $base_name = preg_replace('/\s\(\d+\)$/', '', (string)$filter['name']);

                    $new_filters[] = [
                        'filter_id' => $filter['filter_id'],
                        'name' => $this->config->get('config_product_count') ? ($base_name.' ('.$count.')') : $base_name
                    ];
                }
            }

            if ($new_filters) {
                $new_groups[] = [
                    'filter_group_id' => $group['filter_group_id'],
                    'name' => $group['name'],
                    'filter' => $new_filters
                ];
            }
        }

        $args['filter_groups'] = $new_groups;
    }

    /**
     * Event: catalog/view/extension/opencart/module/category/before
     */
    public function categoryZeroCount(string &$route, array &$args, mixed &$output): void
    {
        if (!$this->isEnabled()) {
            return;
        }

        if (empty($args['categories'])) {
            return;
        }

        $price_min = $this->getPriceParam('price_min');
        $price_max = $this->getPriceParam('price_max');

        $this->load->model('extension/bb_price_filter/module/bb_price_filter');

        foreach ($args['categories'] as &$category) {
            if (empty($category['children'])) {
                continue;
            }

            $new_children = [];

            foreach ($category['children'] as $child) {
                $count = $this->model_extension_bb_price_filter_module_bb_price_filter->getTotalProducts([
                    'filter_category_id' => $child['category_id'],
                    'filter_sub_category' => true,
                    'filter_price_min' => $price_min,
                    'filter_price_max' => $price_max
                ]);

                if ($count > 0) {
                    $base_name = preg_replace('/\s\(\d+\)$/', '', (string)$child['name']);

                    $new_children[] = [
                        'category_id' => $child['category_id'],
                        'name' => $this->config->get('config_product_count') ? ($base_name.' ('.$count.')') : $base_name,
                        'href' => $child['href']
                    ];
                }
            }

            $category['children'] = $new_children;
        }
        unset($category);
    }

    private function isEnabled(): bool
    {
        return $this->config->get('config_theme') === 'blueberry'
            && $this->config->get('theme_blueberry_status')
            && $this->config->get('module_bb_price_filter_status');
    }

    private function getPriceParam(string $key): string
    {
        if (isset($this->request->get[$key]) && is_numeric($this->request->get[$key])) {
            return (string)(float)$this->request->get[$key];
        }

        return '';
    }
}

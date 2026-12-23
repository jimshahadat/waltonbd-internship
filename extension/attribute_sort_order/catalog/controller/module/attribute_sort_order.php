<?php

namespace Opencart\Catalog\Controller\Extension\AttributeSortOrder\Module;

class AttributeSortOrder extends \Opencart\System\Engine\Controller
{
    /**
     * Events: catalog/view/product/product/before,
     * catalog/view/extension/blueberry/product/quickview/before
     *
     * Injects sort_description_attributes into $args before the template
     * renders, so the theme's product.php/quickview.php never need to know
     * this extension exists.
     */
    public function injectAttributes(string &$route, array &$args, mixed &$output): void
    {
        if (!$this->isEnabled()) {
            return;
        }
        
        $product_id = isset($this->request->get['product_id']) ? (int)$this->request->get['product_id'] : 0;
        
        if (!$product_id) {
            return;
        }
        
        $this->load->model('extension/attribute_sort_order/module/attribute_sort_order');
        
        $sorted_attributed = $this->model_extension_attribute_sort_order_module_attribute_sort_order->getShortDescriptionAttributes($product_id);
        
        // if attribute available but not sorted then load first three attribute
        // otherwise override sorted attribute
        if (!empty($sorted_attributed)) {
            $args['short_description_attribute'] = $sorted_attributed;
        }
        
        
        /*
         * Must be available the short_description_attribute block in product.twig file
         * Otherwise it won't visible in frontend
         * Blueberry theme has already this block that's why this attribute short order extension
         * is override this short_description_attribute
         * */
        /*
        {% if short_description_attribute %}
            {% for attribute in short_description_attribute %}
                <li class="flex items-center gap-3 rounded-lg border border-gray-100 bg-gray-50 px-4 py-3 transition-all duration-200 hover:border-[#6c7fd8] hover:bg-[#f7f8ff]">
                    <span class="mt-1 h-3 w-3 rounded-full bg-[#6c7fd8] shrink-0"></span>
                    <div class="text-[15px] leading-6">
                       <span class="text-[#3d4750]">
                          {{ attribute.name }}
                       </span>
                        <span class="text-[#686e7d]">
                          : {{ attribute.text|nl2br }}
                       </span>
                    </div>
                </li>
            {% endfor %}
        {% endif %}
        */
    }
    
    /**
     * Event: catalog/model/catalog/product.getAttributes/after
     */
    public function sortedTechnicalSpec(string &$route, array &$args, mixed &$output): void {
        if (!$this->isEnabled()) {
            return;
        }
        
        $product_id = (int)($args[0] ?? 0);
        
        if (!$product_id || empty($output) || !is_array($output)) {
            return;
        }
        
        $element_sort = $this->getElementSort($product_id);
        $group_sort   = $this->getGroupSort($product_id);
        
        // Table missing / query failed - fail safe, don't touch the order.
        if ($group_sort === null) {
            return;
        }
        
        // Nothing customized at all -> keep the default order.
        if (!array_filter($element_sort) && !$group_sort) {
            return;
        }
        
        $this->applySort($output, $element_sort, $group_sort);
    }
    
    private function isEnabled(): bool {
        return $this->config->get('config_theme') === 'blueberry'
            && $this->config->get('theme_blueberry_status')
            && $this->config->get('module_attribute_sort_order_status');
    }
    
    /**
     * Element order within a group: attribute_id => sort_order
     */
    private function getElementSort(int $product_id): array {
        $element_sort = [];
        
        $query = $this->db->query("
        SELECT `attribute_id`, MIN(`sort_order`) AS `sort_order`
        FROM `" . DB_PREFIX . "product_attribute`
        WHERE `product_id` = '" . (int)$product_id . "'
        GROUP BY `attribute_id`
    ");
        
        foreach ($query->rows as $row) {
            $element_sort[(int)$row['attribute_id']] = (int)$row['sort_order'];
        }
        
        return $element_sort;
    }
    
    /**
     * Group order: attribute_group_id => sort_order.
     * Returns null if the query fails (e.g. table doesn't exist) so the
     * caller can fail safe and leave the default order untouched.
     */
    private function getGroupSort(int $product_id): ?array {
        $group_sort = [];
        
        try {
            $query = $this->db->query("
            SELECT `attribute_group_id`, `sort_order`
            FROM `" . DB_PREFIX . "attribute_group_sort`
            WHERE `product_id` = '" . (int)$product_id . "'
        ");
            
            foreach ($query->rows as $row) {
                $group_sort[(int)$row['attribute_group_id']] = (int)$row['sort_order'];
            }
        } catch (\Throwable $e) {
            return null;
        }
        
        return $group_sort;
    }
    
    private function applySort(array &$output, array $element_sort, array $group_sort): void {
        $index = 0;
        
        foreach ($output as &$group) {
            if (!empty($group['attribute']) && is_array($group['attribute'])) {
                usort($group['attribute'], function ($a, $b) use ($element_sort) {
                    $sa = $element_sort[$a['attribute_id'] ?? 0] ?? 0;
                    $sb = $element_sort[$b['attribute_id'] ?? 0] ?? 0;
                    
                    return $sa <=> $sb;
                });
            }
            
            $gid = (int)($group['attribute_group_id'] ?? 0);
            
            // Groups without a stored order keep their core position (after the ordered ones).
            $group['bb_weight'] = $group_sort[$gid] ?? (100000 + $index);
            
            $index++;
        }
        
        unset($group);
        
        // PHP 8 usort is stable, so equal weights keep their relative order.
        usort($output, fn($a, $b) => ($a['bb_weight'] ?? 0) <=> ($b['bb_weight'] ?? 0));
        
        foreach ($output as &$group) {
            unset($group['bb_weight']);
        }
        
        unset($group);
    }
}

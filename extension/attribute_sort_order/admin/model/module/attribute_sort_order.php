<?php

namespace Opencart\Admin\Model\Extension\AttributeSortOrder\Module;

class AttributeSortOrder extends \Opencart\System\Engine\Model
{
    /**
     * Install
     */
    public function install(): void
    {
        // Add column if it doesn't exist
        $columns = $this->db->query("SHOW COLUMNS FROM `".DB_PREFIX."product_attribute`");
        
        $existing = array_column($columns->rows, 'Field');
        
        if (!in_array('sort_order', $existing, true)) {
            $this->db->query("ALTER TABLE `".DB_PREFIX."product_attribute` ADD `sort_order` TINYINT UNSIGNED NOT NULL DEFAULT '0' AFTER `text`");
        }
        
        // Independent field: which attributes show in the short-description of product page
        if (!in_array('short_description_sort_order', $existing, true)) {
            $this->db->query("ALTER TABLE `".DB_PREFIX."product_attribute` ADD `short_description_sort_order` INT(3) NULL DEFAULT NULL AFTER `sort_order`");
        }
        
        // Per-product attribute group ordering table.
        $this->db->query(
            "
            CREATE TABLE IF NOT EXISTS `".DB_PREFIX."attribute_group_sort` (
                `product_id` INT NOT NULL,
                `attribute_group_id` INT NOT NULL,
                `sort_order` TINYINT UNSIGNED NOT NULL DEFAULT '0',
                PRIMARY KEY (`product_id`, `attribute_group_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        "
        );
        
        $this->load->model('setting/event');
        
        // Remove existing events (safe to re-install)
        
        // Admin panel
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.product.form');
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.product.add');
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.product.edit');
        
        // Fron-end
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.catalog.product.short_description');
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.catalog.product.technical_spec');
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.catalog.category.quickview');
        
        // Admin Product -> Attribute Form
        $this->model_setting_event->addEvent([
            'code' => 'attribute_sort_order.product.form',
            'description' => 'Attribute sort - inject grouped sort UI into the product form.',
            'trigger' => 'admin/view/catalog/product_form/after',
            'action' => 'extension/attribute_sort_order/module/attribute_sort_order.injectForm',
            'status' => 1,
            'sort_order' => 0
        ]);
        
        $this->model_setting_event->addEvent([
            'code' => 'attribute_sort_order.product.add',
            'description' => 'Attribute sort - save ordering when a product is added.',
            'trigger' => 'admin/model/catalog/product.addProduct/after',
            'action' => 'extension/attribute_sort_order/module/attribute_sort_order.saveAttribute',
            'status' => 1,
            'sort_order' => 0
        ]);
        
        $this->model_setting_event->addEvent([
            'code' => 'attribute_sort_order.product.edit',
            'description' => 'Attribute sort - save ordering when a product is edited.',
            'trigger' => 'admin/model/catalog/product.editProduct/after',
            'action' => 'extension/attribute_sort_order/module/attribute_sort_order.saveAttribute',
            'status' => 1,
            'sort_order' => 0
        ]);
        
        // Inject the attribute list into the product page - short-description
        $this->model_setting_event->addEvent([
            'code' => 'attribute_sort_order.catalog.product.short_description',
            'description' => 'Attribute sort - inject short-description attributes into the product page.',
            'trigger' => 'catalog/view/product/product/before',
            'action' => 'extension/attribute_sort_order/module/attribute_sort_order.injectAttributes',
            'status' => 1,
            'sort_order' => 0
        ]);
        
        // Inject the attribute list into the catalog page - Quick View
        $this->model_setting_event->addEvent([
            'code' => 'attribute_sort_order.catalog.product.technical_spec',
            'description' => 'Attribute sort - sorted technical spec attributes into the product page.',
            'trigger' => 'catalog/model/catalog/product.getAttributes/after',
            'action' => 'extension/attribute_sort_order/module/attribute_sort_order.sortedTechnicalSpec',
            'status' => 1,
            'sort_order' => 0
        ]);
        
        // Inject the attribute list into the catalog page - Quick View
        $this->model_setting_event->addEvent([
            'code' => 'attribute_sort_order.catalog.category.quickview',
            'description' => 'Attribute sort - inject short-description attributes into the quick-view popup.',
            'trigger' => 'catalog/view/extension/blueberry/product/quickview/before',
            'action' => 'extension/attribute_sort_order/module/attribute_sort_order.injectAttributes',
            'status' => 1,
            'sort_order' => 0
        ]);
    }
    
    /**
     * Uninstall
     */
    public function uninstall(): void
    {
        $this->load->model('setting/event');
        
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.product.form');
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.product.add');
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.product.edit');
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.catalog.product.short_description');
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.catalog.product.technical_spec');
        $this->model_setting_event->deleteEventByCode('attribute_sort_order.catalog.category.quickview');
        
        /*
         * NOTE:
         * The 'mega_menu_status' column is intentionally preserved on uninstall
         * to avoid losing category configuration.
         * Remove it manually if permanent cleanup is required.
         *
         * */
        /*$columns = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . "category`");
        
        if (in_array('mega_menu_status', array_column($columns->rows, 'Field'))) {
            $this->db->query("ALTER TABLE `" . DB_PREFIX . "category` DROP COLUMN `mega_menu_status`");
        }*/
    }
    
    /**
     * Attribute meta for a product: attribute_id => {gid, gname, so}
     *
     * @param  int  $product_id
     *
     * @return array<string, array<string, mixed>>
     */
    public function getAttributeMeta(int $product_id): array
    {
        $language_id = (int)$this->config->get('config_language_id');
        
        $query = $this->db->query(
            "SELECT `pa`.`attribute_id`, MIN(`pa`.`sort_order`) AS `sort_order`, MIN(`pa`.`short_description_sort_order`) AS `short_description_sort_order`, `a`.`attribute_group_id`, `agd`.`name` FROM `".DB_PREFIX."product_attribute` `pa` LEFT JOIN `".DB_PREFIX."attribute` `a` ON (`a`.`attribute_id` = `pa`.`attribute_id`) LEFT JOIN `".DB_PREFIX."attribute_group_description` `agd` ON (`agd`.`attribute_group_id` = `a`.`attribute_group_id` AND `agd`.`language_id` = '".(int)$language_id."') WHERE `pa`.`product_id` = '".(int)$product_id."' GROUP BY `pa`.`attribute_id`"
        );
        
        $meta = [];
        
        foreach ($query->rows as $row) {
            $meta[(string)$row['attribute_id']] = [
                'gid' => (int)$row['attribute_group_id'],
                'gname' => (string)$row['name'],
                'so' => (int)$row['sort_order'],
                'sdso' => $row['short_description_sort_order'] !== null ? (int)$row['short_description_sort_order'] : null
            ];
        }
        
        return $meta;
    }
    
    /**
     * Group order for a product: attribute_group_id => sort_order
     *
     * @param  int  $product_id
     *
     * @return array<string, int>
     */
    public function getGroupSort(int $product_id): array
    {
        $query = $this->db->query("SELECT `attribute_group_id`, `sort_order` FROM `".DB_PREFIX."attribute_group_sort` WHERE `product_id` = '".(int)$product_id."'");
        
        $data = [];
        
        foreach ($query->rows as $row) {
            $data[(string)$row['attribute_group_id']] = (int)$row['sort_order'];
        }
        
        return $data;
    }
    
    /**
     * Persist ordering from a product-save POST.
     *
     * @param  int  $product_id
     * @param  array<string, mixed>  $post
     *
     * @return void
     */
    public function saveSort(int $product_id, array $post): void
    {
        if (!$product_id) {
            return;
        }
        
        // Element order within each group.
        if (!empty($post['product_attribute'])) {
            foreach ($post['product_attribute'] as $product_attribute) {
                if (empty($product_attribute['attribute_id'])) {
                    continue;
                }
                
                $sort_order = isset($product_attribute['sort_order']) ? (int)$product_attribute['sort_order'] : 0;
                
                // Blank / non-numeric => NULL (hidden from the short-description block).
                $sdso_raw = $product_attribute['short_description_sort_order'] ?? '';
                $sdso_raw = is_string($sdso_raw) ? trim($sdso_raw) : $sdso_raw;
                
                $short_description_sort_order = ($sdso_raw === '' || $sdso_raw === null) ? 'NULL' : "'".(int)$sdso_raw."'";
                
                $this->db->query(
                    "UPDATE `".DB_PREFIX."product_attribute` SET `sort_order` = '".(int)$sort_order."', `short_description_sort_order` = ".$short_description_sort_order." WHERE `product_id` = '".(int)$product_id."' AND `attribute_id` = '".(int)$product_attribute['attribute_id']."'"
                );
            }
        }
        
        // Group order.
        $this->db->query("DELETE FROM `".DB_PREFIX."attribute_group_sort` WHERE `product_id` = '".(int)$product_id."'");
        
        if (!empty($post['bb_group_sort']) && is_array($post['bb_group_sort'])) {
            foreach ($post['bb_group_sort'] as $attribute_group_id => $sort_order) {
                $attribute_group_id = (int)$attribute_group_id;
                
                if (!$attribute_group_id) {
                    continue;
                }
                
                $this->db->query("INSERT INTO `".DB_PREFIX."attribute_group_sort` SET `product_id` = '".(int)$product_id."', `attribute_group_id` = '".(int)$attribute_group_id."', `sort_order` = '".(int)$sort_order."'");
            }
        }
    }
}

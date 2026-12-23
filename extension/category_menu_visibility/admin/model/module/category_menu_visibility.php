<?php

namespace Opencart\Admin\Model\Extension\CategoryMenuVisibility\Module;

class CategoryMenuVisibility extends \Opencart\System\Engine\Model
{
    /**
     * Install
     */
    public function install(): void
    {
        // Add column if it doesn't exist
        $columns = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . "category`");
        
        if (!in_array('mega_menu_status', array_column($columns->rows, 'Field'), true)) {
            $this->db->query("
                ALTER TABLE `" . DB_PREFIX . "category`
                ADD `mega_menu_status` TINYINT(1) NOT NULL DEFAULT '0'
                AFTER `sort_order`
            ");
        }
        
        $this->load->model('setting/event');
        
        // Remove existing events (safe to re-install)
        $this->model_setting_event->deleteEventByCode('category_menu_visibility.category.form');
        $this->model_setting_event->deleteEventByCode('category_menu_visibility.category.add');
        $this->model_setting_event->deleteEventByCode('category_menu_visibility.category.edit');
        $this->model_setting_event->deleteEventByCode('category_menu_visibility.catalog.menu.filter');
        
        // Category Form
        $this->model_setting_event->addEvent([
            'code'        => 'category_menu_visibility.category.form',
            'description' => 'Adds the "Show in Menu" option to the category form.',
            'trigger'     => 'admin/view/catalog/category_form/after',
            'action'      => 'extension/category_menu_visibility/module/category_menu_visibility.injectCategoryForm',
            'status'      => 1,
            'sort_order'  => 0
        ]);
        
        // Add Category
        $this->model_setting_event->addEvent([
            'code'        => 'category_menu_visibility.category.add',
            'description' => 'Save menu visibility after creating a category.',
            'trigger'     => 'admin/model/catalog/category.addCategory/after',
            'action'      => 'extension/category_menu_visibility/module/category_menu_visibility.saveCategory',
            'status'      => 1,
            'sort_order'  => 0
        ]);
        
        // Edit Category
        $this->model_setting_event->addEvent([
            'code'        => 'category_menu_visibility.category.edit',
            'description' => 'Save menu visibility after updating a category.',
            'trigger'     => 'admin/model/catalog/category.editCategory/after',
            'action'      => 'extension/category_menu_visibility/module/category_menu_visibility.saveCategory',
            'status'      => 1,
            'sort_order'  => 0
        ]);
        
        // Frontend Menu
        $this->model_setting_event->addEvent([
            'code'        => 'category_menu_visibility.catalog.menu.filter',
            'description' => 'Hide categories from the frontend menu.',
            'trigger'     => 'catalog/view/common/menu/before',
            'action'      => 'extension/category_menu_visibility/module/category_menu_visibility.filterMenu',
            'status'      => 1,
            'sort_order'  => 0
        ]);
    }
    
    /**
     * Uninstall
     */
    public function uninstall(): void
    {
        $this->load->model('setting/event');
        
        $this->model_setting_event->deleteEventByCode('category_menu_visibility.category.form');
        $this->model_setting_event->deleteEventByCode('category_menu_visibility.category.add');
        $this->model_setting_event->deleteEventByCode('category_menu_visibility.category.edit');
        $this->model_setting_event->deleteEventByCode('category_menu_visibility.catalog.menu.filter');
        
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
     * Get Category Menu Visibility
     */
    public function getCategoryMenuVisibility(int $category_id): array
    {
        $query = $this->db->query("
            SELECT `mega_menu_status`
            FROM `" . DB_PREFIX . "category`
            WHERE `category_id` = '" . (int)$category_id . "'
        ");
        
        return $query->row;
    }
    
    /**
     * Save Category Menu Visibility
     */
    public function saveCategoryMenuVisibility(int $category_id, array $data): void
    {
        $this->db->query("
            UPDATE `" . DB_PREFIX . "category`
            SET `mega_menu_status` = '" . (int)!empty($data['mega_menu_status']) . "'
            WHERE `category_id` = '" . (int)$category_id . "'
        ");
    }
}

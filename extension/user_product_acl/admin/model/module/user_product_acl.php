<?php

namespace Opencart\Admin\Model\Extension\UserProductAcl\Module;

class UserProductAcl extends \Opencart\System\Engine\Model {

    public function install(): void {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "user_product_acl` (
                `user_id`       INT(11)     NOT NULL,
                `resource_type` VARCHAR(32) NOT NULL,
                `mode`          ENUM('none','all','specific','all_except') NOT NULL DEFAULT 'none',
                `can_create`    TINYINT(1)  NOT NULL DEFAULT 0,
                `can_read`      TINYINT(1)  NOT NULL DEFAULT 0,
                `can_update`    TINYINT(1)  NOT NULL DEFAULT 0,
                `can_delete`    TINYINT(1)  NOT NULL DEFAULT 0,
                PRIMARY KEY (`user_id`, `resource_type`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "user_product_acl_exception` (
                `id`            INT(11)     NOT NULL AUTO_INCREMENT,
                `user_id`       INT(11)     NOT NULL,
                `resource_type` VARCHAR(32) NOT NULL,
                `resource_id`   INT(11)     NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_user_resource` (`user_id`, `resource_type`, `resource_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        $this->registerEvents();
    }

    public function uninstall(): void {
        $this->db->query("DROP TABLE IF EXISTS `" . DB_PREFIX . "user_product_acl`");
        $this->db->query("DROP TABLE IF EXISTS `" . DB_PREFIX . "user_product_acl_exception`");

        foreach ($this->eventCodes() as $code) {
            $this->db->query("DELETE FROM `" . DB_PREFIX . "event` WHERE `code` = '" . $this->db->escape($code) . "'");
        }
    }

    private function registerEvents(): void {
        $events = [
            'user_product_acl_inject_tab' => [
                'trigger' => 'admin/view/user/user_form/after',
                'action'  => 'extension/user_product_acl/acl/user_acl.injectTab',
            ],
            'user_product_acl_on_user_add' => [
                'trigger' => 'admin/model/user/user.addUser/after',
                'action'  => 'extension/user_product_acl/acl/user_acl.onUserAdd',
            ],
            'user_product_acl_on_user_edit' => [
                'trigger' => 'admin/model/user/user.editUser/after',
                'action'  => 'extension/user_product_acl/acl/user_acl.onUserEdit',
            ],
            'user_product_acl_gate_product' => [
                'trigger' => 'admin/controller/catalog/product',
                'action'  => 'extension/user_product_acl/acl/user_acl.gateProduct',
            ],
            'user_product_acl_filter_products' => [
                'trigger' => 'admin/model/catalog/product.getProducts/after',
                'action'  => 'extension/user_product_acl/acl/user_acl.filterProducts',
            ],
            'user_product_acl_filter_products_count' => [
                'trigger' => 'admin/model/catalog/product.getTotalProducts/after',
                'action'  => 'extension/user_product_acl/acl/user_acl.filterProductsCount',
            ],
        ];

        foreach ($events as $code => $evt) {
            $this->db->query("DELETE FROM `" . DB_PREFIX . "event` WHERE `code` = '" . $this->db->escape($code) . "'");
            $this->db->query("
                INSERT INTO `" . DB_PREFIX . "event`
                    (`code`, `description`, `trigger`, `action`, `status`, `sort_order`)
                VALUES
                    ('" . $this->db->escape($code) . "', '',
                     '" . $this->db->escape($evt['trigger']) . "',
                     '" . $this->db->escape($evt['action'])  . "',
                     1, 0)
            ");
        }
    }

    private function eventCodes(): array {
        return [
            'user_product_acl_inject_tab',
            'user_product_acl_on_user_add',
            'user_product_acl_on_user_edit',
            'user_product_acl_gate_product',
            'user_product_acl_filter_products',
            'user_product_acl_filter_products_count',
        ];
    }
}

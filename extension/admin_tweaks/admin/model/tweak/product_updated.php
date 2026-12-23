<?php

namespace Opencart\Admin\Model\Extension\AdminTweaks\Tweak;

/**
 * One row per product: the admin user who last added/edited it.
 * The time itself comes from core oc_product.date_modified.
 */
class ProductUpdated extends \Opencart\System\Engine\Model {

    public function install(): void {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "admin_tweaks_product_update` (
                `product_id`    INT(11) NOT NULL,
                `user_id`       INT(11) NOT NULL DEFAULT '0' COMMENT 'oc_user.user_id',
                `date_modified` DATETIME NOT NULL,
                PRIMARY KEY (`product_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    public function addLog(int $product_id, int $user_id): void {
        $this->db->query("INSERT INTO `" . DB_PREFIX . "admin_tweaks_product_update` SET `product_id` = '" . (int)$product_id . "', `user_id` = '" . (int)$user_id . "', `date_modified` = NOW() ON DUPLICATE KEY UPDATE `user_id` = VALUES(`user_id`), `date_modified` = VALUES(`date_modified`)");
    }

    public function deleteLog(int $product_id): void {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "admin_tweaks_product_update` WHERE `product_id` = '" . (int)$product_id . "'");
    }

    /**
     * Last updater per product, keyed by product_id.
     */
    public function getLogs(array $product_ids): array {
        $product_ids = array_unique(array_filter(array_map('intval', $product_ids)));

        if (!$product_ids) {
            return [];
        }

        $query = $this->db->query("SELECT `l`.`product_id`, `l`.`user_id`, `u`.`username`, `u`.`firstname`, `u`.`lastname` FROM `" . DB_PREFIX . "admin_tweaks_product_update` `l` LEFT JOIN `" . DB_PREFIX . "user` `u` ON (`u`.`user_id` = `l`.`user_id`) WHERE `l`.`product_id` IN (" . implode(',', $product_ids) . ")");

        $logs = [];

        foreach ($query->rows as $row) {
            $logs[(int)$row['product_id']] = [
                'username'  => (string)$row['username'],
                'firstname' => (string)$row['firstname'],
                'lastname'  => (string)$row['lastname'],
            ];
        }

        return $logs;
    }
}

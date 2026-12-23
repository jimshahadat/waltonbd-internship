<?php

namespace Opencart\Admin\Model\Extension\WaltonbdEta\Eta;

/**
 * Walton ETA History - Model Manager list (DB-managed).
 *
 * The "Model Manager" ETA form dropdown is populated from oc_eta_model_manager
 * (in OC3 this was a hardcoded PHP array). getEnabledManagers() is what the ETA
 * form will call; the rest is the admin CRUD backing.
 */
class EtaModelManager extends \Opencart\System\Engine\Model {
    public function addManager(array $data): int {
        $this->db->query("
            INSERT INTO `" . DB_PREFIX . "eta_model_manager` SET
                `emp_id`              = '" . $this->db->escape((string)$data['emp_id']) . "',
                `name`                = '" . $this->db->escape((string)$data['name']) . "',
                `emp_email`           = '" . $this->db->escape((string)($data['emp_email'] ?? '')) . "',
                `notification_emails` = '" . $this->db->escape((string)($data['notification_emails'] ?? '')) . "',
                `product_group`       = '" . $this->db->escape((string)$data['product_group']) . "',
                `status`              = '" . (int)$data['status'] . "',
                `sort_order`          = '" . (int)$data['sort_order'] . "',
                `date_added`          = NOW(),
                `date_modified`       = NOW()
        ");

        return $this->db->getLastId();
    }

    public function editManager(int $manager_id, array $data): void {
        $this->db->query("
            UPDATE `" . DB_PREFIX . "eta_model_manager` SET
                `emp_id`              = '" . $this->db->escape((string)$data['emp_id']) . "',
                `name`                = '" . $this->db->escape((string)$data['name']) . "',
                `emp_email`           = '" . $this->db->escape((string)($data['emp_email'] ?? '')) . "',
                `notification_emails` = '" . $this->db->escape((string)($data['notification_emails'] ?? '')) . "',
                `product_group`       = '" . $this->db->escape((string)$data['product_group']) . "',
                `status`              = '" . (int)$data['status'] . "',
                `sort_order`          = '" . (int)$data['sort_order'] . "',
                `date_modified`       = NOW()
            WHERE `manager_id` = '" . (int)$manager_id . "'
        ");
    }

    public function deleteManager(int $manager_id): void {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "eta_model_manager` WHERE `manager_id` = '" . (int)$manager_id . "'");
    }

    public function getManager(int $manager_id): array {
        $query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "eta_model_manager` WHERE `manager_id` = '" . (int)$manager_id . "'");

        return $query->row;
    }

    public function getManagers(array $data = []): array {
        $sql = "SELECT * FROM `" . DB_PREFIX . "eta_model_manager`";

        $sort_data = ['name', 'emp_id', 'product_group', 'status', 'sort_order'];

        if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
            $sql .= " ORDER BY `" . $data['sort'] . "`";
        } else {
            $sql .= " ORDER BY `sort_order`";
        }

        if (isset($data['order']) && ($data['order'] == 'DESC')) {
            $sql .= " DESC";
        } else {
            $sql .= " ASC";
        }

        if (isset($data['start']) || isset($data['limit'])) {
            if ($data['start'] < 0) {
                $data['start'] = 0;
            }

            if ($data['limit'] < 1) {
                $data['limit'] = 20;
            }

            $sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
        }

        $query = $this->db->query($sql);

        return $query->rows;
    }

    public function getTotalManagers(): int {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "eta_model_manager`");

        return (int)$query->row['total'];
    }

    /**
     * Active managers for the ETA form dropdown (status = 1).
     */
    public function getEnabledManagers(): array {
        $query = $this->db->query("
            SELECT `manager_id`, `emp_id`, `name`, `product_group`
            FROM `" . DB_PREFIX . "eta_model_manager`
            WHERE `status` = '1'
            ORDER BY `sort_order` ASC, `name` ASC
        ");

        return $query->rows;
    }
}

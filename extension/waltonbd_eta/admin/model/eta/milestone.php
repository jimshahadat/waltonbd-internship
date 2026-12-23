<?php

namespace Opencart\Admin\Model\Extension\WaltonbdEta\Eta;

class Milestone extends \Opencart\System\Engine\Model {
    public function getMilestones(int $product_id): array {
        $query = $this->db->query("
            SELECT
                m.*,
                DATE_FORMAT(m.start_date, '%d-%b-%y') AS start_date_format,
                DATE_FORMAT(m.finish_date, '%d-%b-%y') AS finish_date_format,
                DATE_FORMAT(m.created_at, '%d-%b-%y %h:%i:%p') AS created_at_format,
                u.firstname,
                u.lastname
            FROM `" . DB_PREFIX . "product_milestone` m
            LEFT JOIN `" . DB_PREFIX . "user` u ON u.user_id = m.action_by
            WHERE m.product_id = '" . (int)$product_id . "' AND m.status = '1'
            ORDER BY m.id ASC
        ");

        return $query->rows;
    }

    public function addMilestone(array $data): int {
        $action_by = (int)($this->session->data['user_id'] ?? 0);

        // Duration is always computed from dates server-side.
        $start  = new \DateTime((string)$data['start_date']);
        $finish = new \DateTime((string)$data['finish_date']);
        $duration = (int)$start->diff($finish)->days;

        $this->db->query("
            INSERT INTO `" . DB_PREFIX . "product_milestone` SET
                `product_id`  = '" . (int)$data['product_id'] . "',
                `task_name`   = '" . $this->db->escape((string)$data['task_name']) . "',
                `duration`    = '" . $duration . "',
                `start_date`  = '" . $this->db->escape((string)$data['start_date']) . "',
                `finish_date` = '" . $this->db->escape((string)$data['finish_date']) . "',
                `remarks`     = '" . $this->db->escape((string)($data['remarks'] ?? '')) . "',
                `action_by`   = '" . (int)$action_by . "',
                `created_at`  = NOW()
        ");

        return $this->db->getLastId();
    }

    public function getLastFinishDate(int $product_id): string {
        $query = $this->db->query("
            SELECT `finish_date`
            FROM `" . DB_PREFIX . "product_milestone`
            WHERE `product_id` = '" . (int)$product_id . "' AND `status` = '1'
            ORDER BY `id` DESC
            LIMIT 1
        ");

        return $query->num_rows ? (string)$query->row['finish_date'] : '';
    }
}

<?php

namespace Opencart\Catalog\Model\Extension\WaltonbdEta\Cron;

/**
 * ETA Expiry Alert - data layer.
 *
 * Finds products whose ETA date falls exactly N days from today
 * (one check per threshold in $days_array), groups them by the
 * admin user who created the latest ETA entry, and tracks sent
 * emails so the same alert is never sent twice.
 */
class EtaAlert extends \Opencart\System\Engine\Model {
    /**
     * Products whose eta_date = TODAY + $days, that have not yet
     * had an alert logged for this (product, days_before, eta_date) triple.
     *
     * Returns rows keyed by user_id so the controller can group per user:
     * [
     *   user_id => [
     *     'user'     => [ firstname, lastname, email ],
     *     'products' => [ [...product row...], ... ]
     *   ]
     * ]
     */
    /**
     * Returns products expiring in exactly $days grouped by a unique recipient set.
     * Recipients = Model Manager emp_email + notification_emails from the last ETA row's manager.
     * Key is a hash of the recipient list so multiple products with the same manager go in one email.
     */
    public function getExpiringByUser(int $days): array {
        $query = $this->db->query("
            SELECT
                h.product_id,
                h.action_by AS user_id,
                h.eta_date,
                h.eta_status,
                h.model_manager,
                pd.name AS product_name,
                p.model,
                DATE_FORMAT(h.eta_date, '%d %b, %Y') AS eta_date_format,
                mm.name                AS manager_name,
                mm.emp_email           AS manager_email,
                mm.notification_emails AS notification_emails
            FROM `" . DB_PREFIX . "product_eta_history` h
            INNER JOIN `" . DB_PREFIX . "product` p ON p.product_id = h.product_id
            LEFT JOIN `" . DB_PREFIX . "product_description` pd
                   ON pd.product_id = h.product_id AND pd.language_id = 1
            LEFT JOIN `" . DB_PREFIX . "eta_model_manager` mm ON mm.name = h.model_manager
            WHERE h.status = '1'
              AND h.eta_date = DATE_ADD(CURDATE(), INTERVAL " . (int)$days . " DAY)
              AND h.id = (
                    SELECT MAX(h2.id)
                    FROM `" . DB_PREFIX . "product_eta_history` h2
                    WHERE h2.product_id = h.product_id AND h2.status = '1'
              )
              AND NOT EXISTS (
                    SELECT 1 FROM `" . DB_PREFIX . "eta_email_log` l
                    WHERE l.product_id = h.product_id
                      AND l.days_before = " . (int)$days . "
                      AND l.eta_date    = h.eta_date
              )
        ");

        $grouped = [];

        foreach ($query->rows as $row) {
            // Build recipient list: manager emp_email + notification_emails
            $recipients = [];

            if (!empty($row['manager_email'])) {
                $recipients[] = trim($row['manager_email']);
            }

            if (!empty($row['notification_emails'])) {
                foreach (explode(',', $row['notification_emails']) as $e) {
                    $e = trim($e);
                    if ($e && !in_array($e, $recipients)) {
                        $recipients[] = $e;
                    }
                }
            }

            if (empty($recipients)) {
                continue; // no recipients configured, skip
            }

            $key = md5(implode(',', $recipients));

            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'user'       => [
                        'name'       => $row['manager_name'] ?: 'Manager',
                        'recipients' => $recipients,
                    ],
                    'user_id'    => (int)$row['user_id'],
                    'products'   => []
                ];
            }

            $grouped[$key]['products'][] = [
                'product_id'      => (int)$row['product_id'],
                'product_name'    => $row['product_name'] ?: $row['model'],
                'model'           => $row['model'],
                'eta_date'        => $row['eta_date'],
                'eta_date_format' => $row['eta_date_format'],
                'eta_status'      => $row['eta_status'],
            ];
        }

        return $grouped;
    }

    /**
     * Record that an alert has been sent so it is never resent.
     */
    public function logSent(int $product_id, int $user_id, int $days, string $eta_date): void {
        $this->db->query("
            INSERT IGNORE INTO `" . DB_PREFIX . "eta_email_log`
                (`product_id`, `user_id`, `days_before`, `eta_date`, `sent_at`)
            VALUES
                ('" . (int)$product_id . "', '" . (int)$user_id . "',
                 '" . (int)$days . "', '" . $this->db->escape($eta_date) . "', NOW())
        ");
    }
}

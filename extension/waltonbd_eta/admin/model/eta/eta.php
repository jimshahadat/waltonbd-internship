<?php

namespace Opencart\Admin\Model\Extension\WaltonbdEta\Eta;

/**
 * Walton ETA History - admin data layer.
 *
 * Ports the OC3 admin/model/catalog/eta.php behaviour to OC4.1:
 *   - showEtaHistory(): active rows ASC (oldest..newest) joined to oc_user for
 *     the "Updated By" name; the newest row is used by the form to auto-fill.
 *   - addEtaHistory(): insert a new log row (action_by = current admin user),
 *     then recompute and store oc_product.eta_details so the storefront box can
 *     render entryDate/etaDate without a join (matches the OC3 event flow, done
 *     inline here instead of via a separate after-event).
 */
class Eta extends \Opencart\System\Engine\Model {
    /**
     * All active entries for a product, oldest first. Used only for computing
     * entryDate (first) / etaDate (last).
     */
    public function getEtaDetailsOnly(int $product_id): array {
        $query = $this->db->query("
            SELECT `created_at`, `eta_date`, `eta_visibility`
            FROM `" . DB_PREFIX . "product_eta_history`
            WHERE `product_id` = '" . (int)$product_id . "' AND `status` = '1'
            ORDER BY `created_at` ASC
        ");

        return $query->rows;
    }

    /**
     * Full history for the admin ETA tab, newest first (DESC), with the acting
     * user's name and pre-formatted dates. The controller's formatHistories()
     * picks the last element (newest) for auto-fill; DESC order means that is
     * still index [0] after reversal — controller reverses before auto-fill.
     */
    public function showEtaHistory(int $product_id): array {
        $query = $this->db->query("
            SELECT
                h.*,
                DATE_FORMAT(h.created_at, '%d-%b-%y %h:%i:%p') AS created_at_format,
                DATE_FORMAT(h.eta_date, '%d-%b-%y') AS eta_date_format,
                u.firstname,
                u.lastname
            FROM `" . DB_PREFIX . "product_eta_history` h
            LEFT JOIN `" . DB_PREFIX . "user` u ON (u.user_id = h.action_by)
            WHERE h.product_id = '" . (int)$product_id . "' AND h.status = '1'
            ORDER BY h.created_at DESC, h.id DESC
        ");

        return $query->rows;
    }

    /**
     * Insert a new ETA entry, then refresh the product's cached eta_details.
     */
    public function addEtaHistory(array $data): int {
        $action_by = (int)($this->session->data['user_id'] ?? 0);

        $this->db->query("
            INSERT INTO `" . DB_PREFIX . "product_eta_history` SET
                `product_id`              = '" . (int)$data['product_id'] . "',
                `title`                   = '" . $this->db->escape((string)$data['eta_title']) . "',
                `model_manager`           = '" . $this->db->escape((string)$data['eta_model_manager']) . "',
                `inform_by`               = '" . $this->db->escape((string)$data['eta_inform_by']) . "',
                `proposed_by`             = '" . $this->db->escape((string)$data['eta_proposed_by']) . "',
                `eta_date`                = '" . $this->db->escape((string)$data['eta_date']) . "',
                `eta_mode`                = '" . $this->db->escape((string)$data['eta_mode']) . "',
                `eta_reference_sample`    = '" . $this->db->escape((string)$data['eta_reference_sample']) . "',
                `eta_price_range`         = '" . $this->db->escape((string)$data['eta_price_range']) . "',
                `eta_manufacturing_parts` = '" . $this->db->escape((string)$data['eta_manufacturing_parts']) . "',
                `eta_description`         = '" . $this->db->escape((string)$data['eta_description']) . "',
                `eta_import_parts`        = '" . $this->db->escape((string)$data['eta_import_parts']) . "',
                `eta_local_parts`         = '" . $this->db->escape((string)$data['eta_local_parts']) . "',
                `eta_additional_note`     = '" . $this->db->escape((string)$data['eta_additional_note']) . "',
                `reason`                  = '" . $this->db->escape((string)$data['eta_reason']) . "',
                `eta_visibility`          = '" . (int)$data['eta_visibility'] . "',
                `eta_status`              = '" . $this->db->escape((string)$data['eta_status']) . "',
                `action_by`               = '" . (int)$action_by . "',
                `created_at`              = NOW(),
                `updated_at`              = NOW()
        ");

        $id = $this->db->getLastId();

        $this->refreshProductEtaDetails((int)$data['product_id']);

        return $id;
    }

    /**
     * Recompute oc_product.eta_details from the current history:
     *   entryDate = first entry's created date, etaDate = latest entry's ETA date.
     * Only stored when the latest entry is set to visible (matches OC3).
     */
    public function refreshProductEtaDetails(int $product_id): void {
        $rows = $this->getEtaDetailsOnly($product_id);

        $eta_details = null;

        if ($rows) {
            $first = reset($rows);
            $last = end($rows);

            $entry_date = date('d M, Y', strtotime((string)$first['created_at']));
            $eta_date = date('d M, Y', strtotime((string)$last['eta_date']));

            if ((int)$last['eta_visibility'] === 1) {
                $eta_details = json_encode([
                    'entryDate' => $entry_date,
                    'etaDate'   => $eta_date
                ]);
            }
        }

        if ($eta_details === null) {
            $this->db->query("
                UPDATE `" . DB_PREFIX . "product`
                SET `eta_details` = NULL, `date_modified` = NOW()
                WHERE `product_id` = '" . (int)$product_id . "'
            ");
        } else {
            $this->db->query("
                UPDATE `" . DB_PREFIX . "product`
                SET `eta_details` = '" . $this->db->escape($eta_details) . "', `date_modified` = NOW()
                WHERE `product_id` = '" . (int)$product_id . "'
            ");
        }
    }
}

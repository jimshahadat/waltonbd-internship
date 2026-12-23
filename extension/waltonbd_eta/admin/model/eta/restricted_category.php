<?php

namespace Opencart\Admin\Model\Extension\WaltonbdEta\Eta;

/**
 * Walton ETA History - Restricted (upcoming) category list.
 *
 * Which storefront categories are "restricted": their pages are hidden from the
 * public and only visible to admin users who have been granted access. In OC3
 * this was a hardcoded PHP array (RESTRICTED_CATEGORIES); here it is DB-managed
 * in oc_eta_restricted_category. The storefront gate (Step 6b) reads
 * getEnabledCategoryIds().
 */
class RestrictedCategory extends \Opencart\System\Engine\Model {
    public function addCategory(int $category_id): void {
        // Unique key on category_id makes this idempotent.
        $this->db->query("
            INSERT IGNORE INTO `" . DB_PREFIX . "eta_restricted_category` SET
                `category_id` = '" . (int)$category_id . "',
                `status`      = '1',
                `date_added`  = NOW()
        ");
    }

    public function deleteCategory(int $category_id): void {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "eta_restricted_category` WHERE `category_id` = '" . (int)$category_id . "'");
    }

    /**
     * Current restricted categories with a readable name for the admin list.
     */
    public function getCategories(): array {
        $language_id = (int)$this->config->get('config_language_id');

        $query = $this->db->query("
            SELECT r.`eta_restricted_category_id`, r.`category_id`, r.`status`,
                   cd.`name`
            FROM `" . DB_PREFIX . "eta_restricted_category` r
            LEFT JOIN `" . DB_PREFIX . "category_description` cd
                ON (cd.`category_id` = r.`category_id` AND cd.`language_id` = '" . $language_id . "')
            ORDER BY cd.`name` ASC
        ");

        return $query->rows;
    }

    /**
     * Full category path name (e.g. "Electrical Appliances Upcoming > Fan"),
     * so the admin can tell nested categories apart.
     */
    public function getCategoryPath(int $category_id): string {
        $language_id = (int)$this->config->get('config_language_id');

        $query = $this->db->query("
            SELECT cp.`path_id`, cd.`name`
            FROM `" . DB_PREFIX . "category_path` cp
            LEFT JOIN `" . DB_PREFIX . "category_description` cd
                ON (cd.`category_id` = cp.`path_id` AND cd.`language_id` = '" . $language_id . "')
            WHERE cp.`category_id` = '" . (int)$category_id . "'
            ORDER BY cp.`level` ASC
        ");

        $names = [];

        foreach ($query->rows as $row) {
            $names[] = $row['name'];
        }

        return implode(' > ', $names);
    }

    /**
     * Enabled restricted category IDs - used by the storefront gate and the
     * per-user access field.
     */
    public function getEnabledCategoryIds(): array {
        $query = $this->db->query("
            SELECT `category_id`
            FROM `" . DB_PREFIX . "eta_restricted_category`
            WHERE `status` = '1'
        ");

        return array_map('intval', array_column($query->rows, 'category_id'));
    }
}

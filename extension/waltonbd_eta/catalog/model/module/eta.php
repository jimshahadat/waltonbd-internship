<?php

namespace Opencart\Catalog\Model\Extension\WaltonbdEta\Module;

/**
 * Walton ETA History - storefront data layer.
 *
 * getHistory() returns the active trail newest -> oldest (row 0 is the current
 * state, used for the info box + the "is it visible" check). Joined to oc_user
 * for the "Last Update" name, with pre-formatted dates for display.
 */
class Eta extends \Opencart\System\Engine\Model {
    public function getMilestones(int $product_id): array {
        $query = $this->db->query("
            SELECT
                m.task_name,
                m.duration,
                m.remarks,
                DATE_FORMAT(m.start_date, '%d-%b-%y') AS start_date_format,
                DATE_FORMAT(m.finish_date, '%d-%b-%y') AS finish_date_format
            FROM `" . DB_PREFIX . "product_milestone` m
            WHERE m.product_id = '" . (int)$product_id . "' AND m.status = '1'
            ORDER BY m.id ASC
        ");

        return $query->rows;
    }

    public function getHistory(int $product_id): array {
        $query = $this->db->query("
            SELECT
                h.*,
                DATE_FORMAT(h.created_at, '%d-%b-%y %h:%i:%p') AS created_at_format,
                DATE_FORMAT(h.eta_date, '%d %b, %Y') AS eta_date_format,
                DATE_FORMAT(h.created_at, '%d %b, %Y') AS entry_date_format,
                u.firstname,
                u.lastname
            FROM `" . DB_PREFIX . "product_eta_history` h
            LEFT JOIN `" . DB_PREFIX . "user` u ON (u.user_id = h.action_by)
            WHERE h.product_id = '" . (int)$product_id . "'
              AND h.status = '1'
            ORDER BY h.created_at DESC, h.id DESC
        ");

        return $query->rows;
    }

    // ---- Access control (Step 6b) --------------------------------------

    /**
     * Category IDs currently flagged as restricted (upcoming).
     */
    public function getEnabledRestrictedCategoryIds(): array {
        $query = $this->db->query("
            SELECT `category_id`
            FROM `" . DB_PREFIX . "eta_restricted_category`
            WHERE `status` = '1'
        ");

        return array_map('intval', array_column($query->rows, 'category_id'));
    }

    /**
     * A category plus all of its ancestors (so a restricted parent also gates
     * its children).
     */
    public function getCategoryAncestors(int $category_id): array {
        $query = $this->db->query("
            SELECT `path_id`
            FROM `" . DB_PREFIX . "category_path`
            WHERE `category_id` = '" . (int)$category_id . "'
        ");

        $ids = array_map('intval', array_column($query->rows, 'path_id'));

        // Always include the category itself, even if it has no path rows.
        $ids[] = (int)$category_id;

        return array_values(array_unique($ids));
    }

    /**
     * Category IDs a product belongs to.
     */
    public function getProductCategoryIds(int $product_id): array {
        $query = $this->db->query("
            SELECT `category_id`
            FROM `" . DB_PREFIX . "product_to_category`
            WHERE `product_id` = '" . (int)$product_id . "'
        ");

        return array_map('intval', array_column($query->rows, 'category_id'));
    }

    /**
     * The restricted categories an admin user is allowed to view, and whether
     * that user is currently active. Returns [] if the user is missing/inactive.
     */
    public function getUserRestrictedCategories(int $user_id): array {
        $query = $this->db->query("
            SELECT `restricted_category`
            FROM `" . DB_PREFIX . "user`
            WHERE `user_id` = '" . (int)$user_id . "' AND `status` = '1'
        ");

        if (!$query->num_rows || empty($query->row['restricted_category'])) {
            return [];
        }

        $decoded = json_decode((string)$query->row['restricted_category'], true);

        return is_array($decoded) ? array_map('intval', $decoded) : [];
    }

    /**
     * Read the shared bridge secret (created at install).
     */
    public function getBridgeSecret(): string {
        $query = $this->db->query("
            SELECT `value`
            FROM `" . DB_PREFIX . "setting`
            WHERE `store_id` = '0' AND `code` = 'module_waltonbd_eta' AND `key` = 'waltonbd_eta_secret'
            LIMIT 1
        ");

        return $query->num_rows ? (string)$query->row['value'] : '';
    }

    // ---- Access-control helpers (Step 6) ------------------------------

    /**
     * Restricted categories plus ALL their descendants.
     *
     * SQL equivalent:
     *   SELECT DISTINCT category_id FROM oc_category_path
     *   WHERE path_id IN (<restricted_ids>)
     *
     * Used by: menu filter (category gate), product filter.
     */
    public function getRestrictedCategoryTreeIds(): array {
        $restricted = $this->getEnabledRestrictedCategoryIds();

        return $restricted ? $this->descendantsOf($restricted) : [];
    }

    /**
     * All restricted product IDs.
     *
     * Rule: if a product belongs to ANY category in the restricted tree it is
     * treated as restricted everywhere — even if it also sits under a public
     * category (any-restricted rule, confirmed in Q2 verification).
     *
     * SQL equivalent:
     *   SELECT DISTINCT product_id FROM oc_product_to_category
     *   WHERE category_id IN (<restricted_tree>)
     */
    public function getRestrictedProductIds(): array {
        $tree = $this->getRestrictedCategoryTreeIds();

        return $tree ? $this->productsInCategories($tree) : [];
    }

    /**
     * Category IDs that should be VISIBLE to a user who has been granted a
     * specific set of restricted categories.
     *
     * Algorithm (ancestor walk-up, confirmed in verification):
     *   1. Start with the granted category IDs.
     *   2. Walk UP: add all ancestors of each granted category.
     *      This means granting PC(26) also lets the user see products that
     *      live on the parent Desktops(20), because PC's ancestor is Desktops.
     *   3. Walk DOWN: add all descendants of each granted category.
     *   4. Intersect with the restricted tree so only restricted categories
     *      are gated (public categories are always visible separately).
     *
     * SQL equivalent (ancestors):
     *   SELECT DISTINCT path_id FROM oc_category_path
     *   WHERE category_id IN (<granted_ids>)
     * SQL equivalent (descendants):
     *   SELECT DISTINCT category_id FROM oc_category_path
     *   WHERE path_id IN (<granted_ids>)
     */
    public function getAccessibleCategoryIds(array $granted_ids): array {
        if (!$granted_ids) {
            return [];
        }

        $granted_ids = array_values(array_unique(array_map('intval', $granted_ids)));

        // Walk up: ancestors of each granted category.
        $ancestor_query = $this->db->query("
            SELECT DISTINCT `path_id`
            FROM `" . DB_PREFIX . "category_path`
            WHERE `category_id` IN (" . implode(',', $granted_ids) . ")
        ");

        $ancestors = array_map('intval', array_column($ancestor_query->rows, 'path_id'));

        // Walk down: descendants of each granted category.
        $descendants = $this->descendantsOf($granted_ids);

        // Union: granted + ancestors + descendants.
        $all = array_values(array_unique(array_merge($granted_ids, $ancestors, $descendants)));

        return $all;
    }

    /**
     * Product IDs accessible to a user who can see the given category set.
     * Called by the controller after getAccessibleCategoryIds().
     */
    public function getProductsInCategories(array $category_ids): array {
        return $this->productsInCategories($category_ids);
    }

    // ---- Private helpers -----------------------------------------------

    /**
     * All categories that have any of the given IDs as an ancestor
     * (includes the given IDs themselves = descendants + self).
     *
     * SQL: SELECT DISTINCT category_id FROM oc_category_path
     *      WHERE path_id IN (<ids>)
     */
    private function descendantsOf(array $category_ids): array {
        $ids = array_values(array_filter(array_map('intval', $category_ids)));

        if (!$ids) {
            return [];
        }

        $query = $this->db->query("
            SELECT DISTINCT `category_id`
            FROM `" . DB_PREFIX . "category_path`
            WHERE `path_id` IN (" . implode(',', $ids) . ")
        ");

        return array_map('intval', array_column($query->rows, 'category_id'));
    }

    /**
     * SQL: SELECT DISTINCT product_id FROM oc_product_to_category
     *      WHERE category_id IN (<ids>)
     */
    private function productsInCategories(array $category_ids): array {
        $ids = array_values(array_filter(array_map('intval', $category_ids)));

        if (!$ids) {
            return [];
        }

        $query = $this->db->query("
            SELECT DISTINCT `product_id`
            FROM `" . DB_PREFIX . "product_to_category`
            WHERE `category_id` IN (" . implode(',', $ids) . ")
        ");

        return array_map('intval', array_column($query->rows, 'product_id'));
    }
}

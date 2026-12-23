<?php

namespace Opencart\Admin\Model\Extension\UserProductAcl\Acl;

class UserAcl extends \Opencart\System\Engine\Model {

    public function getAcl(int $user_id, string $resource_type): array {
        $query = $this->db->query("
            SELECT * FROM `" . DB_PREFIX . "user_product_acl`
            WHERE `user_id` = '" . (int)$user_id . "'
              AND `resource_type` = '" . $this->db->escape($resource_type) . "'
            LIMIT 1
        ");
        return $query->row ?: [];
    }

    public function getExceptions(int $user_id, string $resource_type): array {
        $query = $this->db->query("
            SELECT `resource_id` FROM `" . DB_PREFIX . "user_product_acl_exception`
            WHERE `user_id` = '" . (int)$user_id . "'
              AND `resource_type` = '" . $this->db->escape($resource_type) . "'
        ");
        return array_column($query->rows, 'resource_id');
    }

    public function saveAcl(int $user_id, string $resource_type, array $data): void {
        $mode       = in_array($data['mode'] ?? '', ['none', 'all', 'specific', 'all_except']) ? $data['mode'] : 'none';
        $can_create = isset($data['can_create']) ? 1 : 0;
        $can_read   = isset($data['can_read'])   ? 1 : 0;
        $can_update = isset($data['can_update']) ? 1 : 0;
        $can_delete = isset($data['can_delete']) ? 1 : 0;

        $this->db->query("
            INSERT INTO `" . DB_PREFIX . "user_product_acl`
                (`user_id`, `resource_type`, `mode`, `can_create`, `can_read`, `can_update`, `can_delete`)
            VALUES
                ('" . (int)$user_id . "', '" . $this->db->escape($resource_type) . "',
                 '" . $this->db->escape($mode) . "', '$can_create', '$can_read', '$can_update', '$can_delete')
            ON DUPLICATE KEY UPDATE
                `mode`       = VALUES(`mode`),
                `can_create` = VALUES(`can_create`),
                `can_read`   = VALUES(`can_read`),
                `can_update` = VALUES(`can_update`),
                `can_delete` = VALUES(`can_delete`)
        ");

        $this->db->query("
            DELETE FROM `" . DB_PREFIX . "user_product_acl_exception`
            WHERE `user_id` = '" . (int)$user_id . "'
              AND `resource_type` = 'product_category'
        ");
        if (!empty($data['category_access']) && is_array($data['category_access'])) {
            foreach (array_unique(array_map('intval', $data['category_access'])) as $cid) {
                if ($cid > 0) {
                    $this->db->query("
                        INSERT IGNORE INTO `" . DB_PREFIX . "user_product_acl_exception`
                            (`user_id`, `resource_type`, `resource_id`)
                        VALUES ('" . (int)$user_id . "', 'product_category', '" . (int)$cid . "')
                    ");
                }
            }
        }
    }

    public function deleteAclByUser(int $user_id): void {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "user_product_acl` WHERE `user_id` = '" . (int)$user_id . "'");
        $this->db->query("DELETE FROM `" . DB_PREFIX . "user_product_acl_exception` WHERE `user_id` = '" . (int)$user_id . "'");
    }

    public function isAllowed(int $user_id, string $resource_type, string $operation, int $resource_id = 0): bool {
        if ($resource_type !== 'product') {
            return true;
        }

        $acl  = $this->getAcl($user_id, 'product');
        $mode = $acl['mode'] ?? 'none';

        if (empty($acl) || $mode === 'none') {
            return false;
        }

        $op_col = 'can_' . $operation;
        if (!($acl[$op_col] ?? 0)) {
            return false;
        }

        if ($mode === 'all') {
            return true;
        }

        if ($resource_id <= 0) {
            return true;
        }

        $category_access_ids = $this->getExceptions($user_id, 'product_category');
        $in_category         = false;

        if (!empty($category_access_ids)) {
            $all_cat_ids = $this->getDescendantCategoryIds(array_map('intval', $category_access_ids));
            $in_category = $this->productBelongsToCategories($resource_id, $all_cat_ids);
        }

        if ($mode === 'specific') {
            return $in_category;
        }

        if ($mode === 'all_except') {
            return !$in_category;
        }

        return false;
    }

    public function getFilteredProducts(string $mode, array $category_access_ids, array $data): array {
        $lang_id = (int)$this->config->get('config_language_id');
        $where   = $this->buildProductWhere($mode, $category_access_ids, $data, $lang_id);

        $sort_map = [
            'pd.name'      => 'pd.`name`',
            'p.model'      => 'p.`model`',
            'p.quantity'   => 'p.`quantity`',
            'p.price'      => 'p.`price`',
            'p.status'     => 'p.`status`',
            'p.sort_order' => 'p.`sort_order`',
            'p.date_added' => 'p.`date_added`',
        ];
        $sort  = $sort_map[$data['sort'] ?? ''] ?? 'pd.`name`';
        $order = isset($data['order']) && strtoupper($data['order']) === 'DESC' ? 'DESC' : 'ASC';

        $sql = "SELECT DISTINCT p.`product_id`, pd.`name`, p.`image`, p.`model`, p.`quantity`,
                       p.`price`, p.`status`, p.`sort_order`, p.`date_added`, p.`date_modified`
                FROM `" . DB_PREFIX . "product` p
                LEFT JOIN `" . DB_PREFIX . "product_description` pd
                    ON (p.`product_id` = pd.`product_id` AND pd.`language_id` = '$lang_id')
                LEFT JOIN `" . DB_PREFIX . "product_to_category` p2c
                    ON p.`product_id` = p2c.`product_id`
                $where
                ORDER BY $sort $order";

        if (isset($data['start']) || isset($data['limit'])) {
            $start = max(0, (int)($data['start'] ?? 0));
            $limit = max(1, (int)($data['limit'] ?? 20));
            $sql  .= " LIMIT $start,$limit";
        }

        return $this->db->query($sql)->rows;
    }

    public function countFilteredProducts(string $mode, array $category_access_ids, array $data): int {
        $lang_id = (int)$this->config->get('config_language_id');
        $where   = $this->buildProductWhere($mode, $category_access_ids, $data, $lang_id);

        $sql = "SELECT COUNT(DISTINCT p.`product_id`) AS total
                FROM `" . DB_PREFIX . "product` p
                LEFT JOIN `" . DB_PREFIX . "product_description` pd
                    ON (p.`product_id` = pd.`product_id` AND pd.`language_id` = '$lang_id')
                LEFT JOIN `" . DB_PREFIX . "product_to_category` p2c
                    ON p.`product_id` = p2c.`product_id`
                $where";

        return (int)$this->db->query($sql)->row['total'];
    }

    private function buildProductWhere(string $mode, array $category_access_ids, array $data, int $lang_id): string {
        $conditions = [];

        if (!empty($data['filter_name'])) {
            $conditions[] = "pd.`name` LIKE '%" . $this->db->escape($data['filter_name']) . "%'";
        }
        if (!empty($data['filter_model'])) {
            $conditions[] = "p.`model` LIKE '%" . $this->db->escape($data['filter_model']) . "%'";
        }
        if (isset($data['filter_status']) && $data['filter_status'] !== '') {
            $conditions[] = "p.`status` = '" . (int)$data['filter_status'] . "'";
        }
        if (!empty($data['filter_manufacturer_id'])) {
            $conditions[] = "p.`manufacturer_id` = '" . (int)$data['filter_manufacturer_id'] . "'";
        }

        $all_cat_ids = !empty($category_access_ids)
            ? $this->getDescendantCategoryIds(array_map('intval', $category_access_ids))
            : [];

        $cat_ids = array_map('intval', $all_cat_ids);

        if ($mode === 'specific') {
            if ($cat_ids) {
                $conditions[] = "p2c.`category_id` IN (" . implode(',', $cat_ids) . ")";
            } else {
                $conditions[] = '1=0';
            }
        } elseif ($mode === 'all_except') {
            if ($cat_ids) {
                $conditions[] = "p.`product_id` NOT IN (
                    SELECT DISTINCT px.`product_id` FROM `" . DB_PREFIX . "product` px
                    LEFT JOIN `" . DB_PREFIX . "product_to_category` p2cx ON px.`product_id` = p2cx.`product_id`
                    WHERE p2cx.`category_id` IN (" . implode(',', $cat_ids) . ")
                )";
            }
        }

        return $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
    }

    public function getDescendantCategoryIds(array $category_ids): array {
        if (empty($category_ids)) {
            return [];
        }

        $all_ids    = array_map('intval', $category_ids);
        $to_process = $all_ids;

        $iterations = 0;
        while (!empty($to_process) && $iterations++ < 20) {
            $ids_str = implode(',', $to_process);
            $q = $this->db->query("
                SELECT `category_id` FROM `" . DB_PREFIX . "category`
                WHERE `parent_id` IN ($ids_str)
            ");
            $new_ids    = array_map('intval', array_column($q->rows, 'category_id'));
            $to_process = array_values(array_diff($new_ids, $all_ids));
            $all_ids    = array_merge($all_ids, $new_ids);
        }

        return array_unique($all_ids);
    }

    private function productBelongsToCategories(int $product_id, array $category_ids): bool {
        if (empty($category_ids)) {
            return false;
        }

        $ids_str = implode(',', array_map('intval', $category_ids));
        $q = $this->db->query("
            SELECT COUNT(*) AS c FROM `" . DB_PREFIX . "product_to_category`
            WHERE `product_id` = '" . (int)$product_id . "'
              AND `category_id` IN ($ids_str)
        ");

        return (int)$q->row['c'] > 0;
    }

    public function resolveCategoryNames(array $ids): array {
        if (!$ids) return [];

        $lang_id = (int)$this->config->get('config_language_id');
        $map     = [];

        foreach (array_map('intval', $ids) as $cid) {
            $map[$cid] = $this->buildCategoryBreadcrumb($cid, $lang_id);
        }

        return $map;
    }

    public function searchCategoriesWithBreadcrumb(string $keyword): array {
        $lang_id = (int)$this->config->get('config_language_id');

        $q = $this->db->query("
            SELECT c.`category_id`, cd.`name`
            FROM `" . DB_PREFIX . "category` c
            LEFT JOIN `" . DB_PREFIX . "category_description` cd
                ON c.`category_id` = cd.`category_id`
               AND cd.`language_id` = '$lang_id'
            WHERE cd.`name` LIKE '%" . $this->db->escape($keyword) . "%'
            ORDER BY cd.`name` ASC
            LIMIT 50
        ");

        $results = [];
        foreach ($q->rows as $row) {
            $results[] = [
                'category_id' => $row['category_id'],
                'name'        => $this->buildCategoryBreadcrumb((int)$row['category_id'], $lang_id),
            ];
        }

        usort($results, fn($a, $b) => strcmp($a['name'], $b['name']));

        return $results;
    }

    private function buildCategoryBreadcrumb(int $category_id, int $lang_id): string {
        $path      = [];
        $current   = $category_id;
        $max_depth = 10;

        while ($current > 0 && $max_depth-- > 0) {
            $q = $this->db->query("
                SELECT cd.`name`, c.`parent_id`
                FROM `" . DB_PREFIX . "category` c
                LEFT JOIN `" . DB_PREFIX . "category_description` cd
                    ON c.`category_id` = cd.`category_id`
                   AND cd.`language_id` = '$lang_id'
                WHERE c.`category_id` = '$current'
                LIMIT 1
            ");

            if (!$q->num_rows) break;

            array_unshift($path, $q->row['name']);
            $current = (int)$q->row['parent_id'];
        }

        return implode(' > ', $path);
    }
}

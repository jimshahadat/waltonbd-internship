<?php

namespace Opencart\Admin\Model\Extension\AdminTweaks\Tweak;

/**
 * Filtered versions of the core attribute / attribute group list queries.
 * Same SELECT, sort whitelist and paging as core; only the filter conditions are added.
 */
class AttributeFilter extends \Opencart\System\Engine\Model {

    public function getAttributes(array $data = []): array {
        $sql = "SELECT *, (SELECT `agd`.`name` FROM `" . DB_PREFIX . "attribute_group_description` `agd` WHERE `agd`.`attribute_group_id` = `a`.`attribute_group_id` AND `agd`.`language_id` = '" . (int)$this->config->get('config_language_id') . "') AS `attribute_group` FROM `" . DB_PREFIX . "attribute` `a` LEFT JOIN `" . DB_PREFIX . "attribute_description` `ad` ON (`a`.`attribute_id` = `ad`.`attribute_id`) WHERE `ad`.`language_id` = '" . (int)$this->config->get('config_language_id') . "'";

        $sql .= $this->attributeWhere($data);

        $sort_data = [
            'ad.name',
            'attribute_group',
            'a.sort_order'
        ];

        if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
            $sql .= " ORDER BY " . $data['sort'];
        } else {
            $sql .= " ORDER BY `attribute_group`, `ad`.`name`";
        }

        $sql .= (isset($data['order']) && $data['order'] == 'DESC') ? " DESC" : " ASC";

        return $this->db->query($sql . $this->limit($data))->rows;
    }

    public function getTotalAttributes(array $data = []): int {
        $query = $this->db->query("SELECT COUNT(*) AS `total` FROM `" . DB_PREFIX . "attribute` `a` LEFT JOIN `" . DB_PREFIX . "attribute_description` `ad` ON (`a`.`attribute_id` = `ad`.`attribute_id`) WHERE `ad`.`language_id` = '" . (int)$this->config->get('config_language_id') . "'" . $this->attributeWhere($data));

        return (int)$query->row['total'];
    }

    public function getAttributeGroups(array $data = []): array {
        $sql = "SELECT * FROM `" . DB_PREFIX . "attribute_group` `ag` LEFT JOIN `" . DB_PREFIX . "attribute_group_description` `agd` ON (`ag`.`attribute_group_id` = `agd`.`attribute_group_id`) WHERE `agd`.`language_id` = '" . (int)$this->config->get('config_language_id') . "'";

        $sql .= $this->nameWhere('agd', $data['filter_name'] ?? '');

        $sort_data = [
            'agd.name',
            'ag.sort_order'
        ];

        if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
            $sql .= " ORDER BY " . $data['sort'];
        } else {
            $sql .= " ORDER BY `agd`.`name`";
        }

        $sql .= (isset($data['order']) && $data['order'] == 'DESC') ? " DESC" : " ASC";

        return $this->db->query($sql . $this->limit($data))->rows;
    }

    public function getTotalAttributeGroups(array $data = []): int {
        $query = $this->db->query("SELECT COUNT(*) AS `total` FROM `" . DB_PREFIX . "attribute_group` `ag` LEFT JOIN `" . DB_PREFIX . "attribute_group_description` `agd` ON (`ag`.`attribute_group_id` = `agd`.`attribute_group_id`) WHERE `agd`.`language_id` = '" . (int)$this->config->get('config_language_id') . "'" . $this->nameWhere('agd', $data['filter_name'] ?? ''));

        return (int)$query->row['total'];
    }

    private function attributeWhere(array $data): string {
        $sql = $this->nameWhere('ad', $data['filter_name'] ?? '');

        if (!empty($data['filter_attribute_group_id'])) {
            $sql .= " AND `a`.`attribute_group_id` = '" . (int)$data['filter_attribute_group_id'] . "'";
        }

        return $sql;
    }

    /**
     * Name contains every typed word, in any order (same idea as the product name filter).
     */
    private function nameWhere(string $alias, string $filter_name): string {
        $words = array_filter(explode(' ', trim(preg_replace('/\s+/', ' ', $filter_name))));

        $sql = '';

        foreach ($words as $word) {
            $sql .= " AND LCASE(`" . $alias . "`.`name`) LIKE '%" . $this->db->escape(oc_strtolower($word)) . "%'";
        }

        return $sql;
    }

    private function limit(array $data): string {
        if (!isset($data['start']) && !isset($data['limit'])) {
            return '';
        }

        $start = max(0, (int)($data['start'] ?? 0));
        $limit = (int)($data['limit'] ?? 0);

        return " LIMIT " . $start . "," . ($limit < 1 ? 20 : $limit);
    }
}

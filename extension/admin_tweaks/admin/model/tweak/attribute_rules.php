<?php

namespace Opencart\Admin\Model\Extension\AdminTweaks\Tweak;

class AttributeRules extends \Opencart\System\Engine\Model {

    /**
     * Every attribute group name in a language: [['id' => .., 'name' => ..], ...]
     */
    public function getGroupNames(int $language_id): array {
        $query = $this->db->query("SELECT `attribute_group_id` AS `id`, `name` FROM `" . DB_PREFIX . "attribute_group_description` WHERE `language_id` = '" . (int)$language_id . "'");

        return $query->rows;
    }

    /**
     * Attribute names of one group in a language: [['id' => .., 'name' => ..], ...]
     */
    public function getAttributeNames(int $attribute_group_id, int $language_id): array {
        $query = $this->db->query("SELECT `a`.`attribute_id` AS `id`, `ad`.`name` FROM `" . DB_PREFIX . "attribute` `a` LEFT JOIN `" . DB_PREFIX . "attribute_description` `ad` ON (`a`.`attribute_id` = `ad`.`attribute_id`) WHERE `a`.`attribute_group_id` = '" . (int)$attribute_group_id . "' AND `ad`.`language_id` = '" . (int)$language_id . "'");

        return $query->rows;
    }

    /**
     * Current saved names of a group, keyed by language_id.
     */
    public function getGroupDescriptions(int $attribute_group_id): array {
        $query = $this->db->query("SELECT `language_id`, `name` FROM `" . DB_PREFIX . "attribute_group_description` WHERE `attribute_group_id` = '" . (int)$attribute_group_id . "'");

        return array_column($query->rows, 'name', 'language_id');
    }

    /**
     * Current saved group + names of an attribute: ['attribute_group_id' => .., 'names' => [language_id => name]]
     */
    public function getAttributeInfo(int $attribute_id): array {
        $query = $this->db->query("SELECT `attribute_group_id` FROM `" . DB_PREFIX . "attribute` WHERE `attribute_id` = '" . (int)$attribute_id . "'");

        if (!$query->num_rows) {
            return [];
        }

        $names = $this->db->query("SELECT `language_id`, `name` FROM `" . DB_PREFIX . "attribute_description` WHERE `attribute_id` = '" . (int)$attribute_id . "'");

        return [
            'attribute_group_id' => (int)$query->row['attribute_group_id'],
            'names'              => array_column($names->rows, 'name', 'language_id'),
        ];
    }
}

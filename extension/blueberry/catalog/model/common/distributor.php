<?php

namespace Opencart\Catalog\Model\Extension\Blueberry\Common;

class Distributor extends \Opencart\System\Engine\Model {

    public function getDistricts(): array {
        $sql = "SELECT DISTINCT district
                FROM `" . DB_PREFIX . "distributor_info`
                WHERE district IS NOT NULL
                AND district != ''
                ORDER BY district ASC";

        $query = $this->db->query($sql);

        return $query->rows;
    }

    public function getAreas(string $district): array {
        $sql = "SELECT DISTINCT thana
                FROM `" . DB_PREFIX . "distributor_info`
                WHERE district = '" . $this->db->escape($district) . "'
                AND thana IS NOT NULL
                AND thana != ''
                ORDER BY thana ASC";

        $query = $this->db->query($sql);

        return $query->rows;
    }

    public function getDistributors(string $district, string $thana): array {
        $sql = "SELECT
                    id,
                    name,
                    dist_type,
                    address,
                    mobile,
                    division,
                    district,
                    thana,
                    batch
                FROM `" . DB_PREFIX . "distributor_info`
                WHERE district = '" . $this->db->escape($district) . "'
                AND thana = '" . $this->db->escape($thana) . "'
                ORDER BY name ASC";

        $query = $this->db->query($sql);

        return $query->rows;
    }
}
<?php

namespace Opencart\Admin\Model\Extension\AdminTweaks\Tweak;

class UserStatus extends \Opencart\System\Engine\Model {

    public function getUser(int $user_id): array {
        $query = $this->db->query("SELECT `user_id`, `username`, `status` FROM `" . DB_PREFIX . "user` WHERE `user_id` = '" . (int)$user_id . "'");

        return $query->row;
    }

    public function editStatus(int $user_id, bool $status): void {
        $this->db->query("UPDATE `" . DB_PREFIX . "user` SET `status` = '" . (int)$status . "' WHERE `user_id` = '" . (int)$user_id . "'");
    }
}

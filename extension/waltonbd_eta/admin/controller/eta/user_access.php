<?php

namespace Opencart\Admin\Controller\Extension\WaltonbdEta\Eta;

/**
 * Walton ETA History - per-user restricted category access.
 *
 * Adds a "Restricted Access" tab to the admin User form listing the restricted
 * (upcoming) categories as checkboxes, and saves the selection into
 * oc_user.restricted_category (JSON of category IDs) when the user is saved.
 */
class UserAccess extends \Opencart\System\Engine\Controller {
    /**
     * Event: admin/view/user/user_form/after
     */
    public function injectUserField(string &$route, array &$data, mixed &$output): void {
        if (!is_string($output) || strpos($output, 'id="form-user"') === false) {
            return;
        }

        $this->load->language('extension/waltonbd_eta/eta/user_access');

        $this->load->model('extension/waltonbd_eta/eta/restricted_category');

        // Currently saved selection for this user (edit only).
        $user_id = isset($this->request->get['user_id']) ? (int)$this->request->get['user_id'] : 0;

        $selected = [];

        if ($user_id) {
            $row = $this->db->query("SELECT `restricted_category` FROM `" . DB_PREFIX . "user` WHERE `user_id` = '" . (int)$user_id . "'")->row;

            if (!empty($row['restricted_category'])) {
                $decoded = json_decode((string)$row['restricted_category'], true);

                if (is_array($decoded)) {
                    $selected = array_map('intval', $decoded);
                }
            }
        }

        // Available restricted categories (with readable path names).
        $categories = [];

        foreach ($this->model_extension_waltonbd_eta_eta_restricted_category->getCategories() as $c) {
            $path = $this->model_extension_waltonbd_eta_eta_restricted_category->getCategoryPath((int)$c['category_id']);

            $categories[] = [
                'category_id' => (int)$c['category_id'],
                'name'        => $path !== '' ? $path : $c['name'],
                'checked'     => in_array((int)$c['category_id'], $selected, true)
            ];
        }

        $field_data = [
            'categories' => $categories
        ];

        foreach ($this->language->all() as $k => $v) {
            $field_data[$k] = $v;
        }

        $pane = $this->load->view('extension/waltonbd_eta/eta/user_restricted_field', $field_data);

        $nav = '<li class="nav-item"><a href="#tab-eta-access" data-bs-toggle="tab" class="nav-link">' . $this->language->get('tab_restricted_access') . '</a></li>';

        // nav item before the Authorize tab; pane as first child of tab-content.
        $output = str_replace('<li class="nav-item"><a href="#tab-authorize"', $nav . '<li class="nav-item"><a href="#tab-authorize"', $output);
        $output = str_replace('<div class="tab-content">', '<div class="tab-content">' . $pane, $output);
    }

    /**
     * Event: admin/model/user/user.addUser/after
     * args = [data]; output = new user_id
     */
    public function saveUserAddAccess(string &$route, array &$args, mixed &$output): void {
        $this->persist((int)$output, $args[0] ?? []);
    }

    /**
     * Event: admin/model/user/user.editUser/after
     * args = [user_id, data]
     */
    public function saveUserEditAccess(string &$route, array &$args, mixed &$output): void {
        $this->persist((int)($args[0] ?? 0), $args[1] ?? []);
    }

    /**
     * Write the posted restricted_category selection onto the user row.
     */
    private function persist(int $user_id, array $data): void {
        if (!$user_id) {
            return;
        }

        $selected = [];

        if (!empty($data['restricted_category']) && is_array($data['restricted_category'])) {
            $selected = array_values(array_unique(array_map('intval', $data['restricted_category'])));
        }

        $this->db->query("
            UPDATE `" . DB_PREFIX . "user`
            SET `restricted_category` = '" . $this->db->escape(json_encode($selected)) . "'
            WHERE `user_id` = '" . (int)$user_id . "'
        ");
    }
}

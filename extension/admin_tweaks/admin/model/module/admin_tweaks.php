<?php

namespace Opencart\Admin\Model\Extension\AdminTweaks\Module;

/**
 * Admin Tweaks — tweak registry, settings and event sync
 */
class AdminTweaks extends \Opencart\System\Engine\Model {

    public const EVENT_PREFIX = 'admin_tweaks_';
    public const TWEAK_ROUTE  = 'extension/admin_tweaks/tweak/';

    private ?array $tweaks = null;

    /**
     * Discover every tweak in admin/controller/tweak/ and return its definition, keyed by tweak id.
     */
    public function getTweaks(): array {
        if ($this->tweaks !== null) {
            return $this->tweaks;
        }

        $this->tweaks = [];

        $files = glob(DIR_EXTENSION . 'admin_tweaks/admin/controller/tweak/*.php') ?: [];

        foreach ($files as $file) {
            $id = basename($file, '.php');

            if (!preg_match('/^[a-z0-9_]+$/', $id)) {
                continue;
            }

            $definition = $this->load->controller(self::TWEAK_ROUTE . $id . '.definition');

            if (!is_array($definition)) {
                $this->log->write('Admin Tweaks: tweak "' . $id . '" did not return a definition and was skipped.');

                continue;
            }

            $this->tweaks[$id] = $this->normalize($id, $definition);
        }

        uasort($this->tweaks, fn ($a, $b) => [$a['group'], $a['sort_order'], $a['title']] <=> [$b['group'], $b['sort_order'], $b['title']]);

        return $this->tweaks;
    }

    /**
     * Clean posted settings against the tweak definitions. Unknown tweaks and
     * unknown option keys are dropped; every value is cast to its field type.
     */
    public function sanitize(array $posted): array {
        $settings = [];

        foreach ($this->getTweaks() as $id => $tweak) {
            $input = isset($posted[$id]) && is_array($posted[$id]) ? $posted[$id] : [];

            $options = [];

            foreach ($tweak['fields'] as $key => $field) {
                $options[$key] = $this->sanitizeValue($field, $input['options'][$key] ?? null);
            }

            $settings[$id] = [
                'status'  => (int)!empty($input['status']),
                'options' => $options,
            ];
        }

        return $settings;
    }

    /**
     * Rebuild this extension's oc_event rows: one row per hook of every enabled tweak.
     */
    public function syncEvents(bool $status, array $settings): void {
        $this->deleteEvents();

        if (!$status) {
            return;
        }

        foreach ($this->getTweaks() as $id => $tweak) {
            if (empty($settings[$id]['status'])) {
                continue;
            }

            $this->load->controller(self::TWEAK_ROUTE . $id . '.install');

            foreach ($tweak['hooks'] as $index => $hook) {
                $this->db->query("INSERT INTO `" . DB_PREFIX . "event` SET
                    `code`        = '" . $this->db->escape(self::EVENT_PREFIX . $id . '_' . $index) . "',
                    `description` = '" . $this->db->escape('Admin Tweaks: ' . $tweak['title']) . "',
                    `trigger`     = '" . $this->db->escape($hook['trigger']) . "',
                    `action`      = '" . $this->db->escape(self::TWEAK_ROUTE . $id . '.' . $hook['method']) . "',
                    `status`      = '1',
                    `sort_order`  = '" . (int)$hook['sort_order'] . "'");
            }
        }
    }

    public function deleteEvents(): void {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "event` WHERE `code` LIKE '" . $this->db->escape(self::EVENT_PREFIX) . "%'");
    }

    /**
     * Give a user group access + modify on every tweak route (needed for tweak AJAX actions).
     */
    public function grantPermissions(int $user_group_id): void {
        $routes = array_map(fn ($id) => self::TWEAK_ROUTE . $id, array_keys($this->getTweaks()));

        $this->editPermissions($user_group_id, $routes, true);
    }

    /**
     * Remove every tweak route from every user group.
     */
    public function revokePermissions(): void {
        $query = $this->db->query("SELECT `user_group_id`, `permission` FROM `" . DB_PREFIX . "user_group`");

        foreach ($query->rows as $row) {
            $permission = $row['permission'] ? json_decode($row['permission'], true) : [];

            foreach (['access', 'modify'] as $type) {
                if (isset($permission[$type]) && is_array($permission[$type])) {
                    $permission[$type] = array_values(array_filter($permission[$type], fn ($route) => !str_starts_with($route, self::TWEAK_ROUTE)));
                }
            }

            $this->db->query("UPDATE `" . DB_PREFIX . "user_group` SET `permission` = '" . $this->db->escape(json_encode($permission)) . "' WHERE `user_group_id` = '" . (int)$row['user_group_id'] . "'");
        }
    }

    public function uninstall(): void {
        $this->deleteEvents();
        $this->revokePermissions();
    }

    private function editPermissions(int $user_group_id, array $routes, bool $add): void {
        $query = $this->db->query("SELECT `permission` FROM `" . DB_PREFIX . "user_group` WHERE `user_group_id` = '" . (int)$user_group_id . "'");

        if (!$query->num_rows) {
            return;
        }

        $permission = $query->row['permission'] ? json_decode($query->row['permission'], true) : [];

        foreach (['access', 'modify'] as $type) {
            $current = isset($permission[$type]) && is_array($permission[$type]) ? $permission[$type] : [];

            $permission[$type] = $add ? array_values(array_unique(array_merge($current, $routes))) : array_values(array_diff($current, $routes));
        }

        $this->db->query("UPDATE `" . DB_PREFIX . "user_group` SET `permission` = '" . $this->db->escape(json_encode($permission)) . "' WHERE `user_group_id` = '" . (int)$user_group_id . "'");
    }

    private function normalize(string $id, array $definition): array {
        $fields = [];

        foreach ($definition['fields'] ?? [] as $key => $field) {
            $type = $field['type'] ?? 'text';

            $fields[$key] = $field + [
                'type'    => $type,
                'label'   => $key,
                'help'    => '',
                'options' => [],
                'default' => $type == 'multiselect' ? [] : ($type == 'switch' ? 0 : ''),
            ];
        }

        $hooks = [];

        foreach ($definition['hooks'] ?? [] as $hook) {
            if (!empty($hook['trigger']) && !empty($hook['method'])) {
                $hooks[] = $hook + ['sort_order' => 0];
            }
        }

        return [
            'id'          => $id,
            'group'       => $definition['group'] ?? 'general',
            'title'       => $definition['title'] ?? $id,
            'description' => $definition['description'] ?? '',
            'version'     => $definition['version'] ?? '',
            'sort_order'  => (int)($definition['sort_order'] ?? 0),
            'fields'      => $fields,
            'hooks'       => $hooks,
        ];
    }

    private function sanitizeValue(array $field, mixed $value): mixed {
        switch ($field['type']) {
            case 'switch':
                return (int)!empty($value);

            case 'number':
                return is_numeric($value) ? $value + 0 : $field['default'];

            case 'select':
                $value = (string)$value;

                return array_key_exists($value, $field['options']) ? $value : $field['default'];

            case 'multiselect':
                $value = is_array($value) ? $value : [];

                return array_values(array_filter(array_map('strval', $value), fn ($v) => array_key_exists($v, $field['options'])));

            case 'textarea':
            case 'text':
            default:
                // OpenCart HTML-encodes all POST data; store the real text (e.g. a regex with < > ").
                return is_scalar($value) ? trim(html_entity_decode((string)$value, ENT_QUOTES, 'UTF-8')) : $field['default'];
        }
    }
}

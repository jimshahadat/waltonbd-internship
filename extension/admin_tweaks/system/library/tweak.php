<?php

namespace Opencart\System\Library\Extension\AdminTweaks;

/**
 * Admin Tweaks — base class for every tweak
 *
 * A tweak is a normal admin controller living in
 * extension/admin_tweaks/admin/controller/tweak/<id>.php that extends this class.
 * The framework discovers it automatically, renders its fields on the settings
 * page and registers its hooks as OpenCart events while it is enabled.
 *
 * definition() must return:
 *  [
 *      'group'       => 'users',                  // settings page tab
 *      'title'       => 'User Status',
 *      'description' => '...',
 *      'version'     => '0.1.0',
 *      'fields'      => [                          // keyed by option key
 *          'display' => ['type' => 'select', 'label' => '...', 'help' => '...', 'default' => 'badge', 'options' => ['badge' => 'Badge']],
 *      ],
 *      'hooks'       => [                          // registered as oc_event rows
 *          ['trigger' => 'admin/view/user/user_list/before', 'method' => 'patchList'],
 *      ],
 *  ]
 *
 * Field types: text, textarea, number, switch, select, multiselect.
 */
abstract class Tweak extends \Opencart\System\Engine\Controller {

    private ?array $definition_cache = null;

    abstract public function definition(): array;

    /**
     * Called every time settings are saved with this tweak enabled. Override to
     * create tables etc.; must be idempotent (CREATE TABLE IF NOT EXISTS).
     */
    public function install(): void {
    }

    /**
     * Tweak id, derived from the class name (UserStatus -> user_status).
     */
    protected function id(): string {
        $class = substr(strrchr(static::class, '\\'), 1);

        return strtolower(preg_replace('~([a-z])([A-Z]|[0-9])~', '\1_\2', $class));
    }

    protected function route(): string {
        return 'extension/admin_tweaks/tweak/' . $this->id();
    }

    /**
     * True when the framework and this tweak are both enabled.
     */
    protected function isActive(): bool {
        if (!$this->config->get('module_admin_tweaks_status')) {
            return false;
        }

        $settings = $this->config->get('module_admin_tweaks_tweaks');

        return !empty($settings[$this->id()]['status']);
    }

    /**
     * Saved option value, falling back to the field default.
     */
    protected function option(string $key): mixed {
        $settings = $this->config->get('module_admin_tweaks_tweaks');

        if (is_array($settings) && isset($settings[$this->id()]['options']) && array_key_exists($key, $settings[$this->id()]['options'])) {
            return $settings[$this->id()]['options'][$key];
        }

        if ($this->definition_cache === null) {
            $this->definition_cache = $this->definition();
        }

        return $this->definition_cache['fields'][$key]['default'] ?? null;
    }

    /**
     * Load this tweak's language file. Keys are prefixed with the tweak id so
     * they never collide with core keys: $this->text('title') reads "<id>_title".
     */
    protected function loadLanguage(): void {
        $this->load->language($this->route(), $this->id());
    }

    protected function text(string $key): string {
        return $this->language->get($this->id() . '_' . $key);
    }

    protected function patcher(string $route, string $code): Patcher {
        return new Patcher($route, $code, $this->log, $this->id());
    }
}

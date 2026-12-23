<?php

namespace Opencart\Admin\Model\Extension\WaltonbdEta\Module;

/**
 * Walton ETA History - installer / uninstaller.
 *
 * Responsible ONLY for schema + registration in this first step:
 *   - creates the ETA history log table
 *   - creates the DB-managed Model Manager list table
 *   - creates the DB-managed Restricted Category list table (used later, in
 *     the access-control phase - created now so the schema is complete)
 *   - adds the `eta_details` column to oc_product (JSON: entryDate/etaDate,
 *     mirrors the OC3 app so the storefront box can render without a join)
 *   - registers this extension in the install list so its admin/catalog
 *     classes keep autoloading on later requests
 *
 * Events are intentionally NOT registered here yet. Each event is added in
 * the step that also ships the handler method it points at, so no event ever
 * references a method that does not exist.
 */
class WaltonbdEta extends \Opencart\System\Engine\Model {
    /**
     * Admin routes this extension exposes that need permission on the
     * Administrator group (which uses an explicit route list, not a wildcard).
     */
    private array $permission_routes = [
        'extension/waltonbd_eta/module/waltonbd_eta',
        'extension/waltonbd_eta/eta/eta_model_manager',
        'extension/waltonbd_eta/eta/eta',
        'extension/waltonbd_eta/eta/restricted_category',
        'extension/waltonbd_eta/eta/milestone'
    ];

    public function install(): void {
        $this->createEtaHistoryTable();
        $this->createModelManagerTable();
        $this->createRestrictedCategoryTable();
        $this->createMilestoneTable();
        $this->createEmailLogTable();
        $this->addProductEtaDetailsColumn();
        $this->addUserRestrictedCategoryColumn();
        $this->ensureBridgeSecret();
        $this->addPermissions();
        $this->addEvents();
        $this->registerCron();
        $this->registerInstall();
    }

    public function uninstall(): void {
        $this->load->model('setting/event');

        foreach ($this->eventCodes() as $code) {
            $this->model_setting_event->deleteEventByCode($code);
        }

        $this->db->query("DELETE FROM `" . DB_PREFIX . "cron` WHERE `code` = 'waltonbd_eta_alert'");

        // Tables and the product column are deliberately left in place on
        // uninstall so ETA history data is never lost by toggling the
        // extension off. Drop them by hand only if a clean wipe is wanted.
    }

    /**
     * Email alert log: one row per (product, days_before, eta_date) triple.
     * The UNIQUE key prevents any alert from ever being sent twice.
     */
    private function createEmailLogTable(): void {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "eta_email_log` (
                `id`          INT(11) NOT NULL AUTO_INCREMENT,
                `product_id`  INT(11) NOT NULL,
                `user_id`     INT(11) NOT NULL,
                `days_before` INT(11) NOT NULL COMMENT 'Alert threshold in days',
                `eta_date`    DATE NOT NULL,
                `sent_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uq_product_days_eta` (`product_id`, `days_before`, `eta_date`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
    }

    /**
     * Register the daily ETA alert cron job.
     * Safe to call on re-install — deletes the old row first.
     */
    private function registerCron(): void {
        $this->db->query("DELETE FROM `" . DB_PREFIX . "cron` WHERE `code` = 'waltonbd_eta_alert'");

        $this->db->query("
            INSERT INTO `" . DB_PREFIX . "cron`
                (`code`, `description`, `cycle`, `action`, `status`, `date_added`, `date_modified`)
            VALUES
                ('waltonbd_eta_alert',
                 'Walton ETA History - sends expiry reminder emails 7 and 15 days before ETA date.',
                 'day',
                 'extension/waltonbd_eta/cron/eta_alert',
                 '1',
                 NOW(),
                 NOW())
        ");
    }

    /**
     * Register events. The ETA History tab is spliced into the product form
     * via the view-after event, and the entry/list AJAX endpoints live on the
     * eta controller (permission-guarded above).
     */
    private function addEvents(): void {
        $this->load->model('setting/event');

        foreach ($this->eventCodes() as $code) {
            $this->model_setting_event->deleteEventByCode($code);
        }

        $events = [
            [
                'code'    => 'waltonbd_eta.product_form',
                'desc'    => 'Inject the ETA History tab into the admin product form.',
                'trigger' => 'admin/view/catalog/product_form/after',
                'action'  => 'extension/waltonbd_eta/eta/eta.injectEtaTab'
            ],
            [
                'code'    => 'waltonbd_eta.product_view',
                'desc'    => 'Inject the ETA box + history tab into the storefront product page.',
                'trigger' => 'catalog/view/product/product/after',
                'action'  => 'extension/waltonbd_eta/module/eta.injectProductEta'
            ],
            [
                'code'    => 'waltonbd_eta.user_form',
                'desc'    => 'Add the Restricted Access tab to the admin user form.',
                'trigger' => 'admin/view/user/user_form/after',
                'action'  => 'extension/waltonbd_eta/eta/user_access.injectUserField'
            ],
            [
                'code'    => 'waltonbd_eta.user_add',
                'desc'    => 'Save per-user restricted category access on add.',
                'trigger' => 'admin/model/user/user.addUser/after',
                'action'  => 'extension/waltonbd_eta/eta/user_access.saveUserAddAccess'
            ],
            [
                'code'    => 'waltonbd_eta.user_edit',
                'desc'    => 'Save per-user restricted category access on edit.',
                'trigger' => 'admin/model/user/user.editUser/after',
                'action'  => 'extension/waltonbd_eta/eta/user_access.saveUserEditAccess'
            ],
            [
                'code'    => 'waltonbd_eta.bridge',
                'desc'    => 'Set the signed admin identity bridge cookie for the storefront.',
                'trigger' => 'admin/view/common/column_left/after',
                'action'  => 'extension/waltonbd_eta/eta/bridge.setCookie'
            ],
            [
                'code'    => 'waltonbd_eta.gate_category',
                'desc'    => 'Gate restricted upcoming category pages on the storefront.',
                'trigger' => 'catalog/controller/product/category/before',
                'action'  => 'extension/waltonbd_eta/module/eta.gateCategory'
            ],
            [
                'code'    => 'waltonbd_eta.gate_product',
                'desc'    => 'Gate restricted upcoming product pages on the storefront.',
                'trigger' => 'catalog/controller/product/product/before',
                'action'  => 'extension/waltonbd_eta/module/eta.gateProduct'
            ],
            [
                'code'    => 'waltonbd_eta.filter_products',
                'desc'    => 'Hide restricted products from storefront listings/search.',
                'trigger' => 'catalog/model/catalog/product.getProducts/after',
                'action'  => 'extension/waltonbd_eta/module/eta.filterProductList'
            ],
            [
                'code'    => 'waltonbd_eta.filter_specials',
                'desc'    => 'Hide restricted products from the specials listing.',
                'trigger' => 'catalog/model/catalog/product.getSpecials/after',
                'action'  => 'extension/waltonbd_eta/module/eta.filterProductList'
            ],
            [
                'code'    => 'waltonbd_eta.filter_related',
                'desc'    => 'Hide restricted products from related-product listings.',
                'trigger' => 'catalog/model/catalog/product.getRelated/after',
                'action'  => 'extension/waltonbd_eta/module/eta.filterProductList'
            ],
            [
                'code'    => 'waltonbd_eta.filter_menu',
                'desc'    => 'Hide restricted categories from the storefront menu/listings.',
                'trigger' => 'catalog/model/catalog/category.getCategories/after',
                'action'  => 'extension/waltonbd_eta/module/eta.filterCategoryList'
            ]
        ];

        foreach ($events as $e) {
            $this->model_setting_event->addEvent([
                'code'        => $e['code'],
                'description' => 'Walton ETA History - ' . $e['desc'],
                'trigger'     => $e['trigger'],
                'action'      => $e['action'],
                'status'      => 1,
                'sort_order'  => 0
            ]);
        }
    }

    /**
     * All event codes this extension registers (for clean removal).
     */
    private function eventCodes(): array {
        return [
            'waltonbd_eta.product_form',
            'waltonbd_eta.product_view',
            'waltonbd_eta.user_form',
            'waltonbd_eta.user_add',
            'waltonbd_eta.user_edit',
            'waltonbd_eta.bridge',
            'waltonbd_eta.gate_category',
            'waltonbd_eta.gate_product',
            'waltonbd_eta.filter_products',
            'waltonbd_eta.filter_specials',
            'waltonbd_eta.filter_related',
            'waltonbd_eta.filter_menu'
        ];
    }

    /**
     * Main change-log table. One row per ETA entry; the newest row (by
     * created_at) is the current state, older rows are the history trail.
     * Column names are kept identical to the OC3 source so existing exported
     * data can be imported unchanged.
     */
    private function createEtaHistoryTable(): void {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "product_eta_history` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `product_id` INT(11) NOT NULL,
                `model_manager` VARCHAR(100) NOT NULL,
                `eta_date` DATE NOT NULL,
                `inform_by` VARCHAR(100) NOT NULL,
                `action_by` INT(11) NOT NULL COMMENT 'oc_user.user_id who added the entry',
                `reason` TEXT,
                `eta_visibility` TINYINT(4) NOT NULL COMMENT '1 = show on storefront, 0 = hide',
                `status` TINYINT(4) NOT NULL DEFAULT '1' COMMENT '1 = active, 0 = soft-deleted',
                `eta_status` VARCHAR(25) DEFAULT NULL COMMENT 'Pending / Processing / Rejected / Available',
                `title` VARCHAR(255) DEFAULT NULL,
                `proposed_by` VARCHAR(100) DEFAULT NULL,
                `eta_mode` VARCHAR(100) DEFAULT NULL COMMENT 'SKD / CKD / Manufacturing',
                `eta_reference_sample` TEXT,
                `eta_price_range` VARCHAR(100) DEFAULT NULL,
                `eta_manufacturing_parts` TEXT,
                `eta_description` TEXT,
                `eta_import_parts` TEXT,
                `eta_local_parts` TEXT,
                `eta_additional_note` TEXT,
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_product_status_created` (`product_id`, `status`, `created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
    }

    /**
     * Milestone table: one row per milestone entry per product.
     */
    private function createMilestoneTable(): void {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "product_milestone` (
                `id`          INT(11) NOT NULL AUTO_INCREMENT,
                `product_id`  INT(11) NOT NULL,
                `task_name`   VARCHAR(255) NOT NULL,
                `duration`    INT(11) NOT NULL DEFAULT '0' COMMENT 'Duration in days (auto-calculated)',
                `start_date`  DATE NOT NULL,
                `finish_date` DATE NOT NULL,
                `remarks`     TEXT DEFAULT NULL,
                `action_by`   INT(11) NOT NULL DEFAULT '0' COMMENT 'oc_user.user_id',
                `status`      TINYINT(4) NOT NULL DEFAULT '1',
                `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_product_status` (`product_id`, `status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
    }

    /**
     * DB-managed Model Manager list (was a hardcoded PHP array in OC3).
     * `name` is exactly what shows in the ETA form dropdown and is stored
     * into product_eta_history.model_manager.
     */
    private function createModelManagerTable(): void {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "eta_model_manager` (
                `manager_id` INT(11) NOT NULL AUTO_INCREMENT,
                `emp_id` VARCHAR(50) DEFAULT NULL,
                `emp_email` VARCHAR(200) DEFAULT '',
                `notification_emails` TEXT DEFAULT NULL,
                `name` VARCHAR(150) NOT NULL COMMENT 'label shown in dropdown, e.g. Tanzim Faisal (54146)',
                `product_group` VARCHAR(255) DEFAULT NULL COMMENT 'informational category/product grouping',
                `status` TINYINT(4) NOT NULL DEFAULT '1',
                `sort_order` INT(11) NOT NULL DEFAULT '0',
                `date_added` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `date_modified` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`manager_id`),
                KEY `idx_status_sort` (`status`, `sort_order`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");

        // Idempotent: add columns to existing table if missing
        $cols = $this->db->query("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '" . DB_PREFIX . "eta_model_manager'");
        $existing = array_column($cols->rows, 'COLUMN_NAME');
        if (!in_array('emp_email', $existing)) {
            $this->db->query("ALTER TABLE `" . DB_PREFIX . "eta_model_manager` ADD COLUMN `emp_email` VARCHAR(200) DEFAULT '' AFTER `emp_id`");
        }
        if (!in_array('notification_emails', $existing)) {
            $this->db->query("ALTER TABLE `" . DB_PREFIX . "eta_model_manager` ADD COLUMN `notification_emails` TEXT DEFAULT NULL AFTER `emp_email`");
        }
    }

    /**
     * DB-managed Restricted Category list (was a hardcoded PHP array in OC3).
     * Not consumed yet - the storefront access-control phase reads this.
     */
    private function createRestrictedCategoryTable(): void {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "eta_restricted_category` (
                `eta_restricted_category_id` INT(11) NOT NULL AUTO_INCREMENT,
                `category_id` INT(11) NOT NULL,
                `status` TINYINT(4) NOT NULL DEFAULT '1',
                `date_added` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`eta_restricted_category_id`),
                UNIQUE KEY `uq_category` (`category_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
    }

    /**
     * Add oc_product.eta_details only if it is not already there, so
     * re-installing never errors.
     */
    private function addProductEtaDetailsColumn(): void {
        $check = $this->db->query("
            SELECT COUNT(*) AS total
            FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = '" . DB_PREFIX . "product'
              AND COLUMN_NAME = 'eta_details'
        ");

        if (!$check->row['total']) {
            $this->db->query("
                ALTER TABLE `" . DB_PREFIX . "product`
                ADD `eta_details` VARCHAR(255) DEFAULT NULL AFTER `product_id`
            ");
        }
    }

    /**
     * Grant access + modify on this extension's admin routes to the top
     * Administrator user group (user_group_id = 1). The core Administrator
     * group stores an explicit route list, so new extension routes are not
     * reachable until added here. addPermission is idempotent (it checks for
     * an existing entry before inserting).
     */
    private function addPermissions(): void {
        $this->load->model('user/user_group');

        foreach ($this->permission_routes as $route) {
            $this->model_user_user_group->addPermission(1, 'access', $route);
            $this->model_user_user_group->addPermission(1, 'modify', $route);
        }
    }

    /**
     * Add oc_user.restricted_category (JSON list of category IDs this admin
     * user may view among the restricted set). Added only if missing.
     */
    private function addUserRestrictedCategoryColumn(): void {
        $check = $this->db->query("
            SELECT COUNT(*) AS total
            FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = '" . DB_PREFIX . "user'
              AND COLUMN_NAME = 'restricted_category'
        ");

        if (!$check->row['total']) {
            $this->db->query("
                ALTER TABLE `" . DB_PREFIX . "user`
                ADD `restricted_category` TEXT DEFAULT NULL
            ");
        }
    }

    /**
     * Create a random HMAC secret (once) for signing the admin->storefront
     * identity bridge cookie. Stored in oc_setting so both sides can read it.
     */
    private function ensureBridgeSecret(): void {
        $existing = $this->db->query("
            SELECT `value` FROM `" . DB_PREFIX . "setting`
            WHERE `store_id` = '0' AND `code` = 'module_waltonbd_eta' AND `key` = 'waltonbd_eta_secret'
            LIMIT 1
        ");

        if (!$existing->num_rows) {
            $secret = bin2hex(random_bytes(32));

            $this->db->query("
                INSERT INTO `" . DB_PREFIX . "setting`
                SET `store_id` = '0', `code` = 'module_waltonbd_eta', `key` = 'waltonbd_eta_secret',
                    `value` = '" . $this->db->escape($secret) . "', `serialized` = '0'
            ");
        }
    }

    /**
     * Register the extension in oc_extension_install so OpenCart keeps
     * autoloading extension/waltonbd_eta/... classes on subsequent requests.
     */
    private function registerInstall(): void {
        $this->load->model('setting/extension');

        if (!$this->model_setting_extension->getInstallByCode('waltonbd_eta')) {
            $this->model_setting_extension->addInstall([
                'extension_id'          => 0,
                'extension_download_id' => 0,
                'name'                  => 'Walton ETA History',
                'description'           => 'Upcoming product ETA tracking with change-log.',
                'code'                  => 'waltonbd_eta',
                'version'               => '1.0.0',
                'author'                => 'Walton Hi-Tech Industries PLC.',
                'link'                  => 'https://waltonbd.com/',
                'status'                => 1
            ]);
        }
    }
}

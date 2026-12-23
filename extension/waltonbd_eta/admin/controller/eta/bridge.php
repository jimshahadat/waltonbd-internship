<?php

namespace Opencart\Admin\Controller\Extension\WaltonbdEta\Eta;

/**
 * Walton ETA History - admin -> storefront identity bridge.
 *
 * OC4 keeps admin (/dashboard/) and storefront (/) sessions on separate cookie
 * paths, so the storefront cannot read the admin session. This sets a small
 * HMAC-signed cookie at path "/" carrying the logged-in admin user_id, which the
 * storefront gate verifies. The cookie is refreshed on every admin page (fired
 * by the column_left view event) and expires on its own.
 */
class Bridge extends \Opencart\System\Engine\Controller {
    private int $ttl = 7200; // 2 hours; refreshed on each admin page load.

    /**
     * Event: admin/view/common/column_left/after
     */
    public function setCookie(string &$route, array &$data, mixed &$output): void {
        if (!$this->user->isLogged() || !$this->user->getId()) {
            return;
        }

        $secret = $this->getOrCreateSecret();

        if ($secret === '') {
            return;
        }

        $uid = (int)$this->user->getId();
        $exp = time() + $this->ttl;
        $sig = hash_hmac('sha256', $uid . '.' . $exp, $secret);

        $value = $uid . '.' . $exp . '.' . $sig;

        $secure = !empty($this->request->server['HTTPS']);

        // Path "/" so the storefront receives it. Lax so it rides top-level
        // navigations (e.g. opening the upcoming page in a new tab).
        setcookie('wbd_eta_auth', $value, [
            'expires'  => $exp,
            'path'     => '/',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }

    /**
     * Read the secret, creating it if it does not exist yet.
     * This self-heals the case where install() ran before ensureBridgeSecret()
     * was added, or where the setting was accidentally deleted.
     */
    private function getOrCreateSecret(): string {
        $query = $this->db->query("
            SELECT `value`
            FROM `" . DB_PREFIX . "setting`
            WHERE `store_id` = '0' AND `code` = 'module_waltonbd_eta' AND `key` = 'waltonbd_eta_secret'
            LIMIT 1
        ");

        if ($query->num_rows) {
            return (string)$query->row['value'];
        }

        // Secret missing — create it now (self-heal).
        $secret = bin2hex(random_bytes(32));

        $this->db->query("
            INSERT INTO `" . DB_PREFIX . "setting`
            SET `store_id` = '0',
                `code`     = 'module_waltonbd_eta',
                `key`      = 'waltonbd_eta_secret',
                `value`    = '" . $this->db->escape($secret) . "',
                `serialized` = '0'
        ");

        return $secret;
    }

    /**
     * Read the shared bridge secret (read-only, for the admin bridge).
     */
    private function getSecret(): string {
        $query = $this->db->query("
            SELECT `value`
            FROM `" . DB_PREFIX . "setting`
            WHERE `store_id` = '0' AND `code` = 'module_waltonbd_eta' AND `key` = 'waltonbd_eta_secret'
            LIMIT 1
        ");

        return $query->num_rows ? (string)$query->row['value'] : '';
    }
}

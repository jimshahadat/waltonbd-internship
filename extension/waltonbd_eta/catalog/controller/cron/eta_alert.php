<?php

namespace Opencart\Catalog\Controller\Extension\WaltonbdEta\Cron;

/**
 * ETA Expiry Alert - cron handler.
 *
 * Registered in oc_cron with cycle = 'day'.
 * Runs once per day; sends reminder emails EXACTLY on the configured
 * thresholds (default [7, 15] days before ETA date).
 *
 * One email per user, containing all their products that hit a threshold
 * today. A log table prevents any (product, days_before, eta_date) triple
 * from ever being emailed twice.
 */
class EtaAlert extends \Opencart\System\Engine\Controller {
    /**
     * Days-before-expiry at which to send alerts.
     * Add more values here (e.g. 30) to get earlier alerts.
     */
    private array $alert_days = [7, 15];

    /**
     * Called by cron/cron once per day.
     */
    public function index(int $cron_id, string $code, string $cycle, string $date_added, string $date_modified): void {
        $this->load->model('extension/waltonbd_eta/cron/eta_alert');

        foreach ($this->alert_days as $days) {
            $grouped = $this->model_extension_waltonbd_eta_cron_eta_alert->getExpiringByUser($days);

            foreach ($grouped as $data) {
                $this->sendAlert($data['user'], $data['products'], $days);

                foreach ($data['products'] as $product) {
                    $this->model_extension_waltonbd_eta_cron_eta_alert->logSent(
                        $product['product_id'],
                        $data['user_id'],
                        $days,
                        $product['eta_date']
                    );
                }
            }
        }
    }

    /**
     * Build and send a single alert email to one user.
     *
     * @param array $user     [ firstname, lastname, email ]
     * @param array $products [ [...product row...], ... ]
     * @param int   $days     Days before ETA date
     */
    private function sendAlert(array $user, array $products, int $days): void {
        if (!$this->config->get('config_mail_engine') || empty($user['recipients'])) {
            return;
        }

        $store_name = html_entity_decode($this->config->get('config_name'), ENT_QUOTES, 'UTF-8');
        $user_name  = $user['name'] ?? 'Manager';

        $subject = '[' . $store_name . '] ETA Alert: ' . count($products) . ' product(s) expiring in ' . $days . ' day(s)';

        $html = $this->buildEmailHtml($store_name, $user_name, $products, $days);

        $mail_option = [
            'parameter'     => $this->config->get('config_mail_parameter'),
            'smtp_hostname' => $this->config->get('config_mail_smtp_hostname'),
            'smtp_username' => $this->config->get('config_mail_smtp_username'),
            'smtp_password' => html_entity_decode($this->config->get('config_mail_smtp_password'), ENT_QUOTES, 'UTF-8'),
            'smtp_port'     => $this->config->get('config_mail_smtp_port'),
            'smtp_timeout'  => $this->config->get('config_mail_smtp_timeout'),
        ];

        // First recipient = To, rest = CC
        $to_email  = $user['recipients'][0];
        $cc_emails = array_slice($user['recipients'], 1);

        try {
            $mail = new \Opencart\System\Library\Mail($this->config->get('config_mail_engine'), $mail_option);
            $mail->setTo($to_email);
            if (!empty($cc_emails)) {
                $mail->setCc($cc_emails);
            }
            $mail->setFrom($this->config->get('config_email'));
            $mail->setSender($store_name);
            $mail->setSubject($subject);
            $mail->setHtml($html);
            $mail->send();
        } catch (\Exception $e) {
            error_log('[ETA Alert] FAILED: ' . $e->getMessage());
        }
    }

    /**
     * Build a clean HTML email body.
     */
    private function buildEmailHtml(string $store_name, string $user_name, array $products, int $days): string {
        $rows = '';

        foreach ($products as $i => $p) {
            $bg    = ($i % 2 === 0) ? '#f9f9f9' : '#ffffff';
            $rows .= '<tr style="background:' . $bg . ';">'
                . '<td style="padding:8px 12px;border-bottom:1px solid #e5e7eb;">' . ($i + 1) . '</td>'
                . '<td style="padding:8px 12px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($p['product_name'], ENT_QUOTES) . '</td>'
                . '<td style="padding:8px 12px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($p['model'], ENT_QUOTES) . '</td>'
                . '<td style="padding:8px 12px;border-bottom:1px solid #e5e7eb;color:#c62828;font-weight:600;">' . htmlspecialchars($p['eta_date_format'], ENT_QUOTES) . '</td>'
                . '<td style="padding:8px 12px;border-bottom:1px solid #e5e7eb;">' . htmlspecialchars($p['eta_status'], ENT_QUOTES) . '</td>'
                . '</tr>';
        }

        return '<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>ETA Expiry Alert</title></head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,sans-serif;font-size:14px;color:#374151;">
  <div style="max-width:680px;margin:30px auto;background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.08);">

    <div style="background:#1e3a5f;padding:24px 32px;">
      <h1 style="margin:0;color:#ffffff;font-size:20px;">' . htmlspecialchars($store_name, ENT_QUOTES) . '</h1>
      <p style="margin:4px 0 0;color:#93c5fd;font-size:13px;">ETA Expiry Alert</p>
    </div>

    <div style="padding:28px 32px;">
      <p style="margin:0 0 16px;">Dear <strong>' . htmlspecialchars($user_name, ENT_QUOTES) . '</strong>,</p>
      <p style="margin:0 0 20px;">
        The following product(s) have an ETA date <strong>exactly ' . (int)$days . ' day(s) from today</strong>.
        Please review and take the necessary action.
      </p>

      <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
          <tr style="background:#1e3a5f;color:#ffffff;">
            <th style="padding:10px 12px;text-align:left;width:40px;">#</th>
            <th style="padding:10px 12px;text-align:left;">Product Name</th>
            <th style="padding:10px 12px;text-align:left;">Model</th>
            <th style="padding:10px 12px;text-align:left;">ETA Date</th>
            <th style="padding:10px 12px;text-align:left;">Status</th>
          </tr>
        </thead>
        <tbody>
          ' . $rows . '
        </tbody>
      </table>

      <p style="margin:24px 0 0;font-size:12px;color:#9ca3af;">
        This is an automated reminder. Please do not reply to this email.
      </p>
    </div>

    <div style="background:#f9fafb;padding:16px 32px;border-top:1px solid #e5e7eb;">
      <p style="margin:0;font-size:12px;color:#9ca3af;">&copy; ' . date('Y') . ' ' . htmlspecialchars($store_name, ENT_QUOTES) . '. All rights reserved.</p>
    </div>

  </div>
</body>
</html>';
    }
}

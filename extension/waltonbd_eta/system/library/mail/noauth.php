<?php
/**
 * No-Auth SMTP adaptor for OpenCart 4.
 *
 * Identical message format to the built-in Smtp adaptor but skips
 * AUTH entirely. Required for Microsoft Exchange servers that only
 * support NTLM/GSSAPI and allow internal relay on port 25 by IP.
 *
 * Usage:
 *   $mail = new \Opencart\System\Library\Mail('noauth', [
 *       'smtp_hostname' => '192.168.x.x',
 *       'smtp_port'     => 25,
 *       'smtp_timeout'  => 10,
 *       ...
 *   ]);
 */
namespace Opencart\System\Library\Mail;

class Noauth {
    protected array $option = [];
    protected array $default = [
        'smtp_port'    => 25,
        'smtp_timeout' => 10,
    ];

    public function __construct(array $option = []) {
        foreach ($this->default as $key => $value) {
            if (!isset($option[$key])) {
                $option[$key] = $value;
            }
        }
        $this->option = $option;
    }

    public function send(): bool {
        if (empty($this->option['smtp_hostname'])) {
            throw new \Exception('Error: SMTP hostname required!');
        }

        if (is_array($this->option['to'])) {
            $to = implode(',', $this->option['to']);
        } else {
            $to = $this->option['to'];
        }

        // ---- Build message (identical to built-in Smtp adaptor) ----
        $boundary = '----=_NextPart_' . md5((string)time());

        $header  = 'MIME-Version: 1.0' . PHP_EOL;
        $header .= 'To: <' . $to . '>' . PHP_EOL;

        if (!empty($this->option['cc'])) {
            $cc_list = is_array($this->option['cc']) ? $this->option['cc'] : [$this->option['cc']];
            $cc_formatted = implode(', ', array_map(fn($e) => '<' . trim($e) . '>', $cc_list));
            $header .= 'Cc: ' . $cc_formatted . PHP_EOL;
        }

        $header .= 'Subject: =?UTF-8?B?' . base64_encode($this->option['subject']) . '?=' . PHP_EOL;
        $header .= 'Date: ' . date('D, d M Y H:i:s O') . PHP_EOL;
        $header .= 'From: =?UTF-8?B?' . base64_encode($this->option['sender']) . '?= <' . $this->option['from'] . '>' . PHP_EOL;

        if (empty($this->option['reply_to'])) {
            $header .= 'Reply-To: =?UTF-8?B?' . base64_encode($this->option['sender']) . '?= <' . $this->option['from'] . '>' . PHP_EOL;
        } else {
            $header .= 'Reply-To: =?UTF-8?B?' . base64_encode($this->option['reply_to']) . '?= <' . $this->option['reply_to'] . '>' . PHP_EOL;
        }

        $header .= 'Message-ID: <' . md5(microtime()) . substr($this->option['from'], strrpos($this->option['from'], '@')) . '>' . PHP_EOL;
        $header .= 'Return-Path: ' . $this->option['from'] . PHP_EOL;
        $header .= 'X-Mailer: PHP/' . PHP_VERSION . PHP_EOL;
        $header .= 'Content-Type: multipart/mixed; boundary="' . $boundary . '"' . PHP_EOL . PHP_EOL;

        $message = '--' . $boundary . PHP_EOL;

        if (empty($this->option['html'])) {
            $message .= 'Content-Type: text/plain; charset="utf-8"' . PHP_EOL;
            $message .= 'Content-Transfer-Encoding: base64' . PHP_EOL . PHP_EOL;
            $message .= chunk_split(base64_encode($this->option['text'])) . PHP_EOL;
        } else {
            $message .= 'Content-Type: multipart/alternative; boundary="' . $boundary . '_alt"' . PHP_EOL . PHP_EOL;
            $message .= '--' . $boundary . '_alt' . PHP_EOL;
            $message .= 'Content-Type: text/plain; charset="utf-8"' . PHP_EOL;
            $message .= 'Content-Transfer-Encoding: base64' . PHP_EOL . PHP_EOL;
            $message .= chunk_split(base64_encode(!empty($this->option['text']) ? $this->option['text'] : strip_tags($this->option['html']))) . PHP_EOL;
            $message .= '--' . $boundary . '_alt' . PHP_EOL;
            $message .= 'Content-Type: text/html; charset="utf-8"' . PHP_EOL;
            $message .= 'Content-Transfer-Encoding: base64' . PHP_EOL . PHP_EOL;
            $message .= chunk_split(base64_encode($this->option['html'])) . PHP_EOL;
            $message .= '--' . $boundary . '_alt--' . PHP_EOL;
        }

        $message .= '--' . $boundary . '--' . PHP_EOL;

        // ---- Connect (no TLS prefix needed for plain port 25) ----
        $handle = fsockopen(
            $this->option['smtp_hostname'],
            (int)$this->option['smtp_port'],
            $errno,
            $errstr,
            (int)$this->option['smtp_timeout']
        );

        if (!$handle) {
            throw new \Exception('Error: Could not connect to SMTP server ' . $this->option['smtp_hostname'] . ':' . $this->option['smtp_port'] . ' (' . $errstr . ')');
        }

        stream_set_timeout($handle, (int)$this->option['smtp_timeout'], 0);

        // Read banner
        while ($line = fgets($handle, 515)) {
            if (substr($line, 3, 1) == ' ') { break; }
        }

        // EHLO
        fwrite($handle, 'EHLO ' . (gethostname() ?: 'localhost') . "\r\n");
        $reply = '';
        while ($line = fgets($handle, 515)) {
            $reply .= $line;
            if (substr($reply, 0, 3) == '220' && substr($line, 3, 1) == ' ') { $reply = ''; continue; }
            if (substr($line, 3, 1) == ' ') { break; }
        }
        if (substr($reply, 0, 3) != '250') {
            throw new \Exception('Error: EHLO not accepted from server!');
        }

        // MAIL FROM
        fwrite($handle, 'MAIL FROM: <' . $this->option['from'] . '>' . "\r\n");
        $reply = ''; while ($line = fgets($handle, 515)) { $reply .= $line; if (substr($line, 3, 1) == ' ') break; }
        if (substr($reply, 0, 3) != '250') {
            throw new \Exception('Error: MAIL FROM not accepted! ' . trim($reply));
        }

        // RCPT TO (To + CC)
        $recipients = is_array($this->option['to']) ? $this->option['to'] : [$this->option['to']];
        if (!empty($this->option['cc'])) {
            $cc_list = is_array($this->option['cc']) ? $this->option['cc'] : [$this->option['cc']];
            $recipients = array_merge($recipients, $cc_list);
        }
        foreach ($recipients as $recipient) {
            fwrite($handle, 'RCPT TO: <' . $recipient . '>' . "\r\n");
            $reply = ''; while ($line = fgets($handle, 515)) { $reply .= $line; if (substr($line, 3, 1) == ' ') break; }
            $code = substr($reply, 0, 3);
            if ($code != '250' && $code != '251') {
                throw new \Exception('Error: RCPT TO not accepted for <' . $recipient . '>! ' . trim($reply));
            }
        }

        // DATA
        fwrite($handle, "DATA\r\n");
        $reply = ''; while ($line = fgets($handle, 515)) { $reply .= $line; if (substr($line, 3, 1) == ' ') break; }
        if (substr($reply, 0, 3) != '354') {
            throw new \Exception('Error: DATA not accepted from server!');
        }

        // Send message body (dot-stuff lines beginning with '.')
        $message_body = str_replace("\r\n", "\n", $header . $message);
        $message_body = str_replace("\r", "\n", $message_body);
        foreach (explode("\n", $message_body) as $line) {
            if (str_starts_with($line, '.')) {
                fwrite($handle, '.' . $line . "\r\n");
            } else {
                fwrite($handle, $line . "\r\n");
            }
        }
        fwrite($handle, ".\r\n");

        $reply = ''; while ($line = fgets($handle, 515)) { $reply .= $line; if (substr($line, 3, 1) == ' ') break; }
        if (substr($reply, 0, 3) != '250') {
            throw new \Exception('Error: Message not accepted from server!');
        }

        fwrite($handle, "QUIT\r\n");
        fclose($handle);

        return true;
    }
}

<?php

namespace Opencart\System\Library\Extension\AdminTweaks;

/**
 * Admin Tweaks — safe Twig template patcher
 *
 * Used inside a `view/<route>/before` event to edit the template source ($code)
 * before Twig compiles it. Every edit looks for an anchor string first; when the
 * anchor is missing (e.g. OpenCart core changed after an upgrade) the edit is
 * skipped and logged instead of breaking the page.
 *
 *  $patcher = new Patcher($route, $code, $this->log, 'user_status');
 *  $patcher->after('{{ column_user_group }}</a></th>', '<th>Status</th>');
 *  $code = $patcher->getCode();
 */
class Patcher {

    private string $route;
    private string $code;
    private string $tweak;
    private ?\Opencart\System\Library\Log $log;
    private array $failed = [];

    public function __construct(string $route, string $code, ?\Opencart\System\Library\Log $log = null, string $tweak = '') {
        $this->route = $route;
        $this->tweak = $tweak;
        $this->log   = $log;

        // $code is empty unless an earlier event already modified the template.
        $this->code = $code !== '' ? $code : $this->readTemplate($route);
    }

    public function before(string $anchor, string $insert, int $limit = 1): bool {
        return $this->apply($anchor, $insert . $anchor, $limit);
    }

    public function after(string $anchor, string $insert, int $limit = 1): bool {
        return $this->apply($anchor, $anchor . $insert, $limit);
    }

    public function replace(string $anchor, string $replacement, int $limit = 1): bool {
        return $this->apply($anchor, $replacement, $limit);
    }

    /**
     * Anchor is a regular expression instead of a plain string.
     */
    public function replaceRegex(string $pattern, string $replacement, int $limit = 1): bool {
        $count  = 0;
        $result = preg_replace($pattern, $replacement, $this->code, $limit, $count);

        if ($result === null || !$count) {
            $this->fail($pattern);

            return false;
        }

        $this->code = $result;

        return true;
    }

    public function has(string $anchor): bool {
        return str_contains($this->code, $anchor);
    }

    public function getCode(): string {
        return $this->code;
    }

    /**
     * Anchors that could not be found during this patch run.
     */
    public function getFailed(): array {
        return $this->failed;
    }

    private function apply(string $anchor, string $replacement, int $limit): bool {
        if ($anchor === '' || !str_contains($this->code, $anchor)) {
            $this->fail($anchor);

            return false;
        }

        // limit 0 = replace every occurrence
        if ($limit <= 0) {
            $this->code = str_replace($anchor, $replacement, $this->code);

            return true;
        }

        $offset = 0;

        for ($i = 0; $i < $limit; $i++) {
            $pos = strpos($this->code, $anchor, $offset);

            if ($pos === false) {
                break;
            }

            $this->code = substr_replace($this->code, $replacement, $pos, strlen($anchor));
            $offset     = $pos + strlen($replacement);
        }

        return true;
    }

    private function fail(string $anchor): void {
        $this->failed[] = $anchor;

        if ($this->log) {
            $this->log->write('Admin Tweaks' . ($this->tweak ? ' [' . $this->tweak . ']' : '') . ': anchor not found in ' . $this->route . '.twig, patch skipped. Anchor: ' . $anchor);
        }
    }

    private function readTemplate(string $route): string {
        $file = DIR_TEMPLATE . $route . '.twig';

        return is_file($file) ? (string)file_get_contents($file) : '';
    }
}

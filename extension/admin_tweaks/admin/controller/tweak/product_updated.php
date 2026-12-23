<?php

namespace Opencart\Admin\Controller\Extension\AdminTweaks\Tweak;

/**
 * Tweak: Product ID, Last Update & Updated By
 *
 * Hooks:
 *  defaultSort  -> admin/controller/catalog/product/before          (default list sort = last updated)
 *  defaultSort  -> admin/controller/catalog/product.list/before     (same, for the AJAX list)
 *  sortBefore   -> admin/model/catalog/product.getProducts/before   (allow ORDER BY p.date_modified)
 *  sortAfter    -> admin/model/catalog/product.getProducts/after
 *  recordAdd    -> admin/model/catalog/product.addProduct/after     (also fires for copy)
 *  recordAdd    -> admin/model/catalog/product.addVariant/after
 *  recordEdit   -> admin/model/catalog/product.editProduct/after    (also fires for variant sync)
 *  recordVariant-> admin/model/catalog/product.editVariant/after
 *  recordDelete -> admin/model/catalog/product.deleteProduct/after
 *  patchList    -> admin/view/catalog/product_list/before           (adds the columns)
 */
class ProductUpdated extends \Opencart\System\Library\Extension\AdminTweaks\Tweak {

    public const SORT = 'p.date_modified';

    private const TH_IMAGE    = '<th class="text-center col-1">{{ column_image }}</th>';
    private const TD_IMAGE    = '<td class="text-center"><img src="{{ product.image }}"';
    private const TH_MODEL    = '{{ column_model }}</a></th>';
    private const TD_MODEL    = '<td class="d-none d-lg-table-cell">{{ product.model }}</td>';
    private const EMPTY_ROW   = '<td class="text-center" colspan="7">{{ text_no_results }}</td>';

    /**
     * Real DB object while getProducts() runs with the ORDER BY rewrite proxy.
     */
    private static ?object $db_original = null;

    public function definition(): array {
        $this->loadLanguage();

        return [
            'group'       => 'catalog',
            'title'       => $this->text('title'),
            'description' => $this->text('description'),
            'version'     => '0.1.0',
            'fields'      => [
                'show_id' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_show_id'),
                    'help'    => $this->text('help_show_id'),
                    'default' => 1,
                ],
                'show_updated' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_show_updated'),
                    'help'    => $this->text('help_show_updated'),
                    'default' => 1,
                ],
                'user_display' => [
                    'type'    => 'select',
                    'label'   => $this->text('entry_user_display'),
                    'help'    => $this->text('help_user_display'),
                    'default' => 'both',
                    'options' => [
                        'both'     => $this->text('text_both'),
                        'name'     => $this->text('text_name'),
                        'username' => $this->text('text_username'),
                    ],
                ],
                'date_format' => [
                    'type'    => 'text',
                    'label'   => $this->text('entry_date_format'),
                    'help'    => $this->text('help_date_format'),
                    'default' => 'Y-m-d h:i:s a',
                ],
                'default_sort' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_default_sort'),
                    'help'    => $this->text('help_default_sort'),
                    'default' => 1,
                ],
            ],
            'hooks' => [
                ['trigger' => 'admin/controller/catalog/product/before', 'method' => 'defaultSort'],
                ['trigger' => 'admin/controller/catalog/product.list/before', 'method' => 'defaultSort'],
                ['trigger' => 'admin/model/catalog/product.getProducts/before', 'method' => 'sortBefore'],
                ['trigger' => 'admin/model/catalog/product.getProducts/after', 'method' => 'sortAfter'],
                ['trigger' => 'admin/model/catalog/product.addProduct/after', 'method' => 'recordAdd'],
                ['trigger' => 'admin/model/catalog/product.addVariant/after', 'method' => 'recordAdd'],
                ['trigger' => 'admin/model/catalog/product.editProduct/after', 'method' => 'recordEdit'],
                ['trigger' => 'admin/model/catalog/product.editVariant/after', 'method' => 'recordVariant'],
                ['trigger' => 'admin/model/catalog/product.deleteProduct/after', 'method' => 'recordDelete'],
                ['trigger' => 'admin/view/catalog/product_list/before', 'method' => 'patchList'],
            ],
        ];
    }

    public function install(): void {
        $this->load->model($this->route());

        $this->model_extension_admin_tweaks_tweak_product_updated->install();
    }

    /**
     * Event: admin/controller/catalog/product(.list)/before
     * No sort chosen yet -> newest updated first.
     */
    public function defaultSort(string &$route, array &$args): void {
        if (!$this->isActive() || !$this->option('default_sort') || isset($this->request->get['sort'])) {
            return;
        }

        $this->request->get['sort'] = self::SORT;

        if (!isset($this->request->get['order'])) {
            $this->request->get['order'] = 'DESC';
        }
    }

    /**
     * Event: admin/model/catalog/product.getProducts/before
     *
     * Core getProducts() only allows a fixed list of sort columns. For p.date_modified
     * we let it fall back to its default "ORDER BY `pd`.`name`" and swap the DB object
     * for a proxy that rewrites that one clause in this one query.
     */
    public function sortBefore(string &$route, array &$args): void {
        if (!$this->isActive() || ($args[0]['sort'] ?? '') !== self::SORT) {
            return;
        }

        unset($args[0]['sort']);

        $db = $this->registry->get('db');

        self::$db_original = $db;

        $this->registry->set('db', new class($db) {
            private object $db;
            private bool $done = false;

            public function __construct(object $db) {
                $this->db = $db;
            }

            public function query(string $sql): mixed {
                if (!$this->done) {
                    $count = 0;
                    $sql   = preg_replace('/ ORDER BY `pd`\.`name` (ASC|DESC)/', ' ORDER BY `p`.`date_modified` $1, `p`.`product_id` $1', $sql, 1, $count);

                    $this->done = $count > 0;
                }

                return $this->db->query($sql);
            }

            public function __call(string $method, array $args): mixed {
                return $this->db->$method(...$args);
            }
        });
    }

    /**
     * Event: admin/model/catalog/product.getProducts/after
     */
    public function sortAfter(string &$route, array &$args, mixed &$output): void {
        if (self::$db_original !== null) {
            $this->registry->set('db', self::$db_original);

            self::$db_original = null;
        }
    }

    /**
     * Event: admin/model/catalog/product.addProduct/after, addVariant/after (output = new product_id)
     */
    public function recordAdd(string &$route, array &$args, mixed &$output): void {
        $this->record((int)$output);
    }

    /**
     * Event: admin/model/catalog/product.editProduct/after (args: product_id, data)
     */
    public function recordEdit(string &$route, array &$args, mixed &$output): void {
        $this->record((int)($args[0] ?? 0));
    }

    /**
     * Event: admin/model/catalog/product.editVariant/after (args: master_id, product_id, data)
     */
    public function recordVariant(string &$route, array &$args, mixed &$output): void {
        $this->record((int)($args[1] ?? 0));
    }

    /**
     * Event: admin/model/catalog/product.deleteProduct/after
     */
    public function recordDelete(string &$route, array &$args, mixed &$output): void {
        if (!$this->isActive() || empty($args[0])) {
            return;
        }

        $this->load->model($this->route());

        $this->model_extension_admin_tweaks_tweak_product_updated->deleteLog((int)$args[0]);
    }

    /**
     * Event: admin/view/catalog/product_list/before
     */
    public function patchList(string &$route, array &$data, string &$code, string &$output): void {
        if (!$this->isActive()) {
            return;
        }

        $show_id      = (bool)$this->option('show_id');
        $show_updated = (bool)$this->option('show_updated');

        $this->loadLanguage();

        $patcher = $this->patcher($route, $code);

        if ($show_id) {
            // Header and cell must both patch, otherwise the table columns would shift.
            if ($patcher->has(self::TH_IMAGE) && $patcher->has(self::TD_IMAGE)) {
                $patcher->before(self::TH_IMAGE, '<th class="text-center" style="width: 1px; white-space: nowrap;">{{ at_product_updated.column_id }}</th>');
                $patcher->before(self::TD_IMAGE, '<td class="text-center">{{ product.product_id }}</td>');
                $patcher->replace(self::EMPTY_ROW, str_replace('colspan="7"', 'colspan="8"', self::EMPTY_ROW));
            } else {
                $this->log->write('Admin Tweaks [product_updated]: ' . $route . '.twig image column anchors not found, Product ID column skipped.');
            }
        }

        // "Model / Last Updated" header so the sort can be switched from the list.
        $patcher->replace(self::TH_MODEL, '{{ column_model }}</a>'
            . ' / <a href="{{ at_product_updated.sort_updated }}"{% if sort == \'' . self::SORT . '\' %} class="{{ order|lower }}"{% endif %}>{{ at_product_updated.column_updated }}</a></th>');

        if ($show_updated) {
            $patcher->replace(self::TD_MODEL, '<td class="d-none d-lg-table-cell">{{ product.model }}'
                . '{% set at_info = at_product_updated.rows[product.product_id] ?? null %}'
                . '{% if at_info %}<div class="small text-success">'
                . '{{ at_product_updated.text_last_update }} {{ at_info.date }}'
                . '<br/>{{ at_product_updated.text_updated_by }} {{ at_info.user ?: \'-\' }}'
                . '</div>{% endif %}</td>');
        }

        $code = $patcher->getCode();

        $rows = [];

        if ($show_updated && !empty($data['products'])) {
            $this->load->model($this->route());

            $logs   = $this->model_extension_admin_tweaks_tweak_product_updated->getLogs(array_column($data['products'], 'product_id'));
            $format = (string)$this->option('date_format') ?: 'Y-m-d h:i:s a';

            foreach ($data['products'] as $product) {
                $time = !empty($product['date_modified']) ? strtotime($product['date_modified']) : false;

                $rows[$product['product_id']] = [
                    'date' => $time ? date($format, $time) : '-',
                    'user' => isset($logs[$product['product_id']]) ? $this->formatUser($logs[$product['product_id']]) : '',
                ];
            }
        }

        // Reuse the core Model sort link so every active filter and the order toggle are kept.
        $sort_updated = str_replace('sort=p.model', 'sort=' . self::SORT, (string)($data['sort_model'] ?? ''));

        // Switching to this sort from another column starts with the newest first.
        if (($data['sort'] ?? '') !== self::SORT) {
            $sort_updated = str_replace('order=ASC', 'order=DESC', $sort_updated);
        }

        $data['at_product_updated'] = [
            'rows'             => $rows,
            'sort_updated'     => $sort_updated,
            'column_id'        => $this->text('column_id'),
            'column_updated'   => $this->text('column_updated'),
            'text_last_update' => $this->text('text_last_update'),
            'text_updated_by'  => $this->text('text_updated_by'),
        ];
    }

    private function record(int $product_id): void {
        if (!$product_id || !$this->isActive() || !$this->user->isLogged()) {
            return;
        }

        $this->load->model($this->route());

        $this->model_extension_admin_tweaks_tweak_product_updated->addLog($product_id, (int)$this->user->getId());
    }

    private function formatUser(array $log): string {
        $name     = trim($log['firstname'] . ' ' . $log['lastname']);
        $username = (string)$log['username'];

        if ($username === '') {
            return '';
        }

        switch ($this->option('user_display')) {
            case 'username':
                return $username;
            case 'name':
                return $name ?: $username;
            default:
                return $name ? $name . ' (' . $username . ')' : $username;
        }
    }
}

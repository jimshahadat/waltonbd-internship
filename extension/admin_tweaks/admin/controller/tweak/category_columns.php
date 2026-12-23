<?php

namespace Opencart\Admin\Controller\Extension\AdminTweaks\Tweak;

/**
 * Tweak: Category ID & Product Count Columns
 *
 * Hooks:
 *  patchList -> admin/view/catalog/category_list/before  (adds Category ID + Products columns)
 */
class CategoryColumns extends \Opencart\System\Library\Extension\AdminTweaks\Tweak {

    /**
     * Core category_list.twig anchors: columns are inserted right after Category Name.
     */
    private const TH_ANCHOR    = '{{ column_name }}</a></th>';
    private const TD_ANCHOR    = '<td>{{ category.name }}</td>';
    private const EMPTY_ANCHOR = '<td class="text-center" colspan="5">{{ text_no_results }}</td>';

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
                'show_count' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_show_count'),
                    'help'    => $this->text('help_show_count'),
                    'default' => 1,
                ],
                'count_link' => [
                    'type'    => 'switch',
                    'label'   => $this->text('entry_count_link'),
                    'help'    => $this->text('help_count_link'),
                    'default' => 1,
                ],
            ],
            'hooks' => [
                ['trigger' => 'admin/view/catalog/category_list/before', 'method' => 'patchList'],
            ],
        ];
    }

    /**
     * Event: admin/view/catalog/category_list/before
     */
    public function patchList(string &$route, array &$data, string &$code, string &$output): void {
        if (!$this->isActive()) {
            return;
        }

        $show_id    = (bool)$this->option('show_id');
        $show_count = (bool)$this->option('show_count');

        if (!$show_id && !$show_count) {
            return;
        }

        $this->loadLanguage();

        $patcher = $this->patcher($route, $code);

        // Header and cell must both patch, otherwise the table columns would shift.
        if (!$patcher->has(self::TH_ANCHOR) || !$patcher->has(self::TD_ANCHOR)) {
            $this->log->write('Admin Tweaks [category_columns]: ' . $route . '.twig anchors not found, columns skipped.');

            return;
        }

        $th = '';
        $td = '';

        if ($show_id) {
            $th .= '<th class="text-center" style="width: 1px; white-space: nowrap;">{{ at_category_columns.column_id }}</th>';
            $td .= '<td class="text-center">{{ category.category_id }}</td>';
        }

        if ($show_count) {
            $th .= '<th class="text-center" style="width: 1px; white-space: nowrap;">{{ at_category_columns.column_products }}</th>';
            $td .= '<td class="text-center">'
                . '{% set at_count = at_category_columns.counts[category.category_id] ?? 0 %}'
                . '{% if at_category_columns.count_link and at_count %}'
                . '<a href="{{ at_category_columns.product_url }}&filter_category_id={{ category.category_id }}" target="_blank" data-bs-toggle="tooltip" title="{{ at_category_columns.text_view_products }}" class="badge bg-primary text-decoration-none">{{ at_count }}</a>'
                . '{% else %}'
                . '<span class="badge {% if at_count %}bg-primary{% else %}bg-secondary{% endif %}">{{ at_count }}</span>'
                . '{% endif %}'
                . '</td>';
        }

        $patcher->after(self::TH_ANCHOR, $th);
        $patcher->after(self::TD_ANCHOR, $td);

        $colspan = 5 + (int)$show_id + (int)$show_count;
        $patcher->replace(self::EMPTY_ANCHOR, str_replace('colspan="5"', 'colspan="' . $colspan . '"', self::EMPTY_ANCHOR));

        $code = $patcher->getCode();

        $counts = [];

        if ($show_count && !empty($data['categories'])) {
            $this->load->model($this->route());

            $counts = $this->model_extension_admin_tweaks_tweak_category_columns->getProductCounts(array_column($data['categories'], 'category_id'));
        }

        $data['at_category_columns'] = [
            'counts'             => $counts,
            'count_link'         => (bool)$this->option('count_link'),
            'product_url'        => $this->url->link('catalog/product', 'user_token=' . $this->session->data['user_token']),
            'column_id'          => $this->text('column_id'),
            'column_products'    => $this->text('column_products'),
            'text_view_products' => $this->text('text_view_products'),
        ];
    }
}

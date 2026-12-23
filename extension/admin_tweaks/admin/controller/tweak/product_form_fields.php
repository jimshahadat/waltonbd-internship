<?php

namespace Opencart\Admin\Controller\Extension\AdminTweaks\Tweak;

/**
 * Tweak: Product Form Fields (hide unused tabs / fields)
 *
 * Hooks:
 *  patchForm -> admin/view/catalog/product_form/before  (injects a small hide script)
 *
 * Hidden tabs and fields stay inside the <form>: they are only made invisible, so
 * their current values are still posted on save and no product data is lost.
 * Tabs/fields that core validates on save (General, Data, SEO, Model) are not offered.
 */
class ProductFormFields extends \Opencart\System\Library\Extension\AdminTweaks\Tweak {

    /**
     * Core product_form.twig tab ids that can be hidden.
     */
    private const TABS = ['links', 'attribute', 'option', 'subscription', 'discount', 'image', 'reward', 'design', 'report'];

    /**
     * Hideable fields: key => [element selector, 'row' | 'legend'].
     * 'row' hides the closest .row of the element (label + input), 'legend' hides the
     * heading of the element's fieldset.
     */
    private const FIELDS = [
        'meta_keyword'   => ['[id^="input-meta-keyword-"]', 'row'],
        'tag'            => ['[id^="input-tag-"]', 'row'],
        'product_code'   => ['#input-code', 'row'],
        'tax_class'      => ['#input-tax-class', 'row'],
        'quantity'       => ['#input-quantity', 'row'],
        'minimum'        => ['#input-minimum', 'row'],
        'subtract'       => ['#input-subtract', 'row'],
        'stock_status'   => ['#input-stock-status', 'row'],
        'location'       => ['#input-location', 'row'],
        'date_available' => ['#input-date-available', 'row'],
        'shipping'       => ['#input-shipping', 'row'],
        'dimension'      => ['#input-length', 'row'],
        'length_class'   => ['#input-length-class', 'row'],
        'weight'         => ['#input-weight', 'row'],
        'weight_class'   => ['#input-weight-class', 'row'],
        'sort_order'     => ['#input-sort-order', 'row'],
        'manufacturer'   => ['#input-manufacturer', 'row'],
        'filter'         => ['#input-filter', 'row'],
        'store'          => ['[id^="input-store-"]', 'row'],
        'download'       => ['#input-download', 'row'],
        'related'        => ['#input-related', 'row'],
    ];

    /**
     * Section options: hide the section heading plus these fields. Core keeps Status and
     * Sort Order inside the Specification fieldset, so whole fieldsets are never hidden.
     */
    private const SECTIONS = [
        'section_stock' => ['#input-quantity', ['quantity', 'minimum', 'subtract', 'stock_status', 'location', 'date_available']],
        'section_spec'  => ['#input-length', ['shipping', 'dimension', 'length_class', 'weight', 'weight_class']],
    ];

    public function definition(): array {
        $this->loadLanguage();

        $tabs = [];

        foreach (self::TABS as $tab) {
            $tabs[$tab] = $this->text('tab_' . $tab);
        }

        // Each section option is listed right before its first field.
        $fields = [];

        foreach (array_keys(self::FIELDS) as $field) {
            foreach (self::SECTIONS as $section => [, $rows]) {
                if ($rows[0] == $field) {
                    $fields[$section] = $this->text('field_' . $section);
                }
            }

            $fields[$field] = $this->text('field_' . $field);
        }

        return [
            'group'       => 'catalog',
            'title'       => $this->text('title'),
            'description' => $this->text('description'),
            'version'     => '0.1.0',
            'fields'      => [
                'hide_tabs' => [
                    'type'    => 'multiselect',
                    'label'   => $this->text('entry_hide_tabs'),
                    'help'    => $this->text('help_hide_tabs'),
                    'default' => ['subscription', 'discount', 'reward', 'design', 'report'],
                    'options' => $tabs,
                ],
                'hide_fields' => [
                    'type'    => 'multiselect',
                    'label'   => $this->text('entry_hide_fields'),
                    'help'    => $this->text('help_hide_fields'),
                    'default' => ['product_code', 'section_stock', 'section_spec'],
                    'options' => $fields,
                ],
                'extra_tabs' => [
                    'type'    => 'text',
                    'label'   => $this->text('entry_extra_tabs'),
                    'help'    => $this->text('help_extra_tabs'),
                    'default' => '',
                ],
            ],
            'hooks' => [
                ['trigger' => 'admin/view/catalog/product_form/before', 'method' => 'patchForm'],
            ],
        ];
    }

    /**
     * Event: admin/view/catalog/product_form/before
     */
    public function patchForm(string &$route, array &$data, string &$code, string &$output): void {
        if (!$this->isActive()) {
            return;
        }

        $tabs = array_values(array_intersect((array)$this->option('hide_tabs'), self::TABS));

        // Extra tab ids typed by the admin (tabs added by other extensions), e.g. "tab-b2b, tab-milestone".
        foreach (explode(',', (string)$this->option('extra_tabs')) as $tab) {
            $tab = preg_replace('/^#?(tab-)?/', '', trim($tab));

            if ($tab !== '' && preg_match('/^[a-zA-Z0-9_-]+$/', $tab) && !in_array($tab, ['general', 'data', 'seo'])) {
                $tabs[] = $tab;
            }
        }

        $fields = [];

        foreach ((array)$this->option('hide_fields') as $key) {
            if (isset(self::SECTIONS[$key])) {
                [$anchor, $rows] = self::SECTIONS[$key];

                $fields[] = [$anchor, 'legend'];

                foreach ($rows as $row) {
                    $fields[] = self::FIELDS[$row];
                }
            } elseif (isset(self::FIELDS[$key])) {
                $fields[] = self::FIELDS[$key];
            }
        }

        $fields = array_values(array_unique($fields, SORT_REGULAR));

        if (!$tabs && !$fields) {
            return;
        }

        $patcher = $this->patcher($route, $code);

        $patcher->before('{{ footer }}', $this->script(array_values(array_unique($tabs)), $fields));

        $code = $patcher->getCode();
    }

    private function script(array $tabs, array $fields): string {
        $config = json_encode(['tabs' => $tabs, 'fields' => $fields], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

        // {% verbatim %} keeps Twig from parsing the JSON / JS braces.
        return '{% verbatim %}<script type="text/javascript"><!--
$(function() {
    var config = ' . $config . ';

    $.each(config.tabs, function(i, tab) {
        $(\'#form-product a[href="#tab-\' + tab + \'"]\').closest(\'li\').addClass(\'d-none\');
        $(\'#tab-\' + tab).addClass(\'d-none\');
    });

    $.each(config.fields, function(i, field) {
        var element = $(\'#form-product\').find(field[0]);

        if (field[1] == \'legend\') {
            element.closest(\'fieldset\').children(\'legend\').addClass(\'d-none\');
        } else {
            element.closest(\'.row\').addClass(\'d-none\');
        }
    });
});
//--></script>{% endverbatim %}';
    }
}

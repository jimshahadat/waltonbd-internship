<?php

namespace Opencart\Admin\Model\Extension\BbPriceFilter\Module;

class BbPriceFilter extends \Opencart\System\Engine\Model
{
    /**
     * Install
     */
    public function install(): void
    {
        $this->load->model('setting/event');

        $this->model_setting_event->deleteEventByCode('bb_price_filter.catalog.filter.zero_count');
        $this->model_setting_event->deleteEventByCode('bb_price_filter.catalog.category.zero_count');

        // Sidebar Filter widget - hide filters with 0 matching products
        $this->model_setting_event->addEvent([
            'code' => 'bb_price_filter.catalog.filter.zero_count',
            'description' => 'Price filter - hide sidebar filters with 0 matching products under the active price range.',
            'trigger' => 'catalog/view/extension/opencart/module/filter/before',
            'action' => 'extension/bb_price_filter/module/bb_price_filter.filterZeroCount',
            'status' => 1,
            'sort_order' => 0
        ]);

        // Sidebar Category widget - hide sub-categories with 0 matching products
        $this->model_setting_event->addEvent([
            'code' => 'bb_price_filter.catalog.category.zero_count',
            'description' => 'Price filter - hide sidebar sub-categories with 0 matching products under the active price range.',
            'trigger' => 'catalog/view/extension/opencart/module/category/before',
            'action' => 'extension/bb_price_filter/module/bb_price_filter.categoryZeroCount',
            'status' => 1,
            'sort_order' => 0
        ]);

        // Default the module Status to ON, so the storefront keeps working
        // exactly as before immediately after install (no manual toggle
        // needed). Only set it if nothing is stored yet, so a re-install
        // never overrides an admin's own OFF choice.
        if ($this->config->get('module_bb_price_filter_status') === null) {
            $this->load->model('setting/setting');

            $this->model_setting_setting->editSetting('module_bb_price_filter', [
                'module_bb_price_filter_status' => 1
            ]);
        }

        // Register this extension's own admin autoload entry if missing
        // (needed so extension/bb_price_filter/admin/... classes keep
        // autoloading on requests after this one).
        $this->load->model('setting/extension');

        if (!$this->model_setting_extension->getInstallByCode('bb_price_filter')) {
            $this->model_setting_extension->addInstall([
                'extension_id' => 0,
                'extension_download_id' => 0,
                'name' => 'Price Filter',
                'description' => 'Price Filter extension (admin-side autoload registration).',
                'code' => 'bb_price_filter',
                'version' => '1.0.0',
                'author' => 'Walton Hi-Tech Industries PLC.',
                'link' => 'https://waltonbd.com/',
                'status' => 1
            ]);
        }
    }

    /**
     * Uninstall
     */
    public function uninstall(): void
    {
        $this->load->model('setting/event');

        $this->model_setting_event->deleteEventByCode('bb_price_filter.catalog.filter.zero_count');
        $this->model_setting_event->deleteEventByCode('bb_price_filter.catalog.category.zero_count');
    }
}

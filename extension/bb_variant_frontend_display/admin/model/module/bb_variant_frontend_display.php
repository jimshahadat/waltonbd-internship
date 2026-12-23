<?php

namespace Opencart\Admin\Model\Extension\BbVariantFrontendDisplay\Module;

class BbVariantFrontendDisplay extends \Opencart\System\Engine\Model
{
    /**
     * Install
     */
    public function install(): void
    {
        $this->load->model('setting/event');

        $this->deleteLegacyEvents();

        $this->model_setting_event->deleteEventByCode('bb_variant_frontend_display.product.view');
        $this->model_setting_event->deleteEventByCode('bb_variant_frontend_display.catalog.category.products.before');
        $this->model_setting_event->deleteEventByCode('bb_variant_frontend_display.catalog.category.products');
        $this->model_setting_event->deleteEventByCode('bb_variant_frontend_display.catalog.category.total.before');

        // Product page - option swatches (variant_groups/variant_combos)
        // for switching between variants, plus a price range when landing
        // on the master's own page with differently priced variants.
        $this->model_setting_event->addEvent([
            'code' => 'bb_variant_frontend_display.product.view',
            'description' => 'Variant Frontend Display - inject option swatches and price range on the product page.',
            'trigger' => 'catalog/view/product/product/before',
            'action' => 'extension/bb_variant_frontend_display/module/bb_variant_frontend_display.injectProductVariantData',
            'status' => 1,
            'sort_order' => 0
        ]);

        // Category listing - exclude variant/child products at the query
        // level (before bb_price_filter applies LIMIT/OFFSET), so
        // pagination stays accurate. Registered on both getProducts and
        // getTotalProducts so the same page-sized slice and the same total
        // count are always computed off the same master-only row set.
        $this->model_setting_event->addEvent([
            'code' => 'bb_variant_frontend_display.catalog.category.products.before',
            'description' => 'Variant Frontend Display - exclude variant/child products from the category listing query before pagination is applied.',
            'trigger' => 'catalog/model/extension/bb_price_filter/module/bb_price_filter.getProducts/before',
            'action' => 'extension/bb_variant_frontend_display/module/bb_variant_frontend_display.injectMasterOnlyFilter',
            'status' => 1,
            'sort_order' => 0
        ]);

        $this->model_setting_event->addEvent([
            'code' => 'bb_variant_frontend_display.catalog.category.total.before',
            'description' => 'Variant Frontend Display - exclude variant/child products from the category product count.',
            'trigger' => 'catalog/model/extension/bb_price_filter/module/bb_price_filter.getTotalProducts/before',
            'action' => 'extension/bb_variant_frontend_display/module/bb_variant_frontend_display.injectMasterOnlyFilter',
            'status' => 1,
            'sort_order' => 0
        ]);

        // Category listing - attach each master's variant price range once
        // the (already master-only) rows come back.
        $this->model_setting_event->addEvent([
            'code' => 'bb_variant_frontend_display.catalog.category.products',
            'description' => 'Variant Frontend Display - attach variant price range to each category listing row.',
            'trigger' => 'catalog/model/extension/bb_price_filter/module/bb_price_filter.getProducts/after',
            'action' => 'extension/bb_variant_frontend_display/module/bb_variant_frontend_display.filterCategoryProducts',
            'status' => 1,
            'sort_order' => 0
        ]);

        // Default the module Status to ON, so the storefront keeps working
        // exactly as before immediately after install (no manual toggle
        // needed). Only set it if nothing is stored yet, so a re-install
        // never overrides an admin's own OFF choice.
        if ($this->config->get('module_bb_variant_frontend_display_status') === null) {
            $this->load->model('setting/setting');

            $this->model_setting_setting->editSetting('module_bb_variant_frontend_display', [
                'module_bb_variant_frontend_display_status' => 1
            ]);
        }

        // Register this extension's own admin autoload entry if missing
        // (needed so extension/bb_variant_frontend_display/admin/... classes
        // keep autoloading on requests after this one).
        $this->load->model('setting/extension');

        if (!$this->model_setting_extension->getInstallByCode('bb_variant_frontend_display')) {
            $this->model_setting_extension->addInstall([
                'extension_id' => 0,
                'extension_download_id' => 0,
                'name' => 'Variant Frontend Display',
                'description' => 'Variant Frontend Display extension (admin-side autoload registration).',
                'code' => 'bb_variant_frontend_display',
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

        $this->model_setting_event->deleteEventByCode('bb_variant_frontend_display.product.view');
        $this->model_setting_event->deleteEventByCode('bb_variant_frontend_display.catalog.category.products.before');
        $this->model_setting_event->deleteEventByCode('bb_variant_frontend_display.catalog.category.products');
        $this->model_setting_event->deleteEventByCode('bb_variant_frontend_display.catalog.category.total.before');

        $this->deleteLegacyEvents();
    }

    /**
     * Stale event codes from earlier builds of this extension, either aimed
     * at a different project (Related Products - never part of this
     * extension's scope here) or superseded by a later fix (the old
     * getTotalProducts/after override, replaced by excluding variants
     * before pagination runs instead of recomputing the total after it).
     * Clean these up on install/uninstall so no stale event ever tries to
     * call a method this class doesn't have.
     */
    private function deleteLegacyEvents(): void
    {
        $this->model_setting_event->deleteEventByCode('bb_variant_frontend_display.catalog.product.related');
        $this->model_setting_event->deleteEventByCode('bb_variant_frontend_display.catalog.category.total');
    }
}

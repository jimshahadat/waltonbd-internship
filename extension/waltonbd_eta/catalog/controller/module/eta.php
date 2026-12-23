<?php

namespace Opencart\Catalog\Controller\Extension\WaltonbdEta\Module;

/**
 * Walton ETA History - storefront injection.
 *
 * Event: catalog/view/product/product/after
 *
 * Splices two things into the rendered blueberry product page, but only when
 * the latest ETA entry's visibility is "Show":
 *   - an ETA info box at the top of the right-column product summary
 *     (bb-single-pro-contact)
 *   - an "ETA History" tab (nav button inside #productTabSection + a matching
 *     .tab-content pane) carrying the full change-log table
 *
 * No blueberry template is edited; everything is string-spliced into $output,
 * mirroring the admin-side approach.
 */
class Eta extends \Opencart\System\Engine\Controller {
    /** Per-request caches. */
    private static ?array $restricted_tree    = null; // all restricted cat IDs (+ descendants)
    private static ?int   $visitor_uid        = null; // bridge user_id (-1 = not logged in)
    private static ?array $visitor_allowed    = null; // cat IDs the visitor may access
    private static ?array $hidden_pids_cache  = null; // product IDs to hide for this visitor

    // ---- Category filter (menu, listings) -------------------------

    /**
     * Event: catalog/model/catalog/category.getCategories/after
     *
     * For unauthorised visitors: removes restricted categories entirely.
     * For authorised visitors: removes only the restricted categories they
     * do NOT have access to; those they can access stay visible.
     */
    public function filterCategoryList(string &$route, array &$args, mixed &$output): void {
        if (!is_array($output) || !$output) {
            return;
        }

        $this->ensureModel();

        $tree = $this->restrictedTree();

        if (!$tree) {
            return; // nothing restricted - pass everything through.
        }

        $allowed = $this->visitorAllowedCategoryIds();

        $output = array_values(array_filter($output, function ($cat) use ($tree, $allowed) {
            $cid = (int)($cat['category_id'] ?? 0);

            // Not a restricted category → always visible.
            if (!in_array($cid, $tree, true)) {
                return true;
            }

            // Restricted but the user is explicitly allowed → visible.
            if (in_array($cid, $allowed, true)) {
                return true;
            }

            return false;
        }));
    }

    // ---- Product filter (search, specials, related, listings) -----

    /**
     * Event: catalog/model/catalog/product.getProducts/after
     *        catalog/model/catalog/product.getSpecials/after
     *        catalog/model/catalog/product.getRelated/after
     *
     * Hidden product set = (all restricted products) minus (products the
     * visitor may access). Authorised visitors see their allowed products
     * everywhere; unauthorised visitors see no restricted products.
     */
    public function filterProductList(string &$route, array &$args, mixed &$output): void {
        if (!is_array($output) || !$output) {
            return;
        }

        $hidden = $this->hiddenProductIds();

        if (!$hidden) {
            return;
        }

        $output = array_values(array_filter($output, function ($product) use ($hidden) {
            return !isset($product['product_id']) || !in_array((int)$product['product_id'], $hidden, true);
        }));
    }

    // ---- Shared helpers -------------------------------------------

    private function ensureModel(): void {
        $this->load->model('extension/waltonbd_eta/module/eta');
    }

    /**
     * All restricted category IDs including descendants (cached per request).
     */
    private function restrictedTree(): array {
        if (self::$restricted_tree === null) {
            self::$restricted_tree = $this->model_extension_waltonbd_eta_module_eta->getRestrictedCategoryTreeIds();
        }

        return self::$restricted_tree;
    }

    /**
     * Bridge user_id for the current visitor, or -1 if not logged in
     * (cached per request).
     */
    private function visitorUid(): int {
        if (self::$visitor_uid === null) {
            self::$visitor_uid = $this->getBridgeUserId(); // defined below.
        }

        return self::$visitor_uid;
    }

    /**
     * Category IDs (within the restricted tree) that the current visitor is
     * allowed to access. Empty for unauthorised visitors (cached per request).
     */
    private function visitorAllowedCategoryIds(): array {
        if (self::$visitor_allowed === null) {
            $uid = $this->visitorUid();

            if ($uid > 0) {
                // User's explicitly granted restricted categories (from oc_user).
                $granted = $this->model_extension_waltonbd_eta_module_eta->getUserRestrictedCategories($uid);

                // Expand with ancestor walk-up + descendants:
                // granting PC(26) also surfaces products on parent Desktops(20)
                // because Desktops is PC's ancestor in oc_category_path.
                self::$visitor_allowed = $granted
                    ? $this->model_extension_waltonbd_eta_module_eta->getAccessibleCategoryIds($granted)
                    : [];
            } else {
                self::$visitor_allowed = [];
            }
        }

        return self::$visitor_allowed;
    }

    /**
     * Product IDs to hide from this visitor (cached per request).
     *
     * Rule (verified with real data):
     * - A product is restricted if it belongs to ANY category in the restricted
     *   tree (any-restricted rule: multi-cat products still hidden).
     * - It becomes visible if the visitor's accessible category set (granted +
     *   ancestors + descendants) covers any of its categories.
     */
    private function hiddenProductIds(): array {
        if (self::$hidden_pids_cache !== null) {
            return self::$hidden_pids_cache;
        }

        $this->ensureModel();

        $restricted_pids = $this->model_extension_waltonbd_eta_module_eta->getRestrictedProductIds();

        if (!$restricted_pids) {
            self::$hidden_pids_cache = [];

            return self::$hidden_pids_cache;
        }

        $allowed_cats = $this->visitorAllowedCategoryIds();

        if ($allowed_cats) {
            $allowed_pids = $this->model_extension_waltonbd_eta_module_eta->getProductsInCategories($allowed_cats);
            self::$hidden_pids_cache = array_values(array_diff($restricted_pids, $allowed_pids));
        } else {
            self::$hidden_pids_cache = $restricted_pids;
        }

        return self::$hidden_pids_cache;
    }

    public function injectProductEta(string &$route, array &$data, mixed &$output): void {
        if (!is_string($output)) {
            return;
        }

        $product_id = isset($this->request->get['product_id']) ? (int)$this->request->get['product_id'] : 0;

        if (!$product_id) {
            return;
        }

        // Only run on the blueberry product page markup.
        if (strpos($output, 'id="productTabSection"') === false) {
            return;
        }

        $this->load->model('extension/waltonbd_eta/module/eta');

        $histories = $this->model_extension_waltonbd_eta_module_eta->getHistory($product_id);

        if (!$histories) {
            return;
        }

        $latest = $histories[0];

        // Visibility gate: latest entry must be "Show" (1).
        if ((int)$latest['eta_visibility'] !== 1) {
            return;
        }

        $this->load->language('extension/waltonbd_eta/module/eta');

        // entryDate = oldest entry's created date; etaDate = latest ETA date.
        // histories comes from model DESC (newest first); oldest = last element.
        $oldest = $histories[count($histories) - 1];

        $labels = $this->language->all();

        // ---- info box HTML (rendered separately, embedded inside tab pane) ----
        $box_data = array_merge($labels, [
            'heading_title' => $data['heading_title'] ?? '',
            'model'         => $data['model'] ?? '',
            'entry_date'    => $oldest['entry_date_format'],
            'eta_date'      => $latest['eta_date_format'],
            'latest'        => $latest,
            'updated_by'    => trim(($latest['firstname'] ?? '') . ' ' . ($latest['lastname'] ?? ''))
        ]);

        $box_html = $this->load->view('extension/waltonbd_eta/module/eta_box', $box_data);

        // ---- history tab pane: ASC order for frontend (oldest first) ----
        $rows = [];

        foreach (array_reverse($histories) as $h) {
            $rows[] = array_merge($h, [
                'updated_by' => trim(($h['firstname'] ?? '') . ' ' . ($h['lastname'] ?? ''))
            ]);
        }

        // box_html goes into the pane so it renders above the history table.
        $pane_data = array_merge($labels, [
            'box_html'  => $box_html,
            'histories' => $rows
        ]);

        $pane_html = $this->load->view('extension/waltonbd_eta/module/eta_history_tab', $pane_data);

        // ---- Milestone tab pane ----
        $milestones = $this->model_extension_waltonbd_eta_module_eta->getMilestones($product_id);

        $milestone_pane_html = $this->load->view('extension/waltonbd_eta/module/milestone_tab', [
            'milestones' => $milestones
        ]);

        // ---- nav buttons (styled to match blueberry .tab-btn) ----
        $eta_nav_button = '<button data-tab="eta-history" class="tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]">'
            . $this->language->get('tab_eta_history')
            . '<span class="tab-line"></span><span class="tab-arrow"></span></button>';

        $milestone_nav_button = '<button data-tab="milestone" class="tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]">'
            . 'Milestone'
            . '<span class="tab-line"></span><span class="tab-arrow"></span></button>';

        // ---- splice nav buttons ----
        // Insert Milestone first (left), then ETA History (right of Milestone).
        $dl = strpos($output, '<button data-tab="download"');

        if ($dl !== false) {
            $end = strpos($output, '</button>', $dl);

            if ($end !== false) {
                $end += strlen('</button>');
                // Insert both: Milestone then ETA, so tab order is: ...Download | Milestone | ETA History
                $output = substr($output, 0, $end) . $milestone_nav_button . $eta_nav_button . substr($output, $end);
            }
        } else {
            $output = str_replace(
                '<button data-tab="description"',
                $milestone_nav_button . $eta_nav_button . '<button data-tab="description"',
                $output
            );
        }

        // ---- splice panes ----
        // Insert milestone pane then ETA pane (both as first child of the wrapper).
        $output = str_replace(
            '<div class="pt-6">',
            '<div class="pt-6">' . $milestone_pane_html . $pane_html,
            $output
        );
    }

    // ---- Access control (Step 6b) --------------------------------------

    /**
     * Event: catalog/controller/product/category/before
     * Blocks restricted upcoming category pages for unauthorised visitors.
     */
    public function gateCategory(string &$route, array &$args): void {
        $category_id = 0;

        if (!empty($this->request->get['path'])) {
            $parts = explode('_', (string)$this->request->get['path']);
            $category_id = (int)end($parts);
        } elseif (!empty($this->request->get['category_id'])) {
            $category_id = (int)$this->request->get['category_id'];
        }

        if (!$category_id) {
            return;
        }

        $this->load->model('extension/waltonbd_eta/module/eta');

        $involved = $this->model_extension_waltonbd_eta_module_eta->getCategoryAncestors($category_id);

        $this->enforce($involved);
    }

    /**
     * Event: catalog/controller/product/product/before
     * Blocks products that live in a restricted upcoming category.
     */
    public function gateProduct(string &$route, array &$args): void {
        $product_id = isset($this->request->get['product_id']) ? (int)$this->request->get['product_id'] : 0;

        if (!$product_id) {
            return;
        }

        $this->load->model('extension/waltonbd_eta/module/eta');

        $involved = [];

        foreach ($this->model_extension_waltonbd_eta_module_eta->getProductCategoryIds($product_id) as $cid) {
            $involved = array_merge($involved, $this->model_extension_waltonbd_eta_module_eta->getCategoryAncestors($cid));
        }

        $this->enforce(array_values(array_unique($involved)));
    }

    /**
     * Given the categories a page belongs to, decide whether the current
     * visitor may see it. Redirects home when denied.
     */
    private function enforce(array $involved_category_ids): void {
        $restricted = $this->model_extension_waltonbd_eta_module_eta->getEnabledRestrictedCategoryIds();

        // Which restricted categories does this page fall under?
        $page_restricted = array_intersect($involved_category_ids, $restricted);

        if (!$page_restricted) {
            return; // not a restricted page - public, allow.
        }

        $user_id = $this->getBridgeUserId();

        if ($user_id) {
            $user_cats = $this->model_extension_waltonbd_eta_module_eta->getUserRestrictedCategories($user_id);

            // Access if the user is allowed at least one of the page's
            // restricted categories.
            if (array_intersect($page_restricted, $user_cats)) {
                return; // authorised.
            }
        }

        // Denied: send them to the storefront home.
        $this->response->redirect($this->url->link('common/home', 'language=' . $this->config->get('config_language'), true));
    }

    /**
     * Read + verify the signed bridge cookie; returns the admin user_id or 0.
     * Cookie format: "uid.exp.hmac(uid.exp, secret)".
     */
    private function getBridgeUserId(): int {
        $cookie = $this->request->cookie['wbd_eta_auth'] ?? '';

        if (!$cookie || substr_count($cookie, '.') !== 2) {
            return 0;
        }

        [$uid, $exp, $sig] = explode('.', $cookie, 3);

        if ((int)$exp < time()) {
            return 0; // expired.
        }

        $this->load->model('extension/waltonbd_eta/module/eta');

        $secret = $this->model_extension_waltonbd_eta_module_eta->getBridgeSecret();

        if ($secret === '') {
            return 0;
        }

        $expected = hash_hmac('sha256', $uid . '.' . $exp, $secret);

        if (!hash_equals($expected, (string)$sig)) {
            return 0; // tampered.
        }

        return (int)$uid;
    }
}

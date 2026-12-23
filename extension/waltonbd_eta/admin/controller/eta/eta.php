<?php

namespace Opencart\Admin\Controller\Extension\WaltonbdEta\Eta;

/**
 * Walton ETA History - admin controller.
 *
 * - injectEtaTab(): fired on the product form view (event
 *   admin/view/catalog/product_form/after). Renders the ETA History tab pane
 *   and splices a nav tab + the pane into the already-rendered product form
 *   HTML, so no core product template is edited.
 * - list(): returns the product's ETA history as JSON (drives the history
 *   table and the "auto-fill from last entry" behaviour).
 * - add(): validates + stores a new ETA entry, returns the refreshed history.
 */
class Eta extends \Opencart\System\Engine\Controller {
    private string $route = 'extension/waltonbd_eta/eta/eta';

    /**
     * Event: admin/view/catalog/product_form/after
     * Signature for view/after events: (&$route, &$data, &$output)
     */
    public function injectEtaTab(string &$route, array &$data, mixed &$output): void {
        // Only on an existing product (edit) - a brand new product has no id yet.
        if (empty($this->request->get['product_id'])) {
            return;
        }

        // Guard: only splice into the actual product form markup.
        if (!is_string($output) || strpos($output, 'id="form-product"') === false) {
            return;
        }

        $product_id = (int)$this->request->get['product_id'];

        $this->load->language('extension/waltonbd_eta/eta/eta');

        $token = $data['user_token'] ?? ($this->session->data['user_token'] ?? '');

        // ---- Milestone tab (injected first so it appears LEFT of ETA History) ----
        $milestone_data = [
            'product_id'        => $product_id,
            'milestone_list_url' => html_entity_decode($this->url->link('extension/waltonbd_eta/eta/milestone.list', 'user_token=' . $token), ENT_QUOTES, 'UTF-8'),
            'milestone_add_url'  => html_entity_decode($this->url->link('extension/waltonbd_eta/eta/milestone.add', 'user_token=' . $token), ENT_QUOTES, 'UTF-8'),
        ];

        $milestone_pane = $this->load->view('extension/waltonbd_eta/eta/milestone_tab', $milestone_data);
        $milestone_nav  = '<li class="nav-item"><a href="#tab-milestone" data-bs-toggle="tab" class="nav-link">Milestone</a></li>';

        $output = $this->spliceEtaTab($output, $milestone_nav, $milestone_pane);

        // ---- ETA History tab (injected second so it appears RIGHT of Milestone) ----

        // Model Manager dropdown source (DB-managed, from Step 2).
        $this->load->model('extension/waltonbd_eta/eta/eta_model_manager');

        $tab_data = [
            'product_id'         => $product_id,
            'user_token'         => $token,
            'managers'           => $this->model_extension_waltonbd_eta_eta_eta_model_manager->getEnabledManagers(),
            'list_url'           => html_entity_decode($this->url->link($this->route . '.list', 'user_token=' . $token), ENT_QUOTES, 'UTF-8'),
            'add_url'            => html_entity_decode($this->url->link($this->route . '.add', 'user_token=' . $token), ENT_QUOTES, 'UTF-8'),
            'visibility_options' => ['1' => $this->language->get('text_show'), '0' => $this->language->get('text_hide')],
            'status_options'     => ['Pending', 'Processing', 'Rejected', 'Available'],
            'mode_options'       => [
                'SKD'           => 'SKD (Semi Knock Down)',
                'CKD'           => 'CKD (Complete Knock Down)',
                'Manufacturing' => 'Manufacturing'
            ]
        ];

        // Pull all labels for the tab.
        $labels = [
            'tab_eta_history', 'eta_title_label', 'eta_entry_model_manager_label', 'eta_visibility_label',
            'eta_date_label', 'eta_mode_label', 'eta_inform_by_label', 'eta_proposed_by_label',
            'eta_status_label', 'eta_price_range_label', 'eta_reference_sample_label', 'eta_description_label',
            'eta_manufacturing_parts_label', 'eta_import_parts_label', 'eta_local_parts_label',
            'eta_additional_note_label', 'eta_reason_label', 'button_add_eta', 'text_select',
            'text_eta_history', 'column_sl', 'column_model_manager', 'column_inform_by', 'column_reason',
            'column_eta_visibility', 'column_eta_date', 'column_eta_status', 'column_updated_by'
        ];

        foreach ($labels as $label) {
            $tab_data[$label] = $this->language->get($label);
        }

        $eta_pane = $this->load->view('extension/waltonbd_eta/eta/eta_tab', $tab_data);

        $nav_li = '<li class="nav-item"><a href="#tab-eta-history" data-bs-toggle="tab" class="nav-link">' . $this->language->get('tab_eta_history') . '</a></li>';

        $output = $this->spliceEtaTab($output, $nav_li, $eta_pane);
    }

    /**
     * Insert the nav <li> just before the main tab bar's closing </ul>, and the
     * pane as the first child of the main .tab-content. String splicing (not
     * regex replacement) so nothing in the rendered markup is interpreted.
     */
    private function spliceEtaTab(string $output, string $nav_li, string $eta_pane): string {
        $anchor = '<div class="tab-content">';

        $tab_content_pos = strpos($output, $anchor);

        if ($tab_content_pos === false) {
            return $output;
        }

        // nav <li>: before the last </ul> that precedes the main tab-content
        $ul_close_pos = strrpos(substr($output, 0, $tab_content_pos), '</ul>');

        if ($ul_close_pos !== false) {
            $output = substr($output, 0, $ul_close_pos) . $nav_li . substr($output, $ul_close_pos);

            // positions shifted; recompute the tab-content anchor
            $tab_content_pos = strpos($output, $anchor);
        }

        // pane: right after the opening of the main .tab-content
        $insert_at = $tab_content_pos + strlen($anchor);

        return substr($output, 0, $insert_at) . $eta_pane . substr($output, $insert_at);
    }

    /**
     * AJAX: return the product's ETA history (oldest first).
     */
    public function list(): void {
        $this->load->model('extension/waltonbd_eta/eta/eta');

        $product_id = (int)($this->request->get['product_id'] ?? $this->request->post['product_id'] ?? 0);

        $json = [
            'histories' => $this->model_extension_waltonbd_eta_eta_eta->showEtaHistory($product_id)
        ];

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    /**
     * AJAX: validate + insert a new ETA entry, return refreshed history or errors.
     */
    public function add(): void {
        $this->load->language('extension/waltonbd_eta/eta/eta');

        $json = [];
        $error = [];

        $post = $this->request->post;

        $product_id = (int)($post['product_id'] ?? 0);

        // Fields + their max length (0 = length not checked here).
        $fields = [
            'eta_title'               => 150,
            'eta_model_manager'       => 100,
            'eta_inform_by'           => 100,
            'eta_proposed_by'         => 100,
            'eta_mode'                => 100,
            'eta_reference_sample'    => 500,
            'eta_price_range'         => 100,
            'eta_manufacturing_parts' => 500,
            'eta_description'         => 500,
            'eta_import_parts'        => 500,
            'eta_local_parts'         => 500,
            'eta_additional_note'     => 500,
            'eta_reason'              => 500
        ];

        $values = [];

        foreach ($fields as $field => $max) {
            $value = trim((string)($post[$field] ?? ''));
            $values[$field] = $value;

            if ($value === '') {
                $error[$field] = $this->language->get('error_required');
            } elseif ($max && oc_strlen($value) > $max) {
                $error[$field] = sprintf($this->language->get('error_max_length'), $max);
            }
        }

        // ETA date
        $eta_date = trim((string)($post['eta_date'] ?? ''));

        if ($eta_date === '') {
            $error['eta_date'] = $this->language->get('error_eta_date');
        } else {
            $parts = explode('-', $eta_date);

            if (count($parts) !== 3 || !checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
                $error['eta_date'] = $this->language->get('error_eta_date_invalid');
            }
        }

        if (!$product_id) {
            $error['warning'] = $this->language->get('error_product');
        }

        if (!$error) {
            $data = $values;
            $data['product_id']     = $product_id;
            $data['eta_date']       = $eta_date;
            $data['eta_visibility'] = (int)($post['eta_visibility'] ?? 1);
            $data['eta_status']     = (string)($post['eta_status'] ?? 'Pending');

            $this->load->model('extension/waltonbd_eta/eta/eta');

            $this->model_extension_waltonbd_eta_eta_eta->addEtaHistory($data);

            $json['success']   = $this->language->get('text_added');
            $json['histories'] = $this->model_extension_waltonbd_eta_eta_eta->showEtaHistory($product_id);
        } else {
            $json['error'] = $error;
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
}

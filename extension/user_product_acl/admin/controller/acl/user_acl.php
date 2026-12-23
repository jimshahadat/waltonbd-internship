<?php

namespace Opencart\Admin\Controller\Extension\UserProductAcl\Acl;

/**
 * User Product ACL — event handlers
 *
 * Events registered:
 *  injectTab           → admin/view/user/user_form/after
 *  onUserAdd           → admin/model/user/user.addUser/after
 *  onUserEdit          → admin/model/user/user.editUser/after
 *  gateProduct         → admin/controller/catalog/product  (all sub-actions)
 *  filterProducts      → admin/model/catalog/product.getProducts/after
 *  filterProductsCount → admin/model/catalog/product.getTotalProducts/after
 */
class UserAcl extends \Opencart\System\Engine\Controller {

    public function injectTab(string &$route, array &$data, mixed &$output): void {
        if (!is_string($output) || strpos($output, 'id="form-user"') === false) {
            return;
        }

        $this->load->language('extension/user_product_acl/acl/user_acl');
        $this->load->model('extension/user_product_acl/acl/user_acl');

        $user_id = isset($this->request->get['user_id']) ? (int)$this->request->get['user_id'] : 0;

        $product_acl        = $user_id ? $this->model_extension_user_product_acl_acl_user_acl->getAcl($user_id, 'product') : [];
        $product_cat_access = $user_id ? $this->model_extension_user_product_acl_acl_user_acl->getExceptions($user_id, 'product_category') : [];

        $tab_data = [
            'user_id'                => $user_id,
            'user_token'             => $this->session->data['user_token'],
            'product_mode'           => $product_acl['mode']       ?? 'none',
            'product_can_create'     => $product_acl['can_create'] ?? 0,
            'product_can_read'       => $product_acl['can_read']   ?? 0,
            'product_can_update'     => $product_acl['can_update'] ?? 0,
            'product_can_delete'     => $product_acl['can_delete'] ?? 0,
            'product_category_access'=> $product_cat_access,
            'product_category_names' => $this->model_extension_user_product_acl_acl_user_acl->resolveCategoryNames($product_cat_access),
        ];

        foreach ($this->language->all() as $k => $v) {
            $tab_data[$k] = $v;
        }

        $pane = $this->load->view('extension/user_product_acl/acl/user_acl_tab', $tab_data);

        $nav = '<li class="nav-item"><a href="#tab-product-acl" data-bs-toggle="tab" class="nav-link">'
             . $this->language->get('tab_product_acl')
             . '</a></li>';

        $output = str_replace(
            '<li class="nav-item"><a href="#tab-authorize"',
            $nav . '<li class="nav-item"><a href="#tab-authorize"',
            $output
        );

        $output = str_replace('<div class="tab-content">', '<div class="tab-content">' . $pane, $output);
    }

    public function autocompleteProductCategories(): void {
        $json = [];

        if (!empty($this->request->get['filter_name'])) {
            $this->load->model('extension/user_product_acl/acl/user_acl');
            foreach ($this->model_extension_user_product_acl_acl_user_acl->searchCategoriesWithBreadcrumb(
                (string)$this->request->get['filter_name']
            ) as $row) {
                $json[] = ['id' => $row['category_id'], 'label' => $row['name']];
            }
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function onUserAdd(string &$route, array &$args, mixed &$output): void {
        $this->persistAcl((int)$output, $args[0] ?? []);
    }

    public function onUserEdit(string &$route, array &$args, mixed &$output): void {
        $this->persistAcl((int)($args[0] ?? 0), $args[1] ?? []);
    }

    private function persistAcl(int $user_id, array $post): void {
        if (!$user_id) return;

        $this->load->model('extension/user_product_acl/acl/user_acl');

        if (isset($post['acl_product']) && is_array($post['acl_product'])) {
            $this->model_extension_user_product_acl_acl_user_acl->saveAcl($user_id, 'product', $post['acl_product']);
        }
    }

    public function gateProduct(string &$route, array &$args): void {
        if ($this->user->getGroupId() == 1) {
            return;
        }

        $user_id   = (int)$this->user->getId();
        $operation = $this->routeToOperation($route);

        if (!$operation) {
            return;
        }

        $this->load->model('extension/user_product_acl/acl/user_acl');

        $resource_id = 0;
        if ($operation !== 'create') {
            $resource_id = (int)($this->request->get['product_id'] ?? $this->request->post['product_id'] ?? 0);
        }

        if (!$this->model_extension_user_product_acl_acl_user_acl->isAllowed($user_id, 'product', $operation, $resource_id)) {
            $is_ajax = str_ends_with($route, '.save') || str_ends_with($route, '.delete');

            if ($is_ajax) {
                $this->load->language('extension/user_product_acl/acl/user_acl');
                $json = ['error' => $this->language->get('error_permission_denied')];
                $this->response->addHeader('Content-Type: application/json');
                $this->response->setOutput(json_encode($json));
            } else {
                $this->response->redirect(
                    $this->url->link('error/permission', 'user_token=' . $this->session->data['user_token'])
                );
            }

            $route = '';
        }
    }

    private function routeToOperation(string $route): string {
        if (str_ends_with($route, '.form') || str_ends_with($route, '.list')) {
            return 'read';
        }
        if (str_ends_with($route, '.save')) {
            $has_id = !empty($this->request->get['product_id']) || !empty($this->request->post['product_id']);
            return $has_id ? 'update' : 'create';
        }
        if (str_ends_with($route, '.delete')) {
            return 'delete';
        }
        return '';
    }

    public function filterProducts(string &$route, array &$args, mixed &$output): void {
        if ($this->user->getGroupId() == 1 || !is_array($output)) {
            return;
        }

        if (isset($args[0]['filter_master_id'])) {
            return;
        }

        $user_id = (int)$this->user->getId();

        $this->load->model('extension/user_product_acl/acl/user_acl');

        $acl  = $this->model_extension_user_product_acl_acl_user_acl->getAcl($user_id, 'product');
        $mode = $acl['mode'] ?? 'none';

        if ($mode === 'all') {
            return;
        }

        if ($mode === 'none' || !($acl['can_read'] ?? 0)) {
            $output = [];
            return;
        }

        $category_access_ids = $this->model_extension_user_product_acl_acl_user_acl->getExceptions($user_id, 'product_category');

        $output = $this->model_extension_user_product_acl_acl_user_acl->getFilteredProducts(
            $mode, $category_access_ids, $args[0] ?? []
        );
    }

    public function filterProductsCount(string &$route, array &$args, mixed &$output): void {
        if ($this->user->getGroupId() == 1) {
            return;
        }

        if (isset($args[0]['filter_master_id'])) {
            return;
        }

        $user_id = (int)$this->user->getId();

        $this->load->model('extension/user_product_acl/acl/user_acl');

        $acl  = $this->model_extension_user_product_acl_acl_user_acl->getAcl($user_id, 'product');
        $mode = $acl['mode'] ?? 'none';

        if ($mode === 'all') {
            return;
        }

        if ($mode === 'none' || !($acl['can_read'] ?? 0)) {
            $output = 0;
            return;
        }

        $category_access_ids = $this->model_extension_user_product_acl_acl_user_acl->getExceptions($user_id, 'product_category');

        $output = $this->model_extension_user_product_acl_acl_user_acl->countFilteredProducts(
            $mode, $category_access_ids, $args[0] ?? []
        );
    }
}

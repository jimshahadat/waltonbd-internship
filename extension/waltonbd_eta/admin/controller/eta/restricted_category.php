<?php

namespace Opencart\Admin\Controller\Extension\WaltonbdEta\Eta;

/**
 * Walton ETA History - Restricted (upcoming) category management.
 *
 * Route base: extension/waltonbd_eta/eta/restricted_category
 *   index()  - page: category autocomplete to add + list of current ones
 *   getList() - AJAX list partial
 *   add()    - AJAX: add a category to the restricted list
 *   delete() - AJAX: remove one
 */
class RestrictedCategory extends \Opencart\System\Engine\Controller {
    private string $route = 'extension/waltonbd_eta/eta/restricted_category';

    public function index(): void {
        $this->load->language('extension/waltonbd_eta/eta/restricted_category');

        $this->document->setTitle($this->language->get('heading_title'));

        $data['breadcrumbs'] = [];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link($this->route, 'user_token=' . $this->session->data['user_token'])
        ];

        $data['add']    = html_entity_decode($this->url->link($this->route . '.add', 'user_token=' . $this->session->data['user_token']), ENT_QUOTES, 'UTF-8');
        $data['delete'] = html_entity_decode($this->url->link($this->route . '.delete', 'user_token=' . $this->session->data['user_token']), ENT_QUOTES, 'UTF-8');
        $data['autocomplete'] = html_entity_decode($this->url->link('catalog/category.autocomplete', 'user_token=' . $this->session->data['user_token']), ENT_QUOTES, 'UTF-8');
        $data['list_url'] = html_entity_decode($this->url->link($this->route . '.list', 'user_token=' . $this->session->data['user_token']), ENT_QUOTES, 'UTF-8');

        $data['list'] = $this->getList();

        $data['user_token'] = $this->session->data['user_token'];

        $data['header']      = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer']      = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/waltonbd_eta/eta/restricted_category', $data));
    }

    public function list(): void {
        $this->load->language('extension/waltonbd_eta/eta/restricted_category');

        $this->response->setOutput($this->getList());
    }

    protected function getList(): string {
        $this->load->model('extension/waltonbd_eta/eta/restricted_category');

        $data['categories'] = [];

        foreach ($this->model_extension_waltonbd_eta_eta_restricted_category->getCategories() as $row) {
            $path = $this->model_extension_waltonbd_eta_eta_restricted_category->getCategoryPath((int)$row['category_id']);

            $data['categories'][] = [
                'category_id' => $row['category_id'],
                'name'        => $path !== '' ? $path : $row['name'],
                'status'      => $row['status']
            ];
        }

        return $this->load->view('extension/waltonbd_eta/eta/restricted_category_list', $data);
    }

    public function add(): void {
        $this->load->language('extension/waltonbd_eta/eta/restricted_category');

        $json = [];

        if (!$this->user->hasPermission('modify', $this->route)) {
            $json['error'] = $this->language->get('error_permission');
        }

        $category_id = (int)($this->request->post['category_id'] ?? 0);

        if (!$category_id) {
            $json['error'] = $this->language->get('error_category');
        }

        if (!$json) {
            $this->load->model('extension/waltonbd_eta/eta/restricted_category');

            $this->model_extension_waltonbd_eta_eta_restricted_category->addCategory($category_id);

            $json['success'] = $this->language->get('text_added');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function delete(): void {
        $this->load->language('extension/waltonbd_eta/eta/restricted_category');

        $json = [];

        if (!$this->user->hasPermission('modify', $this->route)) {
            $json['error'] = $this->language->get('error_permission');
        }

        $category_id = (int)($this->request->post['category_id'] ?? 0);

        if (!$json) {
            $this->load->model('extension/waltonbd_eta/eta/restricted_category');

            $this->model_extension_waltonbd_eta_eta_restricted_category->deleteCategory($category_id);

            $json['success'] = $this->language->get('text_removed');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
}

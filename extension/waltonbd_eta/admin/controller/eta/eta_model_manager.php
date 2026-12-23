<?php

namespace Opencart\Admin\Controller\Extension\WaltonbdEta\Eta;

/**
 * Walton ETA History - Model Manager admin CRUD.
 *
 * Route base: extension/waltonbd_eta/eta/eta_model_manager
 * Mirrors the core OC4.1 list/form AJAX pattern (index -> getList, form -> save,
 * delete), trimmed to the fields this list needs.
 */
class EtaModelManager extends \Opencart\System\Engine\Controller {
    private string $route = 'extension/waltonbd_eta/eta/eta_model_manager';

    public function index(): void {
        $this->load->language('extension/waltonbd_eta/eta/eta_model_manager');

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

        $data['add'] = $this->url->link($this->route . '.form', 'user_token=' . $this->session->data['user_token']);
        $data['delete'] = $this->url->link($this->route . '.delete', 'user_token=' . $this->session->data['user_token']);

        $data['list'] = $this->getList();

        $data['user_token'] = $this->session->data['user_token'];

        $data['header']      = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer']      = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/waltonbd_eta/eta/eta_model_manager', $data));
    }

    public function list(): void {
        $this->load->language('extension/waltonbd_eta/eta/eta_model_manager');

        $this->response->setOutput($this->getList());
    }

    protected function getList(): string {
        $sort = $this->request->get['sort'] ?? 'sort_order';
        $order = $this->request->get['order'] ?? 'ASC';
        $page = (int)($this->request->get['page'] ?? 1);

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        if (isset($this->request->get['page'])) {
            $url .= '&page=' . $this->request->get['page'];
        }

        $data['action'] = $this->url->link($this->route . '.list', 'user_token=' . $this->session->data['user_token'] . $url);

        $data['managers'] = [];

        $this->load->model('extension/waltonbd_eta/eta/eta_model_manager');

        $limit = (int)$this->config->get('config_pagination_admin') ?: 20;

        $filter_data = [
            'sort'  => $sort,
            'order' => $order,
            'start' => ($page - 1) * $limit,
            'limit' => $limit
        ];

        $results = $this->model_extension_waltonbd_eta_eta_eta_model_manager->getManagers($filter_data);

        foreach ($results as $result) {
            $data['managers'][] = [
                'manager_id'    => $result['manager_id'],
                'emp_id'        => $result['emp_id'],
                'name'          => $result['name'],
                'product_group' => $result['product_group'],
                'status'        => $result['status'],
                'sort_order'    => $result['sort_order'],
                'edit'          => $this->url->link($this->route . '.form', 'user_token=' . $this->session->data['user_token'] . '&manager_id=' . $result['manager_id'] . $url)
            ];
        }

        // sort links
        $sort_url = '';
        $sort_url .= ($order == 'ASC') ? '&order=DESC' : '&order=ASC';

        $data['sort_name']       = $this->url->link($this->route . '.list', 'user_token=' . $this->session->data['user_token'] . '&sort=name' . $sort_url);
        $data['sort_emp_id']     = $this->url->link($this->route . '.list', 'user_token=' . $this->session->data['user_token'] . '&sort=emp_id' . $sort_url);
        $data['sort_status']     = $this->url->link($this->route . '.list', 'user_token=' . $this->session->data['user_token'] . '&sort=status' . $sort_url);
        $data['sort_sort_order'] = $this->url->link($this->route . '.list', 'user_token=' . $this->session->data['user_token'] . '&sort=sort_order' . $sort_url);

        $manager_total = $this->model_extension_waltonbd_eta_eta_eta_model_manager->getTotalManagers();

        $data['pagination'] = $this->load->controller('common/pagination', [
            'total' => $manager_total,
            'page'  => $page,
            'limit' => $limit,
            'url'   => $this->url->link($this->route . '.list', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}')
        ]);

        $data['results'] = sprintf($this->language->get('text_pagination'), ($manager_total) ? (($page - 1) * $limit) + 1 : 0, ((($page - 1) * $limit) > ($manager_total - $limit)) ? $manager_total : ((($page - 1) * $limit) + $limit), $manager_total, ceil($manager_total / $limit));

        $data['sort'] = $sort;
        $data['order'] = $order;

        return $this->load->view('extension/waltonbd_eta/eta/eta_model_manager_list', $data);
    }

    public function form(): void {
        $this->load->language('extension/waltonbd_eta/eta/eta_model_manager');

        $this->document->setTitle($this->language->get('heading_title'));

        $data['text_form'] = !isset($this->request->get['manager_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

        $data['breadcrumbs'] = [];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'])
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link($this->route, 'user_token=' . $this->session->data['user_token'])
        ];

        $data['save'] = $this->url->link($this->route . '.save', 'user_token=' . $this->session->data['user_token']);
        $data['back'] = $this->url->link($this->route, 'user_token=' . $this->session->data['user_token']);

        $manager_info = [];

        if (isset($this->request->get['manager_id'])) {
            $this->load->model('extension/waltonbd_eta/eta/eta_model_manager');

            $manager_info = $this->model_extension_waltonbd_eta_eta_eta_model_manager->getManager((int)$this->request->get['manager_id']);
        }

        $data['manager_id']           = $manager_info['manager_id'] ?? 0;
        $data['emp_id']               = $manager_info['emp_id'] ?? '';
        $data['name']                 = $manager_info['name'] ?? '';
        $data['emp_email']            = $manager_info['emp_email'] ?? '';
        $data['notification_emails']  = $manager_info['notification_emails'] ?? '';
        $data['product_group']        = $manager_info['product_group'] ?? '';
        $data['status']               = $manager_info['status'] ?? 1;
        $data['sort_order']           = $manager_info['sort_order'] ?? 0;

        $data['user_token'] = $this->session->data['user_token'];

        $data['header']      = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer']      = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/waltonbd_eta/eta/eta_model_manager_form', $data));
    }

    public function save(): void {
        $this->load->language('extension/waltonbd_eta/eta/eta_model_manager');

        $json = [];

        if (!$this->user->hasPermission('modify', $this->route)) {
            $json['error']['warning'] = $this->language->get('error_permission');
        }

        $required = [
            'manager_id'    => 0,
            'emp_id'        => '',
            'name'          => '',
            'product_group' => '',
            'status'        => 0,
            'sort_order'    => 0
        ];

        $post_info = $this->request->post + $required;

        if (!oc_validate_length((string)$post_info['name'], 1, 150)) {
            $json['error']['name'] = $this->language->get('error_name');
        }

        if (isset($json['error']) && !isset($json['error']['warning'])) {
            $json['error']['warning'] = $this->language->get('error_warning');
        }

        if (!$json) {
            $this->load->model('extension/waltonbd_eta/eta/eta_model_manager');

            if (!$post_info['manager_id']) {
                $json['manager_id'] = $this->model_extension_waltonbd_eta_eta_eta_model_manager->addManager($post_info);
            } else {
                $this->model_extension_waltonbd_eta_eta_eta_model_manager->editManager((int)$post_info['manager_id'], $post_info);

                $json['manager_id'] = (int)$post_info['manager_id'];
            }

            $json['success'] = $this->language->get('text_success');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function delete(): void {
        $this->load->language('extension/waltonbd_eta/eta/eta_model_manager');

        $json = [];

        $selected = (array)($this->request->post['selected'] ?? []);

        if (!$this->user->hasPermission('modify', $this->route)) {
            $json['error'] = $this->language->get('error_permission');
        }

        if (!$json) {
            $this->load->model('extension/waltonbd_eta/eta/eta_model_manager');

            foreach ($selected as $manager_id) {
                $this->model_extension_waltonbd_eta_eta_eta_model_manager->deleteManager((int)$manager_id);
            }

            $json['success'] = $this->language->get('text_success');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
}

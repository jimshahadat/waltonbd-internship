<?php

namespace Opencart\Admin\Controller\Extension\WaltonbdEta\Eta;

class Milestone extends \Opencart\System\Engine\Controller {
    public function list(): void {
        $this->load->model('extension/waltonbd_eta/eta/milestone');

        $product_id = (int)($this->request->get['product_id'] ?? $this->request->post['product_id'] ?? 0);

        $json = [
            'milestones'       => $this->model_extension_waltonbd_eta_eta_milestone->getMilestones($product_id),
            'last_finish_date' => $this->model_extension_waltonbd_eta_eta_milestone->getLastFinishDate($product_id),
        ];

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function add(): void {
        $json  = [];
        $error = [];
        $post  = $this->request->post;

        $product_id  = (int)($post['product_id'] ?? 0);
        $task_name   = trim((string)($post['task_name'] ?? ''));
        $start_date  = trim((string)($post['start_date'] ?? ''));
        $finish_date = trim((string)($post['finish_date'] ?? ''));
        $remarks     = trim((string)($post['remarks'] ?? ''));

        if ($task_name === '') {
            $error['task_name'] = 'Task Name Required';
        }

        if ($start_date === '') {
            $error['start_date'] = 'Start Date Required';
        }

        if ($finish_date === '') {
            $error['finish_date'] = 'Finish Date Required';
        }

        if ($start_date && $finish_date && $finish_date < $start_date) {
            $error['finish_date'] = 'Finish Date must be after Start Date';
        }

        if (!$product_id) {
            $error['warning'] = 'Invalid product. Save the product first.';
        }

        if (!$error) {
            $this->load->model('extension/waltonbd_eta/eta/milestone');

            $this->model_extension_waltonbd_eta_eta_milestone->addMilestone([
                'product_id'  => $product_id,
                'task_name'   => $task_name,
                'start_date'  => $start_date,
                'finish_date' => $finish_date,
                'remarks'     => $remarks,
            ]);

            $json['success']         = 'Milestone entry added!';
            $json['milestones']      = $this->model_extension_waltonbd_eta_eta_milestone->getMilestones($product_id);
            $json['last_finish_date'] = $this->model_extension_waltonbd_eta_eta_milestone->getLastFinishDate($product_id);
        } else {
            $json['error'] = $error;
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
}

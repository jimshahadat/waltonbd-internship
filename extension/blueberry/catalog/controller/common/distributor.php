<?php

namespace Opencart\Catalog\Controller\Extension\Blueberry\Common;

class Distributor extends \Opencart\System\Engine\Controller {

    /**
     * Distributor Page
     */
    public function index(): void {

        $this->load->model('extension/blueberry/common/distributor');

        $data['districts'] = $this->model_extension_blueberry_common_distributor->getDistricts();

        $data['header'] = $this->load->controller('extension/blueberry/common/header');

        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput(
            $this->load->view('extension/blueberry/common/distributor', $data)
        );
    }


    /**
     * Get Area / Thana by District
     *
     * AJAX:
     * index.php?route=extension/blueberry/common/distributor.getAreas
     */
    public function getAreas(): void {

        $json = [];

        $district = $this->request->get['district'] ?? '';

        if ($district !== '') {

            $this->load->model('extension/blueberry/common/distributor');

            $json['areas'] = $this->model_extension_blueberry_common_distributor->getAreas(
                $district
            );

        } else {

            $json['areas'] = [];
        }

        $this->response->addHeader('Content-Type: application/json');

        $this->response->setOutput(
            json_encode($json)
        );
    }


    /**
     * Get Distributors by District + Thana
     *
     * AJAX:
     * index.php?route=extension/blueberry/common/distributor.getDistributors
     */
    public function getDistributors(): void {

        $json = [];

        $district = $this->request->get['district'] ?? '';
        $thana = $this->request->get['thana'] ?? '';

        if ($district !== '' && $thana !== '') {

            $this->load->model('extension/blueberry/common/distributor');

            $json['distributors'] =
                $this->model_extension_blueberry_common_distributor->getDistributors(
                    $district,
                    $thana
                );

        } else {

            $json['distributors'] = [];
        }

        $this->response->addHeader('Content-Type: application/json');

        $this->response->setOutput(
            json_encode($json)
        );
    }
}
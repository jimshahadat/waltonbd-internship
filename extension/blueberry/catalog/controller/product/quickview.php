<?php

namespace Opencart\Catalog\Controller\Extension\Blueberry\Product;

class Quickview extends \Opencart\System\Engine\Controller
{
    
    public function index(): void
    {
        $this->load->model('catalog/product');
        $this->load->model('tool/image');
        
        $product_id = (int)$this->request->get['product_id'];
        
        $product_info = $this->model_catalog_product->getProduct($product_id);
        
        if ($product_info) {
            $data = $this->prepareProductData($product_info);
            
            $this->response->setOutput(
                $this->load->view('extension/blueberry/product/quickview', $data)
            );
        } else {
            $this->response->setOutput($this->load->view('extension/blueberry/product/quickview_not_found', []));
        }
    }
    
    private function prepareProductData($product_info): array
    {
        $data['name'] = $product_info['name'];
        
        $data['price'] = $this->currency->format(
            $product_info['price'],
            $this->session->data['currency']
        );
        
        if (!empty($product_info['image']) && is_file(DIR_IMAGE . $product_info['image'])) {
            $data['thumb'] = $this->config->get('config_url') . 'image/' . $product_info['image'];
        } else {
            $data['thumb'] = $this->config->get('config_url') . 'extension/blueberry/catalog/view/img/placeholder.png';
        }
        
        $data['short_description_attribute'] = getFirstAttributes($this->model_catalog_product->getAttributes($product_info['product_id']));
        
        $data['tags'] = extractProductTags($product_info['tag'], $this);
       
        return $data;
    }
}

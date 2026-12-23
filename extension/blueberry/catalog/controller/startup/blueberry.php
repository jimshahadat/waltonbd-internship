<?php

namespace Opencart\Catalog\Controller\Extension\Blueberry\Startup;

class Blueberry extends \Opencart\System\Engine\Controller
{
    public function index(): void
    {
        if ($this->config->get('config_theme') === 'blueberry' && $this->config->get('theme_blueberry_status')) {
            // Add event via code instead of DB
            // Could also just set view/common/header/before
            
            // VIEW override
            $this->event->register('view/*/before', new \Opencart\System\Engine\Action('extension/blueberry/startup/blueberry.beforeView'));
            
            /*
             * IN Code
             *
             * trigger :view/common/menu/before
             * action: extension/blueberry/startup/blueberry.filterMenu
             *
             * */
//            $this->event->register('view/common/menu/before', new \Opencart\System\Engine\Action('extension/blueberry/startup/blueberry.filterMenu'));
            
            /*
             * IN DB
             *
             * trigger :catalog/view/common/menu/before
             * action: extension/blueberry/startup/blueberry.filterMenu
             *
             * */
            
            // CONTROLLER override
//            $this->event->register('controller/*/before', new \Opencart\System\Engine\Action('extension/blueberry/startup/blueberry.controller'));
            $this->event->register('controller/*/before', new \Opencart\System\Engine\Action('extension/blueberry/startup/blueberry.beforeController'));
            
            // Global Helpers
            require_once(DIR_EXTENSION.'blueberry/system/helper/blueberry.php');
        }
    }
    
    /*
     * VIEW override
     *
     * */
    public function beforeView(string &$route, array &$args, mixed &$output): void
    {
        if ($this->config->get('config_theme') === 'blueberry' && $this->config->get('theme_blueberry_status')) {
            $file = DIR_EXTENSION . 'blueberry/catalog/view/template/' . $route . '.twig';

            if (file_exists($file)) {

                $route = 'extension/blueberry/' . $route;
            }

            /*
             * If I want to use extension/opencart/catalog/view/module then
             * need to copy selected file with telwind css in blueberry extension
             * & replace all the view file path with bellow code
             *
             * */
            $route = str_replace(
                'extension/opencart/',
                'extension/blueberry/',
                $route
            );

            // Inject mobile menu categories into the header view
            if ($route === 'extension/blueberry/common/header' || $route === 'common/header') {
                $this->load->model('catalog/category');

                $mega_menu_filter = $this->config->get('module_category_menu_visibility_status');

                $mobile_categories = [];

                foreach ($this->model_catalog_category->getCategories(0) as $category) {
                    if ($mega_menu_filter && empty($category['mega_menu_status'])) {
                        continue;
                    }

                    $children_data = [];

                    foreach ($this->model_catalog_category->getCategories($category['category_id']) as $child) {
                        $children_data[] = [
                            'name' => $child['name'],
                            'href' => $this->url->link('product/category', 'language=' . $this->config->get('config_language') . '&path=' . $category['category_id'] . '_' . $child['category_id'])
                        ];
                    }

                    $mobile_categories[] = [
                        'name'     => $category['name'],
                        'href'     => $this->url->link('product/category', 'language=' . $this->config->get('config_language') . '&path=' . $category['category_id']),
                        'children' => $children_data,
                    ];
                }

                $args['mobile_categories'] = $mobile_categories;
                $args['compare'] = $this->url->link('product/compare', 'language=' . $this->config->get('config_language'));
                $args['compare_total'] = isset($this->session->data['compare']) ? count($this->session->data['compare']) : 0;

            }
        }
    }
    
    
    /*
     * CONTROLLER override
     *
     * */
//    public function controller(string &$route, array &$args): void
//    {
//        $override = [
//            'common/home',
//            'product/category',
//        ];
//
//        if (in_array($route, $override)) {
//            $route = 'extension/blueberry/'.$route;
//        }
//    }
    
    /*
     * CONTROLLER override
     *
     * */
    public function beforeController(string &$route, array &$args): void
    {
        
        $file = DIR_EXTENSION . 'blueberry/catalog/controller/' . $route . '.php';
        
        if (file_exists($file)) {
            
            $route = 'extension/blueberry/' . $route;
        }

    }
}

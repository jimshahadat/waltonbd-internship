<?php

namespace Opencart\Catalog\Controller\Extension\CategoryMenuVisibility\Module;

class CategoryMenuVisibility extends \Opencart\System\Engine\Controller
{
    public function filterMenu(string &$route, array &$args, mixed &$output): void
    {
        if ($this->config->get('module_category_menu_visibility_status')) {
            $args['categories'] = array_values(array_filter($args['categories'], function ($category) {
                return !empty($category['mega_menu_status']);
            }));
        }
    }
}

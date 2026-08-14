<?php
namespace MyWebconcept\Gourvita\Plugin\Catalog;

use Magento\Catalog\Model\Product as Product;

class ProductPlugin {
    public function afterGetName(Product $subject, $result)
    {
        if(false != strpos($result, '||')) {
            $result = str_replace('||', '<br />', $result);
        }
        return $result;
    }
}
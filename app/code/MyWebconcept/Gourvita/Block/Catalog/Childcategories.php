<?php
namespace MyWebconcept\Gourvita\Block\Catalog;

class Childcategories extends \Magento\Catalog\Block\Category\View {

    public function getCurrenChildCatetories() {
        $categories = $this->getCurrentCategory()->getChildrenCategories();
        if(is_a($categories, 'Magento\Catalog\Model\ResourceModel\Category\Collection')) {
            $categories->addAttributeToSelect('image');
        }
        return ($categories->count() > 0)? $categories:null;
    }
}
<?php
/**
 * Magezon
 *
 * This source file is subject to the Magezon Software License, which is available at https://www.magezon.com/license/.
 * Do not edit or add to this file if you wish to upgrade the to newer versions in the future.
 * If you wish to customize this module for your needs.
 * Please refer to https://www.magezon.com for more information.
 *
 * @category  Magezon
 * @package   Magezon_ShopByBrand
 * @copyright Copyright (C) 2018 Magezon (https://www.magezon.com)
 */

namespace Magezon\ShopByBrand\Block;

class SearchForm extends ListBrand
{
    /**
     * Render block HTML
     *
     * @return string
     */
    public function toHtml()
    {   
        if ($this->getData('block_type') == 'brandpage' && !$this->brandHelper->getConfig('brandspage/search_filter/show_searchform')) {
            return;
        }
        if (!$this->brandHelper->getConfig('searchform/enable')) {
            return;
        }
        $searchSettings = $this->brandHelper->getConfig('searchform');
        foreach ($searchSettings as $_field => $val) {
            if (!$this->hasData($_field)) {
                $this->setData($_field, $val);
            }
        }
        return parent::toHtml();
    }

    /**
     * @return array
     */
    public function getItems()
    {
        if ($this->getData('position') == 'category' && $category = $this->_coreRegistry->registry('shopbybrand_category')) {
            $collection = $category->getBrandCollection();
            $this->setCollection($collection);
        }
        return parent::getItems();
    }
}
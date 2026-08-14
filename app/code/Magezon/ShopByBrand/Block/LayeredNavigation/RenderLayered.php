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

namespace Magezon\ShopByBrand\Block\LayeredNavigation;

class RenderLayered extends \Magento\Framework\View\Element\Template
{
    /**
     * @var string
     */
	protected $_template = 'layered/renderer.phtml';

    /**
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Brand]Collection
     */
    public function getBrandCollection()
    {
    	return $this->getFilter()->getBrandCollection();
    }

    /**
     * @param  object $filterItem
     * @return \Magezon\ShopByBrand\Model\Brand|null
     */
    public function getItemBrand($filterItem)
    {
        $brand = '';
		$brandCollection = $this->getBrandCollection();
    	foreach ($brandCollection as $_brand) {
            if ($filterItem->getValue() == $_brand->getId()) {
                $brand = $_brand;
                break;
            }
        }
        return $brand;
    }

    /**
     * @param  object $filterItem
     * @return string
     */
    public function urlBuilder($filterItem)
    {
		$url = $filterItem->getUrl();
    	if ($this->getRequest()->getParam('brand')) {
			$params = $this->getRequest()->getParams();
			$url = str_replace('brand=' . $filterItem->getValue(), 'brand=' . $params['brand'] . '-' . $filterItem->getValue(), $url);
    	}
    	return $url;
    }
}
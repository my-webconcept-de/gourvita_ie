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

namespace Magezon\ShopByBrand\Plugin\Block\Category;

class ListProduct
{
	/**
	 * @var \Magezon\ShopByBrand\Helper\Data
	 */
	protected $dataHelper;

	/**
	 * @param \Magezon\ShopByBrand\Helper\Data $dataHelper
	 */
    public function __construct(
        \Magezon\ShopByBrand\Helper\Data $dataHelper
    ) {
		$this->dataHelper = $dataHelper;
    }

    /**
     * Retrieve loaded category collection
     *
     * @return AbstractCollection
     */
    public function afterGetLoadedProductCollection(
    	\Magento\Catalog\Block\Product\ListProduct $subject,
    	$result
    ) {
    	if ($this->dataHelper->getConfig('productlisting/category')) {
	    	$this->dataHelper->loadProductBrands($result);
	    }
    	return $result;
    }
}
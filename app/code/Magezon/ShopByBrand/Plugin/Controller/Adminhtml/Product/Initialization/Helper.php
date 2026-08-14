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

namespace Magezon\ShopByBrand\Plugin\Controller\Adminhtml\Product\Initialization;

class Helper
{
	/**
	 * @param  \Magento\Catalog\Controller\Adminhtml\Product\Initialization\Helper $subject     
	 * @param  \Closure                                                            $proceed     
	 * @param  \Magento\Catalog\Model\Product                                      $product     
	 * @param  array                                                               $productData 
	 * @return array                                                                           
	 */
	public function aroundInitializeFromData(
		\Magento\Catalog\Controller\Adminhtml\Product\Initialization\Helper $subject,
		\Closure $proceed,
		\Magento\Catalog\Model\Product $product,
		array $productData
	) {
		if (!isset($productData['brand_ids'])) {
            $productData['brand_ids'] = [];
        }

		$result = $proceed($product, $productData);

		return $result;
    }
}
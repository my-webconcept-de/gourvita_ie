<?php
/**
 * Magezon
 *
 * This source file is subject to the Magezon Software License, which is available at https://magezon.com/license/.
 * Do not edit or add to this file if you wish to upgrade the to newer versions in the future.
 * If you wish to customize this module for your needs.
 * Please refer to https://www.magezon.com for more information.
 *
 * @category  Magezon
 * @package   Magezon_ProductLabels
 * @copyright Copyright (C) 2018 Magezon (https://magezon.com)
 */

namespace Magezon\ShopByBrand\Plugin\Pricing;

use Magento\Framework\Pricing\SaleableInterface;

class Render
{
	public function aroundRender(
        \Magento\Framework\Pricing\Render $subject,
        \Closure $proceed,
        $priceCode,
        SaleableInterface $saleableItem,
        array $arguments = []
    ) {
        $html   = '';
        $result = $proceed($priceCode, $saleableItem, $arguments);
        $brands = (array) $saleableItem->getData('product_brands');
        if (count($brands)>0) {

            $html .= $subject->getLayout()->createBlock('\Magento\Framework\View\Element\Template')
                ->setProduct($saleableItem)
                ->setBrands($brands)->setTemplate('Magezon_ShopByBrand::listproduct/brands.phtml')->toHtml();
        }
		return $result . $html;
	}
}
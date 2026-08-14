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

namespace Magezon\ShopByBrand\Plugin\Model\Layer;

use Magento\Framework\ObjectManagerInterface;

class FilterList
{
	/**
	 * @var ObjectManagerInterface
	 */
	protected $objectManager;

    /**
     * Constructor
     *
     * @param ObjectManagerInterface $objectManager
     */
    public function __construct(ObjectManagerInterface $objectManager)
    {
        $this->objectManager = $objectManager;
    }

    /**
     * @param  \Magento\Catalog\Model\Layer\FilterList $subject
     * @param  \Closure                                $proceed
     * @param  object                                  $layer
     * @return array
     */
	public function aroundGetFilters(
		\Magento\Catalog\Model\Layer\FilterList $subject,
		\Closure $proceed,
		$layer
	) {
        $filters = $proceed($layer);
		$brandFilter = $this->objectManager->create(\Magezon\ShopByBrand\Model\Layer\Filter\Brand::class, ['layer' => $layer]);
		array_unshift($filters, $brandFilter);

        return $filters;
	}
}
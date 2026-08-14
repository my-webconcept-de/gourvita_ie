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

namespace Magezon\ShopByBrand\Plugin\Model\Adapter\Aggregation\Checker\Query;

use Magento\Framework\Search\RequestInterface;

class CatalogView
{
	/**
	 * @var \Magento\Framework\Registry
	 */
	protected $_coreRegistry;

	/**
	 * @param \Magento\Framework\Registry $registry
	 */
	public function __construct(
		\Magento\Framework\Registry $registry
	) {
		$this->_coreRegistry = $registry;
	}

    /**
     * {@inheritdoc}
     */
    public function aroundIsApplicable(\Magento\CatalogSearch\Model\Adapter\Aggregation\Checker\Query\CatalogView $subject, callable $proceed, RequestInterface $request)
    {
    	if ($brand = $this->_coreRegistry->registry('current_brand')) {
    		$result = true;
    	} else {
    		$result = $proceed($request);
    	}
    	return $result;
    }

}
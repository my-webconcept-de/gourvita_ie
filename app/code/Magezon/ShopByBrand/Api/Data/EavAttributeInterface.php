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

namespace Magezon\ShopByBrand\Api\Data;

interface EavAttributeInterface extends \Magento\Eav\Api\Data\AttributeInterface
{
	const IS_GLOBAL          = 'is_global';
	
	const IS_VISIBLE         = 'is_visible';
	
	const POSITION           = 'position';
	
	const SCOPE_STORE_TEXT   = 'store';
	
	const SCOPE_GLOBAL_TEXT  = 'global';
	
	const SCOPE_WEBSITE_TEXT = 'website';
}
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

namespace Magezon\ShopByBrand\Block\Brand;

class FeaturedBrand extends \Magezon\ShopByBrand\Block\ListBrand
{
    /**
     * Return block's html output
     *
     * @return string
     */
	public function toHtml()
	{
		$type = $this->getData('block_type');
		if ($type == 'categorypage') {
			$featuresSettings = $this->brandHelper->getConfig('brandspage/featuredbrands');
			foreach ($featuresSettings as $_field => $val) {
				if (!$this->hasData($_field)) {
					$this->setData($_field, $val);
				}
			}
		} else if ($type == 'brandpage') {
			$featuresSettings = $this->brandHelper->getConfig('brandspage/featuredbrands');
			foreach ($featuresSettings as $_field => $val) {
				if (!$this->hasData($_field)) {
					$this->setData($_field, $val);
				}
			}
		} else {
			$featuresSettings = $this->brandHelper->getConfig('sidebar/featuredbrands');
			foreach ($featuresSettings as $_field => $val) {
				if (!$this->hasData($_field)) {
					$this->setData($_field, $val);
				}
			}
		}
		return parent::toHtml();
	}
}
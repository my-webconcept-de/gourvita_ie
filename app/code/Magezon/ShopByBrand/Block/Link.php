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

class Link extends \Magento\Framework\View\Element\Html\Link
{
    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $brandHelper;

    /**
     * @param \Magento\Framework\View\Element\Template\Context $context     
     * @param \Magezon\ShopByBrand\Helper\Data                 $brandHelper
     * @param array                                            $data        
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magezon\ShopByBrand\Helper\Data $brandHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->brandHelper = $brandHelper;
    }

    /**
     * Render block HTML
     *
     * @return string
     */
	protected function _toHtml()
	{
		if (false != $this->getTemplate()) {
			return parent::_toHtml();
		}
        if (!$this->brandHelper->getConfig('general/show_toplinks')) {
            return;
        }
        $title = __('Brands');
		return '<li><a href="' . $this->brandHelper->getShopByBrandUrl() . '" >' . $title . '</a></li>';
	}
}
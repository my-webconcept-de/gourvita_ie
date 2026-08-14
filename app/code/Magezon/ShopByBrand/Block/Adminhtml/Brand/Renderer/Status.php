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

namespace Magezon\ShopByBrand\Block\Adminhtml\Brand\Renderer;
use Magento\Framework\UrlInterface;

class Status extends \Magento\Backend\Block\Widget\Grid\Column\Renderer\Text
{
	/**
	 * @var \Magezon\Core\Model\Source\IsActive
	 */
	protected $_isActive;

	/**
	 * @param \Magento\Backend\Block\Context
	 * @param UrlInterface
	 */
	public function __construct(
		\Magento\Backend\Block\Context $context,
		\Magezon\Core\Model\Source\IsActive $isActive
    ) {
        parent::__construct($context);
		$this->_isActive = $isActive;
	}

	public function _getValue(\Magento\Framework\DataObject $row)
	{
		$status           = $row->getIsActive();
		$availableOptions = $this->_isActive->toOptionArray();

		$statusLabel = '';
		foreach ($availableOptions as $k => $_status) {
            if ($_status['value'] == $status) {
                $statusLabel = '<span class="mgz-status mgz-status_' . $_status['value'] .  '">' . $_status['label'] . '</span>';
                break;
            }
        }
        return $statusLabel;
	}
}
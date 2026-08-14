<?php
/**
 * Anowave Magento 2 Pair Products
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Anowave license that is
 * available through the world-wide-web at this URL:
 * http://www.anowave.com/license-agreement/
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this extension to newer
 * version in the future.
 *
 * @category 	Anowave
 * @package 	Anowave_Pair
 * @copyright 	Copyright (c) 2021 Anowave (http://www.anowave.com/)
 * @license  	http://www.anowave.com/license-agreement/
 */

namespace Anowave\Pair\Observer;

use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;

class Config implements ObserverInterface
{
	/**
	 * @var \Anowave\Pair\Helper\Data
	 */
	protected $_helper = null;
	
	/**
	 * @var \Magento\Framework\Message\ManagerInterface
	 */
	protected $_messageManager = null;
	
	/**
	 * @var \Magento\Catalog\Model\Product\AttributeSet\Options
	 */
	protected $attributeSets;
	
	/**
	 * @var \Magento\Catalog\Api\ProductAttributeManagementInterface
	 */
	protected $productAttributes;
	
    /**
     * Constructor 
     * 
     * @param \Anowave\Pair\Helper\Data $helper
     * @param \Magento\Framework\Message\ManagerInterface $messageManager
     * @param \Magento\Catalog\Model\Product\AttributeSet\Options $attributeSets
     * @param \Magento\Catalog\Api\ProductAttributeManagementInterface $productAttributes
     */
	public function __construct
	(
		\Anowave\Pair\Helper\Data $helper,
		\Magento\Framework\Message\ManagerInterface $messageManager,
	    \Magento\Catalog\Model\Product\AttributeSet\Options $attributeSets,
	    \Magento\Catalog\Api\ProductAttributeManagementInterface $productAttributes
	)
	{
		/**
		 * Set helper 
		 * 
		 * @var \Anowave\Pair\Helper\Data $_helper
		 */
		$this->_helper = $helper;
		
		/**
		 * Set message manager 
		 * 
		 * @var \Magento\Framework\Message\ManagerInterface $_messageManager
		 */
		$this->_messageManager = $messageManager;
		
		/**
		 * Set attribute sets 
		 * 
		 * @var \Magento\Catalog\Model\Product\AttributeSet\Options $attributeSets
		 */
		$this->attributeSets = $attributeSets;
		
		/**
		 * Set attribute set repository 
		 * 
		 * @var \Magento\Catalog\Api\ProductAttributeManagementInterface $productAttributes
		 */
		$this->productAttributes = $productAttributes;
	}
	
	/**
	 * Add order information into GA block to render on checkout success pages
	 *
	 * @param EventObserver $observer
	 * @return void
	 */
	public function execute(EventObserver $observer)
	{
	    $this->_helper->notify($this->_messageManager);
	    
	    $current_attribute = $this->_helper->getConfig('pair/settings/attribute_pair');
	    
	    if (!$current_attribute)
	    {
	        $this->_messageManager->addWarningMessage("Pair attribute is not set. Please select pair attribute.");
	    }
	    else 
	    {
    		foreach ($this->attributeSets->toOptionArray() as $item)
    		{
    		    $attributes = $this->productAttributes->getAttributes($item['value']);
    		    
    		    $codes = [];
    		    
    		    foreach ($attributes as $attribute)
    		    {
    		        $codes[] = $attribute->getAttributeCode();
    		    }
    		    
    		    if (!in_array($current_attribute, $codes))
    		    {
    		        $this->_messageManager->addNoticeMessage("Pair attribute is set but is not assigned to attribute set {$item['label']}. Go to Stores -> Attributes -> Attributes set and assign {$current_attribute} attribute to {$item['label']} set.");
    		    }
    		}
		
	    }

		return true;
	}
}
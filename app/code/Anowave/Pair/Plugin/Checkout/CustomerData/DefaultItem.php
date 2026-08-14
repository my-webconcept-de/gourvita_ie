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

namespace Anowave\Pair\Plugin\Checkout\CustomerData;

class DefaultItem
{
    /**
     * @var \Anowave\Pair\Helper\Data
     */
    protected $helper;
    
    /**
     * Constructor 
     * 
     * @param \Anowave\Pair\Helper\Data $helper
     */
    public function __construct
    (
        \Anowave\Pair\Helper\Data $helper
    )
    {
        $this->helper = $helper;
    }
    
    /**
     * Get item data
     */
    public function aroundGetItemData
    (
        \Magento\Checkout\CustomerData\AbstractItem $subject,
        \Closure $proceed,
        \Magento\Quote\Model\Quote\Item $item
    ) 
    {
        $result = $proceed($item);
        
        if ($this->helper->isPair($item->getProduct()))
        {
            $result['pair']              = true;
            $result['pair_note']         = (string) $this->helper->getPairNote();
            $result['pair_note_tooltip'] = (string) $this->helper->getPairNoteTooltip();
        }
        else 
        {
            $result['pair'] = false;
        }
        
        return $result;
    }
}
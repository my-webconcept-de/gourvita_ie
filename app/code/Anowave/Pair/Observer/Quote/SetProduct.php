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

namespace Anowave\Pair\Observer\Quote;

use Magento\Framework\Event\ObserverInterface;

class SetProduct extends \Anowave\Pair\Observer\Add
{
    /**
     * Execute
     *
     * {@inheritDoc}
     * @see \Magento\Framework\Event\ObserverInterface::execute()
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    { 
        if (!$this->helper->getPairZeroPrice())
        {
            return true;
        }
        
        /**
         * Get quote item
         * 
         * @var \Magento\Quote\Model\Quote\Item $quoteItem
         */
        $quoteItem = $observer->getQuoteItem();
        
        /**
         * Get quote
         * 
         * @var Magento\Quote\Model\Quote $quote
         */
        $quote = $quoteItem->getQuote();
        
        foreach ($quote->getAllVisibleItems() as $item)
        {
            $current = $this->productRepository->get
            (
                $item->getProduct()->getSku()
            );
            
            $core = $current->getData($this->helper->getPairAttribute());
            
            if ($core)
            {
                if ($core === $quoteItem->getProduct()->getSku() && $this->helper->getPairZeroPrice())
                {
                    $quoteItem->setPrice(0);
                    $quoteItem->setPairZeroPrice(0);
                    $quoteItem->setCustomPrice(0);
                    $quoteItem->setOriginalCustomPrice(0);
                    
                    $quoteItem->save();
                }
            }
        }

        return true;
    }
}
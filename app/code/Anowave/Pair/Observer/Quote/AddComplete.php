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

class AddComplete extends \Anowave\Pair\Observer\Add
{
    /**
     * Execute
     *
     * {@inheritDoc}
     * @see \Magento\Framework\Event\ObserverInterface::execute()
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        /**
         * Items array
         *
         * @var array $items
         */
        $items = [];
        
        foreach ($this->cart->getItems() as $quoteItem)
        {
            try
            {
                $current = null;
                
                try
                {
                    $current = $this->productRepository->get
                    (
                        $quoteItem->getProduct()->getSku()
                        );
                }
                catch (\Exception $e)
                {
                    $current = $this->productRepository->getById
                    (
                        $quoteItem->getProduct()->getId()
                        );
                }
                
                if ($current)
                {
                    if ($current->getData($this->helper->getPairAttribute()))
                    {
                        $product = $this->productRepository->get
                        (
                            $current->getData($this->helper->getPairAttribute())
                            );
                        
                        $quote = $this->checkoutSession->create()->getQuote();
                        
                        
                        if ($current->getSku() === $product->getSku())
                        {
                            return;
                        }
                        
                        if (!$quote->hasProductId($product->getId()))
                        {
                            /**
                             * Set price to zero (if config)
                             */
                            if ($this->helper->getPairZeroPrice())
                            {
                                $product->setPrice(0);
                                $product->setPairZeroPrice(0);
                                $product->setCustomPrice(0);
                                $product->setOriginalCustomPrice(0);
                            }
                            
                            $this->cart->addProduct($product,
                                [
                                    'product'  => $product->getId(),
                                    'form_key' => $this->formKey->getFormKey(),
                                    'qty'      => $this->helper->getQuantity
                                    (
                                        $quoteItem->getQty()
                                        )
                                ]);
                            
                            /**
                             * Save cart
                             */
                            $this->cart->save();
                            
                            
                            /**
                             * Refresh quote
                             */
                            $this->quoteRepository->save($quote);
                        }
                        else
                        {
                            /**
                             * Quantity map (group main products by quantity)
                             *
                             * @var array $map
                             */
                            $map = [];
                            
                            $quantity = 0;
                            
                            foreach ($quote->getAllVisibleItems() as $item)
                            {
                                $item = ( $item->getParentItem() ? $item->getParentItem() : $item );
                                
                                try
                                {
                                    $entity = $this->productRepository->get
                                    (
                                        $item->getProduct()->getSku()
                                        );
                                }
                                catch (\Exception $e)
                                {
                                    $entity = $this->productRepository->getById
                                    (
                                        $item->getProduct()->getId()
                                    );
                                }
                                
                                if (!$entity)
                                {
                                    continue;
                                }
                                
                                if ($entity->getData($this->helper->getPairAttribute()) === $current->getData($this->helper->getPairAttribute()))
                                {
                                    $quantity += (double) $item->getQty();
                                }
                            }
                            
                            if (!$quantity)
                            {
                                $quantity = (double) $quoteItem->getQty();
                            }
                            
                            /**
                             * Adjust quantity
                             */
                            $quantity = $this->helper->getQuantity($quantity);
                            
                            foreach ($quote->getAllVisibleItems() as $item)
                            {
                                if ($item->getProduct()->getSku() === $product->getSku())
                                {
                                    $item = ( $item->getParentItem() ? $item->getParentItem() : $item );
                                    
                                    $quoteItemPair = $quote->getItemById($item->getId());
                                    
                                    if (!$quoteItemPair)
                                    {
                                        continue;
                                    }
                                    
                                    if ($this->helper->getPairZeroPrice())
                                    {
                                        $quoteItemPair->setPrice(0);
                                        $quoteItemPair->setPairZeroPrice(0);
                                        $quoteItemPair->setCustomPrice(0);
                                        $quoteItemPair->setOriginalCustomPrice(0);
                                    }
                                    
                                    $quoteItemPair->setQty((double) $quantity);
                                    $quoteItemPair->save();
                                }
                            }
                        }
                        
                        $quote->setTriggerRecollect(1);
                        $quote->collectTotals()->save();
                    }
                }
            }
            catch (\Exception $e) {}
        }
    }
}
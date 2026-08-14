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

use Magento\Framework\Event\ObserverInterface;

class Remove implements ObserverInterface
{
    /**
     * @var \Magento\Catalog\Api\ProductRepositoryInterface
     */
    protected $productRepository;
    
    /**
     * @var \Magento\Checkout\Model\Cart
     */
    protected $cart;
    
    /**
     * @var \Magento\Catalog\Api\Data\ProductCustomOptionInterfaceFactory
     */
    protected $customOptions;
    
    /**
     * @var \Anowave\Pair\Helper\Data
     */
    protected $helper;
    
    /**
     * @var \Magento\Checkout\Model\SessionFactory $checkoutSession
     */
    protected $checkoutSession;
    
    /**
     * Constructor
     *
     * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
     * @param \Magento\Checkout\Model\Cart $cart
     * @param \Magento\Catalog\Api\Data\ProductCustomOptionInterfaceFactory $customOptions
     * @param \Magento\Checkout\Model\SessionFactory $checkoutSession
     * @param \Anowave\Pair\Helper\Data $helper
     */
    public function __construct
    (
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Checkout\Model\Cart $cart,
        \Magento\Catalog\Api\Data\ProductCustomOptionInterfaceFactory $customOptions,
        \Magento\Checkout\Model\SessionFactory $checkoutSession,
        \Anowave\Pair\Helper\Data $helper
        )
    {
        /**
         * Set product repository
         *
         * @var \Magento\Catalog\Model\ProductRepository $productRepository
         */
        $this->productRepository = $productRepository;
        
        /**
         * Set cart model
         *
         * @var \Magento\Checkout\Model\Cart $cart
         */
        $this->cart = $cart;
        
        /**
         * Set custom options factory
         *
         * @var \Magento\Catalog\Api\Data\ProductCustomOptionInterfaceFactory
         */
        $this->customOptions = $customOptions;
        
        /**
         * Set checkout session
         *
         * @var \Magento\Checkout\Model\SessionFactory $checkoutSession $checkoutSession
         */
        $this->checkoutSession = $checkoutSession;
        
        /**
         * Set helper
         *
         * @var \Anowave\Pair\Helper\Data $helper
         */
        $this->helper = $helper;
    }
    
    /**
     * Execute
     *
     * {@inheritDoc}
     * @see \Magento\Framework\Event\ObserverInterface::execute()
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        /**
         * Get quote
         *
         * @var \Magento\Quote\Model\Quote $quote
         */
        $quote = $observer->getQuoteItem()->getQuote();
        
        /**
         * Get quantity
         *
         * @var int $reduce
         */
        $reduce = (int) $observer->getQuoteItem()->getQty();
        
        /**
         * Get pair sku
         *
         * @var string $sku
         */
        
        $product = null;
        
        try
        {
            $product = $this->productRepository->get
            (
                $observer->getQuoteItem()->getProduct()->getSku()
            );
        }
        catch (\Exception $e)
        {
            $product = $this->productRepository->getById
            (
                $observer->getQuoteItem()->getProduct()->getId()
            );
        }
        
        if (!$product)
        {
            return true;
        }
        
        $sku = $product->getData
        (
            $this->helper->getPairAttribute()
        );
        
        $quote_pairs = $this->helper->getPairs();
        
        if ($sku && !$quote_pairs)
        {
            foreach ($quote->getAllVisibleItems() as $item)
            {
                if ($item->getProduct()->getSku() === $sku)
                {
                    $quote->deleteItem($item);
                    $quote->save();
                }
            }
        }
        
        if ($sku)
        {
            foreach ($quote->getAllVisibleItems() as $item)
            {
                if ($item->getProduct()->getSku() === $sku)
                {
                    if ($this->helper->getPairZeroPrice())
                    {
                        $item->setPrice(0);
                        $item->setPairZeroPrice(0);
                        $item->setCustomPrice(0);
                        $item->setOriginalCustomPrice(0);
                        
                        $item->save();
                    }
                    
                    $reduce_quantity = $item->getQty() - $reduce;
                    
                    if ($reduce_quantity)
                    {
                        $item->setQty($reduce_quantity);
                        $item->save();
                    }
                    else
                    {
                        $quote->deleteItem($item);
                        $quote->save();
                    }
                }
            }
        }
    }
}
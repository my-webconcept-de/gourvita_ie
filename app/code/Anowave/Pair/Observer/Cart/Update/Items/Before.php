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

namespace Anowave\Pair\Observer\Cart\Update\Items;

use Magento\Framework\Event\ObserverInterface;

class Before implements ObserverInterface
{
    /**
     * @var \Anowave\Pair\Helper\Data
     */
    protected $helper = null;
    
    /**
     * @var \Magento\Checkout\Model\SessionFactory
     */
    protected $checkoutSession;
    
    /**
     * @var \Magento\Catalog\Api\ProductRepositoryInterface
     */
    protected $productRepository;
    
    /**
     * Array of products
     *
     * @var array
     */
    protected $products = [];
    
    /**
     * Constructor
     *
     * @param \Anowave\Pair\Helper\Data $helper
     */
    public function __construct
    (
        \Anowave\Pair\Helper\Data $helper,
        \Magento\Checkout\Model\SessionFactory $checkoutSession,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
        )
    {
        /**
         * Set helper
         *
         * @var \Anowave\Pair\Helper\Data $helper
         */
        $this->helper = $helper;
        
        /**
         * Set checkout session
         *
         * @var \Magento\Checkout\Model\SessionFactory $checkoutSession
         */
        $this->checkoutSession = $checkoutSession;
        
        /**
         * Set product repository
         *
         * @var \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
         */
        $this->productRepository = $productRepository;
    }
    /**
     * Execute
     *
     * {@inheritDoc}
     * @see \Magento\Framework\Event\ObserverInterface::execute()
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $data = $observer->getInfo()->getData();
        
        /**
         * Create quote 
         * 
         * @var \Magento\Quote\Model\Quote $quote
         */
        $quote = $this->checkoutSession->create()->getQuote();
        
        $additional = [];

        foreach ($data as $item_id => $quantity)
        {
            $item = $quote->getItemById($item_id);
            
            if ($item)
            {
                $product = $this->getProduct($item);
                
                $core = $product->getData
                (
                    $this->helper->getPairAttribute()
                );

    
                if ($core)
                {
                    $quantity = 0;
                    
                    /**
                     * Quantities 
                     * 
                     * @var array $quantities
                     */
                    $quantities = [];
                    
                    foreach ($quote->getAllVisibleItems() as $item)
                    {
                        $quantities[$item->getId()] = $item->getQty();
                    }
                    
                    foreach ($quote->getAllVisibleItems() as $item)
                    {
                        $item = ( $item->getParentItem() ? $item->getParentItem() : $item );
                        
                        $entity = $this->getProduct($item);

                        if ($entity->getData($this->helper->getPairAttribute()) === $core)
                        {
                            if ($this->helper->getSyncQuantity())
                            {
                                if (isset($data[$item->getId()]))
                                {
                                    $quantity += (double) $data[$item->getId()]['qty'];
                                }
                                else
                                {
                                    $quantity += (double) $item->getQty();
                                }
                                
                                
                            }
                            else 
                            {
                                $quantity = 1;
                            }
                        }
                    }
                    
                    foreach ($quote->getAllVisibleItems() as $visible)
                    {
                        if ($core === $this->getProduct($visible)->getSku())
                        {
                            if ($this->helper->getPairZeroPrice())
                            {
                                $visible->setPrice(0);
                                $visible->setPairZeroPrice(0);
                                $visible->setCustomPrice(0);
                                $visible->setOriginalCustomPrice(0);
                            }
                            
                            $visible->setIsSuperMode(true);
                            $visible->setQty
                            (
                                $quantity
                            );
                            

                            $visible->save();
                        }
                    }
                }
            }
        }
    }
    
    /**
     * Get product model
     *
     * @param \Magento\Quote\Model\Quote\Item $item
     * @return \Magento\Catalog\Model\Product
     */
    protected function getProduct(\Magento\Quote\Model\Quote\Item $item)
    {
        if ($option = $item->getOptionByCode('simple_product')) 
        {
            $id = (int) $option->getProduct()->getId();
        }
        else 
        {
            $id = (int) $item->getProduct()->getId();
        }
        
        if (!array_key_exists($id, $this->products))
        {
            $product = $this->productRepository->getById($id);
            
            $this->products[$id] = $product;
        }
        
        return $this->products[$id];
    }
}
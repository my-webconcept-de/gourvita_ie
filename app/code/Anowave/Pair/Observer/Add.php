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

class Add implements ObserverInterface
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
     * Pair products 
     * 
     * @var array
     */
    protected $pairs = [];
    
    /**
     * @var \Magento\Framework\Data\Form\FormKey 
     */
    protected $formKey;
    
    /**
     * @var \Magento\Quote\Api\CartRepositoryInterface
     */
    protected $quoteRepository;
    
    /**
     * Constructor 
     * 
     * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
     * @param \Magento\Checkout\Model\Cart $cart
     * @param \Magento\Catalog\Api\Data\ProductCustomOptionInterfaceFactory $customOptions
     * @param \Magento\Checkout\Model\SessionFactory $checkoutSession
     * @param \Anowave\Pair\Helper\Data $helper
     * @param \Magento\Framework\Data\Form\FormKey $formKey
     */
    public function __construct
    ( 
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository, 
        \Magento\Checkout\Model\Cart $cart,
        \Magento\Catalog\Api\Data\ProductCustomOptionInterfaceFactory $customOptions,
        \Magento\Checkout\Model\SessionFactory $checkoutSession,
        \Anowave\Pair\Helper\Data $helper,
        \Magento\Framework\Data\Form\FormKey $formKey,
        \Magento\Quote\Api\CartRepositoryInterface $quoteRepository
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
        
        /**
         * Set form key
         *
         * @var \Magento\Framework\Data\Form\FormKey $formKey
         */
        $this->formKey = $formKey;
        
        /**
         * Set quote repository 
         * 
         * @var \Magento\Quote\Api\CartRepositoryInterface $quoteRepository
         */
        $this->quoteRepository = $quoteRepository;
    }
    
    /**
     * Execute
     *
     * {@inheritDoc}
     * @see \Magento\Framework\Event\ObserverInterface::execute()
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        return;
    }
}
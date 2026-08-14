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

namespace Anowave\Pair\Plugin;

class Cart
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
     * @param \Magento\Checkout\Model\SessionFactory $checkoutSession
     * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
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
    
    public function aroundUpdateItems(\Magento\Checkout\Model\Cart $subject, \Closure $proceed, array $data = [])
    {    
        /**
         * Create quote
         *
         * @var \Magento\Quote\Model\Quote $quote
         */
        $quote = $this->checkoutSession->create()->getQuote();
        
        $additional = [];
        
        /**
         * Calculate extra quantity 
         * 
         * @var string $quantity
         */
        $quantities = $this->calculate_quantity($quote, $data);
        
        foreach ($data as $item_id => $entity)
        {
            $item = $quote->getItemById($item_id);
            
            if ($item)
            {
                $product = $this->getProduct($item);
                
                $core = $product->getData($this->helper->getPairAttribute());
                
                if ($core)
                {
                    foreach ($quote->getAllVisibleItems() as $visible)
                    {
                        if ($core === $this->getProduct($visible)->getSku())
                        {  
                            if (isset($quantities[$core]))
                            {
                                $quantity = $quantities[$core]['quantity'];
                            }

                            if (isset($entity['qty']))
                            {
                                $entity['qty'] = $quantity;
                            }
                            
                            if ($quantity !== $visible->getQty())
                            {
                                if (isset($entity['before_suggest_qty']))
                                {  
                                    $entity['before_suggest_qty'] = $this->helper->getQuantity($entity['before_suggest_qty']);
                                }
                            }
                            else 
                            {
                                unset($entity['before_suggest_qty']);
                            }
                            
                            if ($this->helper->getPairZeroPrice())
                            {
                                $entity['price']            = 0;
                                $entity['custom_price']     = 0;
                                $entity['original_price']   = 0;
                                $entity['pair_zero_price']  = 0;
                            }
      
                            $additional[$visible->getId()] = $entity;
                        }
                    }
                }
            }
        }
        
        $data += $additional;
        
        return $proceed($data);
    }
    
    /**
     * Get extra quantity 
     * 
     * @param \Magento\Quote\Model\Quote $quote
     * @param string $identifier
     * @return int
     */
    private function calculate_quantity(\Magento\Quote\Model\Quote $quote, array $data = []) : array 
    {
        $quantities = [];
        
        $attribute = $this->helper->getPairAttribute();
        
        foreach ($quote->getAllVisibleItems() as $item)
        {
            $product = $this->getProduct($item);
            
            if ($product->getData($this->helper->getPairAttribute()))
            {
                if (!isset($data[$item->getId()]))
                {
                    $data[$item->getId()] = 
                    [
                        'qty'                => $item->getQty(),
                        'before_suggest_qty' => $item->getQty()
                    ];
                }
                else 
                {
                    if (!isset($data[$item->getId()]['before_suggest_qty']))
                    {
                        $data[$item->getId()]['before_suggest_qty'] = $data[$item->getId()]['qty'];
                    }
                }
            }
        }
        
        foreach ($data as $item_id => $entity)
        {
            $item = $quote->getItemById($item_id);
            
            $product = $this->getProduct($item);

            if ($product->getData($this->helper->getPairAttribute()))
            {
                $quantities[$product->getData($this->helper->getPairAttribute())]['items'][] = $item_id;
            }
            
            $quantities[$product->getData($this->helper->getPairAttribute())]['quantity'] = $entity['qty'];
        }
        
        foreach ($quantities as &$quantity)
        {
            $accumlative = 0;
            
            if (isset($quantity['items']))
            {
                foreach ($quantity['items'] as $item)
                {
                    if (isset($data[$item]['before_suggest_qty']))
                    {
                        $accumlative += $data[$item]['before_suggest_qty'];
                    }
                }
            }
            
            if ($accumlative > 0)
            {
                $quantity['quantity'] = $accumlative;
            }
        }

        unset($quantity);
        
        return $quantities;
    }
    
    /**
     * Get product model
     *
     * @param \Magento\Quote\Model\Quote\Item $item
     * @return \Magento\Catalog\Model\Product
     */
    protected function getProduct(\Magento\Quote\Model\Quote\Item $item)
    {
        if (!array_key_exists($item->getProduct()->getId(), $this->products))
        {
            $product = $this->productRepository->getById($item->getProduct()->getId());
            
            $this->products[$product->getId()] = $product;
        }
        
        return $this->products[$item->getProduct()->getId()];
    }
}
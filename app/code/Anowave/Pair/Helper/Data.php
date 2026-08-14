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

namespace Anowave\Pair\Helper;

use Anowave\Package\Helper\Package;

class Data extends Package
{
	/**
	 * Package name
	 * 
	 * @var string
	 */
	protected $package = 'MAGE2-PAIR';
	
	/**
	 * Config path 
	 * 
	 * @var string
	 */
	protected $config = 'pair/general/license';
	
	/**
	 * @var \Magento\Checkout\Model\SessionFactory
	 */
	protected $checkoutSession;
	
	/**
	 * @var \Magento\Catalog\Api\ProductRepositoryInterface
	 */
	protected $productRepository;
	
	/**
	 * Constructor 
	 * 
	 * @param \Magento\Framework\App\Helper\Context $context
	 * @param \Magento\Checkout\Model\SessionFactory $checkoutSession
	 * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
	 */
	public function __construct
    (
        \Magento\Framework\App\Helper\Context $context, 
        \Magento\Checkout\Model\SessionFactory $checkoutSession,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
        
    )
	{
	    parent::__construct($context);
	    
	    /**
	     * Set checkout session
	     *
	     * @var \Magento\Checkout\Model\SessionFactory $checkoutSession $checkoutSession
	     */
	    $this->checkoutSession = $checkoutSession;
	    
	    /**
	     * Set product repository
	     * 
	     * @var \Anowave\Pair\Helper\Data $productRepository
	     */
	    $this->productRepository = $productRepository;
	}
	
	/**
	 * Check if module is active 
	 * 
	 * @return bool
	 */
	public function isActive() : bool
	{
		return 1 === (int) $this->getConfig('pair/general/active');
	}
	
	/**
	 * Get price attribute 
	 * 
	 * @return string
	 */
	public function getPriceAttribute()
	{
	    return $this->getConfig('pair/settings/attribute');
	}
	
	/**
	 * Get pair SKU attribute
	 * 
	 * @return string
	 */
	public function getPairAttribute()
	{
	    return $this->getConfig('pair/settings/attribute_pair');
	}
	
	public function getPairNote()
	{
	    return $this->getConfig('pair/settings/pair_note');
	}
	
	public function getPairNoteTooltip()
	{
	    return $this->getConfig('pair/settings/pair_note_tooltip');
	}
	
	public function getPairZeroPrice() : bool
	{
	    return 1 === (int) $this->getConfig('pair/settings/pair_zero_price');
	}
	
	/**
	 * Sync quantity 
	 * 
	 * @return bool
	 */
	public function getSyncQuantity() : bool
	{
	    return 1 === (int) $this->getConfig('pair/settings/sync_quantity');
	}
	
	/**
	 * Get quantity 
	 * 
	 * @param int $quantity
	 * @return int
	 */
	public function getQuantity($quantity) : int
	{
	    if (!$this->getSyncQuantity())
	    {
	        return 1;
	    }
	    
	    return $quantity;
	}
	
	/**
	 * Check if product is pair
	 * 
	 * @param \Magento\Catalog\Model\Product $product
	 * @return bool
	 */
	public function isPair(\Magento\Catalog\Model\Product $product) : bool
	{
	    if (in_array($product->getSku(), $this->getPairs()))
	    {
	        return true;
	    }

	    return false;
	}
	
	/**
	 * Check if quote item is pair
	 * 
	 * @param \Magento\Quote\Model\Quote\Item $item
	 * @return bool
	 */
	public function isPairItem(\Magento\Quote\Model\Quote\Item $item) : bool
	{
	    if ($option = $item->getOptionByCode('simple_product')) 
	    {
	        return $this->isPair
	        (
	            $option->getProduct()
	        );
	    }
	    
	    return $this->isPair
	    (
	        $item->getProduct()
	    );
	}
	
	/**
	 * Get pair SKU
	 * 
	 * @return array
	 */
	public function getPairs()
	{
	    $rest = [];
	    
	    foreach ($this->checkoutSession->create()->getQuote()->getAllItems() as $item)
	    {
	        $rest[] = $this->productRepository->getById($item->getProduct()->getId())->getData($this->getPairAttribute());
	    }
	    
	    return array_filter($rest);
	}
}
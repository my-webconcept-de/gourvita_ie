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

namespace GEnt\Gourvita\Observer\Update\Items;

use Magento\Framework\Event\ObserverInterface;

class Before implements ObserverInterface // extends Anowave\Pair\Observer\Cart\Update\Items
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
     * Event checkout_cart_update_items_before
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

            $product = $this->getProduct($item);

            $core = $product->getData($this->helper->getPairAttribute());
            if ($core)
            {
                foreach ($quote->getAllVisibleItems() as $visible)
                {
                    if ($core === $this->getProduct($visible)->getSku())
                    {
                        if (preg_match('/^SPECIAL\/\d+_P$/', $core))
                        {
                            $visible->setQty($quantity['qty']);
                        }

                        if ($this->helper->getPairZeroPrice())
                        {
                            $visible->setPrice(0);
                            $visible->setCustomPrice(0);
                            $visible->setOriginalCustomPrice(0);
                            $visible->setIsSuperMode(true);
                        }

                        $visible->save();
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
        if (!array_key_exists($item->getProduct()->getId(), $this->products))
        {
            $product = $this->productRepository->getById($item->getProduct()->getId());

            $this->products[$product->getId()] = $product;
        }

        return $this->products[$item->getProduct()->getId()];
    }
}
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
use Psr\Log\LoggerInterface;

class Remove extends \Anowave\Pair\Observer\Remove
{
    protected $logger;

    public function __construct(
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Checkout\Model\Cart $cart,
        \Magento\Catalog\Api\Data\ProductCustomOptionInterfaceFactory $customOptions,
        \Magento\Checkout\Model\SessionFactory $checkoutSession,
        \Anowave\Pair\Helper\Data $helper,
        LoggerInterface $logger
    )
    {
        $this->logger = $logger;
        parent::__construct($productRepository, $cart, $customOptions, $checkoutSession, $helper);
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
         * Get pair sku
         *
         * @var string $sku
         */

        try {
            $product = $this->productRepository->getById
            (
                $observer->getQuoteItem()->getProduct()->getId()
            );

            $sku = $product->getData
            (
                $this->helper->getPairAttribute()
            ); // SPECIAL/001

            if ($sku)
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
        }
        catch (\Exception $e) {
            $this->logger->critical("Exception: " . $e->getMessage());
        }
    }
}
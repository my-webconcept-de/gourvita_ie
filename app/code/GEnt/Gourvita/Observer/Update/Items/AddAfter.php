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

class AddAfter extends \Anowave\Pair\Observer\Add
{
    /**
     * Execute
     * Event sales_quote_product_add_after
     *
     * {@inheritDoc}
     * @see \Magento\Framework\Event\ObserverInterface::execute()
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $items = [];

        foreach ($observer->getItems() as $quoteItem)
        {
            try {
                $current = $this->productRepository->getById
                (
                    $quoteItem->getProduct()->getId()
                );

                if ($current->getData($this->helper->getPairAttribute()))
                {
                    /**
                     * Get core SKU
                     *
                     * @var string $core
                     */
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
                        }

                        $quantity = preg_match('/^SPECIAL\/\d+_P$/', $product->getSku())
                            ? $quoteItem->getQty()
                            : 1; // Höchstmenge 1

                        $this->cart->addProduct($product,
                        [
                            'product' => $product->getId(),
                            'qty'     => $quantity
                        ]);

                        /**
                         * Save cart
                         */
                        $this->cart->save();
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

                            $product = $this->productRepository->get
                            (
                                $item->getProduct()->getSku()
                            );

                            if ($product->getData($this->helper->getPairAttribute()) === $current->getData($this->helper->getPairAttribute()))
                            {
                                $quantity += (double) $item->getQty();
                            }
                        }

                        if (!$quantity)
                        {
                            $quantity = (double) $quoteItem->getQty();
                        }

                        $quantity = preg_match('/^SPECIAL\/\d+_P$/', $current->getSku())
                            ? $quantity
                            : 1; // Höchstmenge 1

                        foreach ($quote->getAllVisibleItems() as $item)
                        {
                            if ($item->getProduct()->getSku() === $product->getSku())
                            {
                                $item = ( $item->getParentItem() ? $item->getParentItem() : $item );

                                $this->cart->updateItems( [$item->getId() => ['qty' => $quantity]])->save();
                            }
                        }
                    }
                }
            }
            catch (\Exception $e)
            {
            }
        }
    }
}
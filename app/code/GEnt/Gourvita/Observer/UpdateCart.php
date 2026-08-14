<?php
/**
 * This file is part of something not seen so far
 * (c) Michael Grüner <info@gruener-entwickler.de>
 * All rights reserved
 *
 * Reuse or modification of this source code is allowed
 * without written permission from the author
 *
 * @category   GEnt
 * @package    GEnt_MODULE
 * @copyright  Copyright (c) 2020 Michael Grüner (https://gruener-entwickler.de)
 * @author     Michael Grüner <info@gruener-entwickler.de>
 */


namespace GEnt\Gourvita\Observer;


use Magento\Framework\Event\ObserverInterface;

class UpdateCart implements ObserverInterface
{
    protected $logger;

    protected $cart;

    /**
     * @var \Magento\Catalog\Api\ProductRepositoryInterface
     */
    protected $productRepository;

    protected $cartRepository;

    protected $serializer;

    protected $gentHelper;



    public function __construct(
        \Psr\Log\LoggerInterface $logger,
        \Magento\Checkout\Model\Cart $cart,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Checkout\Model\ResourceModel\Cart $cartRepository,
        \Magento\Framework\Serialize\Serializer\Json $serializer,
        \GEnt\Gourvita\Helper\Data $gentHelper
    )
    {
        $this->logger = $logger;
        $this->cart = $cart;
        $this->productRepository = $productRepository;
        $this->cartRepository = $cartRepository;
        $this->serializer = $serializer;
        $this->gentHelper = $gentHelper;
    }



    /**
     *
     *
     * @param \Magento\Framework\Event\Observer $observer
     * @return $this|void
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $uniqid = null;

        // zu löschendes Produkt untersuchen
        /** @var \Magento\Quote\Model\Quote\Item $quoteItem */
        $quoteItem = $observer->getData('quote_item');
        if ($additionalOptions = $quoteItem->getOptionByCode('additional_options'))
        {
            $additionalOptions = $this->serializer->unserialize($additionalOptions->getValue());
            if (is_array($additionalOptions) AND count($additionalOptions))
            {
                foreach ($additionalOptions as $additionalOption)
                {
                    $label = $additionalOption['label']; // id|plus
                    $value = $additionalOption['value'];

                    if ($label == $this->gentHelper::UNIQUE_ITEM_LABEL)
                    {
                        $uniqid = $value;
                    }
                    elseif ($label == $this->gentHelper::TYPE_ITEM_LABEL)
                    {
                        // zu löschendes ist ein Plusprodukt => nichts weiter tun
                        $this->logger->debug('plusprodukt entfernen, nichts tun');
                        return $this;
                    }
                }
            }
        }

        if ($uniqid)
        {
            // Hauptprodukt wurde entfernt, zugehöriges Plusprodukt entfernen
            /** @var \Magento\Quote\Model\Quote\Item $quoteItem */
            foreach ($this->cart->getItems() as $item)
            {
                if ($additionalOptions = $item->getOptionByCode('additional_options'))
                {
                    $additionalOptions = $this->serializer->unserialize($additionalOptions->getValue());
                    if (is_array($additionalOptions) AND count($additionalOptions))
                    {
                        foreach ($additionalOptions as $additionalOption)
                        {
                            $label = $additionalOption['label']; // id|plus
                            $value = $additionalOption['value'];

                            if ($label == $this->gentHelper::UNIQUE_ITEM_LABEL)
                            {
                                // ID vom Hauptprodukt in Plusprodukt gefunden => Plusprodukt entfernen
                                if ($uniqid == $value)
                                {
                                    $this->logger->debug('plusprodukt gefunden, entfernen');
                                    $this->cartRepository->delete($item);
                                }
                            }
                        }
                    }
                }
            }
        }

        return $this;
    }
}
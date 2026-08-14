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
use Magento\Framework\Phrase;

class SaveOrder implements ObserverInterface
{
    const OPTION_DSGVO = 'dsgvo_dhl';

    const OPTION_WUNSCHDATUM = 'wunschdatum';

    const ATTRIBUTE_PRODUCTOPTION = 'productoption';

    const OPTION_ALCOHOL = 'Enthält Alkohol';

    protected $logger;

    protected $cart;

    /**
     * @var \Magento\Catalog\Model\ProductRepository
     */
    protected $productRepository;

    protected $serializer;

    protected $orderCollection;


    public function __construct(
        \Psr\Log\LoggerInterface $logger,
        \Magento\Checkout\Model\Cart $cart,
        \Magento\Catalog\Model\ProductRepository $productRepository,
        \Magento\Framework\Serialize\Serializer\Json $serializer,
        \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollection
    )
    {
        $this->logger = $logger;
        $this->cart = $cart;
        $this->productRepository = $productRepository;
        $this->serializer = $serializer;
        $this->orderCollection = $orderCollection;
    }



    /**
     * Methode wird vor Speichern der Bestellung ausgeführt
     *
     * @param \Magento\Framework\Event\Observer $observer
     * @return $this|void
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $this->logger->debug('saveOrder');
        /** @var \Magento\Sales\Model\Order $order */
        if ($order = $observer->getData('order'))
        {
            // Bestellung um Attribute erweitern (is_tracking, is_wunschdatum)
            if ($checkoutFields = $order->getCoaf())
            {
                if ($checkoutFields = json_decode($checkoutFields, true))
                {
                    foreach ($checkoutFields as $code => $checkoutField)
                    {
                        $value = isset($checkoutField['value'])
                            ? (is_array($checkoutField['value'] AND isset($checkoutField['value'][0])) ? $checkoutField['value'][0] : $checkoutField['value'])
                            : '';
                        switch ($code)
                        {
                            case self::OPTION_DSGVO:
                                $order->setIsDsgvoTracking(!empty($value));
                                break;

                            case self::OPTION_WUNSCHDATUM:
                                $order->setWunschdatum($value);
                                break;
                        }
                    }
                }
            }

            // suchen nach Bestellungen mit derselben Mailadresse
            // wird zweimal aufgerufen, daher ist Anzahl erst 0, dann 1 für die erste Bestellung
            $orders = $this->orderCollection->create()
                ->addAttributeToFilter('customer_email', $order->getCustomerEmail());
            $erstbesteller = ($orders->count() <= 1);
            $order->setErstbesteller($erstbesteller);


            /** @var \Magento\Sales\Model\Order\Item $item */
            foreach ($order->getAllItems() as $item)
            {
                if ($product = $item->getProduct())
                {
                    if ($attributes = $product->getAttributes())
                    {
                        foreach ($attributes as $attribute)
                        {
                            if ($attribute->getName() == self::ATTRIBUTE_PRODUCTOPTION)
                            {
                                $value = $attribute->getFrontend()->getValue($product);
                                if ($value instanceof Phrase) {
                                    $value = (string)$value;
                                }
                                if (strpos($value, self::OPTION_ALCOHOL) !== false)
                                {
                                    $order->setIsAlcohol(true);
                                    break(2);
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
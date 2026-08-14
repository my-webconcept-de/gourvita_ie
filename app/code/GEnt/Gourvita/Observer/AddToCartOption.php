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

class AddToCartOption implements ObserverInterface
{
    protected $logger;

    protected $serializer;

    protected $gentHelper;



    public function __construct(
        \Psr\Log\LoggerInterface $logger,
        \Magento\Framework\Serialize\Serializer\Json $serializer,
        \GEnt\Gourvita\Helper\Data $gentHelper
    )
    {
        $this->logger = $logger;
        $this->serializer = $serializer;
        $this->gentHelper = $gentHelper;
    }



    /**
     * Produkt liegt im Warenkorb, uniqid als additional_option hinzufügen
     * im folgenden Event checkout_cart_product_add_after wird evtl. Plusprodukt ergänzt
     *
     * @param \Magento\Framework\Event\Observer $observer
     * @return $this|void
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        /** @var \Magento\Catalog\Model\Product $product */
        $product = $observer->getData('product');
        /** @var \Magento\Framework\DataObject $buyRequest */
        $buyRequest = $observer->getData('buy_request');

        $related = $buyRequest->getData('related_product');
        $type = $buyRequest->getData('type');
        $uniqid = $buyRequest->getData('uniqid');
        $plus = $buyRequest->getData('plusproduct');
        $qty = $buyRequest->getData('qty');

        $this->logger->debug("addtocartoption: type: $type, qty: $qty, plus: $plus, related: $related, uniqid: $uniqid");

        if (in_array($type, ['bundle', 'rset']) OR !empty($uniqid))
        {
            // uniqid wird im ersten Aufruf gesetzt und kommt im zweiten Aufruf vom hinzugefügten Plusprodukt wieder an
            $options[] = [
                'label' => $this->gentHelper::UNIQUE_ITEM_LABEL,
                'value' => !empty($uniqid) ? $uniqid : uniqid()
            ];
            if (($type == 'rset') OR !empty($uniqid))
            {
                $options[] = [
                    'label' => $this->gentHelper::TYPE_ITEM_LABEL,
                    'value' => 1
                ];
            }
            $product->addCustomOption('additional_options', $this->serializer->serialize($options));
        }

        return $this;
    }
}
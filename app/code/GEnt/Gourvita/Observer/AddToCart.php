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

class AddToCart implements ObserverInterface
{
    protected $logger;

    protected $cart;

    /**
     * @var \Magento\Catalog\Api\ProductRepositoryInterface
     */
    protected $productRepository;

    protected $serializer;

    protected $gentHelper;

    protected $discountPercent;

    protected $setProductDiscount;

    protected $plusproductCategoryId;



    public function __construct(
        \Psr\Log\LoggerInterface $logger,
        \Magento\Checkout\Model\Cart $cart,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Framework\Serialize\Serializer\Json $serializer,
        \GEnt\Gourvita\Helper\Data $gentHelper
    )
    {
        $this->logger = $logger;
        $this->cart = $cart;
        $this->productRepository = $productRepository;
        $this->serializer = $serializer;
        $this->gentHelper = $gentHelper;

        $this->initialize();
    }



    protected function initialize()
    {
        $currentStoreId = $this->gentHelper->getStoreId();
        $discountPercent = $this->gentHelper->getGeneralConfig('plusproductdiscount/plusdiscount', $currentStoreId);
        $setProductDiscount = $this->gentHelper->getGeneralConfig('plusproductdiscount/setdiscount', $currentStoreId);
        $this->discountPercent = $discountPercent ?: 0;
        $this->setProductDiscount = $setProductDiscount ?: 0;

        $this->plusproductCategoryId = $this->gentHelper->getGeneralConfig('plusproductdiscount/pluscategory', $currentStoreId);
    }



    /**
     * Methode wird nach AddToCartOption ausgeführt und soll dortige ID mit Hash an Plusprodukt hängen
     *
     * @param \Magento\Framework\Event\Observer $observer
     * @return $this|void
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $uniqid = null;

        /** @var \Magento\Quote\Model\Quote\Item $quoteItem */
        $quoteItem = $observer->getData('quote_item');

        /** @var \Magento\Framework\DataObject $buyRequest */
        $buyRequest = $quoteItem->getBuyRequest();

        /** @var \Magento\Quote\Model\Quote\Item\Option $additionalOptions */
        if ($additionalOptions = $quoteItem->getOptionByCode('additional_options'))
        {
            $additionalOptions = $this->serializer->unserialize($additionalOptions->getValue());
            if (is_array($additionalOptions) AND count($additionalOptions))
            {
                foreach ($additionalOptions as $additionalOption)
                {
                    $label = $additionalOption['label'];
                    if ($label == $this->gentHelper::UNIQUE_ITEM_LABEL)
                    {
                        $uniqid = $additionalOption['value']; // uniqid
                        $this->logger->debug("uniqid aus Hauptprodukt: $uniqid");
                        break;
                    }
                }
            }
        }

        $type = $buyRequest->getData('type');
        $plus = $buyRequest->getData('plusproduct');
        $related = $buyRequest->getData('related_product');
        $qty = $buyRequest->getData('qty');

        $this->logger->debug("addtocart: type: $type, qty: $qty, plus: $plus, related: $related, uniqid: $uniqid");


        if ($type == 'bundle')
        {
            if ($plus)
            {
                // Plusprodukt laden, mit uniqid und angepasstem Preis in Warenkorb
                /** @var \Magento\Catalog\Api\Data\ProductInterface $plusProduct */
                $plusProduct = $this->productRepository->getById($plus);
                $price = $plusProduct->getFinalPrice();
                $price = ($price * (100 - $this->discountPercent)) / 100;
                $plusProduct->setPrice($price);
                // in Event catalog_product_type_prepare_full_options wird uniqid als additional_option hinzugefügt
                $this->cart->addProduct(
                    $plusProduct,
                    [
                        'qty' => $qty,
                        'uniqid' => $uniqid
                    ]
                );
            }
        }
        elseif ($type == 'rset')
        {
            // Preis des Sets anpassen
            $price = $quoteItem->getProduct()->getFinalPrice();
            $price = ($price * (100 - $this->setProductDiscount)) / 100;
            $quoteItem->setCustomPrice($price);
            $quoteItem->setOriginalCustomPrice($price);
            $quoteItem->getProduct()->setIsSuperMode(true);
        }

        return $this;
    }
}
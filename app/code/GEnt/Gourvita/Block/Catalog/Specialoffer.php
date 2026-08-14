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
 * @package    GEnt_Gourvita
 * @copyright  Copyright (c) 2020 Michael Grüner (https://gruener-entwickler.de)
 * @author     Michael Grüner <info@gruener-entwickler.de>
 */

namespace GEnt\Gourvita\Block\Catalog;

use Magento\Framework\View\Element\Template;
use Magento\Store\Model\ScopeInterface;

class Specialoffer extends Template
{
    protected $logger;

    protected $discountPercent;

    protected $plusproductCategoryId;

    /**
     * @var \Magento\Catalog\Model\CategoryFactory
     */
    protected $categoryFactory;

    /**
     * @var \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory
     */
    protected $productCollectionFactory;

    /**
     * @var \Magento\Catalog\Helper\Data
     */
    protected $catalogHelper;

    /**
     * @var \Magento\Catalog\Helper\Product
     */
    protected $productHelper;

    /** @var \Magento\Checkout\Helper\Cart */
    protected $cartHelper;

    /**
     * @var \Magento\Catalog\Helper\Output
     */
    protected $outputHelper;

    /** @var \Magento\Catalog\Model\Product */
    protected $product;

    /** @var \Magento\Catalog\Model\Product */
    protected $setProduct;

    protected $setProductQuantity;

    protected $setProductPrice;

    protected $setProductDiscount;

    protected $setProductType;

    /** @var \Magento\Catalog\Model\Product */
    protected $plusProduct;

    protected $priceCurrency;

    protected $basePriceHelper;

    protected $gentHelper;



    public function __construct(
        Template\Context $context,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Catalog\Model\CategoryFactory $categoryFactory,
        \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory,
        \Magento\Catalog\Helper\Data $catalogHelper,
        \Magento\Catalog\Helper\Product $productHelper,
        \Magento\Checkout\Helper\Cart $cartHelper,
        \Magento\Catalog\Helper\Output $outputHelper,
        \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency,
        \MyWebconcept\Gourvita\Helper\BasePrice\Data $basePriceHelper,
        \GEnt\Gourvita\Helper\Data $gentHelper,
        array $data = []
    )
    {
        $this->logger = $logger;
        $this->categoryFactory = $categoryFactory;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->catalogHelper = $catalogHelper;
        $this->productHelper = $productHelper;
        $this->cartHelper = $cartHelper;
        $this->outputHelper = $outputHelper;
        $this->priceCurrency = $priceCurrency;
        $this->basePriceHelper = $basePriceHelper;
        $this->gentHelper = $gentHelper;

        $this->initialize();

        parent::__construct($context, $data);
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



    public function getBundleTeaser()
    {
        $productPrice = $this->getProduct()->getFinalPrice();
        $plusProductPrice = $this->getPlusproduct()->getFinalPrice();
        $fullPrice = $productPrice + $plusProductPrice;
        $plusProductPrice = ($plusProductPrice * (100 - $this->discountPercent)) / 100;
        $finalFullPrice = $productPrice + $plusProductPrice;

        $teaser = __('Beides zusammen bestellen.') . '<br />';
        $teaser .= __('Statt <span class="old-price">%1</span> <span class="price-only">nur %2</span>', $this->getFormattedPrice($fullPrice), $this->getFormattedPrice($finalFullPrice));

        return $teaser;
    }



    public function getSetTeaser()
    {
        $originalFullPrice = $this->getSetProduct()->getFinalPrice() * $this->setProductQuantity;
        $reducedFullPrice = $this->setProductQuantity * $this->setProductPrice;
        $savePrice = $originalFullPrice - $reducedFullPrice;
        $teaser = __('Kaufe gleich %1 davon für<br />%2 und <span class="price-only">spare %3</span>', $this->setProductQuantity, $this->getFormattedPrice($this->setProductPrice * $this->setProductQuantity), $this->getFormattedPrice($savePrice));

        return $teaser;
    }



    public function getSetProductImageUrl()
    {
        if ($product = $this->getSetProduct())
        {
            return $this->productHelper->getThumbnailUrl($product);
        }

        return null;
    }



    protected function getFormattedPrice(float $price)
    {
        return $this->priceCurrency->convertAndFormat($price);
    }



    public function getProductImageUrl()
    {
        if ($product = $this->getProduct())
        {
            return $this->productHelper->getThumbnailUrl($product);
        }

        return null;
    }



    public function getProductDescription()
    {
        $name = $this->getProduct()->getName();
//        $shortDescription = $this->outputHelper->productAttribute($this->getProduct(), $this->getProduct()->getShortDescription(), 'short_description');
        $originalPrice = $this->getProduct()->getFinalPrice();
        $formattedOriginalPrice = $this->priceCurrency->convertAndFormat($originalPrice);
        $basePrice = $this->basePriceHelper->getBasePriceText($this->getProduct(),'item_view', $originalPrice);

        $description = "$name " . __('für') . " $formattedOriginalPrice";
        if (!empty($basePrice))
        {
            $description .= " ($basePrice)";
        }

        return $description;
    }



    public function getPlusproductImageUrl()
    {
        if ($product = $this->getPlusproduct())
        {
            return $this->productHelper->getThumbnailUrl($product);
        }

        return null;
    }



    public function getPlusproductDescription()
    {
        $name = $this->getPlusproduct()->getName();
//        $shortDescription = $this->outputHelper->productAttribute($this->getPlusproduct(), $this->getPlusproduct()->getShortDescription(), 'short_description');
        $originalPrice = $this->getPlusproduct()->getFinalPrice();
        $reducedPrice = $originalPrice * ((100 - $this->discountPercent) / 100);
        $formattedReducedPrice = $this->priceCurrency->convertAndFormat($reducedPrice);
        $basePrice = $this->basePriceHelper->getBasePriceText($this->getPlusproduct(), 'item_view', $reducedPrice);

        $description = "$name " . __('für') . " $formattedReducedPrice";
        if (!empty($basePrice))
        {
            $description .= " ($basePrice)";
        }

        $description = '<a href="' . $this->getProductUrl($this->getPlusProduct()) . '" target="_blank">' . $description . '</a>';

        return $description;
    }



    public function getSetProductDescription()
    {
        $name = $this->getSetProduct()->getName();
//        $shortDescription = $this->outputHelper->productAttribute($this->getSetProduct(), $this->getSetProduct()->getShortDescription(), 'short_description');
        $formattedPrice = $this->priceCurrency->convertAndFormat($this->setProductPrice);
        $basePrice = $this->basePriceHelper->getBasePriceText($this->getSetProduct(), 'item_view', $this->setProductPrice);

        $description = "$name " . __('%1x für je', $this->setProductQuantity) . " $formattedPrice";
        if (!empty($basePrice))
        {
            $description .= " ($basePrice)";
        }

        if ($this->setProductType == 'rset')
        {
            $description = '<a href="' . $this->getProductUrl($this->getSetProduct()) . '" target="_blank">' . $description . '</a>';
        }

        return $description;
    }



    public function getSetProductQuantity()
    {
        return $this->setProductQuantity;
    }



    public function getSubmitUrl($product)
    {
        return $this->cartHelper->getAddUrl($product);
    }



    public function getProductUrl($product)
    {
        return $this->productHelper->getProductUrl($product);
    }



    public function getProduct()
    {
        if (is_null($this->product))
        {
            $this->product = $this->catalogHelper->getProduct();
        }

        return $this->product;
    }



    protected function tierpricesToArray(array $tierprices)
    {
        $tierpriceArray = [];

        if (!empty($tierprices))
        {
            /** @var \Magento\Catalog\Model\Product\TierPrice $tierprice */
            foreach ($tierprices as $tierprice)
            {
                // todo: Kundengruppe auswerten?
                $qty = intval($tierprice->getQty());
                if (($qty > 1) AND ($qty <= 4))
                {
                    $tierpriceArray[$qty] = $tierprice->getValue();
                }
            }

            krsort($tierpriceArray);
            $tierpriceArray = array_slice($tierpriceArray, 0, 1, true);
        }

        return $tierpriceArray;
    }



    /**
     * @return \Magento\Catalog\Model\Product|mixed|null
     */
    public function getSetProduct()
    {
        if (is_null($this->setProduct))
        {
            // 1a. tierprice(4) => 4x Hauptprodukt
            // 1b. tierprice(3) => 3x Hauptprodukt
            // 1c. tierprice(2) => 2x Hauptprodukt
            // 2. 4x rabattiertes Hauptprodukt
            $product = $this->catalogHelper->getProduct();
            $tierprices = $this->tierpricesToArray($product->getTierPrices());
            if (empty($tierprices))
            {
                // keine Staffelpreise am Hauptprodukt => 4x Hauptprodukt rabattiert
                $this->setProduct = $product;
                $this->setProductType = 'rset';
                $this->setProductQuantity = 4;
                $this->setProductPrice = round($this->setProduct->getFinalPrice() * (100 - $this->setProductDiscount) / 100, 2);
            }
            else
            {
                $this->setProduct = $product;
                $this->setProductQuantity = array_keys($tierprices)[0];
                $this->setProductPrice = array_values($tierprices)[0];
            }
        }

        return $this->setProduct;
    }



    public function getSetProductType()
    {
        return $this->setProductType;
    }



    public function getSetProductImages()
    {
        $urls = [];
        $imageUrl = $this->getSetProductImageUrl();
        $productUrl = ($this->setProductType == 'rset')
            ? $this->getProductUrl($this->getSetProduct())
            : '';

        switch ($this->setProductQuantity)
        {
            case 4:
                $urls[] = $this->makeUrl($productUrl, $imageUrl, 'bottom right');
            case 3:
                $urls[] = $this->makeUrl($productUrl, $imageUrl, 'bottom left');
            case 2:
                $urls[] = $this->makeUrl($productUrl, $imageUrl, 'top right');
            case 1:
                $urls[] = $this->makeUrl($productUrl, $imageUrl, 'top left');
        }

        return implode('', $urls);
    }



    protected function makeUrl($productUrl, $imageUrl, $class)
    {
        $url = '<img src="' . $imageUrl . '" class="' . $class . '" alt="" />';

        return !empty($productUrl)
            ? '<a href="' . $productUrl . '" class="' . $class . '">' . $url . '</a>'
            : '<div class="'.$class.'">' . $url . '</div>';
    }



    /**
     * Lädt ein zufälliges Plusprodukt
     *
     * @return \Magento\Catalog\Model\Product|mixed|null
     */
    public function getPlusproduct()
    {
        // soll die Plusprodukte-Box angezeigt werden?
        if ($this->getProduct()->getData('specialoffer'))
        {
            if (is_null($this->plusProduct))
            {
                /** @var \Magento\Catalog\Model\Category $category */
                if ($category = $this->categoryFactory->create()->load($this->plusproductCategoryId))
                {
                    /** @var \Magento\Catalog\Model\ResourceModel\Product\Collection $collection */
                    $collection = $this->productCollectionFactory
                        ->create()
                        ->addAttributeToSelect('*')
                        ->addCategoryFilter($category)
//                ->setStoreId(0)
//                ->addStoreFilter($this->storeManager->getStore())
                        ->addAttributeToFilter('status', \Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED)
                        ->setPageSize(1);
                    $collection->getSelect()->joinLeft(
                        ['inv' => $collection->getResource()->getTable('cataloginventory_stock_status')],
                        "inv.product_id=e.entity_id AND inv.website_id=0",
                        ['stock_status', 'qty']
                    )->where('inv.stock_status='.\Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED)
                    ->where('inv.qty>0')
                    ->orderRand();

//$sql = $collection->getSelect()->__toString();
//$this->logger->debug("TYP: $sql");
                    $products = $collection->getItems();
                    $this->plusProduct = is_array($products) ? array_shift($products) : null;
                }
            }

        }

        return $this->plusProduct;
    }
}
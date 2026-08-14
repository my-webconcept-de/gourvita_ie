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
 * @copyright  Copyright (c) 2021 Michael Grüner (https://gruener-entwickler.de)
 * @author     Michael Grüner <info@gruener-entwickler.de>
 */


namespace GEnt\Gourvita\Block\Catalog;


use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Store\Model\Store;

class Feinkost extends \Magento\Catalog\Block\Product\View
{
    protected $productCollection;
    protected $imageHelper;



    public function __construct(
        \Magento\Catalog\Block\Product\Context $context,
        \Magento\Framework\Url\EncoderInterface $urlEncoder,
        \Magento\Framework\Json\EncoderInterface $jsonEncoder,
        \Magento\Framework\Stdlib\StringUtils $string,
        \Magento\Catalog\Helper\Product $productHelper,
        \Magento\Catalog\Model\ProductTypes\ConfigInterface $productTypeConfig,
        \Magento\Framework\Locale\FormatInterface $localeFormat,
        \Magento\Customer\Model\Session $customerSession,
        ProductRepositoryInterface $productRepository,
        \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency,
        \GEnt\Gourvita\Model\Product\Collection $productCollection,
        \Magento\Catalog\Helper\Image $imageHelper,
        array $data = []
    )
    {
        $this->productCollection = $productCollection;
        $this->imageHelper = $imageHelper;

        parent::__construct($context, $urlEncoder, $jsonEncoder, $string, $productHelper, $productTypeConfig, $localeFormat, $customerSession, $productRepository, $priceCurrency, $data);
    }



    public function getFeinkostBilder()
    {
        $images = [];

        if ($customAttribute = $this->getProduct()->getCustomAttribute('feinkostpaket'))
        {
            $feinkostSKU = explode(',', str_replace(' ', '', $customAttribute->getValue())); // HUS/10022831,HUS/1022832
            if (!empty($feinkostSKU))
            {
                if ($products = $this->productCollection
                    ->addAttributeToFilter('sku', ['in' => $feinkostSKU])
                    ->addAttributeToSelect(['image', 'small_image', 'thumbnail'])
                    ->load())
                {
                    /** @var \Magento\Catalog\Model\Product $product */
                    foreach ($products as $product)
                    {
                        if ($src = $this->imageHelper->init($product, 'cart_cross_sell_products')->getUrl())
                        {
                            $images[] = "<img src=\"$src\" alt=\"\" />";
                        }
                    }
                }
            }
        }

        return !empty($images) ? implode(' ', $images) : false;
    }
}
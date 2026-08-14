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


namespace MyWebconcept\Gourvita\Block;

use Magento\Framework\View\Element\Template;

class Brand extends Template
{
    protected $catalogHelper;
    protected $brandHelper;
    protected $templateHelper;

    public function __construct(
        Template\Context $context,
        \Magezon\ShopByBrand\Helper\Data $brandHelper,
        \Magento\Catalog\Helper\Data $catalogHelper,
        \Magezon\PageBuilder\Helper\Data $templateHelper,
        array $data = []
    )
    {
        $this->catalogHelper = $catalogHelper;
        $this->brandHelper = $brandHelper;
        $this->templateHelper = $templateHelper;

        parent::__construct($context, $data);
    }



    public function getDescription()
    {
        $description = [];

        $product = $this->catalogHelper->getProduct();
        $this->brandHelper->loadProductBrands([$product]);
        if ($brands = $product->getProductBrands())
        {
            foreach ($brands as $brand)
            {
                $description[] = $brand->getShortDescription();
            };
        }

        return $description;
    }



    public function getDefaultDescription()
    {
        return $this->getLayout()
        ->createBlock('Magento\Cms\Block\Block')
        ->setBlockId('ueber_marke_default')
        ->toHtml();
    }



    public function output($value)
    {
        return $this->templateHelper->filter($value);
    }
}
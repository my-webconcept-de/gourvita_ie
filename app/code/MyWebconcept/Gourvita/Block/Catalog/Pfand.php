<?php

namespace MyWebconcept\Gourvita\Block\Catalog;

use Magento\Framework\View\Element\Template;
use Magento\Weee\Helper\Data;

class Pfand extends \Magento\Framework\View\Element\Template
{
    protected $weeeHelper;
    protected $priceHelper;

    protected $registry;

    protected $product;



    public function __construct(
        Template\Context $context,
        \Magento\Framework\Registry $registry,
        Data $weeeHelper,
        \Magento\Framework\Pricing\Helper\Data $priceHelper,
        array $data = [])
    {
        parent::__construct($context, $data);
        $this->weeeHelper = $weeeHelper;
        $this->priceHelper = $priceHelper;
        $this->registry = $registry;

    }



    public function getWeee()
    {
        if (!$this->product) {
            $this->product = $this->registry->registry('current_product');
        }
        $attributes = $this->weeeHelper->getProductWeeeAttributes($this->product);

        return (!empty($attributes) AND isset($attributes[0]) AND ($attributes[0]->getCode() == 'pfand'))
            ? $this->priceHelper->currency($attributes[0]->getAmount())
            : false;
    }
}
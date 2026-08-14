<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace MyWebconcept\Gourvita\Pricing\Render\Catalog;

use Magento\Catalog\Pricing\Render\FinalPriceBox as CatalogFinalPriceBox;
use Magento\Catalog\Pricing\Price;
use Magento\Framework\Pricing\Render\PriceBox as BasePriceBox;
use Magento\Msrp\Pricing\Price\MsrpPrice;
use Magento\Catalog\Model\Product\Pricing\Renderer\SalableResolverInterface;
use Magento\Framework\View\Element\Template\Context;
use Magento\Framework\Pricing\SaleableInterface;
use Magento\Framework\Pricing\Price\PriceInterface;
use Magento\Framework\Pricing\Render\RendererPool;
use Magento\Framework\App\ObjectManager;
use Magento\Catalog\Pricing\Price\MinimalPriceCalculatorInterface;
use Magento\Framework\App\Request\Http;

class PreciseFinalPriceBox extends CatalogFinalPriceBox
{
    /**
     * Wrap with standard required container
     *
     * @param string $html
     * @return string
     */
    protected function wrapResult($html)
    {
        $tpecls = [];

        if($this->getData('zone')) {
            $tpecls[] = 'zone_'.$this->getData('zone');
        }
        if ($this->isMsrpPriceApplicable(true)) {
            $tpecls[] = 'msrp_price_applicable';
        }
        if ($this->hasSpecialPrice()) {
            $tpecls[] = 'has_special_price';
        }
        if ($this->showMinimalPrice()) {
            $tpecls[] = 'show_minimal_price';
        }
        return '<div class="price-box ' . implode(' ', $tpecls) . ' ' . $this->getData('css_classes') . '" ' .
            'data-role="priceBox" ' .
            'data-product-id="' . $this->getSaleableItem()->getId() . '" ' .
            'data-price-box="product-id-' . $this->getSaleableItem()->getId() . '"' .
            '>' . $html . '</div>';
    }
}

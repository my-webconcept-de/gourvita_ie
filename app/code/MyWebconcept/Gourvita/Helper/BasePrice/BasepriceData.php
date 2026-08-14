<?php

namespace MyWebconcept\Gourvita\Helper;

use Magenerds\BasePrice\Helper\Data as OriginalDataHelper;
use Magento\Catalog\Model\Product;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;

class BasepriceData extends OriginalDataHelper
{

    /**
     * Returns the base price text according to the configured template
     *
     * @param Product $product
     * @return mixed
     */
    public function getBasePriceText(Product $product, $amount=null)
    {
        $newTemplate = '';

        $oldTemplate = $this->scopeConfig->getValue(
            'baseprice/general/template',
            ScopeInterface::SCOPE_STORE
        );
        if (empty($oldTemplate))
        {
            $newTemplate = $this->scopeConfig->getValue(
                'hs_base_price/general/product_page_label',
                ScopeInterface::SCOPE_STORE
            );
        }
        $basePrice = $this->getBasePrice($product, $amount);

        if (!$basePrice) return '';

        $basePriceText = str_replace(
            '{REF_UNIT}', $this->getReferenceUnit($product), str_replace(
            '{REF_AMOUNT}', $this->getReferenceAmount($product), str_replace(
                '{BASE_PRICE}', $this->priceHelper->currency($basePrice), $oldTemplate)
        ));


        if (empty($basePriceText))
        {
            $basePriceText = str_replace(
                '{{reference_amount_unit}}', $this->getReferenceUnit($product), str_replace(
                '{{reference_amount}}', $this->getReferenceAmount($product), str_replace(
                    '{{base_price}}', $this->priceHelper->currency($basePrice), $newTemplate)
            ));
        }

        return $basePriceText;
    }

    /**
     * Calculates the base price for given product and given amount
     *
     * @return float|string
     */
    public function getBasePrice(Product $product, $productPrice=null)
    {
        if(null === $productPrice) {
            $productPrice = round($product->getPriceInfo()->getPrice('final_price')->getAmount()->getValue(), PriceCurrencyInterface::DEFAULT_PRECISION);
        }
        $conversion = $this->getConversion($product);
        $referenceAmount = $product->getData('baseprice_reference_amount');
        $productAmount = $product->getData('baseprice_product_amount');

        $basePrice = 0;
        if ($productPrice && $conversion && $referenceAmount && $productAmount && $productAmount > 0) {
            $basePrice = $productPrice * $conversion * $referenceAmount / $productAmount;
        }

        return $basePrice;
    }

}

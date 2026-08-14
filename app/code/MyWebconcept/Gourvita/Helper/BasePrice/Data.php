<?php

namespace MyWebconcept\Gourvita\Helper\BasePrice;

//use Magenerds\BasePrice\Helper\Data as OriginalDataHelper;
use HS\BasePrice\Helper\Conversion as ConversionHelper;
use Magento\Catalog\Model\Product;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Catalog\Pricing\Price;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Pricing\Helper\Data as PriceHelper;
use Magento\Framework\Serialize\SerializerInterface;

class Data extends ConversionHelper
{
    /**
     * @var PriceHelper
     */
    protected $priceHelper;

    /**
     * @var SerializerInterface
     */
    protected $serializer;



    public function __construct(
        Context $context,
        PriceHelper $priceHelper,
        SerializerInterface $serializer
    )
    {
        $this->priceHelper = $priceHelper;
        $this->serializer = $serializer;

        parent::__construct($context);
    }


    /**
     * Returns the base price text according to the configured template
     *
     * @param Product $product
     * @return mixed
     */
    public function getBasePriceText(Product $product, $zone=null, $amount = null)
    {
        // {BASE_PRICE} / {REF_AMOUNT} {REF_UNIT}
        $template = $this->scopeConfig->getValue(
            'hs_base_price/general/product_page_label',
            ScopeInterface::SCOPE_STORE
        );
        $basePrice = $this->getBasePrice($product, $zone, $amount);

        if (!$basePrice) return '';

        $basePriceText = str_replace(
            ['{{reference_amount_unit}}', '{{reference_amount_unit_short}}'], $product->getAttributeText('base_price_reference_unit'), str_replace(
            '{{reference_amount}}', round($product->getData('base_price_reference_amount'), 2), str_replace(
                '{{base_price}}', $this->priceHelper->currency($basePrice), $template)
        ));

        return $basePriceText;
    }

    /**
     * Calculates the base price for given product and given amount
     *
     * @return float|string
     */
    public function getBasePrice(Product $product, $renderZone = null, $productPrice = null)
    {
        if (null === $productPrice && $renderZone == 'item_view') {
            $displayFinalPrice = $product->getPriceInfo()->getPrice(Price\FinalPrice::PRICE_CODE)->getAmount()->getValue();
            $productPrice = round($displayFinalPrice, PriceCurrencyInterface::DEFAULT_PRECISION);
        }
        if (null === $productPrice) {
            $displayFinalPrice = null;
            if ($this->hasSpecialPrice($product)) {
                $displayFinalPrice = $product->getPriceInfo()->getPrice(Price\FinalPrice::PRICE_CODE)->getAmount()->getValue();
            }

            $minTiePrice = $this->getMinimalTierPrice($product);
            if (null !== $minTiePrice) {
                if (null === $displayFinalPrice || $displayFinalPrice > $minTiePrice) {
                    $displayFinalPrice = $minTiePrice;
                }
            }

            if (null === $displayFinalPrice) {
                $displayFinalPrice = $product->getPriceInfo()->getPrice(Price\FinalPrice::PRICE_CODE)->getAmount()->getValue();
            }

            $productPrice = round($displayFinalPrice, PriceCurrencyInterface::DEFAULT_PRECISION);
        }
        $fromUnit = $product->getData('base_price_reference_unit');
        $toUnit = $product->getData('base_price_unit');
        $conversion = $this->getConversionRate($fromUnit, $toUnit);
if ($conversion === false) $conversion = 1;
        $referenceAmount = $product->getData('base_price_reference_amount');
        $productAmount = str_replace(',', '.', $product->getData('base_price_amount') ?? '');
        $basePrice = 0;
        if ($productPrice && $conversion && $referenceAmount && $productAmount && $productAmount > 0) {
$this->_logger->debug("BASEPRICE: productprice: $productPrice, conversion: $conversion, referenceamount: $referenceAmount, productamount: $productAmount");
            $basePrice = $productPrice * $conversion * $referenceAmount / $productAmount;
        }

        return $basePrice;
    }



    public function formatPrice($price)
    {
        return $this->priceHelper->currency($price, true, false);
    }

    /**
     * Define if the special price should be shown
     *
     * @return bool
     */
    public function hasSpecialPrice(Product $product)
    {
        $displayRegularPrice = $product->getPriceInfo()->getPrice(Price\RegularPrice::PRICE_CODE)->getAmount()->getValue();
        $displayFinalPrice = $product->getPriceInfo()->getPrice(Price\FinalPrice::PRICE_CODE)->getAmount()->getValue();
        return $displayFinalPrice < $displayRegularPrice;
    }

    /**
     * Define if the minimal price should be shown
     *
     * @return bool
     */
    public function getMinimalTierPrice(Product $product)
    {
        $price = $product->getPriceInfo()->getPrice(Price\TierPrice::PRICE_CODE);
        $tierPriceList = $price->getTierPriceList();

        $tierPrices = [];
        foreach ($tierPriceList as $tierPrice) {
            /** @var AmountInterface $price */
            $price = $tierPrice['price'];
            $tierPrices[] = $price->getValue();
        }
        return $tierPrices ? min($tierPrices) : null;
    }
}

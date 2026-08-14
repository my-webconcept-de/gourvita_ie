<?php

namespace MyWebconcept\Gourvita\Plugin\BasePrice;

use Magento\Catalog\Pricing\Price\FinalPrice;
use Magento\Framework\Pricing\Render;
use Magento\Framework\Pricing\SaleableInterface;

class AfterPrice extends \Magenerds\BasePrice\Model\Plugin\AfterPrice
{
    /**
     * Plugin for price rendering in order to display after price information
     *
     * @param Render $subject
     * @param $renderHtml string
     * @return string
     */
    public function aroundRender(Render $subject, \Closure $closure, ...$params)
    {
        $renderHtml = $closure(...$params);
        try{
            list($priceCode, $productInterceptor, $renderArgs) = $params;

            if (static::FINAL_PRICE === $priceCode) {
                $rZone = null;
                if($renderArgs && isset($renderArgs['zone'])) {
                    $rZone = $renderArgs['zone'];
                }
                $renderHtml .= $this->getAfterPriceHtml($productInterceptor, $rZone);
            }
        } catch (\Exception $ex) {
            return $renderHtml;
        }

        return $renderHtml;
    }

    /**
     * Renders and caches the after price html
     *
     * @return null|string
     */
    protected function getAfterPriceHtml(SaleableInterface $product, $renderZone = null)
    {
        // check if product is available
        if (!$product) return '';

        // if a grouped product is given we need the current child
        if ($product->getTypeId() == 'grouped') {
            $product = $product->getPriceInfo()
                ->getPrice(FinalPrice::PRICE_CODE)
                ->getMinProduct();

            // check if we found a product
            if (!$product) return '';
        }

        // check if price for current product has been rendered before
        if (!array_key_exists($product->getId(), $this->afterPriceHtml)) {
            $afterPriceBlock = $this->layout->createBlock(
                'Magenerds\BasePrice\Block\AfterPrice',
                'baseprice_afterprice_' . $product->getId(),
                ['product' => $product]
            )->setRenderZone($renderZone);

            // use different templates for configurables and other product types
            if ($product->getTypeId() == 'configurable') {
                $templateFile = 'MyWebconcept_Gourvita::baseprice/configurable/afterprice.phtml';
            } else {
                $templateFile = 'MyWebconcept_Gourvita::baseprice/afterprice.phtml';
            }

            $afterPriceBlock->setTemplate($templateFile);
            $this->afterPriceHtml[$product->getId()] = $afterPriceBlock->toHtml();
        }

        return $this->afterPriceHtml[$product->getId()];
    }
}

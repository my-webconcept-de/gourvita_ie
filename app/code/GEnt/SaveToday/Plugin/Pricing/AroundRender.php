<?php
namespace GEnt\SaveToday\Plugin\Pricing;

use Magento\Framework\Pricing\SaleableInterface;
//use function HS\BasePrice\Plugin\Magento\Framework\Pricing\Render\__;

class AroundRender
{
    /**
     * Set message to display when cannot show price.
     */
    public function aroundRender(
        \Magento\Framework\Pricing\Render $priceBlock,
        $isSalable,
        $priceCode,
        SaleableInterface $saleableItem,
        array $arguments = []
    ){
        $textToDisplay = '';

        $result = $isSalable($priceCode, $saleableItem, $arguments);

        if (isset($arguments['zone']) && ($arguments['zone'] == 'item_view') && ($priceCode == 'final_price'))
        {
            if ($saleableItem->getSpecialPrice())
            {
                $priceDiff = $saleableItem->getPrice() - $saleableItem->getSpecialPrice();
                if ($priceDiff > 0)
                {
                    $save = round($priceDiff / $saleableItem->getPrice() * 100, 1);
                    $textToDisplay = '<div class="save">' . __('You save today') . " <span class=\"percent\">$save</span>%</div>";
                }
            }
        }

        return $result.$textToDisplay;
    }
}

<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace MyWebconcept\Gourvita\CustomerData;

use Magento\Framework\App\ObjectManager;
use Magento\Catalog\Model\Product\Configuration\Item\ItemResolverInterface;
use Psr\Log\LoggerInterface;

/**
 * Default item
 */
class DefaultItem extends \Magento\Checkout\CustomerData\DefaultItem
{
    protected $logger;

    /**
     * @var \Magento\Catalog\Helper\Image
     */
    protected $imageHelper;

    /**
     * @var \Magento\Framework\Escaper
     */
    private $escaper;

    private $optionList;

    protected $gentHelper;



    /**
     * @param \Magento\Catalog\Helper\Image $imageHelper
     * @param \Magento\Msrp\Helper\Data $msrpHelper
     * @param \Magento\Framework\UrlInterface $urlBuilder
     * @param \Magento\Catalog\Helper\Product\ConfigurationPool $configurationPool
     * @param \Magento\Checkout\Helper\Data $checkoutHelper
     * @param \Magento\Framework\Escaper|null $escaper
     * @param ItemResolverInterface|null $itemResolver
     * @codeCoverageIgnore
     */
    public function __construct(
        \Magento\Catalog\Helper\Image $imageHelper,
        \Magento\Msrp\Helper\Data $msrpHelper,
        \Magento\Framework\UrlInterface $urlBuilder,
        \Magento\Catalog\Helper\Product\ConfigurationPool $configurationPool,
        \Magento\Checkout\Helper\Data $checkoutHelper,
        \Magento\Framework\Escaper $escaper = null,
        ItemResolverInterface $itemResolver = null,
        LoggerInterface $logger,
        \GEnt\Gourvita\Helper\Data $gentHelper
    )
    {
        $this->imageHelper = $imageHelper;
        $this->escaper = $escaper ?: ObjectManager::getInstance()->get(\Magento\Framework\Escaper::class);
        $this->logger = $logger;
        $this->gentHelper = $gentHelper;

        parent::__construct(
            $imageHelper,
            $msrpHelper,
            $urlBuilder,
            $configurationPool,
            $checkoutHelper,
            $escaper,
            $itemResolver
        );
    }



    /**
     * {@inheritdoc}
     */
    protected function doGetItemData()
    {
        $this->optionList = null;

        $imageHelper = $this->imageHelper->init($this->getProductForThumbnail(), 'mini_cart_product_thumbnail');
        $productName = $this->escaper->escapeHtml($this->item->getProduct()->getName());

        return [
            'options' => $this->getOptionList(),
            'qty' => $this->item->getQty() * 1,
            'item_id' => $this->item->getId(),
            'configure_url' => $this->getConfigureUrl(),
            'is_visible_in_site_visibility' => $this->item->getProduct()->isVisibleInSiteVisibility(),
            'product_id' => $this->item->getProduct()->getId(),
            'product_name' => $productName,
            'product_sku' => $this->item->getProduct()->getSku(),
            'product_url' => $this->getProductUrl(),
            'product_has_url' => $this->hasProductUrl(),
            'product_price' => $this->checkoutHelper->formatPrice($this->item->getCalculationPrice()),
            'product_price_value' => $this->item->getCalculationPrice(),
            'product_image' => [
                'src' => $imageHelper->getUrl(),
                'alt' => $imageHelper->getLabel(),
                'width' => $imageHelper->getWidth(),
                'height' => $imageHelper->getHeight(),
            ],
            'canApplyMsrp' => $this->msrpHelper->isShowBeforeOrderConfirm($this->item->getProduct())
                && $this->msrpHelper->isMinimalPriceLessMsrp($this->item->getProduct()),
            'hide_label' => $this->hidePlusLabel()
        ];
    }



    protected function hidePlusLabel()
    {
        $hideLabel = false;

        if ($optionList = $this->getOptionList())
        {
            foreach ($optionList as $item)
            {
                if ($item['label'] == \GEnt\Gourvita\Helper\Data::TYPE_ITEM_LABEL)
                {
                    $hideLabel = true;
                    break;
                }
            }
        }
        return $hideLabel;
    }



    /**
     * Get list of all options for product
     *
     * @return array
     * @codeCoverageIgnore
     */
    protected function getOptionList()
    {
        if (!$this->optionList)
        {
            if ($this->optionList = $this->configurationPool->getByProductType($this->item->getProductType())->getOptions($this->item))
            {
                foreach ($this->optionList as $k => $item)
                {
                    // wenn wunschtext dann semikolon entfernen und leerzeichen für zeilenumbruch einfügen
                    if ($this->gentHelper->isWunschtextOption($item))
                    {
                        unset($this->optionList[$k]);
//                        $value = str_replace(';', '', $item['value']);
//                        $length = mb_strlen($value);
//                        $start = ($length >= 36) ? 12 : 7;
//
//                        for ($i = $start; $i <= $length; $i = $i + $start + 1) { // 7,14,21,28
//                            if ($i < $length)
//                            {
//                                $v1 = mb_substr($value, 0, $i);
//                                $v2 = mb_substr($value, $i);
//
//                                $value =  "$v1 $v2";
//                            }
//                        }
//
//                        $this->optionList[$k]['value'] = $value;
                    }
                }
            }
        }

        return $this->optionList;
    }
}

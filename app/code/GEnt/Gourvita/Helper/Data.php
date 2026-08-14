<?php
/**
 * Magezon
 *
 * This source file is subject to the Magezon Software License, which is available at https://www.magezon.com/license
 * Do not edit or add to this file if you wish to upgrade the to newer versions in the future.
 * If you wish to customize this module for your needs.
 * Please refer to https://www.magezon.com for more information.
 *
 * @category  Magezon
 * @package   Magezon_Blog
 * @copyright Copyright (C) 2019 Magezon (https://www.magezon.com)
 */

namespace GEnt\Gourvita\Helper;

use Magento\Store\Model\ScopeInterface;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    const XML_PATH_GOURVITA = 'mwcgourvita/';
    const UNIQUE_ITEM_LABEL = '_id';
    const TYPE_ITEM_LABEL = 'plus';

    protected $storeManager;

    protected $scopeConfig;



    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Store\Model\StoreManager $storeManager,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    )
    {
        $this->storeManager = $storeManager;
        $this->scopeConfig = $scopeConfig;

        parent::__construct($context);
    }



    public function getConfigValue($field, $storeId = null)
    {
        return $this->scopeConfig->getValue(
            $field, ScopeInterface::SCOPE_STORE, $storeId
        );
    }



    public function getGeneralConfig($code, $storeId = null)
    {
        return $this->getConfigValue(self::XML_PATH_GOURVITA . $code, $storeId);
    }



    public function getStoreId()
    {
        return $this->storeManager->getStore()->getId();
    }



    public function isWunschtext(\Magento\Catalog\Model\Product $product)
    {
        $wunschtextSkus = $this->getGeneralConfig('wunschtext/skus');
        $wunschtextSkus = str_replace(' ', '', $wunschtextSkus);
        $wunschtextSkus = explode(',', $wunschtextSkus);

        return in_array($product->getSku(), $wunschtextSkus);
    }



    public function isWunschtextOption($option)
    {
        return ($option['label'] == $this->getGeneralConfig('wunschtext/label'));
    }



    /**
     * @param string|null $value
     * @return string
     */
    public function getCoffeeBeans(string $value = null)
    {
        $mediaUrl = $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        $mediaUrl .= 'gourvita/icons';

        $images = [];
        for ($i = 0; $i < 5; $i++)
        {
            $diff = $value - $i;

            if ($diff >= 1)
            {
                $color = 'dunkel';
            }
            elseif ($diff <= 0)
            {
                $color = 'hell';
            }
            else
            {
                $color = 'mittel';
            }

            $images[] = "<img src=\"$mediaUrl/bohne_$color.gif\" alt=\"$value\" />";
        }

        return implode('', $images);
    }
}
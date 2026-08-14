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


namespace GEnt\Gourvita\Block\Catalog;

use \Magento\Catalog\Block\Product\Context;
use Magento\Store\Model\ScopeInterface;

class Icons extends \Magento\Catalog\Block\Product\View
{
    protected $imageAttributes = [
        'kaffeezubereitung',
    ];

    protected $scaleAttributes = [
        'kaffeestarke',
        'kaffeesaure',
        'kaffeekorper'
    ];

    protected $attributeLabels;



    /**
     * Holt zu einem Attribut den Wert
     *
     * @param string $attributeCode
     * @return array|string|null
     */
    public function getCoffeeAttribute(string $attributeCode)
    {
        $img = "";

        if ($attributeValue = $this->getProduct()->getAttributeText($attributeCode)) // Cold brew|2.5
        {
            $mediaUrl = $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
            $mediaUrl .= 'gourvita/icons';

            if (in_array($attributeCode, $this->imageAttributes))
            {
                if (!is_array($attributeValue))
                {
                    $attributeValue = [$attributeValue];
                }
                if (is_array($attributeValue) AND count($attributeValue))
                {
                    $images = [];
                    foreach ($attributeValue as $value)
                    {
                        $value = strtolower($value); // Cold brew,Aeropress,Siebträger...
                        $value = str_replace([' ', 'ä', 'ö', 'ü', 'ß'], ['_', 'ae', 'oe', 'ue', 'ss'], $value); // cold_brew,siebtraeger
                        $images[] = "<img src=\"$mediaUrl/$value.png\" class=\"icon\" alt=\"\" />";
                    }
                    $img = implode('', $images);
                }
            }
            elseif (in_array($attributeCode, $this->scaleAttributes))
            {
                $images = [];
                for ($i = 0; $i < 5; $i++)
                {
                    $diff = $attributeValue - $i;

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

                    $images[] = "<img src=\"$mediaUrl/bohne_$color.gif\" alt=\"\" />";
                }
                $img = implode('', $images);
            }
        }

        return $img;
    }



    protected function getAttributeLabels()
    {
        /** @var \Magento\Eav\Model\Entity\Attribute\AbstractAttribute $attribute */
        foreach ($this->getProduct()->getAttributes() as $attribute)
        {
            if (!in_array($attribute->getName(), $this->scaleAttributes)) continue;

            /** @var \Magento\Eav\Model\Entity\Attribute\FrontendLabel $frontendLabels */
            if ($frontendLabels = $attribute->getFrontendLabels())
            {
                $this->attributeLabels[$attribute->getAttributeCode()] = $frontendLabels[0]->getLabel();
            }
        }
    }



    public function getLabel(string $attributeCode)
    {
        if (is_null($this->attributeLabels))
        {
            $this->getAttributeLabels();
        }

        return isset($this->attributeLabels[$attributeCode]) ? $this->attributeLabels[$attributeCode] : '';
    }



    public function getScaleAttributes()
    {
        return $this->scaleAttributes;
    }
}

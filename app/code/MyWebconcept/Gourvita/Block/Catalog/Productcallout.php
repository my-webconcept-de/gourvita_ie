<?php

namespace MyWebconcept\Gourvita\Block\Catalog;

/**
 * Productcallout
 */
class Productcallout extends Productattributes
{
    public function getCalloutBlock() {
        $blockid = $this->getAttributeData($this->getData('callout_type'));
        if(null === $blockid || false === $blockid || trim($blockid) == '') {
            $blockid = $this->getConfigValue('productcallouts/'.$this->getData('callout_type'));
        }

        if(null === $blockid || false === $blockid || trim($blockid) == '') {
            return '';
        }

        return $this->getLayout()->createBlock('Magento\Cms\Block\Block')->setBlockId($blockid)->toHtml();
    }
}
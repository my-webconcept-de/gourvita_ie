<?php
namespace MyWebconcept\Gourvita\Block\BasePrice;

/**
 * Class AfterPrice
 * @package Magenerds\BasePrice\Block
 */
class AfterPrice extends \Magenerds\BasePrice\Block\AfterPrice
{
    protected $_renderZone = null;

    /**
     *Set the Zone of the Renderer
     */
    public function setRenderZone($zone=null)
    {
        $this->_renderZone = $zone;
        return $this;
    }

    /**
     *Set the Zone of the Renderer
     */
    public function getRenderZone()
    {
        return $this->_renderZone;
    }

    /**
     * Returns the base price information
     */
    public function getBasePrice()
    {
        return $this->_helper->getBasePriceText($this->getProduct(), $this->_renderZone);
    }

    /**
     * Returns the base price additional effort information
     */
    public function getBasePriceEffortAddition()
    {
        $effortAddition = '';
        if($this->getRenderZone() == 'item_view') {
            $effortAddition = $this->getProduct()->getData('price_per_usage');
            if(trim($effortAddition) != '') {
                $effortAddition = ', '.$effortAddition;
            }
        }
        return $effortAddition;
    }
}
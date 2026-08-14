<?php
/**
 * Anowave Magento 2 Pair Products
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Anowave license that is
 * available through the world-wide-web at this URL:
 * http://www.anowave.com/license-agreement/
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this extension to newer
 * version in the future.
 *
 * @category 	Anowave
 * @package 	Anowave_Pair
 * @copyright 	Copyright (c) 2021 Anowave (http://www.anowave.com/)
 * @license  	http://www.anowave.com/license-agreement/
 */

namespace Anowave\Pair\Plugin;

class Template
{
    /**
     * @var \Anowave\Pair\Helper\Data
     */
    protected $helper = null;
    
    /**
     * Constructor
     * 
     * @param \Anowave\Pair\Helper\Data $helper
     */
    public function __construct
    (
        \Anowave\Pair\Helper\Data $helper
    )
    {
        $this->helper = $helper;
    }
    
	/**
	 * Block output modifier 
	 * 
	 * @param \Magento\Framework\View\Element\Template $block
	 * @param string $html
	 * 
	 * @return string
	 */
	public function afterToHtml($block, $content) 
	{
	    switch($block->getNameInLayout())
	    {
	        case 'checkout.cart.item.renderers.simple':
	        case 'checkout.cart.item.renderers.bundle':
	        case 'checkout.cart.item.renderers.virtual':
	        case 'checkout.cart.item.renderers.defaulte':
	        case 'checkout.cart.item.renderers.grouped':
	        case 'checkout.cart.item.renderers.downloadable':
	          
	            /**
	             * Append tracking
	             */
	            $doc = new \Anowave\Pair\Model\Dom('1.0','utf-8');
	            $dom = new \Anowave\Pair\Model\Dom('1.0','utf-8');
	            
	            @$dom->loadHTML(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'));
	            
	            /**
	             * Modify DOM
	             */
	            
	            $x = new \DOMXPath($dom);
	             
	            $product = $block->getItem()->getProduct();
	           
	            if ($this->helper->isPair($product))
	            {
	                foreach ($x->query('//input[contains(@data-role,"cart-item-qty")]') as $element)
	                {
	                    $element->setAttribute('readonly', true);
	                    $element->setAttribute('disabled', true);
	                    
	                    $class = $element->getAttribute('class');
	                    
	                    /**
	                     * Set class
	                     */
	                    $element->setAttribute('class',"$class tooltip fade");
	                    
	                    /**
	                     * Set tooltip
	                     */
                        $element->setAttribute('data-title', __('To update quantity, change quantity of the main product.'));
	                    
	                }
	                
	                foreach ($x->query('//a[contains(@class,"action-towishlist")]') as $element)
	                {
	                    $element->parentNode->removeChild($element);
	                }
	                
	                $content = $this->getDOMContent($dom, $doc);
	            }
	            
	          
	            break;
	    }
		
		return $content;
	}

	
	/**
	 * Retrieves body
	 *
	 * @param DOMDocument $dom
	 * @param DOMDocument $doc
	 * @param string $decode
	 */
	public function getDOMContent(\Anowave\Pair\Model\Dom $dom, \Anowave\Pair\Model\Dom $doc, $debug = false, $originalContent = '')
	{
		try
		{
			$head = $dom->getElementsByTagName('head')->item(0);
			$body = $dom->getElementsByTagName('body')->item(0);
			
			if ($head instanceof \DOMElement)
			{
				foreach ($head->childNodes as $child)
				{
					$doc->appendChild($doc->importNode($child, true));
				}
			}
		
			if ($body instanceof \DOMElement)
			{
				foreach ($body->childNodes as $child)
				{
					$doc->appendChild($doc->importNode($child, true));
				}
			}
		}
		catch (\Exception $e)
		{
			
		}

		$content = $doc->saveHTML();
		
		return html_entity_decode($content, ENT_COMPAT, 'UTF-8');
	}
}
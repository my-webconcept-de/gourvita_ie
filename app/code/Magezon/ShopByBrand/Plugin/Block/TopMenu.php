<?php
/**
 * Magezon
 *
 * This source file is subject to the Magezon Software License, which is available at https://www.magezon.com/license/.
 * Do not edit or add to this file if you wish to upgrade the to newer versions in the future.
 * If you wish to customize this module for your needs.
 * Please refer to https://www.magezon.com for more information.
 *
 * @category  Magezon
 * @package   Magezon_ShopByBrand
 * @copyright Copyright (C) 2018 Magezon (https://www.magezon.com)
 */

namespace Magezon\ShopByBrand\Plugin\Block;

use Magento\Framework\Data\Tree\NodeFactory;

class TopMenu
{
    /**
     * @var NodeFactory
     */
    protected $nodeFactory;

    /**
     * @var \Magento\Framework\Registry
     */
    protected $coreRegistry;

    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $brandHelper;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory
     */
    protected $productResourceFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

    /**
     * @param NodeFactory                                                      $nodeFactory            
     * @param \Magento\Framework\Registry                                      $coreRegistry           
     * @param \Magezon\ShopByBrand\Helper\Data                                 $brandHelper            
     * @param \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory          $productResourceFactory 
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory 
     */
    public function __construct(
    	NodeFactory $nodeFactory,
    	\Magento\Framework\Registry $coreRegistry,
    	\Magezon\ShopByBrand\Helper\Data $brandHelper,
    	\Magezon\ShopByBrand\Model\ResourceModel\ProductFactory $productResourceFactory,
    	\Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory
    ) {
        $this->nodeFactory            = $nodeFactory;
        $this->coreRegistry           = $coreRegistry;
        $this->brandHelper            = $brandHelper;
        $this->productResourceFactory = $productResourceFactory;
        $this->brandCollectionFactory = $brandCollectionFactory;
    }

    public function afterGetHtml(
        \Magento\Theme\Block\Html\Topmenu $subject,
        $result
    ) {
        $result = html_entity_decode($result);
        return $result;
    }

    public function beforeGetHtml(
    	\Magento\Theme\Block\Html\Topmenu $subject,
    	$outermostClass = '',
    	$childrenWrapClass = '',
    	$limit = 0
    ) {
    	if ($this->brandHelper->isEnable() && $this->brandHelper->getConfig('menu/enable')) {
    		$curentBrand = $this->coreRegistry->registry('current_brand');
    		$collection  = $this->brandCollectionFactory->create();
    		$collection->addAttributeToSelect('*')
    		->addIsActiveFilter()
    		->addStoreFilter()
    		->addAttributeToFilter('include_in_menu', 1)
    		->setOrder('position ASC');

    		$hasActive = false;
    		foreach ($collection as $_brand) {
    			if ($curentBrand && ($curentBrand->getId() == $_brand->getId())) {
    				$hasActive = true;
    				break;
    			}
    		}

    		$title = $this->brandHelper->getConfig('menu/title');
    		if (!$title) {
    			$title = __('Brands');
    		}

    		$shopbybrand = $this->nodeFactory->create(
    			[
    				'data'    => [
    					'name'       => $title,
    					'url'        => $this->brandHelper->getShopByBrandUrl(),
    					'id'         => 'shopbybrand-note',
    					'has_active' => $hasActive,
    					'is_active'  => $this->coreRegistry->registry('shopbybrand_page') ? true : false
    				],
    				'idField' => 'id',
    				'tree'    => $subject->getMenu()->getTree()
    			]
    		);

            $hideWithoutProduct = $this->brandHelper->getConfig('menu/hide_without_product');
            $showProductCount   = $this->brandHelper->getConfig('menu/show_product_count');

            $showLogo  = $this->brandHelper->getConfig('menu/show_logo');
            $limit     = $this->brandHelper->getConfig('menu/limit');
            $i         = 0;
            $logoWidth = 100;
    		foreach ($collection as $_brand) {

    			$isActive = false;
    			if ($curentBrand && ($curentBrand->getId() == $_brand->getId())) {
    				$isActive = true;
    			}
    			$name = $_brand->getName();
    			if ($showProductCount) {
    				$name .= ' (' . $_brand->getProductCount() . ')';
    			}

    			if (($hideWithoutProduct && !$_brand->getProductCount())
                    || ($limit && ($i == $limit))
                ) {
    				continue;
    			}

                $title = '';
                $src   = $_brand->getLogoUrl($logoWidth);
                if ($showLogo && $src) {
                    // replace img with image to prevent escapeHtml
                    $title .= '<image class="brand-logo" src="' . $src . '" title="' . $_brand->getName() . '" width="100"/>';
                }
                $title .= $name;

    			$brandItem = $this->nodeFactory->create(
    				[
    					'data'    => [
    						'name'       => $title,
    						'id'         => 'shopbybrand-note' . $_brand->getId(),
    						'url'        => $_brand->getUrl(),
    						'has_active' => false,
    						'is_active'  => $isActive
    					],
    					'idField' => 'id',
    					'tree'    => $subject->getMenu()->getTree()
    				]
    			);
    			$shopbybrand->addChild($brandItem);
                $i++;
    		}
    		$subject->getMenu()->addChild($shopbybrand);
    	}
    }
}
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

namespace Magezon\ShopByBrand\Block\Product;

class Related  extends \Magento\Catalog\Block\Product\AbstractProduct
{
    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
	protected $_brandCollection;

    /**
     * @var \Magento\Catalog\Model\ResourceModel\Product\Collection
     */
	protected $_productCollection;

    /**
     * @var \Magento\Catalog\Model\Config
     */
    protected $_catalogConfig;

    /**
     * @var \Magento\Catalog\Model\Product\Visibility
     */
    protected $_catalogProductVisibility;

    /**
     * @var \Magento\Framework\App\ResourceConnection
     */
    protected $_resource;

    /**
     * @var \Magento\Framework\App\Http\Context
     */
    protected $httpContext;

    /**
     * @var \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory
     */
    protected $productCollectionFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory
     */
    protected $productResourceFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $brandHelper;

    /**
     * @param \Magento\Catalog\Block\Product\Context                           $context                  
     * @param \Magento\Catalog\Model\Product\Visibility                        $catalogProductVisibility 
     * @param \Magento\Framework\App\ResourceConnection                        $resource                 
     * @param \Magento\Framework\App\Http\Context                              $httpContext              
     * @param \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory   $productCollectionFactory 
     * @param \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory          $productResourceFactory   
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory   
     * @param \Magezon\ShopByBrand\Helper\Data                                 $brandHelper              
     * @param array                                                            $data                     
     */
    public function __construct(
		\Magento\Catalog\Block\Product\Context $context,
		\Magento\Catalog\Model\Product\Visibility $catalogProductVisibility,
		\Magento\Framework\App\ResourceConnection $resource,
        \Magento\Framework\App\Http\Context $httpContext,
        \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory $productResourceFactory,
		\Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory,
        \Magezon\ShopByBrand\Helper\Data $brandHelper,
		array $data = []
    ) {
        parent::__construct(
            $context,
            $data
        );
        $this->_catalogConfig            = $context->getCatalogConfig();
        $this->_catalogProductVisibility = $catalogProductVisibility;
        $this->_resource                 = $resource;
        $this->httpContext               = $httpContext;
        $this->productCollectionFactory  = $productCollectionFactory;
        $this->productResourceFactory    = $productResourceFactory;
        $this->brandCollectionFactory    = $brandCollectionFactory;
        $this->brandHelper               = $brandHelper;
    }

    /**
     * Class constructor
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        if ($this->getData('template')) {
            $this->setTemplate($this->getData('template')); 
        } else {
            $this->setTemplate('product/related.phtml'); 
        }
        $this->addData([
            'cache_lifetime' => 86400,
            'cache_tags' => [\Magezon\ShopByBrand\Model\Brand::CACHE_TAG,
        ], ]);
    }

    /**
     * Get key pieces for caching block content
     *
     * @return array
     */
    public function getCacheKeyInfo()
    {
        return [
            'SHOPBYBRAND_BRAND_PRODUCT',
            $this->_storeManager->getStore()->getId(),
            (int)$this->_storeManager->getStore()->isCurrentlySecure(),
            $this->_design->getDesignTheme()->getId(),
            $this->httpContext->getValue(\Magento\Customer\Model\Context::CONTEXT_GROUP),
            $this->getProduct()->getId(),
            'template' => $this->getTemplate()
        ];
    }

    /**
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    public function getCollection()
    {
    	if ($this->_brandCollection == NULL) {
			$product    = $this->getProduct();
			$collection = $this->brandCollectionFactory->create();
			$collection->addAttributeToSelect(['name', 'logo'])
	        ->addIsActiveFilter()
	        ->addStoreFilter();

	        $collection->getSelect()
	        ->joinLeft(
	            [
	                'sbp' => $this->_resource->getTableName('shopbybrand_brand_product')],
	                'sbp.brand_id = e.entity_id',
	            []
	        )
	        ->where('sbp.product_id = (?)', $product->getId())
	        ->group('e.entity_id');

	    	$this->_brandCollection = $collection;
	    }
		return $this->_brandCollection;
    }

    /**
     * @return \Magento\Catalog\Model\ResourceModel\Product\Collection
     */
    public function getProductCollection()
    {
    	if ($this->_productCollection == NULL) {
    		$productBrandBlock = $this->getLayout()->getBlock('shopbybrand.product.brands');
    		if ($productBrandBlock) {
    			$brandCollection = $productBrandBlock->getCollection();	
    		} else {
    			$brandCollection = $this->getCollection();	
    		}

    		if (!$brandCollection->count()) {
    			return false;
    		}

			$product         = $this->getProduct();
			$brandIds        = [];
			foreach ($brandCollection as $_brand) {
				$brandIds[] = $_brand->getId();
			} 
			$collection      = $this->productCollectionFactory->create();
	    	$collection->addAttributeToSelect($this->_catalogConfig->getProductAttributes())
	    	->addStoreFilter()
	    	->addAttributeToFilter('status', \Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED)
	    	->setVisibility($this->_catalogProductVisibility->getVisibleInCatalogIds());
	    	$collection->getSelect()
	        ->joinLeft(
	            [
	                'sbp' => $this->_resource->getTableName('shopbybrand_brand_product')],
	                'sbp.product_id = e.entity_id',
	            ['position' => 'position']
	        )
	        ->where('sbp.brand_id IN (?)', $brandCollection->getAllIds())
	        ->order('sbp.position ASC')
	        ->group('e.entity_id');

	        if ($limit = $this->brandHelper->getConfig('productpage/related_products_limit')) {
	        	$collection->setPageSize($limit)->setCurPage(1);	
	        }
	        $this->_productCollection = $collection;
	    }
    	return $this->_productCollection;
    }

    /**
     * Render block HTML
     *
     * @return string
     */
    public function toHtml()
    {
    	if ($this->getBlockType() == 'related') {
    		if (!$this->brandHelper->getConfig('productpage/enable_related_products')) {
    			return;
    		}
    	}
    	if ($this->getBlockType() == 'logo') {
    		if (!$this->brandHelper->getConfig('productpage/enable_logo')) {
    			return;
    		}
    	}
    	return parent::toHtml();
    }
}
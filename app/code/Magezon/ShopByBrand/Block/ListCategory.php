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

namespace Magezon\ShopByBrand\Block;

class ListCategory extends \Magento\Framework\View\Element\Template implements \Magento\Widget\Block\BlockInterface
{
	/**
	 * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
	 */
	protected $_brandCollection;

	/**
	 * @var \Magento\Framework\App\Http\Context
	 */
	protected $httpContext;

	/**
	 * @var \Magezon\Core\Helper\Data
	 */
	protected $coreHelper;

	/**
	 * @var \Magento\Framework\Registry
	 */
	protected $_coreRegistry;

	/**
	 * @var \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory
	 */
	protected $productResourceFactory;

	/**
	 * @var \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory
	 */
	protected $categoryCollectionFactory;

	/**
	 * @var \Magezon\ShopByBrand\Helper\Data
	 */
	protected $brandHelper;

    /**
     * @param \Magento\Framework\View\Element\Template\Context                    $context                   
     * @param \Magento\Framework\App\Http\Context                                 $httpContext               
     * @param \Magezon\Core\Helper\Data                                           $coreHelper                
     * @param \Magento\Framework\Registry                                         $registry                  
     * @param \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory             $productResourceFactory    
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory 
     * @param \Magezon\ShopByBrand\Helper\Data                                    $brandHelper               
     * @param array                                                               $data                      
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\App\Http\Context $httpContext,
        \Magezon\Core\Helper\Data $coreHelper,
        \Magento\Framework\Registry $registry,
        \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory $productResourceFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory,
        \Magezon\ShopByBrand\Helper\Data $brandHelper,
        array $data = []
    ) {
		parent::__construct($context, $data);
        $this->httpContext               = $httpContext;
        $this->coreHelper                = $coreHelper;
        $this->_coreRegistry             = $registry;
        $this->productResourceFactory    = $productResourceFactory;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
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
        	$this->setTemplate('list_category.phtml');	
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
            'SHOPBYBRAND_CATEGORY_WIDGET',
            $this->_storeManager->getStore()->getId(),
            (int)$this->_storeManager->getStore()->isCurrentlySecure(),
            $this->_design->getDesignTheme()->getId(),
            $this->httpContext->getValue(\Magento\Customer\Model\Context::CONTEXT_GROUP),
            'template' => $this->getTemplate()
        ];
    }

    /**
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    public function getCollection()
    {
    	if ($this->_brandCollection == NULL) {
	    	$collection = $this->categoryCollectionFactory->create();
	    	$collection->addAttributeToSelect('*')
	    	->addIsActiveFilter()
	    	->addStoreFilter()
	    	->addAttributeToFilter('include_in_sidebar', 1);

	    	$limit = $this->brandHelper->getConfig('sidebar/brandcategory/limit');
	    	if ($limit) {
	    		$collection->setPageSize($limit)->setCurPage(1);
	    	}

	    	$this->_brandCollection = $collection;
	    }

        return $this->_brandCollection;
    }

    /**
     * Render block HTML
     *
     * @return string
     */
    public function toHtml()
    {
        if (!$this->brandHelper->getConfig('sidebar/brandcategory/enable')) {
            return;
        }
        return parent::toHtml();
    }
}
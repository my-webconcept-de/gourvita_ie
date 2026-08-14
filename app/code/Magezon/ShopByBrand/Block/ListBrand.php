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

class ListBrand extends \Magento\Framework\View\Element\Template implements \Magento\Widget\Block\BlockInterface
{
    /**
     * @var array
     */
    protected $_brandItems;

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
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $brandHelper;    

    /**
     * @param \Magento\Framework\View\Element\Template\Context                 $context                
     * @param \Magento\Framework\App\Http\Context                              $httpContext            
     * @param \Magezon\Core\Helper\Data                                        $coreHelper             
     * @param \Magento\Framework\Registry                                      $registry               
     * @param \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory          $productResourceFactory 
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory 
     * @param \Magezon\ShopByBrand\Helper\Data                                 $brandHelper            
     * @param array                                                            $data                   
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\App\Http\Context $httpContext,
        \Magezon\Core\Helper\Data $coreHelper,
        \Magento\Framework\Registry $registry,
        \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory $productResourceFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory,
        \Magezon\ShopByBrand\Helper\Data $brandHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->httpContext            = $httpContext;
        $this->coreHelper             = $coreHelper;
        $this->_coreRegistry          = $registry;
        $this->productResourceFactory = $productResourceFactory;
        $this->brandCollectionFactory = $brandCollectionFactory;
        $this->brandHelper            = $brandHelper;
    }

    /**
     * Render block HTML
     *
     * @return string
     */
    public function _toHtml()
    {
        if (!$this->brandHelper->isEnable()) {
            return;
        }
        return parent::_toHtml();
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
        	$this->setTemplate('brand/list.phtml');	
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
        $cacheInfo = [
            'SHOPBYBRAND_BRAND_WIDGET',
            $this->_storeManager->getStore()->getId(),
            (int)$this->_storeManager->getStore()->isCurrentlySecure(),
            $this->_design->getDesignTheme()->getId(),
            $this->httpContext->getValue(\Magento\Customer\Model\Context::CONTEXT_GROUP),
            'template' => $this->getTemplate(),
            $this->coreHelper->serialize($this->getData())
        ];

        return $cacheInfo;
    }

    /**
     * @return array
     */
    public function getItems()
    {
        if ($this->_brandItems == NULL) {

            if ($this->getCollection()) {
                $collection = $this->getCollection();
            } else {
            	$collection = $this->brandCollectionFactory->create();
            	$collection->addAttributeToSelect('*')
                ->addIsActiveFilter()
                ->addStoreFilter();
            }

        	if ($this->getData('featurebrand')) {
        		$collection->addAttributeToFilter('is_featured', 1);
        	}

        	$brandIds = $this->getData('brand_ids');
        	if ($brandIds) {
        		$brandIds = explode(",", $brandIds);
        		$collection->getSelect()->where('e.entity_id IN (?)', $brandIds);
        	}

        	if ($limit = $this->getData('limit')) {
        		$collection->setPageSize($limit);
        	}

        	$orderBy = $this->getData('order_by');

        	switch ($orderBy) {
        		case 'newestfirst':
        			$collection->getSelect()->order('e.entity_id DESC');
        			break;
        		
        		case 'random':
        			$collection->getSelect()->orderRand();
        			break;

                case 'position':
                    $collection->setOrder('position', 'ASC');
                    break;

                default:
                    $collection->setOrder('name', 'ASC');
                    break;
        	}

        	$categories = $this->getData('categories');
        	if ($categories) {
        		$categories = explode(",", $categories);
        		if (!empty($categories)) {
                    $collection->addAttributeToFilter('category_ids', ['in' => $categories]);
        		}
        	}

            $hideWithoutProduct = $this->getData('hide_without_product');

            if ($orderBy == 'productcount') {
                $this->_brandItems = $this->brandHelper->orderByProductCount($collection);
            } else {
                $this->_brandItems = $collection->getItems();
            }

            if ($hideWithoutProduct) {
                $newItems = [];
                foreach ($this->_brandItems as $item) {
                    if (!$hideWithoutProduct || ($hideWithoutProduct && $item->getProductCount())) {
                        $newItems[] = $item;
                    }
                }
                $this->_brandItems = $newItems;
            }
        }
    	return $this->_brandItems;
    }
}
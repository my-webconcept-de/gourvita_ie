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

class Filter extends \Magento\Framework\View\Element\Template implements \Magento\Widget\Block\BlockInterface
{
    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Category\Collection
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
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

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
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory    $brandCollectionFactory    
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
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory $productResourceFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory,
        \Magezon\ShopByBrand\Helper\Data $brandHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->httpContext               = $httpContext;
        $this->coreHelper                = $coreHelper;
        $this->_coreRegistry             = $registry;
        $this->brandCollectionFactory    = $brandCollectionFactory;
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
            $this->setTemplate('filter.phtml'); 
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
        $cacheKeyInfo = [
            'SHOPBYBRAND_BRAND_FILTER',
            $this->_storeManager->getStore()->getId(),
            (int)$this->_storeManager->getStore()->isCurrentlySecure(),
            $this->_design->getDesignTheme()->getId(),
            $this->httpContext->getValue(\Magento\Customer\Model\Context::CONTEXT_GROUP),
            'template' => $this->getTemplate()
        ];

        if ($this->getCurrentCategory()) {
            $cacheKeyInfo['category_id'] = $this->getCurrentCategory()->getId();
        }
        return $cacheKeyInfo;
    }

    /**
     * @return $this
     */
    protected function _prepareLayout()
    {
        parent::_prepareLayout();

        $this->getLayout()->createBlock(\Magento\Catalog\Block\Breadcrumbs::class);

        $title = $this->brandHelper->getConfig('brandspage/seo/page_title');
        if ($title) {
            $this->pageConfig->getTitle()->set($title);
        }

        if ($description = $this->brandHelper->getConfig('brandspage/seo/meta_description')) {
            $this->pageConfig->setDescription($description);
        }

        if ($keywords = $this->brandHelper->getConfig('brandspage/seo/meta_keywords')) {
            $this->pageConfig->setKeywords($keywords);
        }

        $breadcrumbsBlock = $this->getLayout()->getBlock('breadcrumbs');
        if ($breadcrumbsBlock && $title) {
            $breadcrumbsBlock->addCrumb(
                'brands',
                [
                    'label' => $title,
                    'title' => $title
                ]
            );
        }

        return $this;
    }

    /**
     * @return array
     */
    public function getFilters()
    {
        $chars = [
            'number' => '0-9',
            'a'      => 'A',
            'b'      => 'B',
            'c'      => 'C',
            'd'      => 'D',
            'e'      => 'E',
            'f'      => 'F',
            'g'      => 'G',
            'h'      => 'H',
            'i'      => 'I',
            'j'      => 'J',
            'k'      => 'K',
            'l'      => 'L',
            'm'      => 'M',
            'n'      => 'N',
            'o'      => 'O',
            'p'      => 'p',
            'q'      => 'Q',
            'r'      => 'R',
            's'      => 'S',
            't'      => 'T',
            'w'      => 'W',
            'u'      => 'U',
            'v'      => 'V',
            'x'      => 'X',
            'y'      => 'Y',
            'z'      => 'Z'
        ];

        $items = [];
        foreach ($chars as $k => $v) {
            $items[$k] = [
                'label'  => $v,
                'value'  => $k,
                'brands' => []
            ];
        }

        $collection = $this->getCollection();
        foreach ($collection as $_brand) {
            $firstChar = $_brand->getNameFirstCharacter();
            if (is_numeric($firstChar)) {
                $items['number']['brands'][$_brand->getId()] = $_brand;
            } else {
                if (!isset($items[$firstChar])) {
                    $items[$firstChar] = [
                        'label'  => $firstChar,
                        'value'  => $firstChar,
                        'brands' => []
                    ];
                }
                $items[$firstChar]['brands'][$_brand->getId()] = $_brand;
            }
        }

        return $items;
    }

    /**
     * Get brand collection items
     * 
     * @return array
     */
    public function getCollection()
    {
        if ($this->_brandCollection == NULL) {

            if ($this->getBrandCollection()) {
                $collection = $this->getBrandCollection();
            } else {
                $collection = $this->brandCollectionFactory->create();
                $collection->addAttributeToSelect('*')
                ->addStoreFilter()
                ->addIsActiveFilter();
                $this->setBrandCollection($collection);
            }

            $orderBy = $this->brandHelper->getConfig('brandspage/brand_listing/order_by');

            switch ($orderBy) {
                case 'newestfirst':
                    $collection->setOrder('entity_id', 'DESC');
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

            $collection->addCategoryIds();

            $showProductCount = $this->brandHelper->getConfig('brandspage/brand_listing/show_product_count');

            if ($orderBy == 'productcount') {
                $this->_brandCollection = $this->brandHelper->orderByProductCount($collection);
            } else {
                $this->_brandCollection = $collection->getItems();
            }

            $hideWithoutProduct = $this->brandHelper->getConfig('brandspage/brand_listing/hide_without_product');
            if ($hideWithoutProduct) {
                $newItems = [];
                foreach ($this->_brandCollection as $item) {
                    if (!$hideWithoutProduct || ($hideWithoutProduct && $item->getProductCount())) {
                        $newItems[] = $item;
                    }
                }
                $this->_brandCollection = $newItems;
            }
        }
        return $this->_brandCollection;
    }

    /**
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Category\Collection
     */
    public function getCategoryCollection()
    {
        $collection = $this->categoryCollectionFactory->create();
        $collection->addAttributeToSelect('*');
        $collection->addIsActiveFilter()
        ->addStoreFilter()
        ->setOrder('position', 'ASC');

        return $collection;
    }

    /**
     * Retrive current brand
     * 
     * @return \Magezon\ShopByBrand\Model\Brand
     */
    public function getCurrentCategory()
    {
        return $this->_coreRegistry->registry('shopbybrand_category');
    }
}
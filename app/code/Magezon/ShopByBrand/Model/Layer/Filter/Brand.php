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

namespace Magezon\ShopByBrand\Model\Layer\Filter;

use Magento\Catalog\Model\Layer\Filter\AbstractFilter;
use Magento\Catalog\Model\Layer\Filter\DataProvider\Category as CategoryDataProvider;

class Brand extends AbstractFilter
{
    const REQUEST_VAR = 'brand';

    /**
     * @var \Magento\Framework\Escaper
     */
    protected $escaper;

    /**
     * @var string
     */
    protected $_requestVar;

    /**
     * @var CategoryDataProvider
     */
    protected $dataProvider;

    /**
     * @var \Magento\Framework\App\RequestInterface
     */
    protected $request;

    /**
     * @var \Magento\Framework\Registry
     */
    protected $coreRegistry;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory
     */
    protected $productResourceFactory;

    /**
     * @param \Magento\Catalog\Model\Layer\Filter\ItemFactory                  $filterItemFactory           
     * @param \Magento\Store\Model\StoreManagerInterface                       $storeManager                
     * @param \Magento\Catalog\Model\Layer                                     $layer                       
     * @param \Magento\Catalog\Model\Layer\Filter\Item\DataBuilder             $itemDataBuilder             
     * @param \Magento\Framework\Escaper                                       $escaper                     
     * @param \Magento\Catalog\Model\Layer\Filter\DataProvider\CategoryFactory $categoryDataProviderFactory 
     * @param \Magento\Framework\App\RequestInterface                          $request                     
     * @param \Magento\Framework\Registry                                      $coreRegistry                
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory      
     * @param \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory          $productResourceFactory      
     * @param array                                                            $data                        
     */
    public function __construct(
        \Magento\Catalog\Model\Layer\Filter\ItemFactory $filterItemFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Catalog\Model\Layer $layer,
        \Magento\Catalog\Model\Layer\Filter\Item\DataBuilder $itemDataBuilder,
        \Magento\Framework\Escaper $escaper,
        \Magento\Catalog\Model\Layer\Filter\DataProvider\CategoryFactory $categoryDataProviderFactory,
        \Magento\Framework\App\RequestInterface $request,
        \Magento\Framework\Registry $coreRegistry,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory $productResourceFactory,
        array $data = []
    ) {
        parent::__construct(
            $filterItemFactory,
            $storeManager,
            $layer,
            $itemDataBuilder,
            $data
        );
        $this->escaper                = $escaper;
        $this->_requestVar            = self::REQUEST_VAR;
        $this->dataProvider           = $categoryDataProviderFactory->create(['layer' => $this->getLayer()]);
        $this->request                = $request;
        $this->coreRegistry           = $coreRegistry;
        $this->brandCollectionFactory = $brandCollectionFactory;
        $this->productResourceFactory = $productResourceFactory;
        $this->setData('is_brand_filter', true);
    }

    /**
     * Apply attribute option filter to product collection
     *
     * @param \Magento\Framework\App\RequestInterface $request
     * @return $this
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function apply(\Magento\Framework\App\RequestInterface $request)
    {
        $attributeValue = $request->getParam($this->_requestVar);
        if (empty($attributeValue) && !is_numeric($attributeValue)) {
            return $this;
        }

        $brandIds = explode("-", $attributeValue);
        if ($brandIds) {
            $this->getLayer()->getProductCollection()->getSelect()->joinLeft(
                ['sbp' => $this->getLayer()->getProductCollection()->getResource()->getTable('shopbybrand_brand_product')],
                'e.entity_id = sbp.product_id',
                []
            )->where('sbp.brand_id IN (?)', $brandIds);
            $brandCollection = $this->getBrands($brandIds);
            foreach ($brandCollection as $brand) {
                $this->getLayer()
                ->getState()
                ->addFilter($this->_createItem($brand->getName(), $brand->getId()));
            }
        }

        return $this;
    }

    /**
     * Get filter value for reset current filter state
     *
     * @return mixed|null
     */
    public function getResetValue()
    {
        return $this->dataProvider->getResetValue();
    }

    /**
     * Get filter name
     *
     * @return \Magento\Framework\Phrase
     */
    public function getName()
    {
        return __('Brand');
    }

    /**
     * Retrive current brand
     * 
     * @return \Magezon\ShopByBrand\Model\Brand
     */
    public function getCurrentBrand()
    {
        return $this->coreRegistry->registry('current_brand');
    }

    /**
     * Get all product ids from collection with applied filter
     * 
     * @return array
     */
    public function getProductIds()
    {
        $collection = $this->getLayer()->getProductCollection();
        return $collection->getAllIds();
    }

    /**
     * Get brand collection
     * @param  array $brandIds
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    public function getBrands($brandIds)
    {
        $collection = $this->brandCollectionFactory->create();
        $collection->addNameToResult()
        ->addIsActiveFilter()
        ->addAttributeToSelect('logo')
        ->addAttributeToFilter('entity_id', ['in' => $brandIds])
        ->setOrder('name', 'ASC');

        return $collection;
    }

    /**
     * Get data array for building category filter items
     *
     * @return array
     */
    protected function _getItemsData()
    {
        $brandProducts = $this->productResourceFactory->create()->getBrandProducts();
        $productIds    = $this->getProductIds();
        $data          = [];
        
        if (count($productIds) && !empty($brandProducts)) {
            $brandProductCount = $excludeBrandIds = [];
            foreach ($productIds as $_productId) {
                foreach ($brandProducts as $_brandId => $_products) {
                    if (in_array($_productId, $_products)) {
                        $brandProductCount[$_brandId][] = $_productId;
                    }
                }
            }

            $brandCollection = $this->getBrands(array_keys($brandProductCount));
            $brandId         = $this->request->getParam($this->_requestVar);
            if ($brandId) {
                $excludeBrandIds = explode("-", $brandId);
            }

            if ($brand = $this->getCurrentBrand()) {
                $excludeBrandIds[] = $brand->getId(); 
            }

            if (!empty($excludeBrandIds)) {
                $brandCollection->addAttributeToFilter('entity_id', ['nin' => $excludeBrandIds]);
            }

            $this->setData('brand_collection', $brandCollection);

            foreach ($brandCollection as $_brand) {
                $data[] = [
                    'label' => $this->escaper->escapeHtml($_brand->getName()),
                    'value' => $_brand->getId(),
                    'count' => count($brandProductCount[$_brand->getId()])
                ];

            }
        }

        return $data;
    }

    /**
     * Retrieve product brands
     *
     * @param int $productId
     * @return array
     */
    public function getBrandProductIds($brandIds)
    {
        $brandProducts = $this->productResourceFactory->create()->getBrandProducts();
        foreach ($brandProducts as $branId => $_brandProduct) {
            if (!in_array($branId, $brandIds)) {
                unset($brandProducts[$branId]);
                continue;
            }
        }

        $productIds = $this->getProductIds();
        $products   = [];
        foreach ($productIds as $_productId) {
            $exit = true;
            foreach ($brandProducts as $branId => $_brandProducts) {
                if (!in_array($_productId, $_brandProducts)) {
                    $exit = false;
                }
            }
            if ($exit) {
                $products[] = (int) $_productId;
            }
        }

        return $products;
    }
}

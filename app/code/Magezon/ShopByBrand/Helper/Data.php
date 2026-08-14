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

namespace Magezon\ShopByBrand\Helper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var \Magento\Framework\App\ResourceConnection
     */
    protected $_resource;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

    /**
     * @param \Magento\Framework\App\Helper\Context                            $context                
     * @param \Magento\Store\Model\StoreManagerInterface                       $storeManager           
     * @param \Magento\Framework\App\ResourceConnection                        $resource               
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory 
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\App\ResourceConnection $resource,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory
    ) {
        parent::__construct($context);
        $this->_storeManager          = $storeManager;
        $this->_resource              = $resource;
        $this->brandCollectionFactory = $brandCollectionFactory;
    }
   
    /**
     * @param  string $key
     * @param  null|int $store
     * @return null|string
     */
    public function getConfig($key, $store = null)
    {
        $store     = $this->_storeManager->getStore($store);
        $websiteId = $store->getWebsiteId();
        $result    = $this->scopeConfig->getValue(
            'shopbybrand/' . $key,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
            $store);
        return $result;
    }

    /**
     * @return boolean
     */
    public function isEnable()
    {
        return $this->getConfig('general/enable');
    }

    /**
     * Get all brands page url
     * 
     * @return string
     */
    public function getShopByBrandUrl()
    {
        $route = $this->getConfig('general/route');
        $url   = $this->_storeManager->getStore()->getBaseUrl() . $route;
        return $url;
    }

    /**
     * Change brand position by product count
     * 
     * @param  \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection $collection
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    public function orderByProductCount($collection)
    {
        $items = [];
        $tmp   = [];
        foreach ($collection as $_brand) {
            $tmp[$_brand->getId()] = $_brand->getProductCount();
        }
        arsort($tmp);
        foreach ($tmp as $_productId => $_productCount) {
            foreach ($collection as $_product) {
                if ($_product->getId() == $_productId) {
                    $items[] = $_product;
                    break;
                }
            }
        }
        return $items;
    }

    public function loadProductBrands($collection) {

        if (!$this->isEnable()) return false;

        $productIds = [];
        foreach ($collection as $product) {
            $productIds[] = $product->getId();
        }

        if ($productIds) {
            $connection = $this->_resource->getConnection();
            $select     = $connection->select()->from($this->_resource->getTableName('shopbybrand_brand_product'))
            ->where('product_id IN (' . implode(",", $productIds) . ')');
            $brandRelations    = (array) $connection->fetchAll($select);

            $brandIds = [];
            foreach ($brandRelations as $_re) {
                if (!in_array($_re['brand_id'], $brandIds)) {
                    $brandIds[] = $_re['brand_id'];
                }
            }

            $brandCollection = $this->brandCollectionFactory->create();
            $brandCollection->addAttributeToSelect(['name', 'logo'])
            ->addFieldToFilter('entity_id', ['in' => $brandIds])
            ->addIsActiveFilter()
            ->addStoreFilter();

            foreach ($collection as $product) {
                $brands = [];
                foreach ($brandCollection as $brand) {
                    foreach ($brandRelations as $_re) {
                        if ($_re['product_id'] == $product->getId() && $brand->getId() == $_re['brand_id']) {
                            $brands[] = $brand;
                        }
                    }
                }
                $product->setData('product_brands', $brands);
            }
        }
        return $collection;
    }

    public function updateProductCount($brandIds = [])
    {
        $connection = $this->_resource->getConnection();
        $select     = $connection->select()->from($this->_resource->getTableName('shopbybrand_brand_product'));
        if ($brandIds) {
            $select->where('brand_id IN (?)', $brandIds);
        }
        $brandProducts = $connection->fetchAll($select);
        $brands        = [];
        foreach ($brandProducts as $row) {
            if (isset($brands[$row['brand_id']])) {
                $brands[$row['brand_id']]++;
            } else {
                $brands[$row['brand_id']] = 1;
            }
        }
        foreach ($brands as $brandId => $productCount) {
            $where = ['entity_id = (?)' => $brandId];
            $connection->update($this->_resource->getTableName('shopbybrand_brand_entity'), ['product_count' => $productCount], $where);
        }
    }
}
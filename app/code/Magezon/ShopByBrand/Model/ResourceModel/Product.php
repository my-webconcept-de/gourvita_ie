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

namespace Magezon\ShopByBrand\Model\ResourceModel;

use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\CacheInterface;
use Magento\Catalog\Model\Product\Attribute\Source\Status;

class Product
{
    /**
     * @var CacheInterface
     */
    private $cacheManager;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var \Magento\Framework\App\ResourceConnection
     */
    protected $_resource;

    /**
     * @var \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory
     */
    protected $productCollectionFactory;

    /**
     * @var \Magento\Catalog\Model\Product\Visibility
     */
    protected $catalogProductVisibility;

    /**
     * @var \Magezon\Core\Helper\Data
     */
    protected $coreHelper;

    /**
     * @param \Magento\Store\Model\StoreManagerInterface                     $storeManager             
     * @param \Magento\Framework\App\ResourceConnection                      $resource                 
     * @param \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory 
     * @param \Magento\Catalog\Model\Product\Visibility                      $catalogProductVisibility 
     * @param \Magezon\Core\Helper\Data                                      $coreHelper               
     */
    public function __construct(
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\App\ResourceConnection $resource,
        \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory,
        \Magento\Catalog\Model\Product\Visibility $catalogProductVisibility,
        \Magezon\Core\Helper\Data $coreHelper
    ) {
        $this->_storeManager            = $storeManager;
        $this->_resource                = $resource;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->catalogProductVisibility = $catalogProductVisibility;
        $this->coreHelper               = $coreHelper;
    }

    /**
     * Retrieve cache interface
     *
     * @return CacheInterface
     */
    private function getCacheManager()
    {
        if (!$this->cacheManager) {
            $this->cacheManager = ObjectManager::getInstance()
                ->get(CacheInterface::class);
        }
        return $this->cacheManager;
    }

    /**
     * @return \Magento\Framework\DB\Adapter\AdapterInterface
     */
    public function getConnection()
    {
    	return $this->_resource->getConnection();
    }

    /**
     * Get full name of table
     * 
     * @param  string $tableName
     */
    public function getTable($tableName)
    {
    	return $this->_resource->getTableName($tableName);
    }

    /**
     * Retrieve product brands ids
     *
     * @param int $productId
     * @return array
     */
    public function getBrandIds($productId)
    {
        $connection = $this->getConnection();
        $select = $connection->select()
            ->from($this->getTable('shopbybrand_brand_product'), ['brand_id'])
            ->where('product_id = :product_id')
            ->order('position ASC');
        $result = $connection->fetchCol($select, ['product_id' => (int) $productId]);
        return $result;
    }

    /**
     * Retrieve brand products
     *
     * @param int $brandId
     * @return array
     */
    public function getBrandProductIds($brandId)
    {
        $brandProducts = $this->getBrandProducts();
        $productIds    = [];
        if (isset($brandProducts[$brandId])) {
            $productIds = $brandProducts[$brandId];
        }
        return $productIds;
    }

    /**
     * Retries brand products
     * 
     * @return array
     */
    public function getBrandProducts()
    {
        $storeId       = $this->_storeManager->getStore()->getId();
        $brandProducts = $this->getCacheManager()->load('SHOPBYBRAND_BRAND_PRODUCT_' . $storeId);
        if ($brandProducts) {
            return $this->coreHelper->unserialize($brandProducts);
        }

        $connection = $this->getConnection();
        $select     = $connection->select()->from($this->getTable('shopbybrand_brand_product'))->order('position ASC');
        $result     = $connection->fetchAll($select);
        $productIds = [];
        foreach ($result as $_row) {
            $productIds[] = $_row['product_id'];
        }

        $productCollection = $this->productCollectionFactory->create();
        $productCollection->addStoreFilter()
        ->addAttributeToFilter('status', Status::STATUS_ENABLED)
        ->addAttributeToFilter('entity_id', ['in' => $productIds])
        ->setVisibility($this->catalogProductVisibility->getVisibleInCatalogIds());

        $brandProducts = [];
        foreach ($productCollection as $_product) {
            foreach ($result as $_row) {
                if ($_product->getId() == $_row['product_id']) {
                    $brandProducts[$_row['brand_id']][] = $_row['product_id'];
                }
            }
        }

        $this->getCacheManager()->save(
            $this->coreHelper->serialize($brandProducts),
            'SHOPBYBRAND_BRAND_PRODUCT_' . $storeId,
            [
                \Magezon\ShopByBrand\Model\Brand::CACHE_TAG,
                \Magento\Framework\App\Cache\Type\Block::CACHE_TAG
            ]
        );

        return $brandProducts;
    }

    /**
     * Save product brands
     * 
     * @param  \Magento\Catalog\Model\Product $product
     * @param  array $brands
     * @return $this
     */
    public function saveProductBrands($product, $brands)
    {
    	$productId = $product->getId();
    	$oldBrands = $this->getBrandIds($productId);

    	if ($oldBrands === null) {
            return $this;
        }

        $insert = array_diff($brands, $oldBrands);
        $delete = array_diff($oldBrands, $brands);

        $connection = $this->getConnection();
        /**
         * Delete products from brand
         */
        if (!empty($delete)) {
            $cond = ['brand_id IN(?)' => $delete, 'product_id=?' => $productId];
            $connection->delete($this->getTable('shopbybrand_brand_product'), $cond);
        }

        /**
         * Add products to brand
         */
        if (!empty($insert)) {
            $data = [];
            foreach ($insert as $k => $brandId) {
                $data[] = [
                    'brand_id'   => (int)$brandId,
                    'product_id' => (int)$productId,
                    'position'   => 0
                ];
            }
            $connection->insertMultiple($this->getTable('shopbybrand_brand_product'), $data);
        }

        return $this;
    }
}
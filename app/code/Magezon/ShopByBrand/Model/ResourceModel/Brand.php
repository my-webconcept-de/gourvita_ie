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

use Magento\Eav\Model\Entity\Attribute\AbstractAttribute;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Magezon\ShopByBrand\Api\Data\BrandInterface;

class Brand extends \Magento\Eav\Model\Entity\AbstractEntity
{
    /**
     * Store id
     *
     * @var int
     */
    protected $_storeId = null;

    /**
     * Core event manager proxy
     *
     * @var \Magento\Framework\Event\ManagerInterface
     */
    protected $_eventManager = null;

    /**
     * @var EntityManager
     */
    protected $entityManager;

    /**
     * Brand products table name
     *
     * @var string
     */
    protected $_brandProductTable;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory
     */
    protected $_categoryCollectionFactory;

    /**
     * @var \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory
     */
    protected $_productCollectionFactory;

    /**
     * @var \Magento\Framework\EntityManager\MetadataPool
     */
    protected $metadataPool;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var \Magento\Framework\Validator\UniversalFactory
     */
    protected $universalFactory;

    /**
     * @var array
     */
    protected $_attributes;


    /**
     * @param \Magento\Eav\Model\Entity\Context                                   $context                   
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory 
     * @param \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory      $productCollectionFactory  
     * @param \Magento\Framework\EntityManager\MetadataPool                       $metadataPool              
     * @param \Magento\Store\Model\StoreManagerInterface                          $storeManager              
     * @param \Magento\Framework\Event\ManagerInterface                           $eventManager              
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Product                    $productResourceFactory    
     * @param array                                                               $data                      
     */
    public function __construct(
        \Magento\Eav\Model\Entity\Context $context,
        \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory,
        \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory,
        \Magento\Framework\EntityManager\MetadataPool $metadataPool,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Event\ManagerInterface $eventManager,
        \Magezon\ShopByBrand\Model\ResourceModel\Product $productResourceFactory,
        $data = []
    ) {
        $this->universalFactory           = $context->getUniversalFactory();
        $this->_categoryCollectionFactory = $categoryCollectionFactory;
        $this->_productCollectionFactory  = $productCollectionFactory;
        $this->metadataPool               = $metadataPool;
        parent::__construct(
            $context,
            $data
        );
        $this->_storeManager  = $storeManager;
        $this->_eventManager  = $eventManager;
        $this->connectionName = 'shopbybrand';
    }

    /**
     * Entity type getter and lazy loader
     *
     * @return \Magento\Eav\Model\Entity\Type
     * @throws LocalizedException
     */
    public function getEntityType()
    {
        if (empty($this->_type)) {
            $this->setType(\Magezon\ShopByBrand\Model\Brand::ENTITY);
        }
        return parent::getEntityType();
    }

    /**
     * Set store Id
     *
     * @param integer $storeId
     * @return $this
     */
    public function setStoreId($storeId)
    {
        $this->_storeId = $storeId;
        return $this;
    }

    /**
     * Return store id
     *
     * @return integer
     */
    public function getStoreId()
    {
        if ($this->_storeId === null) {
            return $this->_storeManager->getStore()->getId();
        }
        return $this->_storeId;
    }

    /**
     * Brand product table name getter
     *
     * @return string
     */
    public function getBrandProductTable()
    {
        if (!$this->_brandProductTable) {
            $this->_brandProductTable = $this->getTable('shopbybrand_brand_product');
        }
        return $this->_brandProductTable;
    }

    /**
     * Reset firstly loaded attributes
     *
     * @param \Magento\Framework\DataObject $object
     * @param integer $entityId
     * @param array|null $attributes
     * @return $this
     */
    public function load($object, $entityId, $attributes = [])
    {
        $this->_attributes = [];
        $select = $this->_getLoadRowSelect($object, $entityId);
        $row = $this->getConnection()->fetchRow($select);

        if (is_array($row)) {
            $object->addData($row);
        } else {
            $object->isObjectNew(true);
        }

        $this->loadAttributesForObject($attributes, $object);
        $object = $this->getEntityManager()->load($object, $entityId);
        if (!$this->getEntityManager()->has($object)) {
            $object->isObjectNew(true);
        }
        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function delete($object)
    {
        $this->getEntityManager()->delete($object);
        $this->_eventManager->dispatch(
            'shopbybrand_brand_delete_after_done',
            ['brand' => $object]
        );
        return $this;
    }

    /**
     * Process brand data before saving
     *
     * @param \Magento\Framework\DataObject $object
     * @return $this
     */
    protected function _beforeSave(\Magento\Framework\DataObject $object)
    {
        $urlKey = $object->getUrlKey();
        if ($urlKey) {
            $object->setUrlKey(strtolower($urlKey));
        }

    	parent::_beforeSave($object);

        if (!$this->checkIsUniqueUrl($object)) {
            throw new LocalizedException(
                __('The brand URL key for specificed store already exists.')
            );
        }

        $object->setAttributeSetId(
            $object->getAttributeSetId() ?: $this->getEntityType()->getDefaultAttributeSetId()
        );

        if (!$object->getId() && !$object->getUrlKey() && $object->getName()) {
            $urlKey = $object->formatUrlKey($object->getName());
            $object->setUrlKey($urlKey);
        }

        if ($urlKey = $object->getUrlKey()) {
            $object->setUrlKey($object->formatUrlKey($urlKey));   
        }

        if (!$object->getId() && !$object->getPageLayout()) {
            $object->setPageLayout('2columns-left');
        }

        if (!$this->isValidBrandUrlKey($object) && $object->getUrlKey()) {
            throw new LocalizedException(
                __('The brand URL key contains capital letters or disallowed symbols.')
            );
        }

        if ($this->isNumericBrandUrlKey($object) && $object->getUrlKey()) {
            throw new LocalizedException(
                __('The brand URL key cannot be made of only numbers.')
            );
        }

        $products = $object->getPostedProducts();

        /**
         * Example re-save brand
         */
        if ($products !== null) {
            $object->setProductCount(count($products));
        }

        return $this;
    }

    /**
     * Save entity's attributes into the object's resource
     *
     * @param  AbstractModel $object
     * @return $this
     * @throws \Exception
     */
    public function save(AbstractModel $object)
    {
        $this->getEntityManager()->save($object);
        return $this;
    }

    /**
     * Process brand data after save brand object
     * save related products ids
     *
     * @param \Magento\Framework\DataObject $object
     * @return $this
     */
    protected function _afterSave(\Magento\Framework\DataObject $object)
    {
        $this->_saveBrandProducts($object);
        return parent::_afterSave($object);
    }

    /**
     * Save brand products relation
     *
     * @param \Magezon\ShopByBrand\Model\Brand $brand
     * @return $this
     */
    protected function _saveBrandProducts($brand)
    {
        $brand->setIsChangedProductList(false);
        $id       = $brand->getId();
        $products = $brand->getPostedProducts();

        /**
         * Example re-save brand
         */
        if ($products === null) {
            return $this;
        }

        /**
         * old brand-product relationships
         */
        $oldProducts = $brand->getProductsPosition();

        $insert = array_diff_key($products, $oldProducts);
        $delete = array_diff_key($oldProducts, $products);

        /**
         * Find product ids which are presented in both arrays
         * and saved before (check $oldProducts array)
         */
        $update = array_intersect_key($products, $oldProducts);
        $update = array_diff_assoc($update, $oldProducts);

        $connection = $this->getConnection();

        /**
         * Delete products from brand
         */
        if (!empty($delete)) {
            $cond = ['product_id IN(?)' => array_keys($delete), 'brand_id=?' => $id];
            $connection->delete($this->getBrandProductTable(), $cond);
        }

        /**
         * Add products to brand
         */
        if (!empty($insert)) {
            $data = [];
            foreach ($insert as $productId => $position) {
                $data[] = [
                    'brand_id'   => (int)$id,
                    'product_id' => (int)$productId,
                    'position'   => (int)$position,
                ];
            }
            $connection->insertMultiple($this->getBrandProductTable(), $data);
        }

        /**
         * Update product positions in brand
         */
        if (!empty($update)) {
            $newPositions = [];
            foreach ($update as $productId => $position) {
                $delta = $position - $oldProducts[$productId];
                if (!isset($newPositions[$delta])) {
                    $newPositions[$delta] = [];
                }
                $newPositions[$delta][] = $productId;
            }

            foreach ($newPositions as $delta => $productIds) {
                $bind  = ['position' => new \Zend_Db_Expr("position + ({$delta})")];
                $where = ['brand_id = ?' => (int)$id, 'product_id IN (?)' => $productIds];
                $connection->update($this->getBrandProductTable(), $bind, $where);
            }
        }

        if (!empty($insert) || !empty($delete)) {
            $productIds = array_unique(array_merge(array_keys($insert), array_keys($delete)));
            $this->_eventManager->dispatch(
                'shopbybrand_brand_change_products',
                ['brand' => $brand, 'product_ids' => $productIds]
            );

            $brand->setChangedProductIds($productIds);
        }

        if (!empty($insert) || !empty($update) || !empty($delete)) {
            $brand->setIsChangedProductList(true);

            /**
             * Setting affected products to brand for third party engine index refresh
             */
            $productIds = array_keys($insert + $delete + $update);
            $brand->setAffectedProductIds($productIds);
        }
        return $this;
    }

    /**
     * @return EntityManager
     */
    private function getEntityManager()
    {
        if (null === $this->entityManager) {
            $this->entityManager = \Magento\Framework\App\ObjectManager::getInstance()
                ->get(\Magento\Framework\EntityManager\EntityManager::class);
        }
        return $this->entityManager;
    }

    /**
     * Check if brand exits for specified url key
     * 
     * @param  AbstractModel $object
     * @return boolean
     */
    public function checkIsUniqueUrl(AbstractModel $object)
    {
        $select = $this->getConnection()->select()->from(
            ['cb' => $this->getEntityTable()]
        )->where(
            'cb.url_key = ?',
            $object->getData('url_key')
        );

        if ($object->getId()) {
            $select->where('cb.entity_id <> ?', $object->getId());
        }

        if ($this->getConnection()->fetchRow($select)) {
            return false;
        }

        return true;
    }

    /**
     * Retrieve brand category identifiers
     *
     * @param \Magezon\ShopByBrand\Model\Brand $brandId
     * @return array
     */
    public function getCategoryIds($brandId)
    {
        $connection = $this->getConnection();
        $select     = $connection->select()
        ->from($this->getTable('shopbybrand_category_brand'), ['category_id'])
        ->where('brand_id = :brand_id')
        ->order('position ASC');
        $result = $connection->fetchCol($select, ['brand_id' => (int) $brandId]);
        $result = array_map('intval', $result);

        return $result;
    }

    /**
     * Get collection of brand categories
     *
     * @param \Magezon\ShopByBrand\Model\Brand $brand
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Category\Collection
     */
    public function getCategoryCollection($brandId)
    {
        /** @var \Magezon\ShopByBrand\Model\ResourceModel\Category\Collection $collection */
        $collection = $this->_categoryCollectionFactory->create();
        $collection->joinField(
            'brand_id',
            'shopbybrand_category_brand',
            'brand_id',
            'category_id = entity_id',
            null
        )->addFieldToFilter(
            'brand_id',
            (int) $brandId
        );
        return $collection;
    }

    /**
     * Get positions of associated to brand products
     *
     * @param \Magezon\ShopByBrand\Model\Brand $brand
     * @return array
     */
    public function getProductsPosition($brandId)
    {
        $select = $this->getConnection()->select()->from(
            $this->getBrandProductTable(),
            ['product_id', 'position']
        )->where(
            'brand_id = :brand_id'
        )->order('position ASC');
        $bind = ['brand_id' => $brandId];

        return $this->getConnection()->fetchPairs($select, $bind);
    }

    /**
     * Get product collection of brand
     *
     * @param \Magezon\ShopByBrand\Model\Brand $brand
     * @return \Magento\Catalog\Model\ResourceModel\Product\Collection
     */
    public function getProductCollection($brand)
    {
        $collection = $this->_productCollectionFactory->create()->addAttributeToSelect(
            'name'
        )->addAttributeToSelect(
            'sku'
        )->addAttributeToSelect(
            'price'
        )->joinField(
            'position',
            'shopbybrand_brand_product',
            'position',
            'product_id=entity_id',
            'brand_id=' . $brand->getId(),
            'inner'
        );
        return $collection;
    }

    /**
     *  Check whether brand url key is numeric
     *
     * @param AbstractModel $object
     * @return bool
     */
    protected function isNumericBrandUrlKey(AbstractModel $object)
    {
        return preg_match('/^[0-9]+$/', $object->getData('url_key'));
    }

    /**
     *  Check whether brand url key is valid
     *
     * @param AbstractModel $object
     * @return bool
     */
    protected function isValidBrandUrlKey(AbstractModel $object)
    {
        return preg_match('/^[a-z0-9][a-z0-9_\/-]+(\.[a-z0-9_-]+)?$/', $object->getData('url_key'));
    }

    /**
     * Load attributes for object
     *  if the object will not pass all attributes for this entity type will be loaded
     *
     * @param array $attributes
     * @param AbstractEntity|null $object
     * @return void
     * @since 100.2.0
     */
    protected function loadAttributesForObject($attributes, $object = null)
    {
        if (empty($attributes)) {
            $this->loadAllAttributes($object);
        } else {
            if (!is_array($attributes)) {
                $attributes = [$attributes];
            }
            foreach ($attributes as $attrCode) {
                $this->getAttribute($attrCode);
            }
        }
    }

    /**
     * Adding attribute to entity by scope.
     *
     * @param AbstractAttribute $attribute
     * @param DataObject|null $entity
     * @return $this
     */
    public function addAttributeByScope(AbstractAttribute $attribute, $entity = null)
    {
        $attributeCode = $attribute->getAttributeCode();
        if ($attribute->getAttributeModel()) {
            $data = $attribute->getData();
            $data['attribute_model'] = '\Magezon\ShopByBrand\Model\ResourceModel\Eav\Attribute';
            $newAttribute = $this->universalFactory->create(\Magezon\ShopByBrand\Model\ResourceModel\Eav\Attribute::class);
            $newAttribute->setData($data);
        } else {
            $newAttribute =  $attribute;
        }
        return parent::addAttributeByScope($newAttribute, $entity);
    }
}
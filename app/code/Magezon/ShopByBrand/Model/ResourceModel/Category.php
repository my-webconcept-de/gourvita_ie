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

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;

class Category extends \Magento\Eav\Model\Entity\AbstractEntity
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
     * Category brands table name
     *
     * @var string
     */
    protected $_categoryBrandTable;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var array
     */
    protected $_attributes;

    /**
     * @param \Magento\Eav\Model\Entity\Context                                $context                
     * @param \Magento\Store\Model\StoreManagerInterface                       $storeManager           
     * @param \Magento\Framework\Event\ManagerInterface                        $eventManager           
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory 
     * @param array                                                            $data                   
     */
    public function __construct(
        \Magento\Eav\Model\Entity\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Event\ManagerInterface $eventManager,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory,
        $data = []
    ) {
        parent::__construct(
            $context,
            $data
        );
        $this->_storeManager          = $storeManager;
        $this->_eventManager          = $eventManager;
        $this->connectionName         = 'shopbybrand';
        $this->brandCollectionFactory = $brandCollectionFactory;
    }

    /**
     * Entity type getter and lazy loader
     *
     * @return \Magento\Eav\Model\Entity\Type
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getEntityType()
    {
        if (empty($this->_type)) {
            $this->setType(\Magezon\ShopByBrand\Model\Category::ENTITY);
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
    public function getCategoryBrandTable()
    {
        if (!$this->_categoryBrandTable) {
            $this->_categoryBrandTable = $this->getTable('shopbybrand_category_brand');
        }
        return $this->_categoryBrandTable;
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
            'shopbybrand_category_delete_after_done',
            ['category' => $object]
        );
        return $this;
    }

    /**
     * Process category data before saving
     *
     * @param \Magento\Framework\DataObject $object
     * @return $this
     */
    protected function _beforeSave(\Magento\Framework\DataObject $object)
    {
    	parent::_beforeSave($object);

        if (!$this->checkIsUniqueUrl($object)) {
            throw new LocalizedException(
                __('URL key for specificed store already exists.')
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

        if (!$this->isValidCategoryUrlKey($object) && $object->getUrlKey()) {
            throw new LocalizedException(
                __('The brand URL key contains capital letters or disallowed symbols.')
            );
        }

        if ($this->isNumericCategoryUrlKey($object) && $object->getUrlKey()) {
            throw new LocalizedException(
                __('The brand URL key cannot be made of only numbers.')
            );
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
     * Process category data after save category object
     * save related brands ids
     *
     * @param \Magento\Framework\DataObject $object
     * @return $this
     */
    protected function _afterSave(\Magento\Framework\DataObject $object)
    {
        $this->_saveCategoryBrands($object);
        return parent::_afterSave($object);
    }

    /**
     * Save category brands relation
     *
     * @param \Magezon\ShopByBrand\Model\Category $category
     * @return $this
     */
    protected function _saveCategoryBrands($category)
    {
        $category->setIsChangedBrandList(false);
        $id = $category->getId();
        /**
         * new category-brand relationships
         */
        $brands = $category->getPostedBrands();

        /**
         * Example re-save category
         */
        if ($brands === null) {
            return $this;
        }

        /**
         * old category-brand relationships
         */
        $oldBrands = $category->getBrandsPosition();

        $insert = array_diff_key($brands, $oldBrands);
        $delete = array_diff_key($oldBrands, $brands);

        /**
         * Find brand ids which are presented in both arrays
         * and saved before (check $oldBrands array)
         */
        $update = array_intersect_key($brands, $oldBrands);
        $update = array_diff_assoc($update, $oldBrands);

        $connection = $this->getConnection();

        /**
         * Delete brands from category
         */
        if (!empty($delete)) {
            $cond = ['brand_id IN(?)' => array_keys($delete), 'category_id=?' => $id];
            $connection->delete($this->getCategoryBrandTable(), $cond);
        }

        /**
         * Add brands to category
         */
        if (!empty($insert)) {
            $data = [];
            foreach ($insert as $brandId => $position) {
                $data[] = [
                    'category_id' => (int)$id,
                    'brand_id'    => (int)$brandId,
                    'position'    => (int)$position
                ];
            }
            $connection->insertMultiple($this->getCategoryBrandTable(), $data);
        }

        /**
         * Update brand positions in category
         */
        if (!empty($update)) {
            $newPositions = [];
            foreach ($update as $brandId => $position) {
                $delta = $position - $oldBrands[$brandId];
                if (!isset($newPositions[$delta])) {
                    $newPositions[$delta] = [];
                }
                $newPositions[$delta][] = $brandId;
            }

            foreach ($newPositions as $delta => $brandIds) {
                $bind  = ['position' => new \Zend_Db_Expr("position + ({$delta})")];
                $where = ['category_id = ?' => (int)$id, 'brand_id IN (?)' => $brandIds];
                $connection->update($this->getCategoryBrandTable(), $bind, $where);
            }
        }

        if (!empty($insert) || !empty($delete)) {
            $brandIds = array_unique(array_merge(array_keys($insert), array_keys($delete)));
            $this->_eventManager->dispatch(
                'shopbybrand_category_change_brands',
                ['category' => $category, 'brand_ids' => $brandIds]
            );

            $category->setChangedBrandIds($brandIds);
        }

        if (!empty($insert) || !empty($update) || !empty($delete)) {
            $category->setIsChangedBrandList(true);

            /**
             * Setting affected brands to category for third party engine index refresh
             */
            $brandIds = array_keys($insert + $delete + $update);
            $category->setAffectedBrandIds($brandIds);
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
     * Check is exist brand url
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
     * Get positions of associated to category products
     *
     * @param \Magezon\ShopByBrand\Model\Category $category
     * @return array
     */
    public function getBrandsPosition($category)
    {
        $select = $this->getConnection()->select()->from(
            $this->getCategoryBrandTable(),
            ['brand_id', 'position']
        )->where(
            'category_id = :category_id'
        );
        $bind = ['category_id' => (int)$category->getId()];

        return $this->getConnection()->fetchPairs($select, $bind);
    }

    /**
     * Get products count in category
     * 
     * @param  \Magezon\ShopByBrand\Model\Category $category
     * @return int
     */
    public function getBrandCount($category)
    {
        $brandTable = $this->_resource->getTableName('shopbybrand_category_brand');

        $select = $this->getConnection()->select()->from(
            ['main_table' => $brandTable],
            [new \Zend_Db_Expr('COUNT(main_table.brand_id)')]
        )->where(
            'main_table.category_id = :category_id'
        );

        $bind = ['category_id' => (int)$category->getId()];
        $counts = $this->getConnection()->fetchOne($select, $bind);

        return intval($counts);
    }

    /**
     * Get collection of category brands
     *
     * @param int $categoryId
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    public function getBrandCollection($categoryId)
    {
        /** @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection $collection */
        $collection = $this->brandCollectionFactory->create();
        $collection->addAttributeToSelect('*')
        ->addStoreFilter()
        ->addIsActiveFilter();

        $collection->getSelect()
        ->joinLeft(
            [
                'sbp' => $this->_resource->getTableName('shopbybrand_category_brand')],
                'sbp.brand_id = e.entity_id',
            ['position']
        )
        ->where('sbp.category_id = (?)', (int) $categoryId)
        ->order('position ASC')
        ->group('e.entity_id');
        return $collection;
    }

    /**
     *  Check whether category url key is numeric
     *
     * @param AbstractModel $object
     * @return bool
     */
    protected function isNumericCategoryUrlKey(AbstractModel $object)
    {
        return preg_match('/^[0-9]+$/', $object->getData('url_key'));
    }

    /**
     *  Check whether brand url key is valid
     *
     * @param AbstractModel $object
     * @return bool
     */
    protected function isValidCategoryUrlKey(AbstractModel $object)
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
}
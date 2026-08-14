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

namespace Magezon\ShopByBrand\Model\Brand;

use Magento\ImportExport\Model\Import as MageImport;
use Magento\ImportExport\Model\Import\ErrorProcessing\ProcessingErrorAggregatorInterface;
use Magezon\ShopByBrand\Api\Data\BrandInterface;
use Magento\Store\Model\Store;

class Import extends \Magento\ImportExport\Model\Import\Entity\AbstractEav
{
    /**
     * Data row scopes.
     */
    const SCOPE_DEFAULT = 1;
    
    const SCOPE_STORE   = 0;

    /**
     * Column product store.
     */
    const COL_STORE    = 'store_view_code';
    
    const COL_ENTIY_ID = 'entity_id';

    /**
     * Column brand url key.
     */
    const COL_URL_KEY = 'url_key';

    /**
     * {@inheritdoc}
     */
    protected $masterAttributeCode = 'url_key';

    /**#@+
     * Keys which used to build result data array for future update
     */
    const ENTITIES_TO_CREATE_KEY  = 'entities_to_create';
    
    const ENTITIES_TO_UPDATE_KEY  = 'entities_to_update';
    
    const ATTRIBUTES_TO_SAVE_KEY  = 'attributes_to_save';
    
    const ERROR_VALUE_IS_REQUIRED = 'valueIsRequired';

    /**
     * Permanent entity columns.
     *
     * @var string[]
     */
    protected $_permanentAttributes = [self::COL_URL_KEY];

    /**
     * If we should check column names
     *
     * @var bool
     */
    protected $needColumnCheck = true;

    /**#@-*/
    protected $_ignoredAttributes = ['website_id', 'store_view_code', 'category_ids'];

    /**
     * Brand fields
     * 
     * @var array
     */
    protected $brandFields = [
        BrandInterface::KEY_URL_KEY,
        BrandInterface::KEY_NAME,
        BrandInterface::KEY_IS_ACTIVE,
        BrandInterface::KEY_IS_FEATURED,
        BrandInterface::KEY_INCLUDE_IN_MENU,
        BrandInterface::KEY_LOGO,
        BrandInterface::KEY_IMAGE,
        BrandInterface::KEY_DESCRIPTION,
        BrandInterface::KEY_SHORT_DESCRIPTION,
        BrandInterface::KEY_META_TITLE,
        BrandInterface::KEY_META_KEYWORDS,
        BrandInterface::KEY_META_DESCRIPTION,
        BrandInterface::KEY_POSITION,
        BrandInterface::KEY_PAGE_LAYOUT,
        BrandInterface::KEY_UPDATED_AT,
        BrandInterface::KEY_CREATED_AT,
        'categories',
        'associated_skus'
    ];

    /**
     * @var array
     */
    protected $defaultBrandData = [
        'is_active'       => 'yes',
        'is_featured'     => 'no',
        'include_in_menu' => 'no'
    ];

    protected $_products;

    /**
     * Column names that holds values with particular meaning.
     *
     * @var string[]
     */
    protected $_specialAttributes = [
        'categories',
        'associated_skus',
        'store_view_code'
    ];

    /**
     * Id of next brand entity row
     *
     * @var int
     */
    protected $_nextEntityId;

    /**
     * @var \Magento\ImportExport\Model\ResourceModel\Helper
     */
    protected $_resourceHelper;

    /**
     * Brand categories
     * 
     * @var array
     */
    protected $_brandCategories;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    protected $_brandCollection;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\BrandFactory
     */
    protected $brandResourceFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\CategoryFactory
     */
    protected $categoryResourceFactory;

    /**
     * @var \Magento\CatalogImportExport\Model\Import\Product\StoreResolver
     */
    protected $storeResolver;

    /**
     * @var \Magento\Framework\ObjectManagerInterface
     */
    protected $_objectManager;

    /**
     * @var \Magento\Framework\App\ResourceConnection
     */
    protected $_resource;

    /**
     * @var \Magezon\ShopByBrand\Model\Brand
     */
    protected $_brandModel;

    /**
     * @var string
     */
    protected $_entityTable;

    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $dataHelper;

    /**
     * @param \Magento\Framework\Stdlib\StringUtils                                      $string                  
     * @param \Magento\Framework\App\Config\ScopeConfigInterface                         $scopeConfig             
     * @param \Magento\ImportExport\Model\ImportFactory                                  $importFactory           
     * @param \Magento\ImportExport\Model\ResourceModel\Helper                           $resourceHelper          
     * @param \Magento\Framework\App\ResourceConnection                                  $resource                
     * @param ProcessingErrorAggregatorInterface                                         $errorAggregator         
     * @param \Magento\Store\Model\StoreManagerInterface                                 $storeManager            
     * @param \Magento\ImportExport\Model\Export\Factory                                 $collectionFactory       
     * @param \Magento\Eav\Model\Config                                                  $eavConfig               
     * @param \Magento\CatalogImportExport\Model\Import\Product\StoreResolver            $storeResolver           
     * @param \Magento\Framework\ObjectManagerInterface                                  $objectManager           
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\Attribute\CollectionFactory $attrCollectionFactory   
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory           $brandCollectionFactory  
     * @param \Magezon\ShopByBrand\Model\ResourceModel\BrandFactory                      $brandResourceFactory    
     * @param \Magezon\ShopByBrand\Model\ResourceModel\CategoryFactory                   $categoryResourceFactory 
     * @param \Magezon\ShopByBrand\Model\BrandFactory                                    $brandFactory            
     * @param \Magezon\ShopByBrand\Helper\Data                                           $dataHelper              
     * @param array                                                                      $data                    
     */
    public function __construct(
        \Magento\Framework\Stdlib\StringUtils $string,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\ImportExport\Model\ImportFactory $importFactory,
        \Magento\ImportExport\Model\ResourceModel\Helper $resourceHelper,
        \Magento\Framework\App\ResourceConnection $resource,
        ProcessingErrorAggregatorInterface $errorAggregator,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\ImportExport\Model\Export\Factory $collectionFactory,
        \Magento\Eav\Model\Config $eavConfig,
        \Magento\CatalogImportExport\Model\Import\Product\StoreResolver $storeResolver,
        \Magento\Framework\ObjectManagerInterface $objectManager,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\Attribute\CollectionFactory $attrCollectionFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\BrandFactory $brandResourceFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\CategoryFactory $categoryResourceFactory,
        \Magezon\ShopByBrand\Model\BrandFactory $brandFactory,
        \Magezon\ShopByBrand\Helper\Data $dataHelper,
        array $data = []
    ) {

        if (isset($data['attribute_collection'])) {
            $this->_attributeCollection = $data['attribute_collection'];
            unset($data['attribute_collection']);
        } else {
            $this->_attributeCollection   = $attrCollectionFactory->create();
            $data['attribute_collection'] = $this->_attributeCollection;
        }

        parent::__construct(
            $string,
            $scopeConfig,
            $importFactory,
            $resourceHelper,
            $resource,
            $errorAggregator,
            $storeManager,
            $collectionFactory,
            $eavConfig,
            $data
        );
        $this->addMessageTemplate(self::ERROR_VALUE_IS_REQUIRED, __('Please make sure attribute "%s" is not empty.'));
        $this->_initStores(true)->_initAttributes();
        $this->_resourceHelper         = $resourceHelper;
        $this->brandCollectionFactory  = $brandCollectionFactory;
        $this->brandResourceFactory    = $brandResourceFactory;
        $this->categoryResourceFactory = $categoryResourceFactory;
        $this->storeResolver           = $storeResolver;
        $this->_objectManager          = $objectManager;
        $this->_resource               = $resource;
        $this->_brandModel             = $brandFactory->create();
        $this->dataHelper              = $dataHelper;
        $this->_entityTable            = $this->_brandModel->getResource()->getEntityTable();
    }

    /**
     * Import data rows
     *
     * @return bool
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     */
    protected function _importData()
    {
        $this->_validatedRows = null;
        while ($bunch = $this->_dataSourceModel->getNextBunch()) {
            $entitiesToCreate = [];
            $entitiesToUpdate = [];
            $entitiesToDelete = [];
            $attributesToSave = [];
            $associatedSkus   = [];
            $categories       = [];

            foreach ($bunch as $rowNumber => $rowData) {
                if (!$this->validateRow($rowData, $rowNumber)) {
                    continue;
                }
                if ($this->getErrorAggregator()->hasToBeTerminated()) {
                    $this->getErrorAggregator()->addRowToSkip($rowNumber);
                    continue;
                }

                $rowData['url_key'] = strtolower((str_replace([' '], ['-'], $rowData['url_key'])));

                $storeId = $this->getStoreId($rowData);

                if (MageImport::BEHAVIOR_DELETE == $this->getBehavior() || MageImport::BEHAVIOR_REPLACE == $this->getBehavior()) {
                    $entitiesToDelete[] = $this->getBrand($rowData)->getId();
                }

                if (MageImport::BEHAVIOR_APPEND == $this->getBehavior() || MageImport::BEHAVIOR_REPLACE == $this->getBehavior()) {
                    $processedData = $this->_prepareDataForUpdate($rowData);
                    $entitiesToCreate = array_merge($entitiesToCreate, $processedData[self::ENTITIES_TO_CREATE_KEY]);
                    $entitiesToUpdate = array_merge($entitiesToUpdate, $processedData[self::ENTITIES_TO_UPDATE_KEY]);
                    foreach ($processedData[self::ATTRIBUTES_TO_SAVE_KEY] as $tableName => $brandAttributes) {
                        if (!isset($attributesToSave[$tableName])) {
                            $attributesToSave[$tableName] = [];
                        } 
                        $attributesToSave[$tableName] = array_diff_key(
                            $attributesToSave[$tableName],
                            $brandAttributes
                        ) + $brandAttributes;
                    }
                }

                $_entityId = $processedData[self::COL_ENTIY_ID];
                if (isset($rowData['associated_skus'])) {
                    $_associatedSkus = explode(',', $rowData['associated_skus']);
                    foreach ($_associatedSkus as $k => $_sku) {
                        $_productId = $this->getProductId(trim($_sku));
                        if ($_sku && $_productId) {
                            $associatedSkus[$_entityId][] = [
                                'brand_id'   => $_entityId,
                                'product_id' => $_productId,
                                'position'   => $k
                            ];
                        }
                    }
                }

                if (isset($rowData['categories'])) {
                    $brandCategories = $this->getBrandCategories();
                    $categories[$storeId][$_entityId] = explode(',', $rowData['categories']);
                }
            }
            $this->updateItemsCounterStats($entitiesToCreate, $entitiesToUpdate, $entitiesToDelete);

            /**
             * Save prepared data
             */
            if ($entitiesToCreate || $entitiesToUpdate) {
                $this->_saveBrandEntities($entitiesToCreate, $entitiesToUpdate);
            }
            if ($entitiesToDelete) {
                $this->_deleteBrandEntities($entitiesToDelete);
            }
            if ($attributesToSave) {
                $this->_saveBrandAttributes($attributesToSave, $storeId);
            }
            if ($associatedSkus) {
                $this->_saveRelatedProducts($associatedSkus);
            }
            if ($categories) {
                $this->_saveBrandCategories($categories);
            }
        }

        $this->dataHelper->updateProductCount();

        return true;
    }

    /**
     * Save category brand records
     * 
     * @param  array $rowData
     * @param  array $catIds
     * @return $this
     */
    public function _saveBrandCategories($stores)
    {
        $entityIds = [];
        foreach ($stores as $storeId => $entities) {
           foreach ($entities as $entityId => $categories) {
                $entityIds[] = $entityId;
                foreach ($categories as $k => $_catUrl) {
                    $catId = $this->getCategoryId($_catUrl, $storeId);
                    $data[] = [
                        'brand_id'    => (int)$entityId,
                        'category_id' => (int)$catId,
                        'position'    => (int)$k
                    ];
                }
            }
        }
        if (!empty($data)) { 
            $categoryBrandTable = $this->categoryResourceFactory->create()->getCategoryBrandTable();
            $condition = [
                'brand_id IN (?)' => $entityIds
            ];
            $this->_connection->delete($categoryBrandTable, $condition);
            $this->_connection->insertMultiple($categoryBrandTable, $data);
        }
        return $this;
    }

    /**
     * Get category id by url
     * 
     * @param  string $urlKey
     * @param  int $storeId
     * @return int
     */
    public function getCategoryId($urlKey, $storeId)
    {
        $brandCategories = $this->getBrandCategories();
        foreach ($brandCategories as $_row) {
            if ($_row['url_key'] == $urlKey) {
                $catId = $_row['entity_id'];
                break;
            }
        }

        if (!isset($catId)) {
            $category = $this->_objectManager->create(\Magezon\ShopByBrand\Model\Category::class);

            $data = [
                'url_key'   => strtolower((str_replace([' '], ['-'], $urlKey))),
                'name'      => ucwords(str_replace(['-', '_'], [' '], $urlKey)),
                'store_id'  => $storeId,
                'is_active' => 1
            ];
            $category->addData($data);
            $category->setAttributeSetId($category->getDefaultAttributeSetId());
            $category->save();
            $this->_brandCategories[] = $category->getData();
            $catId = $category->getId();
        }

        return $catId;
    }



    /**
     * Get brand categories
     * 
     * @return array|null
     */
    public function getBrandCategories()
    {
        if ($this->_brandCategories == NULL) {
            $categoryTable          = $this->_resource->getTableName('shopbybrand_category_entity');
            $select                 = $this->_resource->getConnection()->select()->from($categoryTable);
            $this->_brandCategories = $this->_resource->getConnection()->fetchAll($select);
        }
        return $this->_brandCategories;
    }

    /**
     * Get store products
     * 
     * @return array
     */
    public function getProducts()
    {
        if ($this->_products == NULL) {
            $productTable    = $this->_resource->getTableName('catalog_product_entity');
            $select          = $this->_resource->getConnection()->select()->from($productTable);
            $this->_products = $this->_resource->getConnection()->fetchAll($select);
        }
        return $this->_products;
    }

    /**
     * Get product id by sku
     * 
     * @param  string $sku
     * @return int
     */
    public function getProductId($sku)
    {
        $result = '';
        $products = $this->getProducts();
        foreach ($products as $_row) {
            if ($_row['sku'] == $sku)
            {
                $result = $_row['entity_id'];
                break;
            }
        }
        return $result;
    }

    /**
     * Save brand related products
     * 
     * @param  array $rowData
     * @param  array  $entitiesToCreate
     * @param  array  $entitiesToUpdate
     * @return $this
     */
    public function _saveRelatedProducts($entities)
    { 
        $data = [];
        foreach ($entities as $entityId => $associatedSkus) {
            foreach ($associatedSkus as $k => $_row) {
                $data[] = $_row;
            }
        }

        if (!empty($data)) { 
            $brandProductTable = $this->brandResourceFactory->create()->getBrandProductTable();
            $condition         = $this->_connection->quoteInto('brand_id IN (?)', array_keys($entities));
            if (MageImport::BEHAVIOR_DELETE == $this->getBehavior() || MageImport::BEHAVIOR_REPLACE == $this->getBehavior()) {
                $this->_connection->delete($brandProductTable, $condition);
            }
            $this->_connection->insertOnDuplicate($brandProductTable, $data);
        }
        return $this;
    }

    /**
     * Get brand by url key
     * 
     * @param  array $rowData
     * @return \Magezon\ShopByBrand\Model\Brand
     */
    public function getBrand($rowData)
    {
        $collection = $this->getBrandCollection(); 
        foreach ($collection as $_brand) {
            if ($_brand->getUrlKey() == $rowData[self::COL_URL_KEY]) {
                $brand = $_brand;
                break;
            }
        }
        if (!isset($brand)) {
            $brand = $this->_objectManager->create(\Magezon\ShopByBrand\Model\Brand::class);
        }
        return $brand;
    }

    /**
     * Prepare brand data for update
     *
     * @param array $rowData
     * @return array
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     */
    protected function _prepareDataForUpdate(array $rowData)
    {
        $multiSeparator = $this->getMultipleValueSeparator();
        $entitiesToCreate = [];
        $entitiesToUpdate = [];
        $attributesToSave = [];

        // entity table data
        $now = new \DateTime();
        if (empty($rowData['created_at'])) {
            $createdAt = $now;
        } else {
            $createdAt = (new \DateTime())->setTimestamp(strtotime($rowData['created_at']));
        }

        $newBrand = false;
        
        $storeId  = $this->getStoreId($rowData);
        $entityId = $this->getBrand($rowData)->getId();

        if (!$entityId || ($this->getBehavior() == MageImport::BEHAVIOR_REPLACE)) {
            // create
            $newBrand = true;
            $entityId = $this->_getNextEntityId();
        }

        $entityRow = [
            'created_at' => $createdAt->format(\Magento\Framework\Stdlib\DateTime::DATETIME_PHP_FORMAT),
            'updated_at' => $now->format(\Magento\Framework\Stdlib\DateTime::DATETIME_PHP_FORMAT),
            'entity_id'  => $entityId
        ];

        if ($newBrand) {
            if (!isset($rowData['name'])) {
                $rowData['name'] = ucwords(str_replace(['-', '_'], [' '], $rowData['url_key']));
            }
            foreach ($this->defaultBrandData as $field => $value) {
                if (!isset($rowData[$field])) {
                    $rowData[$field] = $value;
                }
            }
            $entityRow['attribute_set_id'] = $this->_brandModel->getDefaultAttributeSetId();
        }

        // attribute values
        foreach (array_intersect_key($rowData, $this->_attributes) as $attributeCode => $value) {

            if (in_array($attributeCode, $this->_ignoredAttributes)) {
                continue;
            }

            $attributeParameters = $this->_attributes[$attributeCode];
            if (in_array($attributeParameters['type'], ['select', 'boolean'])) {
                $value = $this->getSelectAttrIdByValue($attributeParameters, $value);
            } elseif ('multiselect' == $attributeParameters['type']) {
                $ids = [];
                foreach (explode($multiSeparator, mb_strtolower($value)) as $subValue) {
                    $ids[] = $this->getSelectAttrIdByValue($attributeParameters, $subValue);
                }
                $value = implode(',', $ids);
            } elseif ('datetime' == $attributeParameters['type'] && !empty($value)) {
                $value = (new \DateTime())->setTimestamp(strtotime($value));
                $value = $value->format(\Magento\Framework\Stdlib\DateTime::DATETIME_PHP_FORMAT);
            }

            if (!$this->_attributes[$attributeCode]['is_static']) {
                $attribute    = $this->_brandModel->getAttribute($attributeCode);
                $backendModel = $attribute->getBackendModel();
                if ($backendModel
                    && $attribute->getFrontendInput() != 'select'
                    && $attribute->getFrontendInput() != 'datetime') {
                    $attribute->getBackend()->beforeSave($this->_brandModel->setData($attributeCode, $value));
                    $value = $this->_brandModel->getData($attributeCode);
                }
                $attributesToSave[$attribute->getBackend()->getTable()][$entityId][$attributeParameters['id']] = $value;

                // restore 'backend_model' to avoid default setting
                $attribute->setBackendModel($backendModel);
            } else {
                $entityRow[$attributeCode] = $value;
            }
        }

        if ($newBrand) {
            // create
            $entityRow[self::COL_URL_KEY] = $rowData[self::COL_URL_KEY];
            $entitiesToCreate[]           = $entityRow;
        } else {
            // edit
            $entitiesToUpdate[] = $entityRow;
        }

        return [
            self::ENTITIES_TO_CREATE_KEY => $entitiesToCreate,
            self::ENTITIES_TO_UPDATE_KEY => $entitiesToUpdate,
            self::ATTRIBUTES_TO_SAVE_KEY => $attributesToSave,
            self::COL_ENTIY_ID           => $entityId
        ];
    }

    /**
     * Update proceed items counter
     *
     * @param array $created
     * @param array $updated
     * @param array $deleted
     * @return $this
     */
    protected function updateItemsCounterStats(array $created = [], array $updated = [], array $deleted = [])
    {
        $this->countItemsCreated = count($created);
        $this->countItemsUpdated = count($updated);
        $this->countItemsDeleted = count($deleted);
        return $this;
    }

    /**
     * EAV entity type code getter.
     *
     * @return string
     */
    public function getEntityTypeCode()
    {
        return 'shopbybrand_brand';
    }

    /**
     * Obtain scope of the row from row data.
     *
     * @param array $rowData
     * @return int
     */
    public function getRowScope(array $rowData)
    {
        if (empty($rowData[self::COL_STORE])) {
            return self::SCOPE_DEFAULT;
        }
        return self::SCOPE_STORE;
    }

    /**
     * Validate data row.
     *
     * @param array $rowData
     * @param int $rowNum
     * @return boolean
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    public function validateRow(array $rowData, $rowNum)
    {
        if (isset($this->_validatedRows[$rowNum])) {
            // check that row is already validated
            return !$this->getErrorAggregator()->isRowInvalid($rowNum);
        }
        $this->_validatedRows[$rowNum] = true;

        $rowScope = $this->getRowScope($rowData);
        
        $urlKey   = $rowData[self::COL_URL_KEY];


        // BEHAVIOR_DELETE and BEHAVIOR_REPLACE use specific validation logic
        if (MageImport::BEHAVIOR_REPLACE == $this->getBehavior()) {
            if (!$this->isUrlKeyExist($urlKey)) {
                $this->addRowError(__('Brand with specified URL Key not found'), $rowNum);
                return false;
            }
        }
        if (MageImport::BEHAVIOR_DELETE == $this->getBehavior()) {
            if (self::SCOPE_DEFAULT == $rowScope && !$this->isUrlKeyExist($urlKey)) {
                $this->addRowError(__('Brand with specified URL Key not found'), $rowNum);
                return false;
            }

            if (!$this->storeResolver->getStoreCodeToId($rowData[self::COL_STORE])
            ) {
                $this->addRowError(__('Invalid in Store column(store doesn\'t exist?)'), $rowNum);
                return false;
            }
            return true;
        }

        if (null === $urlKey) {
            $this->addRowError(__('URL Key is empty'), $rowNum);
            return false;
        } elseif (false === $urlKey) {
            $this->addRowError(__('Orphan rows that will be skipped due default row errors'), $rowNum);
            return false;
        }

        if (self::SCOPE_STORE == $rowScope
            && !$this->storeResolver->getStoreCodeToId($rowData[self::COL_STORE])
        ) {
            $this->addRowError(__('Invalid in Store column(store doesn\'t exist?)'), $rowNum);
            return false;
        }

        // check simple attributes
        foreach ($this->_attributes as $attributeCode => $attributeParams) {
            if (in_array($attributeCode, $this->_ignoredAttributes)) {
                continue;
            }
            if (isset($rowData[$attributeCode]) && strlen($rowData[$attributeCode])) {
                $this->isAttributeValid(
                    $attributeCode,
                    $attributeParams,
                    $rowData,
                    $rowNum,
                    isset($this->_parameters[MageImport::FIELD_FIELD_MULTIPLE_VALUE_SEPARATOR])
                        ? $this->_parameters[MageImport::FIELD_FIELD_MULTIPLE_VALUE_SEPARATOR]
                        : MageImport::DEFAULT_GLOBAL_MULTI_VALUE_SEPARATOR
                );
            } elseif ($attributeParams['is_required'] && !$this->getBrand($rowData)) {
                $this->addRowError(self::ERROR_VALUE_IS_REQUIRED, $rowNum, $attributeCode);
                return false;
            }
        }

        return !$this->getErrorAggregator()->isRowInvalid($rowNum);
    }

    /**
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    public function getBrandCollection()
    {
        if ($this->_brandCollection == NULL) {
            $collection             = $this->brandCollectionFactory->create();
            $this->_brandCollection = $collection;
        }
        return $this->_brandCollection;
    }

    /**
     * Check if brand exists for specified url key
     *
     * @param string $urlKey
     * @return bool
     */
    private function isUrlKeyExist($urlKey)
    {
        $hasUrlKey       = false;
        $brandCollection = $this->getBrandCollection();
        foreach ($brandCollection as $_brand) {
            if ($_brand->getUrlKey() == $urlKey) {
                $hasUrlKey = true;
            }
        }
        return $hasUrlKey;
    }

    /**
     * Retrieve next brand entity id
     *
     * @return int
     */
    protected function _getNextEntityId()
    {
        if (!$this->_nextEntityId) {
            $this->_nextEntityId = $this->_resourceHelper->getNextAutoincrement($this->_entityTable);
        }
        return $this->_nextEntityId++;
    }

    /**
     *
     * Multiple value separator getter.
     * @return string
     */
    public function getMultipleValueSeparator()
    {
        if (!empty($this->_parameters[MageImport::FIELD_FIELD_MULTIPLE_VALUE_SEPARATOR])) {
            return $this->_parameters[MageImport::FIELD_FIELD_MULTIPLE_VALUE_SEPARATOR];
        }
        return MageImport::DEFAULT_GLOBAL_MULTI_VALUE_SEPARATOR;
    }

    /**
     * Returns id of option by value for select and multiselect attributes
     *
     * @param array $attributeParameters Parameters of an attribute
     * @param int|string $value A value of an attribute
     * @return int An option id of attribute
     * @since 100.2.0
     */
    protected function getSelectAttrIdByValue(array $attributeParameters, $value)
    {
        return isset($attributeParameters['options'][strtolower($value)])
            ? $attributeParameters['options'][strtolower($value)]
            : 0;
    }

    /**
     * Update and insert data in entity table
     *
     * @param array $entitiesToCreate Rows for insert
     * @param array $entitiesToUpdate Rows for update
     * @return $this
     */
    protected function _saveBrandEntities(array $entitiesToCreate, array $entitiesToUpdate)
    {
        if ($entitiesToCreate) {
            $this->_brandCollection = NULL;
            $this->_connection->insertMultiple($this->_entityTable, $entitiesToCreate);
        }

        if ($entitiesToUpdate) {
            $this->_connection->insertOnDuplicate(
                $this->_entityTable,
                $entitiesToUpdate
            );
        }

        return $this;
    }

    /**
     * Save brand attributes.
     *
     * @param array $attributesData
     * @return $this
     */
    protected function _saveBrandAttributes(array $attributesData, $storeId)
    {
        foreach ($attributesData as $tableName => $data) {
            $tableData = [];

            foreach ($data as $brandId => $attributeData) {
                foreach ($attributeData as $attributeId => $value) {
                    $tableData[] = [
                        'entity_id'    => $brandId,
                        'attribute_id' => $attributeId,
                        'value'        => $value,
                        'store_id'     => $storeId
                    ];
                }
            }
            $this->_connection->insertOnDuplicate($tableName, $tableData, ['value']);
        }
        return $this;
    }

    /**
     * Delete list of brands
     *
     * @param array $entitiesToDelete brands id list
     * @return $this
     */
    protected function _deleteBrandEntities(array $entitiesToDelete)
    {
        $condition = $this->_connection->quoteInto('entity_id IN (?)', $entitiesToDelete);
        $this->_connection->delete($this->_entityTable, $condition);

        return $this;
    }

    /**
     * Import behavior getter
     *
     * @param array $rowData
     * @return string
     */
    public function getBehavior(array $rowData = null)
    {
        return $this->_parameters['behavior'];
    }

    /**
     * Get row store id
     * 
     * @param  array  $rowData
     * @return int
     */
    public function getStoreId(array $rowData)
    {
        $storeId = isset($rowData[self::COL_STORE]) ? $this->storeResolver->getStoreCodeToId($rowData[self::COL_STORE]) : Store::DEFAULT_STORE_ID;
        return $storeId;
    }

    /**
     * @inheritDoc
     */
    public function getValidColumnNames()
    {
        return array_unique(
            array_merge(
                $this->validColumnNames,
                $this->brandFields
            )
        );
    }
}
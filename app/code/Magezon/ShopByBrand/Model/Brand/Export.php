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

use Magezon\ShopByBrand\Api\Data\BrandInterface;

class Export extends \Magento\ImportExport\Model\Export\Entity\AbstractEav
{
    /**#@+
     * Attribute collection name
     */
    const ATTRIBUTE_COLLECTION_NAME = \Magezon\ShopByBrand\Model\ResourceModel\Brand\Attribute\Collection::class;

    /**
     * Brand fields
     * 
     * @var array
     */
    protected $_fields = [
        BrandInterface::KEY_URL_KEY,
        BrandInterface::KEY_NAME,
        'categories',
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
        BrandInterface::KEY_CREATED_AT
    ];

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    protected $_brandCollection;

    /**
     * Store products
     * 
     * @var array
     */
    protected $_storeProducts;

    /**
     * Brand categories
     * 
     * @var array
     */
    protected $_brandCategories;

    /**
     * @var \Magento\Framework\App\ResourceConnection
     */
    protected $_resource;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\BrandFactory
     */
    protected $brandResourceFactory;

    /**
     * @param \Magento\Framework\App\Config\ScopeConfigInterface                         $scopeConfig          
     * @param \Magento\Store\Model\StoreManagerInterface                                 $storeManager         
     * @param \Magento\ImportExport\Model\Export\Factory                                 $collectionFactory    
     * @param \Magento\ImportExport\Model\ResourceModel\CollectionByPagesIteratorFactory $resourceColFactory   
     * @param \Magento\Framework\Stdlib\DateTime\TimezoneInterface                       $localeDate           
     * @param \Magento\Eav\Model\Config                                                  $eavConfig            
     * @param \Magento\Framework\App\ResourceConnection                                  $resource             
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory           $brandColFactory      
     * @param \Magezon\ShopByBrand\Model\ResourceModel\BrandFactory                      $brandResourceFactory 
     * @param array                                                                      $data                 
     */
    public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\ImportExport\Model\Export\Factory $collectionFactory,
        \Magento\ImportExport\Model\ResourceModel\CollectionByPagesIteratorFactory $resourceColFactory,
        \Magento\Framework\Stdlib\DateTime\TimezoneInterface $localeDate,
        \Magento\Eav\Model\Config $eavConfig,
        \Magento\Framework\App\ResourceConnection $resource,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandColFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\BrandFactory $brandResourceFactory,
        array $data = []
    ) {
        parent::__construct(
            $scopeConfig,
            $storeManager,
            $collectionFactory,
            $resourceColFactory,
            $localeDate,
            $eavConfig,
            $data
        );

        $this->_brandCollection = isset(
            $data['brand_collection']
        ) ? $data['brand_collection'] : $brandColFactory->create()->addCategoryIds();

        $this->_initAttributeValues()->_initAttributeTypes()->_initStores()->_initWebsites(true);
        $this->_resource            = $resource;
        $this->brandResourceFactory = $brandResourceFactory;
    }

    /**
     * Export process.
     *
     * @return string
     */
    public function export()
    {
        $this->_prepareEntityCollection($this->_getEntityCollection());
        $writer = $this->getWriter();

        // create export file
        $writer->setHeaderCols($this->_getHeaderColumns());
        $this->_exportCollectionByPages($this->_getEntityCollection());

        return $writer->getContents();
    }

    /**
     * Get brands collection
     *
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    protected function _getEntityCollection()
    {
        return $this->_brandCollection;
    }

    /**
     * Export columns
     * 
     * @return array
     */
    protected function _getHeaderColumns()
    {
        $validAttributeCodes    = $this->_getExportAttributeCodes();
        if (in_array('category_ids', $validAttributeCodes)) {
            $validAttributeCodes[0] = 'categories';
        }
        $validAttributeCodes[]  = 'associated_skus';

        $fields = $this->_fields;
        foreach ($fields as $k => $_field) {
            if (!in_array($_field, $validAttributeCodes)) {
                unset($fields[$k]);
            }
        }

        foreach ($validAttributeCodes as $_attributeCode) {
            if (!in_array($_attributeCode, $fields)) {
                $fields[] = $_attributeCode;
            }
        }

        return $fields;
    }

    /**
     * Export given brand data
     *
     * @param \Magezon\ShopByBrand\Model\Brand $item
     * @return void
     */
    public function exportItem($item)
    {
        $row                    = $this->_addAttributeValuesToRow($item);
        $row['categories']      = $this->getItemCategories($item);
        $row['associated_skus'] = $this->getAssociatedSkus($item);
        $this->getWriter()->writeRow($row);
    }

    /**
     * Get item related products
     * 
     * @param  \Magezon\ShopByBrand\Model\Brand
     * @return string|null
     */
    public function getAssociatedSkus($item)
    {
        $associatedSkus = [];
        $products       = $this->getStoreProducts();
        if (is_array($products)) {
            $productIds = array_keys($this->brandResourceFactory->create()->getProductsPosition($item->getId()));
            foreach ($productIds as $_productId) {
                foreach ($products as $_row) {
                    if ($_row['entity_id'] == $_productId) {
                        $associatedSkus[] = $_row['sku'];
                        break;
                    }
                }
            }
            return implode(',', $associatedSkus);
        }
    }

    /**
     * Get store products
     * 
     * @return array|null
     */
    public function getStoreProducts()
    {
        if ($this->_storeProducts == NULL) {
            $productTable         = $this->_resource->getTableName('catalog_product_entity');
            $select               = $this->_resource->getConnection()->select()->from($productTable);
            $this->_storeProducts = $this->_resource->getConnection()->fetchAll($select);
        }
        return $this->_storeProducts;
    }

    /**
     * Get brand categories by item
     * 
     * @param  \Magezon\ShopByBrand\Model\Brand
     * @return array|null
     */
    public function getItemCategories($item)
    {
        $categories  = $this->getBrandCategories();
        $categoryIds = $item->getCategoryIds();
        if ($categories && $categoryIds) {
            $result = [];
            foreach ($categoryIds as $_catId) {
                foreach ($categories as $_row) {
                    if ($_row['entity_id'] == $_catId) {
                        $result[] = $_row['url_key'];
                    }
                }
            }
            return implode(',', $result);
        }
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
     * EAV entity type code getter.
     *
     * @return string
     */
    public function getEntityTypeCode()
    {
        return 'shopbybrand_brand';
    }
}

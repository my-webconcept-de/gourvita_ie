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

use Magento\Catalog\Model\Layer\Filter\DataProvider\Category as CategoryDataProvider;
use Magento\Catalog\Model\Layer\Filter\DataProvider\CategoryFactory;

class Category extends \Magento\Catalog\Model\Layer\Filter\Category
{
    /**
     * Core data
     *
     * @var \Magento\Framework\Escaper
     */
    protected $_escaper;

    /**
     * @var CategoryDataProvider
     */
    private $dataProvider;

    /**
     * @var \Magento\Framework\App\RequestInterface
     */
    protected $request;

    /**
     * @var \Magento\Framework\App\ResourceConnection
     */
    protected $_resource;

    /**
     * @param \Magento\Catalog\Model\Layer\Filter\ItemFactory      $filterItemFactory           
     * @param \Magento\Store\Model\StoreManagerInterface           $storeManager                
     * @param \Magento\Catalog\Model\Layer                         $layer                       
     * @param \Magento\Catalog\Model\Layer\Filter\Item\DataBuilder $itemDataBuilder             
     * @param \Magento\Framework\Escaper                           $escaper                     
     * @param CategoryFactory                                      $categoryDataProviderFactory 
     * @param \Magento\Framework\App\RequestInterface              $request                     
     * @param \Magento\Framework\App\ResourceConnection            $resource                    
     * @param array                                                $data                        
     */
    public function __construct(
        \Magento\Catalog\Model\Layer\Filter\ItemFactory $filterItemFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Catalog\Model\Layer $layer,
        \Magento\Catalog\Model\Layer\Filter\Item\DataBuilder $itemDataBuilder,
        \Magento\Framework\Escaper $escaper,
        CategoryFactory $categoryDataProviderFactory,
        \Magento\Framework\App\RequestInterface $request,
        \Magento\Framework\App\ResourceConnection $resource,
        array $data = []
    ) {
        parent::__construct($filterItemFactory, $storeManager, $layer, $itemDataBuilder, $escaper, $categoryDataProviderFactory, $data);
        $this->dataProvider = $categoryDataProviderFactory->create(['layer' => $this->getLayer()]);
        $this->request      = $request;
        $this->_resource    = $resource;
    }
   
    /**
     * Get data array for building category filter items
     *
     * @return array
     */
    protected function _getItemsData()
    {
        $category   = $this->dataProvider->getCategory();
        $categories = $category->getChildrenCategories();

        $this->getLayer()->getProductCollection()->addCountToCategories($categories);
        $catId      = $this->request->getParam('cat');
        $productIds = $this->getProductIds();

        if ($category->getIsActive()) {
            foreach ($categories as $category) {
                if ($category->getIsActive() && ($catproductCount = $this->getProductCount($category, $productIds)) && ($category->getId() != $catId)) {
                    $this->itemDataBuilder->addItemData(
                        $this->_escaper->escapeHtml($category->getName()),
                        $category->getId(),
                        $catproductCount
                    );
                }
            }
        }
        return $this->itemDataBuilder->build();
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
     * Get products count in category
     *
     * @param \Magento\Catalog\Model\Category $category
     * @return int
     */
    public function getProductCount($category, $productIds)
    {
        $productTable = $this->_resource->getTableName('catalog_category_product');

        $select = $this->_resource->getConnection()->select()->from(
            ['main_table' => $productTable],
            [new \Zend_Db_Expr('COUNT(main_table.product_id)')]
        )->where(
            'main_table.category_id = :category_id'
        )->where('main_table.product_id IN (?)', $productIds);

        $bind = ['category_id' => (int)$category->getId()];
        $counts = $this->_resource->getConnection()->fetchOne($select, $bind);

        return intval($counts);
    }
}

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

namespace MyWebconcept\Gourvita\Helper;

class Brand extends \Magezon\ShopByBrand\Helper\Data
{
    /**
     * @param \Magento\Framework\App\Helper\Context $context
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param \Magento\Framework\App\ResourceConnection $resource
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\App\ResourceConnection $resource,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory
    )
    {
        parent::__construct(
            $context,
            $storeManager,
            $resource,
            $brandCollectionFactory
        );
    }



    public function loadProductBrands($collection)
    {

        if (!$this->isEnable()) return false;

        $productIds = [];
        foreach ($collection as $product)
        {
            $productIds[] = $product->getId();
        }

        if ($productIds)
        {
            $connection = $this->_resource->getConnection();
            $select = $connection->select()->from($this->_resource->getTableName('shopbybrand_brand_product'))
                ->where('product_id IN (' . implode(",", $productIds) . ')');
            $brandRelations = (array)$connection->fetchAll($select);

            $brandIds = [];
            foreach ($brandRelations as $_re)
            {
                if (!in_array($_re['brand_id'], $brandIds))
                {
                    $brandIds[] = $_re['brand_id'];
                }
            }

            $brandCollection = $this->brandCollectionFactory->create();
            $brandCollection->addAttributeToSelect(['name', 'description', 'short_description', 'logo'])
                ->addFieldToFilter('entity_id', ['in' => $brandIds])
                ->addIsActiveFilter()
                ->addStoreFilter();

            foreach ($collection as $product)
            {
                $brands = [];
                foreach ($brandCollection as $brand)
                {
                    foreach ($brandRelations as $_re)
                    {
                        if ($_re['product_id'] == $product->getId() && $brand->getId() == $_re['brand_id'])
                        {
                            $brands[] = $brand;
                        }
                    }
                }
                $product->setData('product_brands', $brands);
            }
        }

        return $collection;
    }
}
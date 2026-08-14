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

namespace Magezon\ShopByBrand\Model\ResourceModel\Brand\Relation\Category;

use Magento\Framework\EntityManager\Operation\ExtensionInterface;
use Magezon\ShopByBrand\Api\Data\BrandInterface;
use Magezon\ShopByBrand\Model\ResourceModel\Brand;
use Magento\Framework\EntityManager\MetadataPool;

class SaveHandler implements ExtensionInterface
{
    /**
     * @var MetadataPool
     */
    protected $metadataPool;

    /**
     * @var Brand
     */
    protected $resourceBrand;

    /**
     * @param MetadataPool $metadataPool
     * @param Brand $resourceBrand
     */
    public function __construct(
        MetadataPool $metadataPool,
        Brand $resourceBrand
    ) {
        $this->metadataPool  = $metadataPool;
        $this->resourceBrand = $resourceBrand;
    }

    /**
     * @param object $entity
     * @param array $arguments
     * @return object
     * @throws \Exception
     */
    public function execute($entity, $arguments = [])
    {
        $entityMetadata = $this->metadataPool->getMetadata(BrandInterface::class);
        $linkField      = $entityMetadata->getLinkField();
        $connection     = $entityMetadata->getEntityConnection();

        $oldCategories  = $this->resourceBrand->getCategoryIds((int)$entity->getId());
        $newCategories  = (array)$entity->getCategoryIds();
        if (empty($newCategories)) {
            $newCategories = (array)$entity->getCategoryIds();
        }

        $table = $this->resourceBrand->getTable('shopbybrand_category_brand');

        $delete = array_diff($oldCategories, $newCategories);
        if ($delete) {
            $where = [
                'brand_id = ?' => (int)$entity->getData($linkField),
                'category_id IN (?)' => $delete
            ];
            $connection->delete($table, $where);
        }

        $insert = array_diff($newCategories, $oldCategories);
        if ($insert) {
            $data = [];
            foreach ($insert as $categoryId) {
                $data[] = [
                    'brand_id'    => (int)$entity->getData($linkField),
                    'category_id' => (int)$categoryId
                ];
            }
            $connection->insertMultiple($table, $data);
        }

        return $entity;
    }
}

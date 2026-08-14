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

use Magezon\ShopByBrand\Model\ResourceModel\Brand;
use Magento\Framework\EntityManager\Operation\ExtensionInterface;

class ReadHandler implements ExtensionInterface
{
    /**
     * @var Brand
     */
    protected $resourceBrand;

    /**
     * @param Brand $resourceBrand
     */
    public function __construct(
        Brand $resourceBrand
    ) {
        $this->resourceBrand = $resourceBrand;
    }

    /**
     * @param object $entity
     * @param array $arguments
     * @return object
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function execute($entity, $arguments = [])
    {
        if ($entity->getId()) {
            $categoryIds = $this->resourceBrand->getCategoryIds((int)$entity->getId());
            $entity->setData('category_ids', $categoryIds);
        }
        return $entity;
    }
}
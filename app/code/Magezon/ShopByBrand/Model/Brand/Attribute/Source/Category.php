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

namespace Magezon\ShopByBrand\Model\Brand\Attribute\Source;

class Category extends \Magento\Eav\Model\Entity\Attribute\Source\AbstractSource
{
    /**
     * @var array
     */
    protected $options;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory
     */
    protected $categoryCollectionFactory;

    /**
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory
     */
    public function __construct(
        \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory
    ) {
        $this->categoryCollectionFactory = $categoryCollectionFactory;
    }

    /**
     * @return array
     */
    public function getAllOptions()
    {
        if ($this->options !== null) {
            return $this->options;
        }
        $collection = $this->categoryCollectionFactory->create();
        $collection->addNameToResult();
        $collection->addStoreFilter();

        $options = [];
        foreach ($collection as $_category) {
            $options[] = [
                'label'     => $_category->getName(),
                'value'     => (int) $_category->getId(),
                'is_active' => 1
            ];
        }
        $this->options = $options;

        return $this->options;
    }
}

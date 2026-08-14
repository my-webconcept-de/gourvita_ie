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

namespace Magezon\ShopByBrand\Model\Product\Attribute\Backend;

class Brand extends \Magento\Eav\Model\Entity\Attribute\Backend\AbstractBackend
{
    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $dataHelper;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory
     */
    protected $productResourceModelFactory;

    /**
     * @param \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory $productResourceModelFactory 
     * @param \Magezon\ShopByBrand\Helper\Data                        $dataHelper                  
     */
    public function __construct(
        \Magezon\ShopByBrand\Model\ResourceModel\ProductFactory $productResourceModelFactory,
        \Magezon\ShopByBrand\Helper\Data $dataHelper
    ) {
        $this->productResourceModelFactory = $productResourceModelFactory;
        $this->dataHelper = $dataHelper;
    }

    /**
     * Set brand ids to product data
     *
     * @param \Magento\Catalog\Model\Product $object
     * @return $this
     */
    public function afterLoad($object)
    {   
        $brandIds = [];
        if ($productId = $object->getId()) {
            $brandIds = $this->productResourceModelFactory->create()->getBrandIds($productId);
            foreach ($brandIds as $key => &$id) {
                $id = (string) $id;
            }
        }
        $object->setData($this->getAttribute()->getAttributeCode(), $brandIds);
        return parent::afterLoad($object);
    }

    /**
     * @param \Magento\Framework\DataObject $object
     * @return $this
     */
    public function afterSave($object)
    {
        if ($object->hasData($this->getAttribute()->getAttributeCode())) {
            $this->productResourceModelFactory->create()->saveProductBrands($object, $object->getData($this->getAttribute()->getAttributeCode()));
            $oldBrands = $object->getOrigData($this->getAttribute()->getAttributeCode()) ? $object->getOrigData($this->getAttribute()->getAttributeCode()) : [];
            $newBrands = $object->getData($this->getAttribute()->getAttributeCode()) ? $object->getData($this->getAttribute()->getAttributeCode()) : [];
            $fullDiff  = array_merge(array_diff($oldBrands, $newBrands), array_diff($newBrands, $oldBrands));
            if ($fullDiff) {
                $this->dataHelper->updateProductCount($fullDiff);
            }
        }
        return parent::beforeSave($object);
    }
}

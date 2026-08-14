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

namespace Magezon\ShopByBrand\Model\Brand\Attribute\Backend;

class Category extends \Magento\Eav\Model\Entity\Attribute\Backend\AbstractBackend
{
    /**
     * Set category ids to brand data
     *
     * @param \Magezon\ShopByBrand\Model\Brand $object
     * @return $this
     */
    public function afterLoad($object)
    {
        $categoryIds = [];
        if ($branId = $object->getId()) {
            $categoryIds = $object->getCategoryIds();
            foreach ($categoryIds as $key => &$id) {
                $id = (int) $id;
            }
        }
        $object->setData($this->getAttribute()->getAttributeCode(), $categoryIds);
        return parent::afterLoad($object);
    }
}
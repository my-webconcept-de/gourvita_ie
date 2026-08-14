<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace GEnt\Gourvita\Model\Catalog\Layer\Filter\Item;

/**
 * Item Data Builder
 */
class DataBuilder extends \Magento\Catalog\Model\Layer\Filter\Item\DataBuilder
{
    /**
     * Add Item Data
     *
     * @param string $label
     * @param string $value
     * @param int $count
     * @param string|null $attribute_code
     * @return void
     */
    public function addItemData($label, $value, $count, $attribute_code = null)
    {
        $this->_itemsData[] = [
            'label' => $label,
            'value' => $value,
            'count' => $count,
            'attribute_code' => $attribute_code
        ];
    }
}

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

namespace Magezon\ShopByBrand\Model\Config\Source;

class SortBy implements \Magento\Framework\Option\ArrayInterface
{
    /**
     * Options getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            [
                'value' => 'newestfirst',
                'label' => __('Newest First')
            ],
            [
                'value' => 'random',
                'label' => __('Random')
            ],
            [
                'value' => 'alphabetically',
                'label' => __('Alphabetically')
            ],
            [
                'value' => 'productcount',
                'label' => __('Product Count')
            ],
            [
                'value' => 'position',
                'label' => __('Position')
            ]
        ];
    }
}

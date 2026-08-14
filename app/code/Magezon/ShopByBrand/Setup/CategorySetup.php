<?php
/**
 * Magezon
 *
 * This source file is subject to the Magezon Software License, which is available at https://magezon.com/license/.
 * Do not edit or add to this file if you wish to upgrade the to newer versions in the future.
 * If you wish to customize this module for your needs.
 * Please refer to https://www.magezon.com for more information.
 *
 * @category  Magezon
 * @package   Magezon_ShopByBrand
 * @copyright Copyright (C) 2018 Magezon (https://magezon.com)
 */

namespace Magezon\ShopByBrand\Setup;

use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Magezon\Core\Model\Eav\Attribute\Backend\Image;
class CategorySetup extends EavSetup
{

    /**
     * Default entities and attributes
     *
     * @return array
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    public function getDefaultEntities()
    {
    	return [
    		'shopbybrand_category' => [
    			'entity_model'                => \Magezon\ShopByBrand\Model\ResourceModel\Category::class,
    			'attribute_model'             => \Magezon\ShopByBrand\Model\ResourceModel\Eav\Attribute::class,
    			'table'                       => 'shopbybrand_category_entity',
    			'additional_attribute_table'  => 'shopbybrand_eav_attribute',
    			'entity_attribute_collection' => \Magezon\ShopByBrand\Model\ResourceModel\Category\Attribute\Collection::class,
    			'attributes' => [
    				'url_key' => [
    					'type'       => 'static',
    					'label'      => 'Url Key',
    					'input'      => 'text',
    					'sort_order' => 1,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'name' => [
    					'type'       => 'varchar',
    					'label'      => 'Name',
    					'input'      => 'text',
    					'sort_order' => 2,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'is_active' => [
    					'type'       => 'int',
    					'label'      => 'Is Active',
    					'input'      => 'select',
    					'source'     => Boolean::class,
    					'sort_order' => 3,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'image' => [
                        'type'       => 'varchar',
                        'label'      => 'Image',
                        'input'      => 'image',
                        'backend'    => Image::class,
                        'required'   => false,
                        'sort_order' => 4,
                        'global'     => ScopedAttributeInterface::SCOPE_STORE,
                        'group'      => 'General Information'
    				],
    				'description' => [
    					'type'       => 'text',
    					'label'      => 'Description',
    					'input'      => 'textarea',
    					'required'   => false,
    					'sort_order' => 5,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'meta_title' => [
    					'type'       => 'varchar',
    					'label'      => 'Page Title',
    					'input'      => 'text',
    					'required'   => false,
    					'sort_order' => 6,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'meta_keywords' => [
    					'type'       => 'text',
    					'label'      => 'Meta Keywords',
    					'input'      => 'textarea',
    					'required'   => false,
    					'sort_order' => 7,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'meta_description' => [
    					'type'       => 'text',
    					'label'      => 'Meta Description',
    					'input'      => 'textarea',
    					'required'   => false,
    					'sort_order' => 8,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'include_in_sidebar' => [
    					'type'       => 'int',
    					'label'      => 'Inclue in Sidebar',
    					'input'      => 'select',
    					'source'     => Boolean::class,
    					'required'   => false,
    					'sort_order' => 10,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'position' => [
    					'type'       => 'int',
    					'label'      => 'Position',
    					'input'      => 'text',
    					'required'   => false,
    					'sort_order' => 11,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
                    'page_layout' => [
                        'type'       => 'varchar',
                        'label'      => 'Page Layout',
                        'input'      => 'select',
                        'source'     => \Magezon\ShopByBrand\Model\Attribute\Source\Layout::class,
                        'required'   => false,
                        'sort_order' => 12,
                        'global'     => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                        'group'      => 'General Information'
                    ]
    			]
    		],
    		'shopbybrand_brand' => [
    			'entity_model'                => \Magezon\ShopByBrand\Model\ResourceModel\Brand::class,
    			'attribute_model'             => \Magezon\ShopByBrand\Model\ResourceModel\Eav\Attribute::class,
    			'table'                       => 'shopbybrand_brand_entity',
    			'additional_attribute_table'  => 'shopbybrand_eav_attribute',
    			'entity_attribute_collection' => \Magezon\ShopByBrand\Model\ResourceModel\Brand\Attribute\Collection::class,
    			'attributes' => [
    				'url_key' => [
    					'type'       => 'static',
    					'label'      => 'Url Key',
    					'input'      => 'text',
    					'sort_order' => 1,
    					'global'     => ScopedAttributeInterface::SCOPE_GLOBAL,
    					'group'      => 'General Information'
    				],
    				'name' => [
    					'type'       => 'varchar',
    					'label'      => 'Name',
    					'input'      => 'text',
    					'sort_order' => 2,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'short_description' => [
    					'type'       => 'text',
    					'label'      => 'Short Description',
    					'input'      => 'textarea',
    					'required'   => false,
    					'sort_order' => 3,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'description' => [
    					'type'       => 'text',
    					'label'      => 'Description',
    					'input'      => 'textarea',
    					'required'   => false,
    					'sort_order' => 4,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'image' => [
    					'type'       => 'varchar',
    					'label'      => 'Image',
    					'input'      => 'image',
    					'backend'    => Image::class,
    					'required'   => false,
    					'sort_order' => 5,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'logo' => [
    					'type'       => 'varchar',
    					'label'      => 'Logo',
    					'input'      => 'logo',
    					'backend'    => Image::class,
    					'required'   => false,
    					'sort_order' => 6,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'position' => [
    					'type'       => 'int',
    					'label'      => 'Position',
    					'input'      => 'text',
    					'required'   => false,
    					'sort_order' => 7,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'is_active' => [
    					'type'       => 'int',
    					'label'      => 'Is Active',
    					'input'      => 'select',
    					'source'     => Boolean::class,
    					'sort_order' => 8,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'is_featured' => [
    					'type'       => 'int',
    					'label'      => 'Is Featured',
    					'input'      => 'select',
    					'source'     => Boolean::class,
    					'required'   => false,
    					'sort_order' => 9,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'meta_title' => [
    					'type'       => 'varchar',
    					'label'      => 'Page Title',
    					'input'      => 'text',
    					'required'   => false,
    					'sort_order' => 10,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'meta_keywords' => [
    					'type'       => 'text',
    					'label'      => 'Meta Keywords',
    					'input'      => 'textarea',
    					'required'   => false,
    					'sort_order' => 11,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'meta_description' => [
    					'type'       => 'text',
    					'label'      => 'Meta Description',
    					'input'      => 'textarea',
    					'required'   => false,
    					'sort_order' => 12,
    					'global'     => ScopedAttributeInterface::SCOPE_STORE,
    					'group'      => 'General Information'
    				],
    				'category_ids' => [
                        'type'       => 'static',
                        'label'      => 'Categories',
                        'source'     => \Magezon\ShopByBrand\Model\Brand\Attribute\Source\Category::class,
                        'required'   => false,
                        'sort_order' => 13,
                        'global'     => ScopedAttributeInterface::SCOPE_GLOBAL,
                        'group'      => 'General Information'
                    ],
                    'page_layout' => [
						'type'       => 'varchar',
						'label'      => 'Page Layout',
						'input'      => 'select',
						'source'     => \Magezon\ShopByBrand\Model\Attribute\Source\Layout::class,
						'required'   => false,
						'sort_order' => 14,
						'global'     => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
						'group'      => 'General Information'
                    ],
                    'include_in_menu' => [
                        'type'       => 'int',
                        'label'      => 'Inclue in Menu',
                        'input'      => 'select',
                        'source'     => Boolean::class,
                        'required'   => false,
                        'sort_order' => 15,
                        'global'     => ScopedAttributeInterface::SCOPE_STORE,
                        'group'      => 'General Information'
                    ],
                    'created_at' => [
                        'label'      => 'Created At',
                        'type'       => 'static',
                        'input'      => 'date',
                        'sort_order' => 16,
                        'visible'    => false,
                    ],
                    'updated_at' => [
                        'label'      => 'Updated At',
                        'type'       => 'static',
                        'input'      => 'date',
                        'sort_order' => 17,
                        'visible'    => false,
                    ]
    			]
    		]
    	];
    }
}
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

namespace Magezon\ShopByBrand\Ui\DataProvider\Product\Form\Modifier;

use Magento\Catalog\Model\Locator\LocatorInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\Stdlib\ArrayManager;
use Magento\Ui\DataProvider\Modifier\ModifierInterface;

class Brands implements ModifierInterface
{
    /**#@-*/
    const CONTAINER_PREFIX = 'container_';

    /**
     * @var DbHelper
     */
    protected $dbHelper;

    /**
     * @var array
     */
    protected $BrandsTrees = [];

    /**
     * @var LocatorInterface
     */
    protected $locator;

    /**
     * @var UrlInterface
     */
    protected $urlBuilder;

    /**
     * @var ArrayManager
     */
    protected $arrayManager;

    /**
     * @var SerializerInterface
     */
    private $serializer;

    /**
     * @var \Magezon\ShopByBrand\Ui\Component\Product\Form\Brands\Options
     */
    protected $brandList;

    /**
     * @param LocatorInterface                                              $locator      
     * @param UrlInterface                                                  $urlBuilder   
     * @param ArrayManager                                                  $arrayManager 
     * @param \Magezon\ShopByBrand\Ui\Component\Product\Form\Brands\Options $brandList    
     */
    public function __construct(
        LocatorInterface $locator,
        UrlInterface $urlBuilder,
        ArrayManager $arrayManager,
        \Magezon\ShopByBrand\Ui\Component\Product\Form\Brands\Options $brandList
    ) {
        $this->locator      = $locator;
        $this->urlBuilder   = $urlBuilder;
        $this->arrayManager = $arrayManager;
        $this->brandList    = $brandList;
    }

    /**
     * @param  array  $meta
     * @return array
     */
    public function modifyMeta(array $meta)
    {
        $meta = $this->createNewBrandModal($meta);
        $meta = $this->customizeBrandsField($meta);

        return $meta;
    }

    /**
     * @param  array  $meta
     * @return array
     */
    public function modifyData(array $data)
    {
        return $data;
    }

    /**
     * Create slide-out panel for new brand creation
     *
     * @param array $meta
     * @return array
     */
    protected function createNewBrandModal(array $meta)
    {
        return $this->arrayManager->set(
            'create_brand_modal',
            $meta,
            [
                'arguments' => [
                    'data' => [
                        'config' => [
                            'isTemplate' => false,
                            'componentType' => 'modal',
                            'options' => [
                                'title' => __('New Brand'),
                            ],
                            'imports' => [
                                'state' => '!index=create_brand:responseStatus'
                            ],
                        ],
                    ],
                ],
                'children' => [
                    'create_brand' => [
                        'arguments' => [
                            'data' => [
                                'config' => [
                                    'label'         => '',
                                    'componentType' => 'container',
                                    'component'     => 'Magento_Ui/js/form/components/insert-form',
                                    'dataScope'     => '',
                                    'update_url'    => $this->urlBuilder->getUrl('mui/index/render'),
                                    'render_url'    => $this->urlBuilder->getUrl(
                                        'mui/index/render_handle',
                                        [
                                            'handle'  => 'shopbybrand_brand_create',
                                            'store'   => $this->locator->getStore()->getId(),
                                            'buttons' => 1
                                        ]
                                    ),
                                    'autoRender'       => false,
                                    'ns'               => 'new_brand_form',
                                    'externalProvider' => 'new_brand_form.new_brand_form_data_source',
                                    'toolbarContainer' => '${ $.parentName }',
                                    'formSubmitType'   => 'ajax',
                                ],
                            ],
                        ]
                    ]
                ]
            ]
        );
    }

    /**
     * Customize Brands field
     *
     * @param array $meta
     * @return array
     */
    protected function customizeBrandsField(array $meta)
    {
        $fieldCode     = 'brand_ids';
        $elementPath   = $this->arrayManager->findPath($fieldCode, $meta, null, 'children');
        $containerPath = $this->arrayManager->findPath(static::CONTAINER_PREFIX . $fieldCode, $meta, null, 'children');

        if (!$elementPath) {
            return $meta;
        }

        $meta = $this->arrayManager->merge(
            $containerPath,
            $meta,
            [
                'arguments' => [
                    'data' => [
                        'config' => [
                            'label'         => __('Brands'),
                            'dataScope'     => '',
                            'breakLine'     => false,
                            'formElement'   => 'container',
                            'componentType' => 'container',
                            'component'     => 'Magento_Ui/js/form/components/group',
                            'scopeLabel'    => __('[GLOBAL]')
                        ],
                    ],
                ],
                'children' => [
                    $fieldCode => [
                        'arguments' => [
                            'data' => [
                                'config' => [
                                    'label'             => '',
                                    'formElement'       => 'select',
                                    'componentType'     => 'field',
                                    'component'         => 'Magezon_Core/js/components/new-item',
                                    'filterOptions'     => true,
                                    'chipsEnabled'      => true,
                                    'disableLabel'      => true,
                                    'levelsVisibility'  => '1',
                                    'additionalClasses' => 'mgz-ui',
                                    'elementTmpl'       => 'ui/grid/filters/elements/ui-select',
                                    'options'           => $this->brandList->getOptions(),
                                    'listens'           => [
                                        'index=create_brand:responseData' => 'setParsed',
                                        'newOption' => 'toggleOptionSelected'
                                    ],
                                    'config' => [
                                        'dataScope' => $fieldCode,
                                        'sortOrder' => 10
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'create_brand_button' => [
                        'arguments' => [
                            'data' => [
                                'config' => [
                                    'title'             => __('New Brand'),
                                    'formElement'       => 'container',
                                    'additionalClasses' => 'admin__field-small',
                                    'componentType'     => 'container',
                                    'component'         => 'Magento_Ui/js/form/components/button',
                                    'template'          => 'ui/form/components/button/container',
                                    'actions'           => [
                                        [
                                            'targetName' => 'product_form.product_form.create_brand_modal',
                                            'actionName' => 'toggleModal'
                                        ],
                                        [
                                            'targetName' =>
                                                'product_form.product_form.create_brand_modal.create_brand',
                                            'actionName' => 'render'
                                        ],
                                        [
                                            'targetName' =>
                                                'product_form.product_form.create_brand_modal.create_brand',
                                            'actionName' => 'resetForm'
                                        ]
                                    ],
                                    'additionalForGroup' => true,
                                    'provider' => false,
                                    'source' => 'product_details',
                                    'displayArea' => 'insideGroup',
                                    'sortOrder' => 20,
                                ],
                            ],
                        ]
                    ]
                ]
            ]
        );

        return $meta;
    }
}

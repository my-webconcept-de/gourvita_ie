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

namespace Magezon\ShopByBrand\Ui\DataProvider\Brand\Form;

use Magezon\ShopByBrand\Api\Data\BrandInterface;
use Magezon\ShopByBrand\Api\Data\EavAttributeInterface;
use Magezon\ShopByBrand\Model\Brand;
use Magezon\Core\Model\Eav\Attribute\Backend\Image as ImageBackendModel;
use Magezon\ShopByBrand\Model\BrandFactory;
use Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory as BrandCollectionFactory;
use Magezon\ShopByBrand\Model\ResourceModel\Eav\Attribute as EavAttribute;
use Magento\Eav\Api\Data\AttributeInterface;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Type;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Ui\Component\Form\Field;
use Magento\Ui\DataProvider\EavValidationRules;
use Magento\Framework\UrlInterface;

/**
 * Class DataProvider
 *
 * @api
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class BrandDataProvider extends \Magezon\Core\Ui\DataProvider\Form\AbstractModifier
{

    /**
     * @var string
     */
    protected $requestScopeFieldName = 'store';

    /**
     * @var array
     */
    protected $loadedData;

    /**
     * EAV attribute properties to fetch from meta storage
     * @var array
     */
    protected $metaProperties = [
        'dataType'  => 'frontend_input',
        'visible'   => 'is_visible',
        'required'  => 'is_required',
        'label'     => 'frontend_label',
        'sortOrder' => 'sort_order',
        'notice'    => 'note',
        'default'   => 'default_value',
        'size'      => 'multiline_count',
    ];

    /**
     * Form element mapping
     *
     * @var array
     */
    protected $formElement = [
        'text'    => 'input',
        'boolean' => 'checkbox'
    ];

    /**
     * List of fields that should not be added into the form
     *
     * @var array
     */
    protected $ignoreFields = [
        'products_position'
    ];

    /**
     * @var EavValidationRules
     */
    protected $eavValidationRules;

    /**
     * @var \Magento\Framework\Registry
     */
    protected $registry;

    /**
     * @var \Magento\Framework\App\RequestInterface
     */
    protected $request;

    /**
     * @var Config
     */
    private $eavConfig;

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    /**
     * @var BrandFactory
     */
    private $brandFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    protected $collection;

    /**
     * @var UrlInterface
     */
    protected $urlBuilder;

    /**
     * @param string                                  $name                   
     * @param string                                  $primaryFieldName       
     * @param string                                  $requestFieldName       
     * @param EavValidationRules                      $eavValidationRules     
     * @param BrandCollectionFactory                  $brandCollectionFactory 
     * @param StoreManagerInterface                   $storeManager           
     * @param \Magento\Framework\Registry             $registry               
     * @param Config                                  $eavConfig              
     * @param \Magento\Framework\App\RequestInterface $request                
     * @param BrandFactory                            $brandFactory           
     * @param UrlInterface                            $urlBuilder             
     * @param array                                   $meta                   
     * @param array                                   $data                   
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        EavValidationRules $eavValidationRules,
        BrandCollectionFactory $brandCollectionFactory,
        StoreManagerInterface $storeManager,
        \Magento\Framework\Registry $registry,
        Config $eavConfig,
        \Magento\Framework\App\RequestInterface $request,
        BrandFactory $brandFactory,
        UrlInterface $urlBuilder,
        array $meta = [],
        array $data = []
    ) {
        $this->eavValidationRules = $eavValidationRules;
        $this->collection         = $brandCollectionFactory->create();
        $this->collection->addAttributeToSelect('*');
        $this->eavConfig          = $eavConfig;
        $this->registry           = $registry;
        $this->storeManager       = $storeManager;
        $this->request            = $request;
        $this->brandFactory       = $brandFactory;
        $this->urlBuilder         = $urlBuilder;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * @return array
     */
    public function getMeta()
    {
        $meta  = parent::getMeta();
        $meta  = $this->prepareMeta($meta);
        $brand = $this->getCurrentBrand();

        if ($brand) {
            $meta = $this->addUseDefaultValueCheckbox($brand, $meta);
        }
        $meta = $this->generatedUrlKey($meta);
        return $meta;
    }

    /**
     * @param Brand $brand
     * @param array $meta
     * @return array
     */
    private function addUseDefaultValueCheckbox(Brand $brand, array $meta)
    {
        /** @var EavAttributeInterface $attribute */
        foreach ($brand->getAttributes() as $attribute) {
            $attributeCode = $attribute->getAttributeCode();
            $canDisplayUseDefault = $attribute->getScope() != EavAttributeInterface::SCOPE_GLOBAL_TEXT
                && $brand->getId()
                && $brand->getStoreId();
            $attributePath = $this->getArrayManager()->findPath($attributeCode, $meta);

            if (!$attributePath
                || !$canDisplayUseDefault
            ) {
                continue;
            }

            $meta = $this->getArrayManager()->merge(
                [$attributePath, 'arguments/data/config'],
                $meta,
                [
                    'service' => [
                        'template' => 'ui/form/element/helper/service',
                    ],
                    'disabled' => !$this->getScopeOverriddenValue()->containsValue(
                        BrandInterface::class,
                        $brand,
                        $attributeCode,
                        $this->request->getParam($this->requestScopeFieldName, Store::DEFAULT_STORE_ID)
                    )
                ]
            );
        }

        return $meta;
    }

    /**
     * Prepare meta data
     *
     * @param array $meta
     * @return array
     */
    public function prepareMeta($meta)
    {
        $meta = array_replace_recursive($meta, $this->prepareFieldsMeta(
            $this->getFieldsMap(),
            $this->getAttributesMeta($this->eavConfig->getEntityType('shopbybrand_brand'))
        ));
        return $meta;
    }

    /**
     * Prepare fields meta based on xml declaration of form and fields metadata
     *
     * @param array $fieldsMap
     * @param array $fieldsMeta
     * @return array
     */
    private function prepareFieldsMeta($fieldsMap, $fieldsMeta)
    {
        $result = [];
        foreach ($fieldsMap as $fieldSet => $fields) {
            foreach ($fields as $field) {
                if (isset($fieldsMeta[$field])) {
                    $result[$fieldSet]['children'][$field]['arguments']['data']['config'] = $fieldsMeta[$field];
                }
            }
        }
        return $result;
    }

    /**
     * Get data
     *
     * @return array
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
        $brand = $this->getCurrentBrand();
        if ($brand) {
            $brandData = $brand->getData();
            $brandData = $this->filterFields($brandData);
            $brandData = $this->convertValues($brand, $brandData);

            $this->loadedData[$brand->getId()] = $brandData;
        }

        return $this->loadedData;
    }

    /**
     * Get attributes meta
     *
     * @param Type $entityType
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     * @SuppressWarnings(PHPMD.NPathComplexity)
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     */
    public function getAttributesMeta(Type $entityType)
    {
        $meta = [];
        $attributes = $entityType->getAttributeCollection();
        /* @var EavAttribute $attribute */
        foreach ($attributes as $attribute) {
            $code = $attribute->getAttributeCode();
            // use getDataUsingMethod, since some getters are defined and apply additional processing of returning value
            foreach ($this->metaProperties as $metaName => $origName) {
                $value = $attribute->getDataUsingMethod($origName);
                $meta[$code][$metaName] = $value;
                if ('frontend_input' === $origName) {
                    $meta[$code]['formElement'] = isset($this->formElement[$value])
                        ? $this->formElement[$value]
                        : $value;
                }
                if ($attribute->usesSource()) {
                    $meta[$code]['options'] = $attribute->getSource()->getAllOptions();
                }
            }

            $rules = $this->eavValidationRules->build($attribute, $meta[$code]);
            if (!empty($rules)) {
                $meta[$code]['validation'] = $rules;
            }

            $meta[$code]['scopeLabel']    = $this->getScopeLabel($attribute);
            $meta[$code]['componentType'] = Field::NAME;
            $meta[$code]['is_visible']    = 1;
            $meta[$code]['visible']       = 1;
        }

        $result = [];
        foreach ($meta as $key => $item) {
            $result[$key] = $item;
            $result[$key]['sortOrder'] = 0;
        }

        $result = $this->getDefaultMetaData($result);

        return $result;
    }

    /**
     * Add use default settings
     *
     * @param \Magezon\ShopByBrand\Model\Brand $brand
     * @param array $brandData
     * @return array
     */
    protected function addUseDefaultSettings($brand, $brandData)
    {
        if ($brand->getExistsStoreValueFlag('url_key') ||
            $brand->getStoreId() === Store::DEFAULT_STORE_ID
        ) {
            $brandData['use_default']['url_key'] = false;
        } else {
            $brandData['use_default']['url_key'] = true;
        }

        return $brandData;
    }

    /**
     * Get current brand
     *
     * @return Brand
     * @throws NoSuchEntityException
     */
    public function getCurrentBrand()
    {
        $brand = $this->registry->registry('brand');
        if ($brand) {
            return $brand;
        }
        $requestId = $this->request->getParam($this->requestFieldName);
        $requestScope = $this->request->getParam($this->requestScopeFieldName, Store::DEFAULT_STORE_ID);
        if ($requestId) {
            $brand = $this->brandFactory->create();
            $brand->setStoreId($requestScope);
            $brand->load($requestId);
            if (!$brand->getId()) {
                throw NoSuchEntityException::singleField('id', $requestId);
            }
        }
        return $brand;
    }

    /**
     * Retrieve label of attribute scope
     *
     * GLOBAL | WEBSITE | STORE
     *
     * @param EavAttribute $attribute
     * @return string
     */
    public function getScopeLabel(EavAttribute $attribute)
    {
        $html = '';
        if (!$attribute || $this->storeManager->isSingleStoreMode()
            || $attribute->getFrontendInput() === AttributeInterface::FRONTEND_INPUT
        ) {
            return $html;
        }
        if ($attribute->isScopeGlobal()) {
            $html .= __('[GLOBAL]');
        } elseif ($attribute->isScopeWebsite()) {
            $html .= __('[WEBSITE]');
        } elseif ($attribute->isScopeStore()) {
            $html .= __('[STORE VIEW]');
        }

        return $html;
    }

    /**
     * Filter fields
     *
     * @param array $brandData
     * @return array
     */
    protected function filterFields($brandData)
    {
        return array_diff_key($brandData, array_flip($this->ignoreFields));
    }

    /**
     * Converts brand image data to acceptable for rendering format
     *
     * @param \Magezon\ShopByBrand\Model\Brand $brand
     * @param array $brandData
     * @return array
     */
    private function convertValues($brand, $brandData)
    {
        foreach ($brand->getAttributes() as $attributeCode => $attribute) {
            if (!isset($brandData[$attributeCode])) {
                continue;
            }

            if ($attribute->getBackend() instanceof ImageBackendModel && !is_array($brandData[$attributeCode])) {
                $attributeTmp = $attributeCode . '_tmp';
                $fileName     = $brand->getData($attributeCode);
                if ($fileName && $this->getFileInfo()->isExist($fileName)) {
                    $fileName     = $brand->getData($attributeCode);
                    $stat         = $this->getFileInfo()->getStat($fileName);
                    $mime         = $this->getFileInfo()->getMimeType($fileName);
                    $data['name'] = $fileName;
                    $data['url']  = $this->getFileInfo()->getFileUrl($fileName);
                    $data['size'] = isset($stat) ? $stat['size'] : 0;
                    $data['type'] = $mime; 
                    $brandData[$attributeTmp] = $data;
                } else {
                    unset($brandData[$attributeTmp]);
                }
            }
        }
        return $brandData;
    }

    /**
     * Brand's fields default values
     *
     * @param array $result
     * @return array
     */
    public function getDefaultMetaData($result)
    {
        $result['parent']['default'] = (int)$this->request->getParam('parent');

        return $result;
    }

    /**
     * @return array
     */
    protected function getFieldsMap()
    {
        return [
            'general' => [
                'is_active',
                'name',
                'url_key',
                'include_in_sidebar',
                'category_ids',
                'logo',
                'image',
                'page_layout',
                'position',
                'is_featured',
                'include_in_menu'
            ],
            'content' => [
                'short_description',
                'description'
            ],
            'assign_products' => [
                ],
            'sold_items' => [
                ],
            'search_engine_optimization' => [
                'meta_title',
                'meta_keywords',
                'meta_description'
            ]
        ];
    }

    /**
     * Create slide-out panel for new category creation
     *
     * @param array $meta
     * @return array
     * @since 101.0.0
     */
    protected function createNewCategoryModal(array $meta)
    {

        return $this->getArrayManager()->set(
            'create_category_modal',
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
                                'state' => '!index=create_category:responseStatus'
                            ],
                        ],
                    ],
                ],
                'children' => [
                    'create_category' => [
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
                                            'handle'  => 'shopbybrand_category_create',
                                            'store'   => $this->getCurrentBrand()->getStoreId(),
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
     * Add links for fields depends of product name
     *
     * @param array $meta
     * @return array
     */
    protected function generatedUrlKey($meta, $urlKey = 'url_key', $name = 'name')
    {
        $listenerPath  = $this->getArrayManager()->findPath($urlKey, $meta, null, 'children');
        $importsConfig = [
            'mask'        => '{{name}}',
            'component'   => 'Magezon_Core/js/components/generated-urlkey',
            'allowImport' => !$this->getCurrentBrand()->getId(),
            'elementTmpl' => 'ui/form/element/input'
        ];

        $meta       = $this->getArrayManager()->merge($listenerPath . static::META_CONFIG_PATH, $meta, $importsConfig);
        $urlKeyPath = $this->getArrayManager()->findPath($urlKey, $meta, null, 'children');

        $meta = $this->getArrayManager()->merge(
            $urlKeyPath . static::META_CONFIG_PATH,
            $meta,
            [
                'autoImportIfEmpty' => true
            ]
        );

        $namePath = $this->getArrayManager()->findPath($name, $meta, null, 'children');

        return $this->getArrayManager()->merge(
            $namePath . static::META_CONFIG_PATH,
            $meta,
            [
                'valueUpdate' => 'keyup'
            ]
        );
    }
}

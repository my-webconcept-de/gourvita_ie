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

namespace Magezon\ShopByBrand\Controller\Adminhtml\Category;

use Magento\Store\Model\StoreManagerInterface;

class Save extends \Magezon\ShopByBrand\Controller\Adminhtml\Category
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = 'Magezon_ShopByBrand::category_save';

    /**
     * The list of inputs that need to convert from string to boolean
     * @var array
     */
    protected $stringToBoolInputs = [
        'is_active', 'is_featured'
    ];

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    /**
     * @param \Magento\Backend\App\Action\Context            $context      
     * @param \Magento\Framework\Stdlib\DateTime\Filter\Date $dateFilter   
     * @param StoreManagerInterface                          $storeManager 
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Stdlib\DateTime\Filter\Date $dateFilter,
        StoreManagerInterface $storeManager
    ) {
        parent::__construct($context, $dateFilter);
        $this->storeManager = $storeManager;
    }

    /**
     * Category save
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $redirectBack   = $this->getRequest()->getParam('back', false);

        $category = $this->_initCategory();

        if (!$category) {
            return $resultRedirect->setPath('shopbybrand/*/', ['_current' => true, 'id' => null]);
        }

        $categoryPostData = $this->getRequest()->getPostValue();
        $categoryPostData = $this->stringToBoolConverting($categoryPostData);
        $categoryPostData = $this->dateTimePreprocessing($category, $categoryPostData);
        $storeId          = isset($categoryPostData['store_id']) ? $categoryPostData['store_id'] : null;
        $store            = $this->storeManager->getStore($storeId);
        $this->storeManager->setCurrentStore($store->getCode());


        if ($categoryPostData) {
            $category->addData($categoryPostData);

            /**
             * Process "Use Config Settings" checkboxes
             */
            $useConfig = [];
            if (isset($categoryPostData['use_config']) && !empty($categoryPostData['use_config'])) {
                foreach ($categoryPostData['use_config'] as $attributeCode => $attributeValue) {
                    if ($attributeValue) {
                        $useConfig[] = $attributeCode;
                        $category->setData($attributeCode, null);
                    }
                }
            }

            $category->setAttributeSetId($category->getDefaultAttributeSetId());

            if (isset($categoryPostData['category_brands'])
                && is_string($categoryPostData['category_brands'])
                && !$category->getBrandsReadonly()
            ) {
                $brands = json_decode($categoryPostData['category_brands'], true);
                $category->setPostedBrands($brands);
                $categoryPostData['selected_brands'] = $brands;
            }

            $this->_eventManager->dispatch(
                'shopbybrand_category_prepare_save',
                ['category' => $category, 'request' => $this->getRequest()]
            );

            /**
             * Check "Use Default Value" checkboxes values
             */
            if (isset($categoryPostData['use_default']) && !empty($categoryPostData['use_default'])) {
                foreach ($categoryPostData['use_default'] as $attributeCode => $attributeValue) {
                    if ($attributeValue) {
                        $category->setData($attributeCode, null);
                    }
                }
            }

            /**
             * Proceed with $_POST['use_config']
             * set into category model for processing through validation
             */
            $category->setData('use_post_data_config', $useConfig);

            try {
                $categoryResource = $category->getResource();

                $validate = $category->validate();
                if ($validate !== true) {
                    foreach ($validate as $code => $error) {
                        if ($error === true) {
                            $attribute = $categoryResource->getAttribute($code)->getFrontend()->getLabel();
                            throw new \Magento\Framework\Exception\LocalizedException(
                                __('Attribute "%1" is required.', $attribute)
                            );
                        } else {
                            throw new \Exception($error);
                        }
                    }
                }

                $category->unsetData('use_post_data_config');
                $category->save();

                $this->messageManager->addSuccessMessage(__('You saved the category.'));

                if ($redirectBack === 'duplicate') {
                    $duplicate = $this->_objectManager->create(\Magezon\ShopByBrand\Model\Category::class);
                    $duplicate->setData($category->getData());
                    $urlKey = $duplicate->getUrlKey();
                    $urlKey = preg_match('/(.*)-(\d+)$/', $urlKey, $matches)
                        ? $matches[1] . '-' . ($matches[2] + 1)
                        : $urlKey . '-1';
                    $duplicate->setUrlKey($urlKey);
                    $duplicate->setCreatedAt(null);
                    $duplicate->setUpdatedAt(null);
                    $duplicate->setId(null);
                    $duplicate->setStoreId(\Magento\Store\Model\Store::DEFAULT_STORE_ID);

                    $newCategory = $duplicate->save();
                    $this->messageManager->addSuccessMessage(__('You duplicated the category.'));
                }

            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $this->messageManager->addErrorMessage(__($e->getMessage()));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e);
                $this->_getSession()->setCategoryData($categoryPostData);
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Something went wrong while saving the category.'));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e);
                $this->_getSession()->setCategoryData($categoryPostData);
            }
        }

        if ($redirectBack === 'new') {
            $resultRedirect->setPath(
                'shopbybrand/*/new'
            );
        } elseif ($redirectBack === 'duplicate' && isset($newCategory)) {
            $resultRedirect->setPath(
                'shopbybrand/*/edit',
                ['id' => $newCategory->getEntityId(), 'back' => null, '_current' => true, 'store' => $storeId]
            );
        } elseif ($redirectBack) {
            $resultRedirect->setPath(
                'shopbybrand/*/edit',
                ['id' => $category->getId(), '_current' => true, 'store' => $storeId]
            );
        } else {
            $resultRedirect->setPath('shopbybrand/*/', ['store' => $storeId]);
        }
        return $resultRedirect;
    }

    /**
     * Converting inputs from string to boolean
     *
     * @param array $data
     * @param array $stringToBoolInputs
     *
     * @return array
     */
    public function stringToBoolConverting($data, $stringToBoolInputs = null)
    {
        if (null === $stringToBoolInputs) {
            $stringToBoolInputs = $this->stringToBoolInputs;
        }
        foreach ($stringToBoolInputs as $key => $value) {
            if (is_array($value)) {
                if (isset($data[$key])) {
                    $data[$key] = $this->stringToBoolConverting($data[$key], $value);
                }
            } else {
                if (isset($data[$value])) {
                    if ($data[$value] === 'true') {
                        $data[$value] = true;
                    }
                    if ($data[$value] === 'false') {
                        $data[$value] = false;
                    }
                }
            }
        }
        return $data;
    }
}

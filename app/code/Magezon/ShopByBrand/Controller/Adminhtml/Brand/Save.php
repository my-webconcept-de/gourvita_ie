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

namespace Magezon\ShopByBrand\Controller\Adminhtml\Brand;

use Magento\Store\Model\StoreManagerInterface;

class Save extends \Magezon\ShopByBrand\Controller\Adminhtml\Brand
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = 'Magezon_ShopByBrand::brand_save';

    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $resultJsonFactory;

    /**
     * @var \Magento\Framework\View\LayoutFactory
     */
    protected $layoutFactory;

    /**
     * The list of inputs that need to convert from string to boolean
     * @var array
     */
    protected $stringToBoolInputs = [
        'is_active', 'include_in_menu', 'is_featured'
    ];

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    /**
     * @var \Magento\Framework\App\CacheInterface
     */
    protected $_cache;

    /**
     * @param \Magento\Backend\App\Action\Context              $context           
     * @param \Magento\Framework\Stdlib\DateTime\Filter\Date   $dateFilter        
     * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory 
     * @param \Magento\Framework\View\LayoutFactory            $layoutFactory     
     * @param StoreManagerInterface                            $storeManager      
     * @param \Magento\Framework\App\CacheInterface            $cache             
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Stdlib\DateTime\Filter\Date $dateFilter,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        \Magento\Framework\View\LayoutFactory $layoutFactory,
        StoreManagerInterface $storeManager,
        \Magento\Framework\App\CacheInterface $cache
    ) {
        parent::__construct($context, $dateFilter);
        $this->resultJsonFactory = $resultJsonFactory;
        $this->layoutFactory     = $layoutFactory;
        $this->storeManager      = $storeManager;
        $this->_cache            = $cache;
    }

    /**
     * Brand save
     *
     * @return \Magento\Framework\Controller\ResultInterface
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $redirectBack   = $this->getRequest()->getParam('back', false);

        $brand = $this->_initBrand();

        if (!$brand) {
            return $resultRedirect->setPath('shopbybrand/*/', ['_current' => true, 'id' => null]);
        }

        $brandPostData = $this->getRequest()->getPostValue();
        $isNewBrand    = !isset($brandPostData['entity_id']);
        $brandPostData = $this->stringToBoolConverting($brandPostData);
        //$brandPostData = $this->dateTimePreprocessing($brand, $brandPostData);
        $storeId       = isset($brandPostData['store_id']) ? $brandPostData['store_id'] : null;
        $store         = $this->storeManager->getStore($storeId);
        $this->storeManager->setCurrentStore($store->getCode());

        if ($brandPostData) {
            if (!isset($brandPostData['category_ids'])) {
                $brandPostData['category_ids'] = [];
            }

            $brand->addData($brandPostData);

            /**
             * Process "Use Config Settings" checkboxes
             */
            $useConfig = [];
            if (isset($brandPostData['use_config']) && !empty($brandPostData['use_config'])) {
                foreach ($brandPostData['use_config'] as $attributeCode => $attributeValue) {
                    if ($attributeValue) {
                        $useConfig[] = $attributeCode;
                        $brand->setData($attributeCode, null);
                    }
                }
            }

            $brand->setAttributeSetId($brand->getDefaultAttributeSetId());

            if (isset($brandPostData['brand_products'])
                && is_string($brandPostData['brand_products'])
                && !$brand->getProductsReadonly()
            ) {
                $products = json_decode($brandPostData['brand_products'], true);
                $brand->setPostedProducts($products);
                $brandPostData['selected_products'] = $products;
            }

            $this->_eventManager->dispatch(
                'shopbybrand_brand_prepare_save',
                ['brand' => $brand, 'request' => $this->getRequest()]
            );

            /**
             * Check "Use Default Value" checkboxes values
             */
            if (isset($brandPostData['use_default']) && !empty($brandPostData['use_default'])) {
                foreach ($brandPostData['use_default'] as $attributeCode => $attributeValue) {
                    if ($attributeValue) {
                        $brand->setData($attributeCode, null);
                    }
                }
            }

            /**
             * Proceed with $_POST['use_config']
             * set into brand model for processing through validation
             */
            $brand->setData('use_post_data_config', $useConfig);

            try { 
                $brandResource = $brand->getResource();

                $validate = $brand->validate();
                if ($validate !== true) {
                    foreach ($validate as $code => $error) {
                        if ($error === true) {
                            $attribute = $brandResource->getAttribute($code)->getFrontend()->getLabel();
                            throw new \Magento\Framework\Exception\LocalizedException(
                                __('Attribute "%1" is required.', $attribute)
                            );
                        } else {
                            throw new \Exception($error);
                        }
                    }
                }

                $brand->unsetData('use_post_data_config');
                $brand->save();
                $this->messageManager->addSuccessMessage(__('You saved the brand.'));

                if ($redirectBack === 'save_and_duplicate') {
                    $duplicate = $this->_objectManager->create(\Magezon\ShopByBrand\Model\Brand::class);
                    $duplicate->setData($brand->getData());
                    $urlKey = $duplicate->getUrlKey();
                    $urlKey = preg_match('/(.*)-(\d+)$/', $urlKey, $matches)
                        ? $matches[1] . '-' . ($matches[2] + 1)
                        : $urlKey . '-1';
                    $duplicate->setUrlKey($urlKey);
                    $duplicate->setCreatedAt(null);
                    $duplicate->setUpdatedAt(null);
                    $duplicate->setId(null);
                    $duplicate->setStoreId(\Magento\Store\Model\Store::DEFAULT_STORE_ID);

                    $newBrand = $duplicate->save();
                    $this->messageManager->addSuccessMessage(__('You duplicated the brand.'));
                }

            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $this->messageManager->addErrorMessage(__($e->getMessage()));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e);
                $this->_getSession()->setBrandData($brandPostData);
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__($e->getMessage()));
                $this->messageManager->addErrorMessage(__('Something went wrong while saving the brand.'));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e);
                $this->_getSession()->setBrandData($brandPostData);
            }
        }

        $hasError = (bool)$this->messageManager->getMessages()->getCountByType(
            \Magento\Framework\Message\MessageInterface::TYPE_ERROR
        );

        if ($this->getRequest()->getPost('return_session_messages_only')) {
            if (!$hasError) {
               $this->_cache->remove(\Magezon\ShopByBrand\Ui\Component\Product\Form\Brands\Options::BRAND_OPTION_ID);
            }

            $brand->load($brand->getId());
            // to obtain truncated brand name
            /** @var $block \Magento\Framework\View\Element\Messages */
            $block = $this->layoutFactory->create()->getMessagesBlock();
            $block->setMessages($this->messageManager->getMessages(true));

            /** @var \Magento\Framework\Controller\Result\Json $resultJson */
            $resultJson = $this->resultJsonFactory->create();
            return $resultJson->setData(
                [
                    'messages' => $block->getGroupedHtml(),
                    'error'    => $hasError,
                    'brand'    => $brand->getId() ? $brand->toArray() : $brandPostData
                ]
            );
        }

        if ($redirectBack === 'save_and_new') {
            $resultRedirect->setPath(
                'shopbybrand/*/new'
            );
        } elseif ($redirectBack === 'save_and_duplicate' && isset($newBrand)) {
            $resultRedirect->setPath(
                'shopbybrand/*/edit',
                ['id' => $newBrand->getEntityId(), 'back' => null, '_current' => true, 'store' => $storeId]
            );
        } elseif ($redirectBack === 'save_and_close') {
            $resultRedirect->setPath('*/*/', ['store' => $storeId]);
        } elseif ($redirectBack) {
            $resultRedirect->setPath(
                'shopbybrand/*/edit',
                ['id' => $brand->getId(), '_current' => true, 'store' => $storeId]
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

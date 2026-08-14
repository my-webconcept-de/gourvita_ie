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

use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use Magezon\ShopByBrand\Api\Data\BrandInterface;

class InlineEdit extends \Magento\Backend\App\Action
{
    /**
     * Authorization level of a basic admin session
     */
    const ADMIN_RESOURCE = 'Magezon_ShopByBrand::brand_save';

    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $jsonFactory;

    /**
     * @param Context $context
     * @param JsonFactory $jsonFactory
     */
    public function __construct(
        Context $context,
        JsonFactory $jsonFactory
    ) {
        parent::__construct($context);
        $this->jsonFactory = $jsonFactory;
    }

    /**
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        /** @var \Magento\Framework\Controller\Result\Json $resultJson */
        $resultJson = $this->jsonFactory->create();
        $error      = false;
        $messages   = [];

        $postItems = $this->getRequest()->getParam('items', []);
        if (!($this->getRequest()->getParam('isAjax') && count($postItems))) {
            return $resultJson->setData([
                'messages' => [__('Please correct the data sent.')],
                'error' => true,
            ]);
        }

        foreach (array_keys($postItems) as $brandId) {
            /** @var \Magezon\ShopByBrand\Model\Brand $brand */
            $brand = $this->_objectManager->create(\Magezon\ShopByBrand\Model\Brand::class);
            try {
                $brand->load($brandId);

                $brandData = $postItems[$brandId];
                $extendedBrandData = $brand->getData();
                $this->setShopByBrandBrandData($brand, $extendedBrandData, $brandData); 
                
                if (isset($postItems[$brandId]['store_id'])) {
                    $brand->setStoreId((int) $postItems[$brandId]['store_id']);
                } else {
                    $brand->setStoreId(\Magento\Store\Model\Store::DEFAULT_STORE_ID);
                }
                $brand->save();
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $messages[] = $this->getErrorWithBrandId($brand, $e->getMessage());
                $error = true;
            } catch (\RuntimeException $e) {
                $messages[] = $this->getErrorWithBrandId($brand, $e->getMessage());
                $error = true;
            } catch (\Exception $e) {
                $messages[] = $this->getErrorWithBrandId(
                    $brand,
                    __('Something went wrong while saving the brand.')
                );
                $error = true;
            }
        }

        return $resultJson->setData([
            'messages' => $messages,
            'error' => $error
        ]);
    }

    /**
     * Add brand title to error message
     *
     * @param BrandInterface $brand
     * @param string $errorText
     * @return string
     */
    protected function getErrorWithBrandId($brand, $errorText)
    {
        return '[Brand ID: ' . $brand->getId() . '] ' . $errorText;
    }

    /**
     * Set shopbybrand brand data
     *
     * @param \Magezon\ShopByBrand\Model\Brand $brand
     * @param array $extendedBrandData
     * @param array $brandData
     * @return $this
     */
    public function setShopByBrandBrandData(\Magezon\ShopByBrand\Model\Brand $brand, array $extendedBrandData, array $brandData)
    {
        $brand->setData(array_merge($brand->getData(), $extendedBrandData, $brandData));
        return $this;
    }
}

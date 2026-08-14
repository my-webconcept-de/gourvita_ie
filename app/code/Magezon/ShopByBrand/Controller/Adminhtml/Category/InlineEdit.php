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

use Magento\Backend\App\Action\Context;
use Magezon\ShopByBrand\Api\CategoryRepositoryInterface as CategoryRepository;
use Magento\Framework\Controller\Result\JsonFactory;
use Magezon\ShopByBrand\Api\Data\CategoryInterface;

class InlineEdit extends \Magento\Backend\App\Action
{
    /**
     * Authorization level of a basic admin session
     */
    const ADMIN_RESOURCE = 'Magezon_ShopByBrand::category_save';

    /**
     * @var \Magezon\ShopByBrand\Api\CategoryRepositoryInterface
     */
    protected $categoryRepository;

    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $jsonFactory;

    /**
     * @param Context $context
     * @param CategoryRepository $categoryRepository
     * @param JsonFactory $jsonFactory
     */
    public function __construct(
        Context $context,
        CategoryRepository $categoryRepository,
        JsonFactory $jsonFactory
    ) {
        parent::__construct($context);
        $this->categoryRepository = $categoryRepository;
        $this->jsonFactory        = $jsonFactory;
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

        foreach (array_keys($postItems) as $categoryId) {
            /** @var \Magezon\ShopByBrand\Model\Category $category */
            $category = $this->_objectManager->create(\Magezon\ShopByBrand\Model\Category::class);
            try {
                $category->load($categoryId);

                $categoryData         = $postItems[$categoryId];
                $extendedCategoryData = $category->getData();
                $this->setShopByBrandCategoryData($category, $extendedCategoryData, $categoryData); 
                
                if (isset($postItems[$categoryId]['store_id'])) {
                    $category->setStoreId((int) $postItems[$categoryId]['store_id']);
                } else {
                    $category->setStoreId(\Magento\Store\Model\Store::DEFAULT_STORE_ID);
                }
                $category->save();
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $messages[] = $this->getErrorWithCategoryId($category, $e->getMessage());
                $error = true;
            } catch (\RuntimeException $e) {
                $messages[] = $this->getErrorWithCategoryId($category, $e->getMessage());
                $error = true;
            } catch (\Exception $e) {
                $messages[] = $this->getErrorWithCategoryId(
                    $category,
                    __('Something went wrong while saving the category.')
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
     * Add category title to error message
     *
     * @param CategoryInterface $category
     * @param string $errorText
     * @return string
     */
    protected function getErrorWithCategoryId($category, $errorText)
    {
        return '[Category ID: ' . $category->getId() . '] ' . $errorText;
    }

    /**
     * Set shopbybrand category data
     *
     * @param \Magezon\ShopByBrand\Model\Category $category
     * @param array $extendedCategoryData
     * @param array $categoryData
     * @return $this
     */
    public function setShopByBrandCategoryData(\Magezon\ShopByBrand\Model\Category $category, array $extendedCategoryData, array $categoryData)
    {
        $category->setData(array_merge($category->getData(), $extendedCategoryData, $categoryData));
        return $this;
    }
}

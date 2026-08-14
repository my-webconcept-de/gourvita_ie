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

namespace Magezon\ShopByBrand\Model;

use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\StateException;
use Magezon\ShopByBrand\Api\Data\CategoryInterface;
use Magezon\Core\Framework\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface;

class CategoryRepository implements \Magezon\ShopByBrand\Api\CategoryRepositoryInterface
{
    /**
     * @var Category[]
     */
    protected $instances = [];

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var \Magezon\ShopByBrand\Model\CategoryFactory
     */
    protected $categoryFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory
     */
    protected $categoryCollectionFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Category
     */
    protected $categoryResource;

    /**
     * @var \Magezon\ShopByBrand\Api\Data\CategorySearchResultsInterfaceFactory
     */
    protected $categorySearchResultsFactory;

    /**
     * @var \Magezon\Core\Helper\Api
     */
    protected $apiHelper;

    /**
     * @var JoinProcessorInterface
     */
    protected $extensionAttributesJoinProcessor;

    /**
     * @var \Magento\Framework\Api\ExtensibleDataObjectConverter
     */
    private $extensibleDataObjectConverter;

    /**
     * @var CollectionProcessorInterface
     */
    private $collectionProcessor;

    /**
     * @param \Magento\Store\Model\StoreManagerInterface                          $storeManager                     
     * @param \Magezon\ShopByBrand\Model\CategoryFactory                          $categoryFactory                  
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory        
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Category                   $categoryResource                 
     * @param \Magezon\ShopByBrand\Api\Data\CategorySearchResultsInterfaceFactory $categorySearchResultsFactory     
     * @param \Magezon\Core\Helper\Api                                            $apiHelper                        
     * @param JoinProcessorInterface                                              $extensionAttributesJoinProcessor 
     * @param CollectionProcessorInterface|null                                   $collectionProcessor              
     */
    public function __construct(
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magezon\ShopByBrand\Model\CategoryFactory $categoryFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\Category $categoryResource,
        \Magezon\ShopByBrand\Api\Data\CategorySearchResultsInterfaceFactory $categorySearchResultsFactory,
        \Magezon\Core\Helper\Api $apiHelper,
        JoinProcessorInterface $extensionAttributesJoinProcessor,
        CollectionProcessorInterface $collectionProcessor = null
    ) {
        $this->storeManager                     = $storeManager;
        $this->categoryFactory                  = $categoryFactory;
        $this->categoryCollectionFactory        = $categoryCollectionFactory;
        $this->categoryResource                 = $categoryResource;
        $this->categorySearchResultsFactory     = $categorySearchResultsFactory;
        $this->apiHelper                        = $apiHelper;
        $this->extensionAttributesJoinProcessor = $extensionAttributesJoinProcessor;
        $this->collectionProcessor              = $collectionProcessor ?: $this->getCollectionProcessor();
    }

    /**
     * Save category.
     *
     * @param \Magezon\ShopByBrand\Api\Data\CategoryInterface $category
     * @return \Magezon\ShopByBrand\Api\Data\CategoryInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(\Magezon\ShopByBrand\Api\Data\CategoryInterface $category)
    {
        $fileContent = $category->getImageContent();
        $storeId     = $category->getStoreId();
        if (!$storeId) {
            $storeId = (int) $this->storeManager->getStore()->getId();
        }
        $existingData['store_id'] = $storeId;
        $existingData = $this->getExtensibleDataObjectConverter()->toNestedArray($category, [], \Magezon\ShopByBrand\Api\Data\CategoryInterface::class);

        if ($category->getId()) {
            $category = $this->get($category->getId(), $storeId);
            $existingData = $this->processImage('image', $existingData);

            $oldData = $category->getData();
            foreach ($oldData as $k => $v) {
                if ($k == 'entity_id') continue;
                $category->setData($k, null);
            }
            foreach ($existingData as $k => $v) {
                $category->setData($k, $v);
            }
        } else {
            $category->addData($existingData);    
        }
        if ($fileContent) {
            $image = $this->apiHelper->imagePreprocessing($fileContent, 'shopbybrand/category', true);
            $category->setImage($image);
        }

        try {
            $this->validateCategory($category);
            $this->categoryResource->save($category);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(
                __(
                    'Could not save category: %1',
                    $e->getMessage()
                ),
                $e
            );
        }
        unset($this->instances[$category->getId()]);
        return $this->get($category->getId(), $storeId);
    }

    /**
     * Retrieve category.
     *
     * @param int $categoryId
     * @param int $storeId
     * @return \Magezon\ShopByBrand\Api\Data\CategoryInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($categoryId, $storeId = null)
    {
        $cacheKey = null !== $storeId ? $storeId : 'all';
        if (!isset($this->instances[$categoryId][$cacheKey])) {
            /** @var Category $category */
            $category = $this->categoryFactory->create();
            if (null !== $storeId) {
                $category->setStoreId($storeId);
            }
            $category->load($categoryId);

            if (!$category->getId()) {
                throw NoSuchEntityException::singleField('id', $categoryId);
            }
            $this->instances[$categoryId][$cacheKey] = $category;
        }
        return $this->instances[$categoryId][$cacheKey];
    }

    /**
     * Delete category.
     *
     * @param \Magezon\ShopByBrand\Api\Data\CategoryInterface $category
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(\Magezon\ShopByBrand\Api\Data\CategoryInterface $category)
    {
        try {
            $categoryId = $category->getId();
            $this->categoryResource->delete($category);
        } catch (\Exception $e) {
            throw new StateException(
                __(
                    'Cannot delete category with id %1',
                    $category->getId()
                ),
                $e
            );
        }
        unset($this->instances[$categoryId]);
        return true;
    }

    /**
     * Delete category by id
     * 
     * @param  int $categoryId
     * @return boolean
     * @throws \Exception
     */
    public function deleteById($categoryId)
    {
        $category = $this->get($categoryId);
        return  $this->delete($category);
    }

    /**
     * Validate category process
     *
     * @param  Category $category
     * @return void
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    protected function validateCategory(Category $category)
    {
        $validate = $category->validate();
        if ($validate !== true) {
            foreach ($validate as $code => $error) {
                if ($error === true) {
                    $attribute = $this->categoryResource->getAttribute($code)->getFrontend()->getLabel();
                    throw new \Magento\Framework\Exception\LocalizedException(
                        __('Attribute "%1" is required.', $attribute)
                    );
                } else {
                    throw new \Magento\Framework\Exception\LocalizedException(__($error));
                }
            }
        }
    }

    /**
     * @return \Magento\Framework\Api\ExtensibleDataObjectConverter
     */
    private function getExtensibleDataObjectConverter()
    {
        if ($this->extensibleDataObjectConverter === null) {
            $this->extensibleDataObjectConverter = \Magento\Framework\App\ObjectManager::getInstance()
                ->get(\Magento\Framework\Api\ExtensibleDataObjectConverter::class);
        }
        return $this->extensibleDataObjectConverter;
    }

    /**
     * Retrieve categories matching the specified searchCriteria.
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Magezon\ShopByBrand\Api\Data\CategorySearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria)
    {
        /** @var Collection $collection */
        $collection = $this->categoryCollectionFactory->create();
        $this->extensionAttributesJoinProcessor->process($collection);

        $this->collectionProcessor->process($searchCriteria, $collection);

        $items = [];
        foreach ($collection->getAllIds() as $id) {
            $items[] = $this->get($id);
        }

        /** @var CategorySearchResultsInterface $searchResult */
        $searchResult = $this->categorySearchResultsFactory->create();
        $searchResult->setSearchCriteria($searchCriteria);
        $searchResult->setItems($items);
        $searchResult->setTotalCount($collection->getSize());
        return $searchResult;
    }

    /**
     * Retrieve collection processor
     *
     * @return CollectionProcessorInterface
     */
    private function getCollectionProcessor()
    {
        if (!$this->collectionProcessor) {
            $this->collectionProcessor = \Magento\Framework\App\ObjectManager::getInstance()->get(
                'Magento\Eav\Model\Api\SearchCriteria\CollectionProcessor'
            );
        }
        return $this->collectionProcessor;
    }

    /**
     * @param  string $imageId
     * @param  array $data
     * @return array
     */
    public function processImage($imageId, $data)
    {
        if (isset($data['image']) && is_array($data['image'])) {
            if (!empty($data['image']['delete'])) {
                $data['image'] = null;
            } else {
                if (isset($data['image'][0]['name']) && isset($data['image'][0]['tmp_name'])) {
                    $data['image'] = $data['image'][0]['name'];
                } else {
                    unset($data['image']);
                }
            }
        }
        return $data;
    }
}

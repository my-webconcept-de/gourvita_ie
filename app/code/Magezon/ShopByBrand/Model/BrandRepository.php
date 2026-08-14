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
use Magezon\ShopByBrand\Api\Data\BrandInterface;
use Magezon\Core\Framework\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface;

class BrandRepository implements \Magezon\ShopByBrand\Api\BrandRepositoryInterface
{
    /**
     * @var Brand[]
     */
    protected $instances = [];

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var \Magezon\ShopByBrand\Model\BrandFactory
     */
    protected $brandFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand
     */
    protected $brandResource;

    /**
     * @var \Magezon\ShopByBrand\Api\Data\BrandSearchResultsInterfaceFactory
     */
    protected $brandSearchResultsFactory;

    /**
     * @var \Magezon\Core\Helper\Api
     */
    protected $apiHelper;

    /**
     * @var JoinProcessorInterface
     */
    protected $extensionAttributesJoinProcessor;

    /**
     * @var \Magento\Framework\EntityManager\MetadataPool
     */
    protected $metadataPool;

    /**
     * @var \Magento\Framework\Api\ExtensibleDataObjectConverter
     */
    private $extensibleDataObjectConverter;

    /**
     * @var CollectionProcessorInterface
     */
    private $collectionProcessor;

    /**
     * @param \Magento\Store\Model\StoreManagerInterface                       $storeManager                     
     * @param \Magezon\ShopByBrand\Model\BrandFactory                          $brandFactory                     
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory           
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand                   $brandResource                    
     * @param \Magezon\ShopByBrand\Api\Data\BrandSearchResultsInterfaceFactory $brandSearchResultsFactory        
     * @param \Magezon\Core\Helper\Api                                         $apiHelper                        
     * @param JoinProcessorInterface                                           $extensionAttributesJoinProcessor 
     * @param CollectionProcessorInterface|null                                $collectionProcessor              
     */
    public function __construct(
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magezon\ShopByBrand\Model\BrandFactory $brandFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand $brandResource,
        \Magezon\ShopByBrand\Api\Data\BrandSearchResultsInterfaceFactory $brandSearchResultsFactory,
        \Magezon\Core\Helper\Api $apiHelper,
        JoinProcessorInterface $extensionAttributesJoinProcessor,
        CollectionProcessorInterface $collectionProcessor = null
    ) {
        $this->storeManager                     = $storeManager;
        $this->brandFactory                     = $brandFactory;
        $this->brandCollectionFactory           = $brandCollectionFactory;
        $this->brandResource                    = $brandResource;
        $this->brandSearchResultsFactory        = $brandSearchResultsFactory;
        $this->apiHelper                        = $apiHelper;
        $this->extensionAttributesJoinProcessor = $extensionAttributesJoinProcessor;
        $this->collectionProcessor              = $collectionProcessor ?: $this->getCollectionProcessor();
    }

    /**
     * Save brand.
     *
     * @param \Magezon\ShopByBrand\Api\Data\BrandInterface $brand
     * @return \Magezon\ShopByBrand\Api\Data\BrandInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(\Magezon\ShopByBrand\Api\Data\BrandInterface $brand)
    {
        $fileContent = $brand->getImageContent();
        $storeId     = $brand->getStoreId();
        if (!$storeId) {
            $storeId = (int) $this->storeManager->getStore()->getId();
        }
        $existingData             = $this->getExtensibleDataObjectConverter()->toNestedArray($brand, [], \Magezon\ShopByBrand\Api\Data\BrandInterface::class);
        $existingData['store_id'] = $storeId;

        if ($brand->getId()) {
            $metadata = $this->getMetadataPool()->getMetadata(
                BrandInterface::class
            );

            $brand = $this->get($brand->getId(), $storeId);
            $existingData = $this->processImage('image', $existingData);
            $existingData = $this->processImage('logo', $existingData);

            $oldData = $brand->getData();
            foreach ($oldData as $k => $v) {
                if ($k == 'entity_id') continue;
                $brand->setData($k, null);
            }
            foreach ($existingData as $k => $v) {
                $brand->setData($k, $v);
            }
        } else {
            $brand->addData($existingData);    
        }
        if ($fileContent) {
            $image = $this->apiHelper->imagePreprocessing($fileContent, 'shopbybrand/brand', true);
            $brand->setImage($image);
        }

        try {
            $this->validateBrand($brand);
            $this->brandResource->save($brand);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(
                __(
                    'Could not save brand: %1',
                    $e->getMessage()
                ),
                $e
            );
        }
        unset($this->instances[$brand->getId()]);
        return $this->get($brand->getId(), $storeId);
    }

    /**
     * Retrieve brand.
     *
     * @param int $brandId
     * @param int $storeId
     * @return \Magezon\ShopByBrand\Api\Data\BrandInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($brandId, $storeId = null)
    {
        $cacheKey = null !== $storeId ? $storeId : 'all';
        if (!isset($this->instances[$brandId][$cacheKey])) {
            /** @var Brand $brand */
            $brand = $this->brandFactory->create();
            if (null !== $storeId) {
                $brand->setStoreId($storeId);
            }
            $brand->load($brandId);

            if (!$brand->getId()) {
                throw NoSuchEntityException::singleField('id', $brandId);
            }
            $this->instances[$brandId][$cacheKey] = $brand;
        }
        return $this->instances[$brandId][$cacheKey];
    }

    /**
     * Delete brand.
     *
     * @param \Magezon\ShopByBrand\Api\Data\BrandInterface $brand
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(\Magezon\ShopByBrand\Api\Data\BrandInterface $brand)
    {
        try {
            $brandId = $brand->getId();
            $this->brandResource->delete($brand);
        } catch (\Exception $e) {
            throw new StateException(
                __(
                    'Cannot delete brand with id %1',
                    $brand->getId()
                ),
                $e
            );
        }
        unset($this->instances[$brandId]);
        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function deleteById($brandId)
    {
        $brand = $this->get($brandId);
        return  $this->delete($brand);
    }

    /**
     * Validate brand process
     *
     * @param  Brand $brand
     * @return void
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    protected function validateBrand(Brand $brand)
    {
        $validate = $brand->validate();
        if ($validate !== true) {
            foreach ($validate as $code => $error) {
                if ($error === true) {
                    $attribute = $this->brandResource->getAttribute($code)->getFrontend()->getLabel();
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
     * @return \Magento\Framework\EntityManager\MetadataPool
     */
    private function getMetadataPool()
    {
        if (null === $this->metadataPool) {
            $this->metadataPool = \Magento\Framework\App\ObjectManager::getInstance()
                ->get(\Magento\Framework\EntityManager\MetadataPool::class);
        }
        return $this->metadataPool;
    }

    /**
     * Retrieve brands matching the specified searchCriteria.
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Magezon\ShopByBrand\Api\Data\BrandSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria)
    {
        /** @var Collection $collection */
        $collection = $this->brandCollectionFactory->create();
        $this->extensionAttributesJoinProcessor->process($collection);

        $this->collectionProcessor->process($searchCriteria, $collection);

        $items = [];
        foreach ($collection->getAllIds() as $id) {
            $items[] = $this->get($id);
        }

        /** @var BrandSearchResultsInterface $searchResult */
        $searchResult = $this->brandSearchResultsFactory->create();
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

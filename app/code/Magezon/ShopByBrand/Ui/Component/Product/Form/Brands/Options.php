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

namespace Magezon\ShopByBrand\Ui\Component\Product\Form\Brands;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\CacheInterface;
use Magento\Framework\App\RequestInterface;

class Options implements OptionSourceInterface
{
    const BRAND_OPTION_ID = 'SHOPBYBRAND_PRODUCT_BRAND';

    /**
     * @var CacheInterface
     */
    private $cacheManager;

    /**
     * @var RequestInterface
     */
    protected $request;

    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $coreHelper;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

    /**
     * @param RequestInterface                                                 $request                
     * @param \Magezon\Core\Helper\Data                                        $coreHelper             
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory 
     */
    public function __construct(
        RequestInterface $request,
        \Magezon\Core\Helper\Data $coreHelper,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory
    ) {
        $this->coreHelper             = $coreHelper;
        $this->request                = $request;
        $this->brandCollectionFactory = $brandCollectionFactory;
    }

    /**
     * Retrieve brands
     *
     * @param string|null $filter
     * @return array
     * @since 101.0.0
     */
    public function getOptions()
    {
        $brands = $this->getCacheManager()->load(self::BRAND_OPTION_ID);
        if ($brands) {
            return $this->coreHelper->unserialize($brands);
        }

        $collection = $this->brandCollectionFactory->create();
        $collection->addNameToResult();

    	$storeId = $this->request->getParam('store');
        $collection->addStoreFilter($storeId);

        $options = [];
        foreach ($collection as $_brand) {
            $options[] = [
                'value' => $_brand->getId(),
                'label' => $_brand->getName()
            ];
        }

        $this->getCacheManager()->save(
            $this->coreHelper->serialize($options),
            self::BRAND_OPTION_ID,
            [
                'product_brand',
                \Magento\Framework\App\Cache\Type\Block::CACHE_TAG
            ]
        );

        return $options;
    }

    /**
     * {@inheritdoc}
     */
    public function toOptionArray()
    {
        return $this->getOptions();
    }

    /**
     * Retrieve cache interface
     *
     * @return CacheInterface
     */
    private function getCacheManager()
    {
        if (!$this->cacheManager) {
            $this->cacheManager = ObjectManager::getInstance()
                ->get(CacheInterface::class);
        }
        return $this->cacheManager;
    }
}
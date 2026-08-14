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

namespace Magezon\ShopByBrand\Controller;

use Magento\Framework\App\ActionFactory;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\RouterInterface;
use Magento\Framework\DataObject;

class Router implements RouterInterface
{
    /**
     * @var bool
     */
    protected $dispatched;

    /**
     * @var ActionFactory
     */
    protected $actionFactory;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var \Magento\Framework\Registry
     */
    protected $_coreRegistry;

    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $brandHelper;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $brandCollectionFactory;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory
     */
    protected $categoryCollectionFactory;

    /**
     * @param ActionFactory                                                    $actionFactory             
     * @param \Magento\Store\Model\StoreManagerInterface                       $storeManager              
     * @param \Magento\Framework\Registry                                      $coreRegistry              
     * @param \Magezon\ShopByBrand\Helper\Data                                 $brandHelper               
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $categoryCollectionFactory 
     */
    public function __construct(
        ActionFactory $actionFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Registry $coreRegistry,
        \Magezon\ShopByBrand\Helper\Data $brandHelper,
        \Magezon\ShopByBrand\Model\ResourceModel\Brand\CollectionFactory $brandCollectionFactory,
        \Magezon\ShopByBrand\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory
    ) {
        $this->actionFactory             = $actionFactory;
        $this->storeManager              = $storeManager;
        $this->_coreRegistry             = $coreRegistry;
        $this->brandHelper               = $brandHelper;
        $this->brandCollectionFactory    = $brandCollectionFactory;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
    }

    /**
     * {@inheritdoc}
     */
    public function match(RequestInterface $request)
    {
        if (!$this->dispatched && $this->brandHelper->isEnable()) {
            $pathInfo = trim($request->getPathInfo(), '/');
            $result   = $this->processUrlKey($pathInfo);

            if ($result) {
                $request->setModuleName($result->getModuleName())
                    ->setControllerName($result->getControllerName())
                    ->setActionName($result->getActionName());
                if ($params = $result->getParams()) {
                    $request->setParams($params);
                }

                $request->setAlias(\Magento\Framework\Url::REWRITE_REQUEST_PATH_ALIAS, $pathInfo);
                $request->setDispatched(true);
                $this->dispatched = true;
                return $this->actionFactory->create(
                    'Magento\Framework\App\Action\Forward',
                    ['request' => $request]
                );
            }
        }
    }

    /**
     * @param  string $identifier
     * @return boolean
     */
    protected function processUrlKey($identifier)
    {
        $result = false;
        $route  = $this->brandHelper->getConfig('general/route');

        if ($route) {
            $paths = explode("/", $identifier);
            if (count($paths) == 1 && ($identifier == $route)) {
                $result = new DataObject([
                    'module_name'     => 'shopbybrand',
                    'controller_name' => 'index',
                    'action_name'     => 'index'
                ]);
            } else if (count($paths) == 2) {
                if ($paths[0] == $route && ($brand = $this->getBrand($paths[1]))) {
                    $result = new DataObject([
                        'module_name'     => 'shopbybrand',
                        'controller_name' => 'brand',
                        'action_name'     => 'view',
                        'params' => [
                            'id' => $brand->getId()
                        ]
                    ]);
                }
            } else if (count($paths) == 3) {
                if ($paths[0] == $route && ($paths[1] == 'category') && ($category = $this->getCategory($paths[2]))) {
                    $result = new DataObject([
                        'module_name'     => 'shopbybrand',
                        'controller_name' => 'category',
                        'action_name'     => 'view',
                        'params' => [
                            'id' => $category->getId()
                        ]
                    ]);
                }
            }
        } else if ($brand = $this->getBrand($identifier)) {
            $result = new DataObject([
                'module_name'     => 'shopbybrand',
                'controller_name' => 'brand',
                'action_name'     => 'view',
                'params' => [
                    'id' => $brand->getId()
                ]
            ]);
        } else if (count($paths) == 2) {
            if (($paths[0] == 'category') && ($category = $this->getCategory($paths[1]))) {
                $result = new DataObject([
                    'module_name'     => 'shopbybrand',
                    'controller_name' => 'category',
                    'action_name'     => 'view',
                    'params' => [
                        'id' => $category->getId()
                    ]
                ]);
            }
        }
        return $result;
    }

    /**
     * Get brand by url key
     * 
     * @param  string $urlKey
     * @return \Magezon\ShopByBrand\Model\Brand
     */
    protected function getBrand($urlKey)
    {
        $urlSuffix = $this->brandHelper->getConfig('general/url_suffix');
        $urlKey    = str_replace($urlSuffix, '', $urlKey);
        $store = $this->storeManager->getStore();
        $brand = $this->brandCollectionFactory->create()
        ->addAttributeToSelect('*')
        ->addFieldToFilter("url_key", $urlKey)
        ->addStoreFilter($store)
        ->addIsActiveFilter()
        ->getFirstItem();

        if ($brand->getId()) {
            $this->_coreRegistry->register("current_brand", $brand);
            return $brand;
        }
        return false;
    }

    /**
     * Get category by url key
     * 
     * @param  string $urlKey
     * @return \Magezon\ShopByBrand\Model\Category
     */
    protected function getCategory($urlKey)
    {
        $urlSuffix = $this->brandHelper->getConfig('general/url_suffix');
        $urlKey    = str_replace($urlSuffix, '', $urlKey);
        $store     = $this->storeManager->getStore();
        $category = $this->categoryCollectionFactory->create()
        ->addAttributeToSelect('*')
        ->addFieldToFilter("url_key", $urlKey)
        ->addStoreFilter($store)
        ->addIsActiveFilter()
        ->getFirstItem();

        if ($category->getId()) {
            $this->_coreRegistry->register("shopbybrand_category", $category);
            return $category;
        }
        return false;
    }
}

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

namespace Magezon\ShopByBrand\Controller\Brand;

use Magento\Framework\Controller\ResultFactory;
use Magento\Catalog\Model\Layer\Resolver;

class View extends \Magento\Framework\App\Action\Action
{
    /**
     * @var \Magento\Framework\Registry
     */
    protected $_coreRegistry;

    /**
     * @var Resolver
     */
    protected $layerResolver;

    /**
     * @param \Magento\Framework\App\Action\Context $context       
     * @param \Magento\Framework\Registry           $coreRegistry  
     * @param Resolver                              $layerResolver 
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry,
        Resolver $layerResolver
    ) {
        parent::__construct($context);
        $this->_coreRegistry = $coreRegistry;
        $this->layerResolver = $layerResolver;
    }

    /**
     * Brand view action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $this->layerResolver->create(Resolver::CATALOG_LAYER_CATEGORY);
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $brand      = $this->_coreRegistry->registry('current_brand');

        if ($brand->getPageLayout()) {
            $resultPage->getConfig()->setPageLayout($brand->getPageLayout());
        }

        $resultPage->addPageLayoutHandles(['id' => $brand->getId()]);
        $resultPage->getConfig()->addBodyClass('page-products')
                ->addBodyClass('brandpath-' . $brand->getUrlKey())
                ->addBodyClass('brand-' . $brand->getUrlKey());

        return $resultPage;
    }
}
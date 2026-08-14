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

namespace Magezon\ShopByBrand\Block\Brand;

class View extends \Magento\Framework\View\Element\Template
{
    /**
     * @var \Magento\Framework\Registry
     */
    protected $_coreRegistry;

    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $brandHelper;

    /**
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Magento\Framework\Registry                      $registry
     * @param \Magezon\ShopByBrand\Helper\Data                 $brandHelper
     * @param array                                            $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magezon\ShopByBrand\Helper\Data $brandHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->_coreRegistry = $registry;
        $this->brandHelper   = $brandHelper;
    }

    /**
     * @return $this
     */
    protected function _prepareLayout()
    {
        parent::_prepareLayout();

        $this->getLayout()->createBlock(\Magento\Catalog\Block\Breadcrumbs::class);
        $this->_addBreadcrumbs();

        $brand = $this->getCurrentBrand();
        if ($brand) {
            $title = $brand->getMetaTitle();
            if (!$title) {
				$title = $brand->getName();
            }
            $this->pageConfig->getTitle()->set($title);

            $description = $brand->getMetaDescription();
            if ($description) {
                $this->pageConfig->setDescription($description);
            }
            $keywords = $brand->getMetaKeywords();
            if ($keywords) {
                $this->pageConfig->setKeywords($keywords);
            }

            $this->pageConfig->addRemotePageAsset(
                $brand->getUrl(),
                'canonical',
                ['attributes' => ['rel' => 'canonical']]
            );

            $pageMainTitle = $this->getLayout()->getBlock('page.main.title');
            if ($pageMainTitle) {
                $pageMainTitle->setPageTitle($brand->getName());
            }
        }

        return $this;
    }

    /**
     * Prepare breadcrumbs
     *
     * @return void
     */
    protected function _addBreadcrumbs()
    {
        $breadcrumbsBlock = $this->getLayout()->getBlock('breadcrumbs');
        if ($breadcrumbsBlock) {
            $title = __('Brands');
            if ($this->brandHelper->getConfig('brandspage/seo/page_title')) {
                $title = $this->brandHelper->getConfig('brandspage/seo/page_title');
            }
        	$breadcrumbsBlock->addCrumb(
        		'brands',
        		[
					'label' => $title,
					'title' => $title,
					'link'  => $this->brandHelper->getShopByBrandUrl()
                ]
            );

            $brand = $this->getCurrentBrand();
            if ($brand) {
                $pageTitle = $brand->getPageTitle() ? $brand->getPageTitle() : $brand->getName();
                $breadcrumbsBlock->addCrumb(
                    'category',
                    [
                        'label' => $pageTitle,
                        'title' => $pageTitle,
                        'link' => ''
                    ]
                );
            }
        }
    }

    /**
     * Retrive current brand
     *
     * @return \Magezon\ShopByBrand\Model\Brand
     */
    public function getCurrentBrand()
    {
    	return $this->_coreRegistry->registry('current_brand');
    }

    /**
     * @return string
     */
    public function getProductListHtml()
    {
        return $this->getChildHtml('product_list');
    }

    /**
     * Check if category display mode is "Static Block Only"
     * For anchor category with applied filter Static Block Only mode not allowed
     *
     * @return bool
     */
    public function isContentMode()
    {
        return false;
    }
}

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

namespace Magezon\ShopByBrand\Block\Category;

class View extends \Magezon\ShopByBrand\Block\Filter
{
    /**
     * @return $this
     */
    protected function _prepareLayout()
    {
        parent::_prepareLayout();

        $this->getLayout()->createBlock(\Magento\Catalog\Block\Breadcrumbs::class);
        $this->_addBreadcrumbs();

        $category = $this->getCurrentCategory();
        if ($category) {

            $title = $category->getMetaTitle();
            if (!$title) {
				$title = $category->getName();
            }
            $this->pageConfig->getTitle()->set($title);

            $description = $category->getMetaDescription();
            if ($description) {
                $this->pageConfig->setDescription($description);
            }
            $keywords = $category->getMetaKeywords();
            if ($keywords) {
                $this->pageConfig->setKeywords($keywords);
            }

            $this->pageConfig->addRemotePageAsset(
                $category->getUrl(),
                'canonical',
                ['attributes' => ['rel' => 'canonical']]
            );

            $pageMainTitle = $this->getLayout()->getBlock('page.main.title');
            if ($pageMainTitle) {
                $pageMainTitle->setPageTitle($category->getName());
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
                    'link' => $this->brandHelper->getShopByBrandUrl()
                ]
            );

            $category = $this->getCurrentCategory();
            if ($category) {
                $breadcrumbsBlock->addCrumb(
                    'category',
                    [
                        'label' => $category->getName(),
                        'title' => $category->getName(),
                        'link' => ''
                    ]
                );
            }
        }
    }

    /**
     * Get brand collection items
     *
     * @return array
     */
    public function getCollection()
    {
        if ($category = $this->getCurrentCategory()) {
            $this->setBrandCollection($category->getBrandCollection());
        }
        return parent::getCollection();
    }
}

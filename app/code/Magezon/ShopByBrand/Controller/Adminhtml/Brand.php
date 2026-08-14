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

namespace Magezon\ShopByBrand\Controller\Adminhtml;

abstract class Brand extends \Magento\Backend\App\Action
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = 'Magezon_ShopByBrand::brand';

    /**
     * @var \Magento\Framework\Stdlib\DateTime\Filter\Date
     */
    protected $dateFilter;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Stdlib\DateTime\Filter\Date|null $dateFilter
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Stdlib\DateTime\Filter\Date $dateFilter
    ) {
        parent::__construct($context);
        $this->dateFilter = $dateFilter;
    }

    /**
     * Initialize requested brand and put it into registry.
     *
     * @return \Magezon\ShopByBrand\Model\Brand|false
     */
    protected function _initBrand()
    {
        $brandId = $this->resolveBrandId();
        $storeId = (int)$this->getRequest()->getParam('store');
        $brand   = $this->_objectManager->create(\Magezon\ShopByBrand\Model\Brand::class);
        $brand->setStoreId($storeId);

        if ($brandId) {
            $brand->load($brandId);
        }

        $brandData = $this->_getSession()->getBrandData(true);
        if (is_array($brandData)) {
            $categoryIds = [];
            if (isset($brandData['category_ids'])) {
                foreach ($brandData['category_ids'] as $_catId) {
                    $categoryIds[] = (int) $_catId;
                }
                $brandData['category_ids'] = $categoryIds;
            }
            if (isset($brandData['selected_products'])) {
                $selectedProducts = [];
                foreach ($brandData['selected_products'] as $_id => $_postion) {
                    $selectedProducts[$_id] = $_id;
                }
                $this->getRequest()->setPostValue('selected_products', $selectedProducts);
                $brandData['products_position'] = $brandData['selected_products'];
            }
            $brand->addData($brandData);
        }

        $this->_objectManager->get(\Magento\Framework\Registry::class)->register('brand', $brand);
        $this->_objectManager->get(\Magento\Framework\Registry::class)->register('current_brand', $brand);
        $this->_objectManager->get(\Magento\Cms\Model\Wysiwyg\Config::class)->setStoreId($this->getRequest()->getParam('store'));
        return $brand;
    }

    /**
     * Resolve Brand Id (from get or from post)
     *
     * @return int
     */
    private function resolveBrandId()
    {
        $brandId = (int) $this->getRequest()->getParam('id', false);

        return $brandId ?: (int) $this->getRequest()->getParam('entity_id', false);
    }

    /**
     * Datetime data preprocessing
     *
     * @param \Magezon\ShopByBrand\Model\Brand $brand
     * @param array $postData
     *
     * @return array
     */
    protected function dateTimePreprocessing($brand, $postData)
    {
        $dateFieldFilters = [];
        $attributes = $brand->getAttributes();
        foreach ($attributes as $attrKey => $attribute) {
            if ($attribute->getBackend()->getType() == 'datetime') {
                if (array_key_exists($attrKey, $postData) && $postData[$attrKey] != '') {
                    $dateFieldFilters[$attrKey] = $this->dateFilter;
                }
            }
        }
        $inputFilter = new \Magento\Framework\Filter\FilterInput($dateFieldFilters, [], $postData);
        return $inputFilter->getUnescaped();
    }

    /**
     * Report action init operations
     *
     * @param array|\Magento\Framework\DataObject $blocks
     * @return $this
     */
    public function _initReportAction($blocks)
    {
        if (!is_array($blocks)) {
            $blocks = [$blocks];
        }

        $requestData = [];
        $filter = $this->getRequest()->getParam('filter');
        if (!empty($filter)) {
            $requestData = $this->_objectManager->get(
                \Magento\Backend\Helper\Data::class
            )->prepareFilterString(
                $this->getRequest()->getParam('filter')
            );
        }

        $from = isset($requestData['from']) ? $requestData['from'] : $requestData['from'] = date("m/d/Y", strtotime(" -1 months"));
        $to   = isset($requestData['to']) ? $requestData['to'] : $requestData['to'] = date("m/d/Y");

        //$inputFilter = new \Magento\Framework\Filter\FilterInput(
        $inputFilter = new \Zend_Filter_Input(
            ['from' => $this->dateFilter, 'to' => $this->dateFilter],
            [],
            $requestData
        );
        $requestData = $inputFilter->getUnescaped();
        $requestData['store_ids'] = $this->getRequest()->getParam('store_ids');

        $params = new \Magento\Framework\DataObject();

        foreach ($requestData as $key => $value) {
            if (!empty($value)) {
                $key = str_replace('report_', '', $key);
                $params->setData($key, $value);
            }
        }
        $params['period_type'] = $params->getData('period');

        foreach ($blocks as $block) {
            if ($block) {
                $block->setPeriodType($params->getData('period'));
                $block->setFilterData($params);

                foreach ($requestData as $key => $value) {
                    $block->setData($key, $value);
                }

                if ($from) {
                    $block->setFrom($from);
                }
                if ($to) {
                    $block->setTo($to);
                }
            }
        }
        return $this;
    }
}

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

namespace Magezon\ShopByBrand\Block\Adminhtml\Category\Tab;

use Magento\Backend\Block\Widget\Grid;
use Magento\Backend\Block\Widget\Grid\Column;
use Magento\Backend\Block\Widget\Grid\Extended;

class Brand extends \Magento\Backend\Block\Widget\Grid\Extended
{
    /**
     * @var \Magezon\ShopByBrand\Model\BrandFactory
     */
    protected $_brandFactory;

    /**
     * Core registry
     *
     * @var \Magento\Framework\Registry
     */
    protected $_coreRegistry = null;

    /**
     * @param \Magento\Backend\Block\Template\Context $context
     * @param \Magento\Backend\Helper\Data $backendHelper
     * @param \Magezon\ShopByBrand\Model\BrandFactory $brandFactory
     * @param \Magento\Framework\Registry $coreRegistry
     * @param array $data
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Magezon\ShopByBrand\Model\BrandFactory $brandFactory,
        \Magento\Framework\Registry $coreRegistry,
        array $data = []
    ) {
        $this->_brandFactory = $brandFactory;
        $this->_coreRegistry = $coreRegistry;
        parent::__construct($context, $backendHelper, $data);
    }

    /**
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setId('shopbybrand_category_brands');
        $this->setDefaultSort('entity_id');
        $this->setUseAjax(true);
    }

    /**
     * @return \Magezon\ShopByBrand\Model\Brand
     */
    public function getCategory()
    {
        return $this->_coreRegistry->registry('category');
    }

    /**
     * @param Column $column
     * @return $this
     */
    protected function _addColumnFilterToCollection($column)
    {
        // Set custom filter for in brand flag
        if ($column->getId() == 'in_category') {
            $brandIds = $this->_getSelectedBrands();
            if (empty($brandIds)) {
                $brandIds = 0;
            }
            if ($column->getFilter()->getValue()) {
                $this->getCollection()->addFieldToFilter('entity_id', ['in' => $brandIds]);
            } elseif (!empty($brandIds)) {
                $this->getCollection()->addFieldToFilter('entity_id', ['nin' => $brandIds]);
            }
        } else {
            parent::_addColumnFilterToCollection($column);
        }
        return $this;
    }

    /**
     * @return Grid
     */
    protected function _prepareCollection()
    {
        if ($this->getCategory()->getId()) {
            $this->setDefaultFilter(['in_category' => 1]);
        }
        $collection = $this->_brandFactory->create()->getCollection()->addAttributeToSelect(
            '*'
        )->joinField(
            'position',
            'shopbybrand_category_brand',
            'position',
            'brand_id=entity_id',
            'category_id=' . (int)$this->getRequest()->getParam('id', 0),
            'left'
        );
        $storeId = (int)$this->getRequest()->getParam('store', 0);
        if ($storeId > 0) {
            $collection->addStoreFilter($storeId);
        }
        $this->setCollection($collection);

        if ($this->getCategory()->getBrandsReadonly()) {
            $brandIds = $this->_getSelectedBrands();
            if (empty($brandIds)) {
                $brandIds = 0;
            }
            $this->getCollection()->addFieldToFilter('entity_id', ['in' => $brandIds]);
        }

        return parent::_prepareCollection();
    }

    /**
     * @return Extended
     */
    protected function _prepareColumns()
    {
        if (!$this->getCategory()->getBrandsReadonly()) {
        $this->addColumn(
                'in_category',
                [
                    'type'             => 'checkbox',
                    'name'             => 'in_category',
                    'values'           => $this->_getSelectedBrands(),
                    'index'            => 'entity_id',
                    'header_css_class' => 'col-select col-massaction',
                    'column_css_class' => 'col-select col-massaction'
                ]
            );
        }

        $this->addColumn(
            'entity_id',
            [
                'header'           => __('ID'),
                'sortable'         => true,
                'index'            => 'entity_id',
                'header_css_class' => 'col-id',
                'column_css_class' => 'col-id'
            ]
        );

        $this->addColumn(
            'name',
            [
                    'header' => __('Name'),
                    'index'  => 'name'
            ]
        );

        $this->addColumn(
            'url_key',
            [
                'header' => __('URL Key'),
                'index'  => 'url_key'
            ]
        );

        $this->addColumn(
            'is_active',
            [
                'header'   => __('Status'),
                'index'    => 'is_active',
                'renderer' => 'Magezon\ShopByBrand\Block\Adminhtml\Brand\Renderer\Status'
            ]
        );

        $this->addColumn(
            'action',
            [
                'header'    => __('Action'),
                'type'      => 'action',
                'edit_only' => true,
                'sortable'  => false,
                'editable'  => false,
                'filter'    => false,
                'style'     => 'width:10px;',
                'renderer'  => 'Magezon\ShopByBrand\Block\Adminhtml\Brand\Renderer\Action'
            ]
        );

        $this->addColumn(
            'position',
            [
                'header'         => __('Position'),
                'type'           => 'number',
                'index'          => 'position',
                'validate_class' => 'admin__control-text validate-number',
                'editable'       => !$this->getCategory()->getBrandsReadonly()
            ]
        );

        return parent::_prepareColumns();
    }

    /**
     * @return string
     */
    public function getGridUrl()
    {
        return $this->getUrl('shopbybrand/*/grid', ['_current' => true]);
    }

    /**
     * @return array
     */
    protected function _getSelectedBrands()
    {
        $brands = $this->getRequest()->getPost('selected_brands');
        if ($brands === null) {
            $brands = $this->getCategory()->getBrandsPosition();
            return array_keys($brands);
        }
        return $brands;
    }
}

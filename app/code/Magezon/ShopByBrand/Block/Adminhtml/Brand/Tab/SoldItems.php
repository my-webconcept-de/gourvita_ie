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

namespace Magezon\ShopByBrand\Block\Adminhtml\Brand\Tab;

class SoldItems extends \Magento\Reports\Block\Adminhtml\Grid\AbstractGrid
{
    /**
     * Block template
     *
     * @var string
     */
    protected $_template = 'Magezon_ShopByBrand::grid.phtml';

    /**
     * Column for grid to be grouped by
     *
     * @var string
     */
    protected $_columnGroupBy = 'period';

    /**
     * Grid resource collection name
     *
     * @var string
     */
    protected $_resourceCollectionName = \Magento\Reports\Model\ResourceModel\Report\Product\Viewed\Collection::class;

    /**
     * Filters array
     *
     * @var array
     */
    protected $_filters = [];

    /**
     * @var \Magento\Reports\Model\ResourceModel\Report\CollectionFactory
     */
    protected $reportCollectionFactory;

    /**
     * @param \Magento\Backend\Block\Template\Context                        $context                 
     * @param \Magento\Backend\Helper\Data                                   $backendHelper           
     * @param \Magento\Reports\Model\ResourceModel\Report\Collection\Factory $resourceFactory         
     * @param \Magento\Reports\Model\Grouped\CollectionFactory               $collectionFactory       
     * @param \Magento\Reports\Helper\Data                                   $reportsData             
     * @param \Magento\Reports\Model\ResourceModel\Report\CollectionFactory  $reportCollectionFactory 
     * @param array                                                          $data                    
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Backend\Helper\Data $backendHelper,
        \Magento\Reports\Model\ResourceModel\Report\Collection\Factory $resourceFactory,
        \Magento\Reports\Model\Grouped\CollectionFactory $collectionFactory,
        \Magento\Reports\Helper\Data $reportsData,
        \Magento\Reports\Model\ResourceModel\Report\CollectionFactory $reportCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $backendHelper, $resourceFactory, $collectionFactory, $reportsData);
        $this->reportCollectionFactory = $reportCollectionFactory;
    }

    /**
     * Init grid parameters
     *
     * @return void
     */
    protected function _construct()
    {
        parent::_construct();
        $this->setCountTotals(true);
        $this->setId('shopbybrand_brand_solditems');
        $this->setDefaultSort('entity_id');
        $this->setUseAjax(true);

        $this->setDateFilterVisibility(true);
    }

    /**
     * {@inheritdoc}
     * @codeCoverageIgnore
     */
    public function getResourceCollectionName()
    {
       return \Magezon\ShopByBrand\Model\ResourceModel\Brand\Report\Product\Collection::class;
    }

    /**
     * {@inheritdoc}
     */
    protected function _prepareColumns()
    {
        $this->addColumn(
            'period',
            [
                'header'           => __('Interval'),
                'index'            => 'period',
                'sortable'         => false,
                'period_type'      => $this->getPeriodType(),
                'renderer'         => \Magento\Reports\Block\Adminhtml\Sales\Grid\Column\Renderer\Date::class,
                'totals_label'     => __('Total'),
                'html_decorators'  => ['nobr'],
                'header_css_class' => 'col-period',
                'column_css_class' => 'col-period'
            ]
        );

        $this->addColumn(
            'product_name',
            [
                'header'           => __('Product'),
                'index'            => 'product_name',
                'type'             => 'string',
                'sortable'         => false,
                'header_css_class' => 'col-product',
                'column_css_class' => 'col-product'
            ]
        );

        if ($this->getFilterData() && $this->getFilterData()->getStoreIds()) {
            $this->setStoreIds(explode(',', $this->getFilterData()->getStoreIds()));
        }
        $currencyCode = $this->getCurrentCurrencyCode();

        $this->addColumn(
            'product_price',
            [
                'header'           => __('Price'),
                'type'             => 'currency',
                'currency_code'    => $currencyCode,
                'index'            => 'product_price',
                'total'            => 'sum',
                'sortable'         => false,
                'rate'             => $this->getRate($currencyCode),
                'header_css_class' => 'col-price',
                'column_css_class' => 'col-price'
            ]
        );

        $this->addColumn(
            'qty_ordered',
            [
                'header'           => __('Order Quantity'),
                'index'            => 'qty_ordered',
                'type'             => 'number',
                'total'            => 'sum',
                'sortable'         => false,
                'style'            => 'width:1100px;',
                'header_css_class' => 'col-qty',
                'column_css_class' => 'col-qty'
            ]
        );

        $this->addExportType('*/*/exportBestsellersCsv', __('CSV'));
        $this->addExportType('*/*/exportBestsellersExcel', __('Excel XML'));

        return parent::_prepareColumns();
    }

    /**
     * @return string
     */
    public function getGridUrl()
    {
        return $this->getUrl('shopbybrand/*/soldItems', ['_current' => true]);
    }

    public function getPeriods()
    {
        return $this->reportCollectionFactory->create()->getPeriods();
    }

    /**
     * Preparing global layout
     *
     * You can redefine this method in child classes for changing layout
     *
     * @return $this
     */
    protected function _prepareLayout()
    {
        $this->addChild(
            'refresh_button',
            \Magento\Backend\Block\Widget\Button::class,
            ['label' => __('Refresh'), 'onclick' => "{$this->getJsObjectName()}.doFilter();", 'class' => 'action-secondary']
        );

        return $this;
    }

    /**
     * Return refresh button html
     * @codeCoverageIgnore
     *
     * @return string
     */
    public function getRefreshButtonHtml()
    {
        return $this->getChildHtml('refresh_button');
    }

    /**
     * Get date format according the locale
     *
     * @return string
     */
    public function getDateFormat()
    {
        return $this->_localeDate->getDateFormat(\IntlDateFormatter::SHORT);
    }

        /**
     * Set filter
     *
     * @param string $name
     * @param string $value
     * @return void
     * @codeCoverageIgnore
     */
    public function setFilter($name, $value)
    {
        if ($name) {
            $this->_filters[$name] = $value;
        }
    }

    /**
     * Get filter by key
     *
     * @param string $name
     * @return string
     */
    public function getFilter($name)
    {
        if (isset($this->_filters[$name])) {
            return $this->_filters[$name];
        } else {
            return $this->getData($name) ? htmlspecialchars($this->getData($name)) : '';
        }
    }
}

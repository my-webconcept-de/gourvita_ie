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

namespace Magezon\ShopByBrand\Block\Adminhtml\Brand;

class SoldItems extends \Magento\Backend\Block\Template
{
    /**
     * Block template
     *
     * @var string
     */
    protected $_template = 'Magezon_Core::grid.phtml';

    /**
     * @var \Magezon\ShopByBrand\Block\Adminhtml\Brand\Tab\SoldItems
     */
    protected $blockGrid;

    /**
     * @var \Magento\Framework\Registry
     */
    protected $registry;

    /**
     * @var \Magento\Framework\Json\EncoderInterface
     */
    protected $jsonEncoder;

    /**
     * @var \Magento\Reports\Model\ResourceModel\Report\CollectionFactory
     */
    protected $reportCollectionFactory;

    /**
     * @param \Magento\Backend\Block\Template\Context                       $context                 
     * @param \Magento\Framework\Registry                                   $registry                
     * @param \Magento\Framework\Json\EncoderInterface                      $jsonEncoder             
     * @param \Magento\Reports\Model\ResourceModel\Report\CollectionFactory $reportCollectionFactory 
     * @param array                                                         $data                    
     */
    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Json\EncoderInterface $jsonEncoder,
        \Magento\Reports\Model\ResourceModel\Report\CollectionFactory $reportCollectionFactory,
        array $data = []
    ) {
        $this->registry                = $registry;
        $this->jsonEncoder             = $jsonEncoder;
        $this->reportCollectionFactory = $reportCollectionFactory;
        parent::__construct($context, $data);
    }

    /**
     * Retrieve instance of grid block
     *
     * @return \Magento\Framework\View\Element\BlockInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getBlockGrid()
    {
        if (!$this->blockGrid) {
            $this->blockGrid = $this->getLayout()->createBlock(
                \Magezon\ShopByBrand\Block\Adminhtml\Brand\Tab\SoldItems::class,
                'brand.solditems.grid'
            );
        }

        return $this->blockGrid;
    }

    /**
     * Return HTML of grid block
     *
     * @return string
     */
    public function getGridHtml()
    {
        if (!$this->getBrand()->getId() || !$this->getBlockGrid()) {
            return '';
        }
        $params = new \Magento\Framework\DataObject();
        return $this->getBlockGrid()->setFilterData($params)->toHtml();
    }

    /**
     * @return string
     */
    public function getJson()
    {
        $products = $this->getBrand()->getProductsPosition();
        if (!empty($products)) {
            return $this->jsonEncoder->encode($products);
        }
        return '{}';
    }

    /**
     * Retrieve current brand instance
     *
     * @return \Magezon\ShopByBrand\Model\Brand
     */
    public function getBrand()
    {
        return $this->registry->registry('brand');
    }

    public function getPeriods()
    {
        return $this->reportCollectionFactory->create()->getPeriods();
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

}

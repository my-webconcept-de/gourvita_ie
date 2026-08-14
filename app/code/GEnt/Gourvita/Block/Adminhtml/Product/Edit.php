<?php
/**
 * This file is part of something not seen so far
 * (c) Michael Grüner <info@gruener-entwickler.de>
 * All rights reserved
 *
 * Reuse or modification of this source code is allowed
 * without written permission from the author
 *
 * @category   GEnt
 * @package    GEnt_Gourvita
 * @copyright  Copyright (c) 2022 Michael Grüner (https://gruener-entwickler.de)
 * @author     Michael Grüner <info@gruener-entwickler.de>
 */

namespace GEnt\Gourvita\Block\Adminhtml\Product;

use Magento\Ui\Component\MassAction\Filter;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;

class Edit extends \Magento\Backend\Block\Template
{
    protected $filter;

    protected $collectionFactory;

    protected $attributeHelper;



    public function __construct(
        \Magento\Catalog\Helper\Product\Edit\Action\Attribute $attributeHelper,
        Filter $filter,
        CollectionFactory $collectionFactory,
        \Magento\Backend\Block\Template\Context $context,
        array $data = []
    )
    {
        $this->attributeHelper = $attributeHelper;
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;

        parent::__construct($context, $data);
    }



    public function getProductCount()
    {
        if ($selected = $this->getProductIds())
        {
            if ($selected = explode(',', $selected))
            {
                return count($selected);
            }
        }

        return 0;
    }



    public function getProductIds()
    {
        if ($selected = $this->getRequest()->getParam('selected')) {
        }
        elseif ($this->getRequest()->getParam('filters'))
        {
            $collection = $this->filter->getCollection($this->collectionFactory->create());
            $selected = $collection->getAllIds();
        }

        return implode(',', $selected);
    }
}
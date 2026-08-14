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

namespace GEnt\Gourvita\Controller\Adminhtml\Product;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Ui\Component\MassAction\Filter;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;

class MassTierprices extends Action
{

    /**
     * @var Filter
     */
    protected $filter;

    /**
     * @var CollectionFactory
     */
    protected $prodCollFactory;

    /**
     * @var \Magento\Catalog\Api\ProductRepositoryInterface
     */
    protected $productRepository;



    /**
     * @param Context $context
     * @param Filter $filter
     * @param CollectionFactory $prodCollFactory
     * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
     */
    public function __construct(
        Context                                         $context,
        Filter                                          $filter,
        CollectionFactory                               $prodCollFactory,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository)
    {
        $this->filter = $filter;
        $this->prodCollFactory = $prodCollFactory;
        $this->productRepository = $productRepository;
        parent::__construct($context);
    }



    /**
     * Execute action
     */
    public function execute()
    {
        if ($this->getRequest()->getParam('filters') OR $this->getRequest()->getParam('selected'))
        {
            return $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        }
        else
        {
            $this->messageManager->addErrorMessage('Fehler: Es sind keine Produkte ausgewählt!');
            return $this->resultRedirectFactory->create()->setPath('catalog/product/index');
        }
    }
}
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
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Eav\AttributeFactory;

/**
 * Class Save
 *
 * @package GEnt\Gourvita\Controller\Adminhtml\Product
 */
class Save extends Action
{
    protected $productRepository;
    protected $logger;



    /**
     * @param \Magento\Backend\App\Action\Context $context
     */
    public function __construct(
        Context                                         $context,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Psr\Log\LoggerInterface $logger
    )
    {
        $this->productRepository = $productRepository;
        $this->logger = $logger;

        parent::__construct($context);
    }



    /**
     * Save action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function execute()
    {
        $error = 0;

        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();

        $storeId = $this->getRequest()->getParam('store_id', \Magento\Store\Model\Store::DEFAULT_STORE_ID);

        $selected = explode(',', $this->getRequest()->getParam('selected'));
        if (count($selected)) // 21,24,77
        {
            $tierprice4 = round(floatval(str_replace(',', '.', trim($this->getRequest()->getParam('tierprice4')))), 2);
            $tierprice12 = round(floatval(str_replace(',', '.', trim($this->getRequest()->getParam('tierprice12')))), 2);
            $tierprice48 = round(floatval(str_replace(',', '.', trim($this->getRequest()->getParam('tierprice48')))), 2);

            // alle Produkte mit selected holen
            foreach ($selected as $productId)
            {
                $product = $this->productRepository->getById($productId, true, $storeId); // 21
                if ($product->getId())
                {
                    // für jedes Produkt Tierprice anpassen, speichern
                    $this->updateTierprices($product, [4 => $tierprice4, 12 => $tierprice12, 48 => $tierprice48]);
                    $this->saveProduct($product);
                }
                else
                {
                    $this->logger->error("Fehler: Produkt $productId nicht gefunden!");
                    $error++;
                }
            }

            if ($error)
            {
                $this->messageManager->addErrorMessage("Fehler: Bei $error Produkte(n) konnte kein Staffelpreis gesetzt werden!");
            }
            else
            {
                $this->messageManager->addSuccessMessage('Die neuen Staffelpreise wurden gesetzt.');
            }
        }
        else
        {
            $this->messageManager->addErrorMessage('Fehler: Es sind keine Produkte ausgewählt!');
        }

        return $resultRedirect->setPath('catalog/product/index');
    }



    protected function updateTierprices(ProductInterface $product, array $newTierprices)
    {
        $tierprices = [];
        $price = $product->getPrice();
        $finalPrice = $product->getFinalPrice();
        $price = ($finalPrice < $price) ? $finalPrice : $price;
        foreach ($newTierprices as $_qty => $_discount)
        {
            if ($_discount > 0)
            {
                $_price = round($price * (100 - $_discount) / 100, 2);
                $tierprices[] = [
                    'website_id' => 0, // Hauptwebseite
                    'cust_group' => \Magento\Customer\Model\GroupManagement::CUST_GROUP_ALL, // alle
                    'website_price' => (string)$_price,
                    'price' => (string)$_price,
                    'all_groups' => 1,
                    'price_qty' => $_qty,
                    'percentage_value' => null
                ];
            }
        }

        $product->setData('tier_price', $tierprices);
    }



    protected function saveProduct(ProductInterface $product)
    {
        try
        {
            $product->setCanSaveCustomOptions(true);
            $product->save();
        } catch (\Exception $e)
        {
            $this->messageManager->addErrorMessage($this->getErrorWithProductId($product, 'We can\'t save the product.'));
            $this->logger->critical($e);
        }
    }



    protected function getErrorWithProductId(ProductInterface $product, $errorText)
    {
        return '[Product ID: ' . $product->getId() . '] ' . __($errorText);
    }
}
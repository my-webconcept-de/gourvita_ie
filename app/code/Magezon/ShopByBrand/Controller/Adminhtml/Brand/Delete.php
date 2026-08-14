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

namespace Magezon\ShopByBrand\Controller\Adminhtml\Brand;

class Delete extends \Magento\Backend\App\Action
{
    /**
     * Authorization level of a basic admin session
     *
     * @see _isAllowed()
     */
    const ADMIN_RESOURCE = 'Magezon_ShopByBrand::brand_delete';

    /**
     * @var \Magezon\ShopByBrand\Api\BrandRepositoryInterface
     */
    protected $brandRepository;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magezon\ShopByBrand\Api\BrandRepositoryInterface $brandRepository
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magezon\ShopByBrand\Api\BrandRepositoryInterface $brandRepository
    ) {
        parent::__construct($context);
        $this->brandRepository = $brandRepository;
    }

    /**
     * Delete brand action
     *
     * @return \Magento\Backend\Model\View\Result\Redirect
     */
    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $brandId     = $this->getRequest()->getParam('id');
        if ($brandId) {
            try {
                $brand = $this->brandRepository->get($brandId);
                $this->brandRepository->delete($brand);
                $this->messageManager->addSuccess(__('You deleted the brand.'));
                $this->_eventManager->dispatch('shopbybrand_controller_brand_delete', ['brand' => $brand, 'status' => 'success']);
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->_eventManager->dispatch('shopbybrand_controller_brand_delete', ['status' => 'fail']);
                $this->messageManager->addError($e->getMessage());
                return $resultRedirect->setPath('*/*/');
            }
        }
        // display error message
        $this->messageManager->addError(__('We can\'t find a brand to delete.'));
        // go to grid
        return $resultRedirect->setPath('*/*/');
    }
}

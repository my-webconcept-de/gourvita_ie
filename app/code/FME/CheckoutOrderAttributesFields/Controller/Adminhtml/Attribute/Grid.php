<?php
namespace FME\CheckoutOrderAttributesFields\Controller\Adminhtml\Attribute;

use Magento\Framework\Registry;
use Magento\Cms\Model\Wysiwyg\Config as WysiwygConfig;

class Grid extends \FME\CheckoutOrderAttributesFields\Controller\Adminhtml\Attribute\Product
{
    /**
     * @var \Magento\Framework\Controller\Result\RawFactory
     */
    protected $resultRawFactory;

    /**
     * @var \Magento\Framework\View\LayoutFactory
     */
    protected $layoutFactory;

    /**
     * @var \FME\CheckoutOrderAttributesFields\Model\Attribute
     */
    protected $attributeFactory;

    /**
     * @var Registry
     */
    protected $registry;

    /**
     * @var WysiwygConfig
     */
    protected $wysiwygConfig;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Controller\Result\RawFactory $resultRawFactory
     * @param \Magento\Framework\View\LayoutFactory $layoutFactory
     * @param \FME\CheckoutOrderAttributesFields\Model\AttributeFactory $AttributeFactory
     * @param Registry $registry
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Controller\Result\RawFactory $resultRawFactory,
        \Magento\Framework\View\LayoutFactory $layoutFactory,
        \FME\CheckoutOrderAttributesFields\Model\AttributeFactory $AttributeFactory,
        Registry $registry,
        WysiwygConfig $wysiwygConfig
    ) {
        parent::__construct($context);
        $this->resultRawFactory = $resultRawFactory;
        $this->layoutFactory = $layoutFactory;
        $this->attributeFactory = $AttributeFactory;
        $this->registry = $registry;
        $this->wysiwygConfig = $wysiwygConfig;
    }

    /**
     * Grid Action
     * Display list of products related to current category
     *
     * @return \Magento\Framework\Controller\Result\Raw
     */
    public function execute()
    {
        $item = $this->_initItem(true);
        if (!$item) {
            /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
            $resultRedirect = $this->resultRedirectFactory->create();
            return $resultRedirect->setPath('checkoutorderattributesfields/attribute/new', ['_current' => true, 'id' => null]);
        }
        /** @var \Magento\Framework\Controller\Result\Raw $resultRaw */
        $resultRaw = $this->resultRawFactory->create();
        return $resultRaw->setContents(
            $this->layoutFactory->create()->createBlock(
                'FME\CheckoutOrderAttributesFields\Block\Adminhtml\Attribute\Edit\Tab\Products',
                'category.product.grid'
            )->toHtml()
        );
    }
    /**
     * Get initItem
     *
     * @return Object
     *
     */
    protected function _initItem($getRootInstead = false)
    {
        $id = (int)$this->getRequest()->getParam('id', false);
        $myModel = $this->attributeFactory->create();
        if ($id) {
            $myModel->load($id);
        }

        $this->registry->register('item', $myModel);
        $this->registry->register('my_item', $myModel);
        $this->wysiwygConfig->getConfig();
        return $storeModel;
    }
}

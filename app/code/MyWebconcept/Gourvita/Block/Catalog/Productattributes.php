<?php

namespace MyWebconcept\Gourvita\Block\Catalog;

/**
 * Productattributes
 */
class Productattributes extends \Magento\Framework\View\Element\Template
{
    protected $_product = null;

    protected $_registry;
    protected $_productFactory;
    protected $_attributes;
    protected $_productAttributeRepository;
    protected $_storeManager;
    protected $_dataHelper;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Catalog\Model\ProductFactory $productFactory,
        \Magento\Catalog\Model\Entity\AttributeFactory $attributes,
        \Magento\Catalog\Model\Product\Attribute\Repository $productAttributeRepository,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \MyWebconcept\Gourvita\Helper\Data $dataHelper,
        array $data = []
    )
    {
        $this->_registry = $registry;
        $this->_productFactory = $productFactory;
        $this->_attributes = $attributes;
        $this->_productAttributeRepository = $productAttributeRepository;
        $this->_storeManager = $storeManager;
        $this->_dataHelper = $dataHelper;

        parent::__construct($context, $data);
    }

    public function setCurrentProduct(\Magento\Catalog\Model\Product $product)
    {
        $this->_product = $product;
        return $this;
    }

    public function getCurrentProduct()
    {
        if (null == $this->_product) {
            $this->_product = $this->_registry->registry('current_product');
        }
        return $this->_product;
    }

    public function getAttribute($attributeCode)
    {
        $product = $this->getCurrentProduct();
        $attributevalue = $product->getAttributeText($attributeCode);
        return $attributevalue;
    }

    public function getAttributeData($attributeCode)
    {
        return $this->getCurrentProduct()->getData($attributeCode);
    }

    public function getMultiselect($attributeCode, $includeadmin = false)
    {
        $product = $this->getCurrentProduct();
        $attrObj = $product->getResource()->getAttribute($attributeCode);
        $attrData = $product->getData($attributeCode);

        if(null === $attrData || trim($attrData) == '') {
            return null;
        }

        $attrData = explode(',', $attrData);

        $values = [];
        foreach ($attrData as $value) {
            if ($attrObj->usesSource()) {
                $values[$value] = $attrObj->getSource()->getOptionText($value);
            }
        }
        if (true === $includeadmin && $attrObj->usesSource()) {
            $attrObj->setStoreId(0);
            foreach ($attrData as $value) {
                $values[$value] = ['store' => $values[$value], 'admin' => $attrObj->getSource()->getOptionText($value)];
            }
            $attrObj->setStoreId($this->_storeManager->getStore()->getId());
        }

        return $values;
    }

    public function getSelect($attributeCode, $includeadmin = false)
    {
        $product = $this->getCurrentProduct();
        $attrObj = $product->getResource()->getAttribute($attributeCode);
        $attrData = $product->getData($attributeCode);

        if(null === $attrData || trim($attrData) == '') {
            return null;
        }

        $value = $attrObj->getSource()->getOptionText($attrData);

        if (true === $includeadmin && $attrObj->usesSource()) {
            $attrObj->setStoreId(0);
            $value = ['store' => $value, 'admin' => $attrObj->getSource()->getOptionText($attrData)];
            $attrObj->setStoreId($this->_storeManager->getStore()->getId());
        }

        return $value;
    }

    public function getAllOptions($attributeCode)
    {
        $attrOptions = $this->_productAttributeRepository->get($attributeCode)->getOptions();
        $values = array();
        foreach ($attrOptions as $attrOption) {
            $values[] = $attrOption->getValue();
        }

        return $values;
    }

    public function getConfigValue($field, $storeId = null)
    {
        return $this->_dataHelper->getGeneralConfig($field, $storeId);
    }
}
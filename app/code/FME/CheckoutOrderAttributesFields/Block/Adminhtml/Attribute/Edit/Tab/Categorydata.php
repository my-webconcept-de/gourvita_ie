<?php
namespace FME\CheckoutOrderAttributesFields\Block\Adminhtml\Attribute\Edit\Tab;

use Magento\Framework\Data\OptionSourceInterface;

class Categorydata implements OptionSourceInterface
{

    /**
     * @var \Magento\Catalog\Helper\_categoryHelper
     */
    protected $_categoryHelper;
    
    /**
     * @var \Magento\Catalog\Model\ResourceModel\Category\CollectionFactory
     */
    protected $categoryCollectionFactory;

    protected $categoryFlatConfig;


    public function __construct(
        \Magento\Catalog\Helper\Category $categoryHelper,
        \Magento\Catalog\Model\Indexer\Category\Flat\State $categoryFlatState,
        \Magento\Catalog\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory
    ) {
        $this->_categoryHelper = $categoryHelper;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
        $this->categoryFlatConfig = $categoryFlatState;
    }

    /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        $options = [];

        $categories = $this->categoryCollectionFactory->create();
        $categories->addAttributeToSelect('*');

        foreach ($categories as $category) {
            $options[] = [
                        'label' => str_repeat("--- ", $category->getLevel()).$category->getName(),
                        'value' => $category->getId(),
                    ];
        }

        unset($options[0]);

        return $options;
    }
}

<?php
namespace Magezon\ShopByBrand\Model;

use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Product\Attribute\CollectionFactory as AttributeCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;

class Layer extends \Magento\Catalog\Model\Layer
{
    /**
     * @var CollectionFactory
     */
    protected $productCollectionFactory;

    /**
     * @var \Magento\Framework\App\ResourceConnection
     */
    protected $resourceConnection;

    /**
     * @var \Magento\Framework\Registry
     */
    protected $coreRegistry;

    /**
     * @var \Magento\Framework\App\RequestInterface
     */
    protected $request;

    /**
     * @param \Magento\Catalog\Model\Layer\ContextInterface $context                    
     * @param \Magento\Catalog\Model\Layer\StateFactory     $layerStateFactory          
     * @param AttributeCollectionFactory                    $attributeCollectionFactory 
     * @param \Magento\Catalog\Model\ResourceModel\Product  $catalogProduct             
     * @param \Magento\Store\Model\StoreManagerInterface    $storeManager               
     * @param \Magento\Framework\Registry                   $registry                   
     * @param CategoryRepositoryInterface                   $categoryRepository         
     * @param CollectionFactory                             $productCollectionFactory   
     * @param \Magento\Framework\Registry                   $coreRegistry               
     * @param \Magento\Framework\App\ResourceConnection     $resourceConnection         
     * @param \Magento\Framework\App\RequestInterface       $request                    
     * @param array                                         $data                       
     */
    public function __construct(
        \Magento\Catalog\Model\Layer\ContextInterface $context,
        \Magento\Catalog\Model\Layer\StateFactory $layerStateFactory,
        AttributeCollectionFactory $attributeCollectionFactory,
        \Magento\Catalog\Model\ResourceModel\Product $catalogProduct,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Registry $registry,
        CategoryRepositoryInterface $categoryRepository,
        CollectionFactory $productCollectionFactory,
        \Magento\Framework\Registry $coreRegistry,
        \Magento\Framework\App\ResourceConnection $resourceConnection,
        \Magento\Framework\App\RequestInterface $request,
        array $data = []
    ) {
        $this->productCollectionFactory = $productCollectionFactory;
        $this->resourceConnection       = $resourceConnection;
        $this->coreRegistry             = $coreRegistry;
        $this->request                  = $request;
        parent::__construct(
            $context,
            $layerStateFactory,
            $attributeCollectionFactory,
            $catalogProduct,
            $storeManager,
            $registry,
            $categoryRepository,
            $data
        );
    }

    /**
     * @return \Magezon\ShopByBrand\Model\Brand
     */
    public function getCurrentBrand()
    {
        return $this->coreRegistry->registry('current_brand');
    }

    /**
     * Get brand product collection
     * @return \Magento\Catalog\Model\ResourceModel\Product\Collection
     * @throws \Zend_Date_Exception
     */
    public function getProductCollection()
    {
        if (isset($this->_productCollections['mgz_shopbybrand'])) {
            $collection = $this->_productCollections['mgz_shopbybrand'];
        } else {
            $collection = $this->productCollectionFactory->create();
            $brandIds = $this->getBrandIds();
            if (!empty($brandIds)) {
                $collection->getSelect()->joinRight(
                    [
                        'sbp' => $collection->getResource()->getTable('shopbybrand_brand_product')
                    ],
                    $this->resourceConnection->getConnection()->quoteInto(
                        sprintf(
                            '%s.entity_id = sbp.product_id AND sbp.brand_id IN (?)',
                            'e'
                        ),
                        $brandIds
                    ),
                    []
                );
            }
            $this->prepareProductCollection($collection);
            $this->_productCollections['mgz_shopbybrand'] = $collection;
        }
        return $collection;
    }

    /**
     * Brand Ids
     * 
     * @return array
     */
    public function getBrandIds()
    {
        $brandIds = [];
        if ($brand = $this->getCurrentBrand()) {
            $brandIds[] = $brand->getId();
        }
        $brandParam = $this->request->getParam(\Magezon\ShopByBrand\Model\Layer\Filter\Brand::REQUEST_VAR);
        if (($category = $this->getCurrentCategory()) && $brandParam) {
            $brandIds = explode("-", $brandParam);
        }
        return $brandIds;
    }
}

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

namespace Magezon\ShopByBrand\Model;

use Magento\Framework\Api\AttributeValueFactory;

class Category extends \Magento\Framework\Model\AbstractExtensibleModel implements 
	\Magento\Framework\DataObject\IdentityInterface,
	\Magezon\ShopByBrand\Api\Data\CategoryInterface
{
    /**
     * Entity code.
     * Can be used as part of method name for entity processing
     */
	const ENTITY    = 'shopbybrand_category';
	
	const CACHE_TAG = 'shopbybrand_category_c';

    /**#@-*/
    protected $_eventPrefix = 'shopbybrand_category';

    /**
     * Parameter name in event
     *
     * @var string
     */
    protected $_eventObject = 'category';

    /**
     * Model cache tag for clear cache in after save and after delete
     *
     * @var string
     */
    protected $_cacheTag = self::CACHE_TAG;

    
    /**
     * Attributes are that part of interface
     *
     * @var array
     */
    protected $interfaceAttributes = [
        'id',
        self::KEY_NAME,
        self::KEY_URL_KEY,
        self::KEY_IS_ACTIVE,
        self::KEY_IS_FEATURED,
        self::KEY_INCLUDE_IN_SIDEBAR,
        self::KEY_POSITION,
        self::KEY_UPDATED_AT,
        self::KEY_CREATED_AT,
        self::KEY_IMAGE,
        self::KEY_IMAGE_CONTENT,
        self::KEY_DESCRIPTION,
        self::KEY_META_TITLE,
        self::KEY_META_KEYWORDS,
        self::KEY_META_DESCRIPTION
    ];

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var \Magento\Framework\Filter\FilterManager
     */
    protected $filter;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Brand\Colleciton
     */
    protected $brandCollection;

    /**
     * @var \Magezon\Core\Helper\Data
     */
    protected $coreHelper;

    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $brandHelper;

    /**
     * @param \Magento\Framework\Model\Context                             $context                
     * @param \Magento\Framework\Registry                                  $registry               
     * @param \Magento\Framework\Api\ExtensionAttributesFactory            $extensionFactory       
     * @param AttributeValueFactory                                        $customAttributeFactory 
     * @param \Magento\Store\Model\StoreManagerInterface                   $storeManager           
     * @param \Magezon\Core\Helper\Data                                    $coreHelper             
     * @param \Magezon\ShopByBrand\Helper\Data                             $brandHelper            
     * @param \Magento\Framework\Filter\FilterManager                      $filter                 
     * @param \Magento\Framework\Model\ResourceModel\AbstractResource|null $resource               
     * @param \Magento\Framework\Data\Collection\AbstractDb|null           $resourceCollection     
     * @param array                                                        $data                   
     */
    public function __construct(
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\Api\ExtensionAttributesFactory $extensionFactory,
        AttributeValueFactory $customAttributeFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magezon\Core\Helper\Data $coreHelper,
        \Magezon\ShopByBrand\Helper\Data $brandHelper,
        \Magento\Framework\Filter\FilterManager $filter,
        \Magento\Framework\Model\ResourceModel\AbstractResource $resource = null,
        \Magento\Framework\Data\Collection\AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        $this->_storeManager = $storeManager;
        $this->filter        = $filter;
        $this->coreHelper    = $coreHelper;
        $this->brandHelper   = $brandHelper;
        parent::__construct(
            $context,
            $registry,
            $extensionFactory,
            $customAttributeFactory,
            $resource,
            $resourceCollection,
            $data
        );
    }

    /**
     * Initialize resource mode
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Magezon\ShopByBrand\Model\ResourceModel\Category::class);
    }

    /**
     * Retrieve default attribute set id
     *
     * @return int
     */
    public function getDefaultAttributeSetId()
    {
        return $this->getResource()->getEntityType()->getDefaultAttributeSetId();
    }

    /**
     * Retrieve all customer attributes
     *
     * @param bool $noDesignAttributes
     * @return array
     * @todo Use with Flat Resource
     * @SuppressWarnings(PHPMD.UnusedLocalVariable)
     */
    public function getAttributes($noDesignAttributes = false)
    {
        $result = $this->getResource()->loadAllAttributes($this)->getSortedAttributes();

        if ($noDesignAttributes) {
            foreach ($result as $k => $a) {
                if (in_array($k, $this->_designAttributes)) {
                    unset($result[$k]);
                }
            }
        }

        return $result;
    }

    /**
     * Return store id.
     *
     * If store id is underfined for category return current active store id
     *
     * @return integer
     */
    public function getStoreId()
    {
        if ($this->hasData('store_id')) {
            return (int)$this->_getData('store_id');
        }
        return (int)$this->_storeManager->getStore()->getId();
    }

    /**
     * Set store id
     *
     * @param int|string $storeId
     * @return $this
     */
    public function setStoreId($storeId)
    {
        if (!is_numeric($storeId)) {
            $storeId = $this->_storeManager->getStore($storeId)->getId();
        }
        $this->setData('store_id', $storeId);
        $this->getResource()->setStoreId($storeId);
        return $this;
    }

    /**
     * Validate attribute values
     *
     * @throws \Magento\Eav\Model\Entity\Attribute\Exception
     * @return true|array
     */
    public function validate()
    {
        return $this->_getResource()->validate($this);
    }

    /**
     * Get identities
     *
     * @return array
     */
    public function getIdentities()
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }

    /**
     * {@inheritdoc}
     *
     * @return \Magezon\ShopByBrand\Api\Data\CategoryExtensionInterface|null
     */
    public function getExtensionAttributes()
    {
        return $this->_getExtensionAttributes();
    }

    /**
     * {@inheritdoc}
     *
     * @param \Magezon\ShopByBrand\Api\Data\CategoryExtensionInterface $extensionAttributes
     * @return $this
     */
    public function setExtensionAttributes(\Magezon\ShopByBrand\Api\Data\CategoryExtensionInterface $extensionAttributes)
    {
        return $this->_setExtensionAttributes($extensionAttributes);
    }

    /**
     * @param string $attributeCode
     * @return bool|string
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getImageUrl($attributeCode = 'image')
    {
        $url   = false;
        $image = $this->getData($attributeCode);
        if ($image) {
            if (is_string($image)) {
                $url = $this->_storeManager->getStore()->getBaseUrl(
                    \Magento\Framework\UrlInterface::URL_TYPE_MEDIA
                ) . $image;
            } else {
                throw new \Magento\Framework\Exception\LocalizedException(
                    __('Something went wrong while getting the image url.')
                );
            }
        }
        return $url;
    }

    /**
     * Format URL key from name or defined key
     *
     * @param string $str
     * @return string
     */
    public function formatUrlKey($str)
    {
        return $this->filter->translitUrl($str);
    }

    /** API */
    /**
     * Get category name
     * 
     * @return string
     */
    public function getName()
    {
        return $this->_getData(self::KEY_NAME);
    }

    /**
     * Set category name
     * 
     * @param string $name
     * @return $this
     */
    public function setName($name)
    {
    	return $this->setData(self::KEY_NAME, $name);
    }

    /**
     * Check whether category is active
     * 
     * @return bool|null
     */
    public function getIsActive()
    {
        return $this->getData(self::KEY_IS_ACTIVE);
    }

    /**
     * Set whether category is active
     * 
     * @param bool $isActive
     * @return $this
     */
    public function setIsActive($isActive)
    {
    	return $this->setData(self::KEY_IS_ACTIVE, $isActive);
    }

    /**
     * Get category image
     * 
     * @return string|null
     */
    public function getImage()
    {
    	return $this->getData(self::KEY_IMAGE);
    }

    /**
     * Set category image
     * 
     * @param string $image
     * @return $this
     */
    public function setImage($image)
    {
    	return $this->setData(self::KEY_IMAGE, $image);
    }

    /**
     * Get category image content
     * 
     * @return mixed|string
     */
    public function getImageContent()
    {
        return $this->getData(self::KEY_IMAGE_CONTENT);
    }

    /**
     * Set category image content
     * 
     * @param mixed|string $imageContent
     * @return $this
     */
    public function setImageContent($imageContent)
    {
        return $this->setData(self::KEY_IMAGE_CONTENT, $imageContent);
    }

    /**
     * Get brand description
     * 
     * @return string|null
     */
    public function getDescription($filter = false)
    {
        $decription = $this->_getData(self::KEY_DESCRIPTION);
        if ($filter) {
            $decription = $this->coreHelper->filter($decription);
        }
        return $decription;
    }

    /**
     * Set category description
     * 
     * @param string|null
     * @return $this
     */
    public function setDescription($description)
    {
    	return $this->setData(self::KEY_DESCRIPTION, $description);
    }

    /**
     * Get category position
     * 
     * @return int|null
     */
    public function getPosition()
    {
        return $this->getData(self::KEY_POSITION);
    }

    /**
     * Set category position
     * 
     * @param string $position
     * @return $this
     */
    public function setPosition($position)
    {
    	return $this->setData(self::KEY_POSITION, $position);
    }

    /**
     * Get category url
     * 
     * @return string
     */
    public function getUrlKey()
    {
        return $this->getData(self::KEY_URL_KEY);
    }

    /**
     * Set category url
     * 
     * @param string $urlKey
     * @return $this
     */
    public function setUrlKey($urlKey)
    {
    	return $this->setData(self::KEY_URL_KEY, $urlKey);
    }

    /**
     * @return string|null
     */
    public function getCreatedAt()
    {
        return $this->getData(self::KEY_CREATED_AT);
    }

    /**
     * @param string $createdAt
     * @return $this
     */
    public function setCreatedAt($createdAt)
    {
    	return $this->setData(self::KEY_CREATED_AT, $createdAt);
    }

    /**
     * @return string|null
     */
    public function getUpdatedAt()
    {
        return $this->getData(self::KEY_UPDATED_AT);
    }

    /**
     * @param string $updatedAt
     * @return $this
     */
    public function setUpdatedAt($updatedAt)
    {
    	return $this->setData(self::KEY_UPDATED_AT, $updatedAt);
    }


    /**
     * Check whether category is featured
     * 
     * @return bool|null
     */
    public function getIsFeatured()
    {
        return $this->getData(self::KEY_IS_FEATURED);
    }

    /**
     * Set whether category is featured
     * 
     * @param bool $isFeatured
     * @return $this
     */
    public function setIsFeatured($isFeatured)
    {
        return $this->setData(self::KEY_IS_FEATURED, $isFeatured);
    }

    /**
     * Get category include in sidebar
     * 
     * @return bool|null
     */
    public function getIncludeInSidebar()
    {
        return $this->getData(self::KEY_INCLUDE_IN_SIDEBAR);
    }

    /**
     * Set whether category include in sidebar
     * 
     * @param bool $includeInSidebar
     * @return $this
     */
    public function setIncludeInSidebar($includeInSidebar)
    {
        return $this->setData(self::KEY_INCLUDE_IN_SIDEBAR, $includeInSidebar);
    }

    /**
     * Get category meta title
     * 
     * @return string|null
     */
    public function getMetaTitle()
    {
        return $this->getData(self::KEY_META_TITLE);
    }

    /**
     * Set category meta title
     * 
     * @param string $metaTitle
     * @return $this
     */
    public function setMetaTitle($metaTitle)
    {
        return $this->setData(self::KEY_META_TITLE, $metaTitle);
    }

    /**
     * Get category meta key words
     * 
     * @return string|null
     */
    public function getMetaKeywords()
    {
        return $this->getData(self::KEY_META_KEYWORDS);
    }

    /**
     * Set category meta title
     * 
     * @param string $metaKeywords
     * @return $this
     */
    public function setMetaKeywords($metaKeywords)
    {
        return $this->setData(self::KEY_META_KEYWORDS, $metaKeywords);
    }

    /**
     * Get category meta description
     * 
     * @return string|null
     */
    public function getMetaDescription()
    {
        return $this->getData(self::KEY_META_DESCRIPTION);
    }

    /**
     * Set category meta description
     * 
     * @param string $metaDescription
     * @return $this
     */
    public function setMetaDescription($metaDescription)
    {
        return $this->setData(self::KEY_META_DESCRIPTION, $metaDescription);
    }
    /**API**/
    
    /**
     * Retrieve array of brand id's for brand
     *
     * The array returned has the following format:
     * array($productId => $position)
     *
     * @return array
     */
    public function getBrandsPosition()
    {
        if (!$this->getId()) {
            return [];
        }

        $array = $this->getData('brands_position');
        if ($array === null) {
            $array = $this->_getResource()->getBrandsPosition($this);
            $this->setData('brands_position', $array);
        }
        return $array;
    }

    /**
     * Retrieve count brands of category
     *
     * @return int
     */
    public function getBrandCount()
    {
        $count = $this->_getResource()->getBrandCount($this);
        $this->setData(self::KEY_BRAND_COUNT, $count);
        return $this->getData(self::KEY_BRAND_COUNT);
    }

    /**
     * Retrieve category brand collection
     *
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Category\Collection
     */
    public function getBrandCollection()
    {
        if ($this->brandCollection === null) {
            $this->brandCollection  = $this->_getResource()->getBrandCollection($this->getId());
        }
        return $this->brandCollection;
    }

    /**
     * Get full brand url
     * 
     * @return string
     */
    public function getUrl()
    {
        $url       = $this->_storeManager->getStore()->getBaseUrl();
        $route     = $this->brandHelper->getConfig('general/route') . '/';
        $urlSuffix = $this->brandHelper->getConfig('general/url_suffix');
        return $url . $route . 'category/' . $this->getUrlKey() . $urlSuffix;
    }
}
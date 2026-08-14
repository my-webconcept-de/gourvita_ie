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

class Brand extends \Magento\Framework\Model\AbstractExtensibleModel implements 
    \Magento\Framework\DataObject\IdentityInterface,
    \Magezon\ShopByBrand\Api\Data\BrandInterface
{
    /**
     * Entity code.
     * Can be used as part of method name for entity processing
     */
    const ENTITY    = 'shopbybrand_brand';
    
    const CACHE_TAG = 'shopbybrand_brand_c';

    /**#@-*/
    protected $_eventPrefix = 'shopbybrand_brand';

    /**
     * Parameter name in event
     *
     * @var string
     */
    protected $_eventObject = 'brand';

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
    /**
     * Attributes are that part of interface
     *
     * @var array
     */
    protected $interfaceAttributes = [
        'id',
        self::KEY_NAME,
        self::KEY_IS_ACTIVE,
        self::KEY_IS_FEATURED,
        self::KEY_INCLUDE_IN_MENU,
        self::KEY_POSITION,
        self::KEY_UPDATED_AT,
        self::KEY_CREATED_AT,
        self::KEY_URL_KEY,
        self::KEY_LOGO,
        self::KEY_LOGO_CONTENT,
        self::KEY_IMAGE,
        self::KEY_IMAGE_CONTENT,
        self::KEY_SHORT_DESCRIPTION,
        self::KEY_DESCRIPTION,
        self::KEY_PAGE_LAYOUT,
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
     * @var int
     */
    protected $_brandIdCached;

    /**
     * Instance of category collection.
     *
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Category\Collection
     */
    protected $categoryCollection;

    /**
     * @var \Magento\Catalog\Model\ResourceModel\Product\Collection
     */
    protected $productCollection;

    /**
     * @var \Magezon\Core\Helper\Data
     */
    protected $coreHelper;

    /**
     * @var \Magezon\Core\Helper\Image
     */
    protected $imageHelper;

    /**
     * @var \Magezon\ShopByBrand\Model\ResourceModel\Product
     */
    protected $productResourceFactory;

    /**
     * @var \Magezon\ShopByBrand\Helper\Data
     */
    protected $brandHelper;

    /**
     * Assoc array of customer attributes
     *
     * @var array
     */
    protected $_attributes;

    /**
     * @param \Magento\Framework\Model\Context                             $context                
     * @param \Magento\Framework\Registry                                  $registry               
     * @param \Magento\Framework\Api\ExtensionAttributesFactory            $extensionFactory       
     * @param AttributeValueFactory                                        $customAttributeFactory 
     * @param \Magento\Store\Model\StoreManagerInterface                   $storeManager           
     * @param \Magento\Framework\Filter\FilterManager                      $filter                 
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Product             $productResourceFactory 
     * @param \Magezon\ShopByBrand\Helper\Data                             $brandHelper            
     * @param \Magezon\Core\Helper\Data                                    $coreHelper             
     * @param \Magezon\Core\Helper\Image                                   $imageHelper            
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
        \Magento\Framework\Filter\FilterManager $filter,
        \Magezon\ShopByBrand\Model\ResourceModel\Product $productResourceFactory,
        \Magezon\ShopByBrand\Helper\Data $brandHelper,
        \Magezon\Core\Helper\Data $coreHelper,
        \Magezon\Core\Helper\Image $imageHelper,
        \Magento\Framework\Model\ResourceModel\AbstractResource $resource = null,
        \Magento\Framework\Data\Collection\AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        $this->_storeManager          = $storeManager;
        $this->filter                 = $filter;
        $this->coreHelper             = $coreHelper;
        $this->imageHelper            = $imageHelper;
        $this->productResourceFactory = $productResourceFactory;
        $this->brandHelper            = $brandHelper;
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
        $this->_init(\Magezon\ShopByBrand\Model\ResourceModel\Brand::class);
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
     * Return store id.
     *
     * If store id is underfined for brand return current active store id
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
     * @return \Magezon\ShopByBrand\Api\Data\BrandExtensionInterface|null
     */
    public function getExtensionAttributes()
    {
        return $this->_getExtensionAttributes();
    }

    /**
     * {@inheritdoc}
     *
     * @param \Magezon\ShopByBrand\Api\Data\BrandExtensionInterface $extensionAttributes
     * @return $this
     */
    public function setExtensionAttributes(\Magezon\ShopByBrand\Api\Data\BrandExtensionInterface $extensionAttributes)
    {
        return $this->_setExtensionAttributes($extensionAttributes);
    }

    /** API */
    /**
     * Get brand name
     * 
     * @return string
     */
    public function getName()
    {
        return $this->_getData(self::KEY_NAME);
    }

    /**
     * Set brand name
     * 
     * @param string $name
     * @return $this
     */
    public function setName($name)
    {
        return $this->setData(self::KEY_NAME, $name);
    }

    /**
     * Check whether brand is active
     * 
     * @return bool|null
     */
    public function getIsActive()
    {
        return $this->_getData(self::KEY_IS_ACTIVE);
    }

    /**
     * Set whether brand is active
     * 
     * @param bool $isActive
     * @return $this
     */
    public function setIsActive($isActive)
    {
        return $this->setData(self::KEY_IS_ACTIVE, $isActive);
    }

    /**
     * Check whether brand is featured
     * 
     * @return bool|null
     */
    public function getIsFeatured()
    {
        return $this->_getData(self::KEY_IS_FEATURED);
    }

    /**
     * Set whether brand is featured
     * 
     * @param bool $isFeatured
     * @return $this
     */
    public function setIsFeatured($isFeatured)
    {
        return $this->setData(self::KEY_IS_FEATURED, $isFeatured);
    }

    /**
     * @return bool|null
     */
    public function getIncludeInMenu()
    {
        return $this->getData(self::KEY_INCLUDE_IN_MENU);
    }

    /**
     * @param bool $includeInMenu
     * @return $this
     */
    public function setIncludeInMenu($includeInMenu)
    {
        return $this->setData(self::KEY_INCLUDE_IN_MENU, $includeInMenu);
    }

    /**
     * Get brand image
     * 
     * @return string|null
     */
    public function getImage()
    {
        return $this->_getData(self::KEY_IMAGE);
    }

    /**
     * Set brand image
     * 
     * @param string $image
     * @return $this
     */
    public function setImage($image)
    {
        return $this->setData(self::KEY_IMAGE, $image);
    }

    /**
     * Get brand image content
     * 
     * @return mixed|string
     */
    public function getImageContent()
    {
        return $this->_getData(self::KEY_IMAGE_CONTENT);
    }

    /**
     * Set brand image content
     * 
     * @param mixed|string $image
     * @return $this
     */
    public function setImageContent($imageContent)
    {
        return $this->setData(self::KEY_IMAGE_CONTENT, $imageContent);
    }

    /**
     * Get brand thumbnail
     * 
     * @return string|null
     */
    public function getThumbnail()
    {
        return $this->_getData(self::KEY_LOGO);
    }

    /**
     * Set brand thumbnail
     * 
     * @param string $thumbnail
     * @return $this
     */
    public function setThumbnail($thumbnail)
    {
        return $this->setData(self::KEY_LOGO, $thumbnail);
    }

    /**
     * Get brand thumbnail content
     * 
     * @return mixed|string
     */
    public function getThumbnailContent()
    {
        return $this->_getData(self::KEY_LOGO_CONTENT);
    }

    /**
     * Set brand thumbnail content
     * 
     * @param mixed|string $thumbnail
     * @return $this
     */
    public function setThumbnailContent($thumbnailContent)
    {
        return $this->setData(self::KEY_LOGO_CONTENT, $thumbnailContent);
    }

    /**
     * Get brand position
     * 
     * @return int|null
     */
    public function getPosition()
    {
        return $this->_getData(self::KEY_POSITION);
    }

    /**
     * Set brand position
     * 
     * @param string $position
     * @return $this
     */
    public function setPosition($position)
    {
        return $this->setData(self::KEY_POSITION, $position);
    }

    /**
     * Get brand url
     * 
     * @return string
     */
    public function getUrlKey()
    {
        return $this->_getData(self::KEY_URL_KEY);
    }

    /**
     * Set brand url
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
        return $this->_getData(self::KEY_CREATED_AT);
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
        return $this->_getData(self::KEY_UPDATED_AT);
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
     * Get brand short description
     * 
     * @return string|null
     */
    public function getShortDescription($filter = false)
    {
        $shortDescription = $this->_getData(self::KEY_SHORT_DESCRIPTION);
        if ($filter) {
            $shortDescription = $this->coreHelper->filter($shortDescription);
        }
        return $shortDescription;
    }

    /**
     * Set brand short description
     * 
     * @param string $shortDescription
     * @return $this
     */
    public function setShortDescription($shortDescription)
    {
        return $this->setData(self::KEY_SHORT_DESCRIPTION, $shortDescription);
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
     * Set brand description
     * 
     * @param string $description
     * @return $this
     */
    public function setDescription($description)
    {
        return $this->setData(self::KEY_DESCRIPTION, $description);
    }

    /**
     * Get brand page layout
     * 
     * @return string|null
     */
    public function getPageLayout()
    {
        return $this->_getData(self::KEY_PAGE_LAYOUT);
    }

    /**
     * Set brand page layout
     * 
     * @param string $pageLayout
     * @return $this
     */
    public function setPageLayout($pageLayout)
    {
        return $this->setData(self::KEY_PAGE_LAYOUT, $pageLayout);
    }

    /**
     * Get brand meta title
     * 
     * @return string|null
     */
    public function getMetaTitle()
    {
        return $this->_getData(self::KEY_META_TITLE);
    }

    /**
     * Set brand meta title
     * 
     * @param string $metaTitle
     * @return $this
     */
    public function setMetaTitle($metaTitle)
    {
        return $this->setData(self::KEY_META_TITLE, $metaTitle);
    }

    /**
     * Get brand meta key words
     * 
     * @return string|null
     */
    public function getMetaKeywords()
    {
        return $this->_getData(self::KEY_META_KEYWORDS);
    }

    /**
     * Set brand meta title
     * 
     * @param string $metaKeywords
     * @return $this
     */
    public function setMetaKeywords($metaKeywords)
    {
        return $this->setData(self::KEY_META_KEYWORDS, $metaKeywords);
    }

    /**
     * Get brand meta description
     * 
     * @return string|null
     */
    public function getMetaDescription()
    {
        return $this->_getData(self::KEY_META_DESCRIPTION);
    }

    /**
     * Set brand meta description
     * 
     * @param string $metaDescription
     * @return $this
     */
    public function setMetaDescription($metaDescription)
    {
        return $this->setData(self::KEY_META_DESCRIPTION, $metaDescription);
    }
    /** API */

    /**
     * @param  int $imageWidth
     * @param  int $imageHeight
     * @param  int $quality
     * @param  string $dir
     * @return string
     */
    public function getImageUrl($imageWidth = 0, $imageHeight = 0, $quality = 100, $dir = 'magezon/shopbybrand/resized/image')
    {
        $url   = false;
        $image = $this->getData('image');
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

            if ($imageWidth) {
                $url = $this->imageHelper->resize($image, $imageWidth, $imageHeight, $quality, $dir);
            }
        }
        return $url;
    }

    /**
     * @param  int $logoWidth
     * @param  int $logoHeight
     * @param  int $quality
     * @param  string $dir
     * @return string
     */
    public function getLogoUrl($logoWidth = 0, $logoHeight = 0, $quality = 100, $dir = 'magezon/shopbybrand/resized/logo')
    {
        $url   = false;
        $image = $this->getData('logo');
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

            if ($logoWidth) {
                $url = $this->imageHelper->resize($image, $logoWidth, $logoHeight, $quality, $dir);
            }

        }
        return $url;
    }

    /**
     * Retrieve assigned category Ids
     *
     * @return array
     */
    public function getCategoryIds()
    {
        if (!$this->hasData('category_ids')) {
            $ids = $this->_getResource()->getCategoryIds($this->getId());
            $this->setData('category_ids', $ids);
        }
        return (array) $this->_getData('category_ids');
    }

    /**
     * Retrieve brand category collection
     *
     * @return \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection
     */
    public function getCategoryCollection()
    {
        if ($this->categoryCollection === null || $this->getId() != $this->_brandIdCached) {
            $categoryCollection   = $this->_getResource()->getCategoryCollection($this->getId());
            $this->setCategoryCollection($categoryCollection);
            $this->_brandIdCached = $this->getId();
        }
        return $this->categoryCollection;
    }

    /**
     * Set brand category collection
     *
     * @param \Magezon\ShopByBrand\Model\ResourceModel\Brand\Collection $categoryCollection
     * @return $this
     */
    protected function setCategoryCollection(\Magento\Framework\Data\Collection $categoryCollection)
    {
        $this->categoryCollection = $categoryCollection;
        return $this;
    }

    /**
     * Get category product collection
     *
     * @return \Magento\Framework\Data\Collection\AbstractDb
     */
    public function getProductCollection()
    {
        if ($this->productCollection === null) {
            $this->productCollection = $this->_getResource()->getProductCollection($this);
        }
        return $this->productCollection;
    }

    /**
     * Retrieve array of product id's for brand
     *
     * The array returned has the following format:
     * array($productId => $position)
     *
     * @return array
     */
    public function getProductsPosition()
    {
        $array = $this->getData('products_position');
        if ($array === null) {
            $array = $this->_getResource()->getProductsPosition($this->getId());
            $this->setData('products_position', $array);
        }
        return $array;
    }

    /**
     * Retrieve assigned product Ids
     *
     * @return array
     */
    public function getProductIds()
    {
        if (!$this->hasData('product_ids')) {
            $ids = $this->productResourceFactory->getBrandProductIds($this->getId());
            $this->setData('product_ids', $ids);
        } 
        return (array) $this->_getData('product_ids');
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
        return $url . $route . $this->getUrlKey() . $urlSuffix;
    }

    /**
     * Retrieve all brand attributes
     *
     * @return Attribute[]
     */
    public function getAttributes()
    {
        if ($this->_attributes === null) {
            $this->_attributes = $this->_getResource()->loadAllAttributes($this)->getSortedAttributes();
        }
        return $this->_attributes;
    }

    /**
     * Get brand attribute model object
     *
     * @param  string $attributeCode
     */
    public function getAttribute($attributeCode)
    {
        $this->getAttributes();
        if (isset($this->_attributes[$attributeCode])) {
            return $this->_attributes[$attributeCode];
        }
        return null;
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

    public function getNameFirstCharacter()
    {
        return strtolower(mb_substr($this->getData('name'), 0, 1));
    }
}
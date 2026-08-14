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

namespace Magezon\ShopByBrand\Api\Data;

interface BrandInterface extends \Magento\Framework\Api\CustomAttributesDataInterface
{
    /**#@+
     * Constants
     */
    const KEY_NAME              = 'name';
    const KEY_IS_ACTIVE         = 'is_active';
    const KEY_IS_FEATURED       = 'is_featured';
    const KEY_INCLUDE_IN_MENU   = 'include_in_menu';
    const KEY_POSITION          = 'position';
    const KEY_UPDATED_AT        = 'updated_at';
    const KEY_CREATED_AT        = 'created_at';
    const KEY_URL_KEY           = 'url_key';
    const KEY_LOGO              = 'logo';
    const KEY_LOGO_CONTENT      = 'logo_content';
    const KEY_IMAGE             = 'image';
    const KEY_IMAGE_CONTENT     = 'image_content';
    const KEY_SHORT_DESCRIPTION = 'short_description';
    const KEY_DESCRIPTION       = 'description';
    const KEY_PAGE_LAYOUT       = 'page_layout';
    const KEY_META_TITLE        = 'meta_title';
    const KEY_META_KEYWORDS     = 'meta_keywords';
    const KEY_META_DESCRIPTION  = 'meta_description';
    /**#@-*/

	/**
	 * Get brand id
	 * 
	 * @return int|null
	 */
    public function getId();

    /**
     * Set brand id
     * 
     * @param int $id
     * @return $this
     */
    public function setId($id);

    /**
     * Get brand name
     * 
     * @return string
     */
    public function getName();

    /**
     * Set brand name
     * 
     * @param string $name
     * @return $this
     */
    public function setName($name);

    /**
     * Check whether brand is active
     * 
     * @return bool|null
     */
    public function getIsActive();

    /**
     * Set whether brand is active
     * 
     * @param bool $isActive
     * @return $this
     */
    public function setIsActive($isActive);

    /**
     * Check whether brand is featured
     * 
     * @return bool|null
     */
    public function getIsFeatured();

    /**
     * Set whether brand is featured
     * 
     * @param bool $isFeatured
     * @return $this
     */
    public function setIsFeatured($isFeatured);

    /**
     * @return bool|null
     */
    public function getIncludeInMenu();

    /**
     * @param bool $includeInMenu
     * @return $this
     */
    public function setIncludeInMenu($includeInMenu);

    /**
     * Get brand image
     * 
     * @return string|null
     */
    public function getImage();

    /**
     * Set brand image
     * 
     * @param string $image
     * @return $this
     */
    public function setImage($image);

    /**
     * Get brand image content
     * 
     * @return mixed|string
     */
    public function getImageContent();

    /**
     * Set brand image content
     * 
     * @param mixed|string $image
     * @return $this
     */
    public function setImageContent($imageContent);

	/**
     * Get brand logo
     * 
     * @return string|null
     */
    public function getThumbnail();

    /**
     * Set brand logo
     * 
     * @param string $logo
     * @return $this
     */
    public function setThumbnail($logo);

    /**
     * Get brand logo content
     * 
     * @return mixed|string
     */
    public function getThumbnailContent();

    /**
     * Set brand logo content
     * 
     * @param mixed|string $logoContent
     * @return $this
     */
    public function setThumbnailContent($logoContent);

    /**
     * Get brand position
     * 
     * @return int|null
     */
    public function getPosition();

    /**
     * Set brand position
     * 
     * @param string $position
     * @return $this
     */
    public function setPosition($position);

    /**
     * Get brand url
     * 
     * @return string
     */
    public function getUrlKey();

    /**
     * Set brand url
     * 
     * @param string $urlKey
     * @return $this
     */
    public function setUrlKey($urlKey);

    /**
     * @return string|null
     */
    public function getCreatedAt();

    /**
     * @param string $createdAt
     * @return $this
     */
    public function setCreatedAt($createdAt);

    /**
     * @return string|null
     */
    public function getUpdatedAt();

    /**
     * @param string $updatedAt
     * @return $this
     */
    public function setUpdatedAt($updatedAt);

    /**
     * Get brand short description
     * 
     * @return string|null
     */
    public function getShortDescription();

    /**
     * Set brand short description
     * 
     * @param string $shortDescription
     * @return $this
     */
    public function setShortDescription($shortDescription);

    /**
     * Get brand description
     * 
     * @return string|null
     */
    public function getDescription();

    /**
     * Set brand description
     * 
     * @param string $description
     * @return $this
     */
    public function setDescription($description);

    /**
     * Get brand page layout
     * 
     * @return string|null
     */
    public function getPageLayout();

    /**
     * Set brand page layout
     * 
     * @param string $pageLayout
     * @return $this
     */
    public function setPageLayout($pageLayout);

    /**
     * Get brand meta title
     * 
     * @return string|null
     */
    public function getMetaTitle();

    /**
     * Set brand meta title
     * 
     * @param string $metaTitle
     * @return $this
     */
    public function setMetaTitle($metaTitle);

    /**
     * Get brand meta key words
     * 
     * @return string|null
     */
    public function getMetaKeywords();

    /**
     * Set brand meta title
     * 
     * @param string $metaKeywords
     * @return $this
     */
    public function setMetaKeywords($metaKeywords);

    /**
     * Get brand meta description
     * 
     * @return string|null
     */
    public function getMetaDescription();

    /**
     * Set brand meta description
     * 
     * @param string $metaDescription
     * @return $this
     */
    public function setMetaDescription($metaDescription);

    /**
     * Retrieve existing extension attributes object or create a new one.
     *
     * @return \Magezon\ShopByBrand\Api\Data\BrandExtensionInterface|null
     */
    public function getExtensionAttributes();

    /**
     * Set an extension attributes object.
     *
     * @param \Magezon\ShopByBrand\Api\Data\BrandExtensionInterface $extensionAttributes
     * @return $this
     */
    public function setExtensionAttributes(\Magezon\ShopByBrand\Api\Data\BrandExtensionInterface $extensionAttributes);
}
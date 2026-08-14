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

interface CategoryInterface extends \Magento\Framework\Api\CustomAttributesDataInterface
{
    /**#@+
     * Constants
     */
    const KEY_NAME               = 'name';
    const KEY_IS_ACTIVE          = 'is_active';
    const KEY_IS_FEATURED        = 'is_featured';
    const KEY_INCLUDE_IN_SIDEBAR = 'include_in_sidebar';
    const KEY_POSITION           = 'position';
    const KEY_UPDATED_AT         = 'updated_at';
    const KEY_CREATED_AT         = 'created_at';
    const KEY_URL_KEY            = 'url_key';
    const KEY_IMAGE              = 'image';
    const KEY_IMAGE_CONTENT      = 'image_content';
    const KEY_DESCRIPTION        = 'description';
    const KEY_META_TITLE         = 'meta_title';
    const KEY_META_KEYWORDS      = 'meta_keywords';
    const KEY_META_DESCRIPTION   = 'meta_description';
    const KEY_BRAND_COUNT        = 'brand_count';
    /**#@-*/

	/**
     * Get category id
     * 
     * @return int|null
	 */
    public function getId();

    /**
     * Set category id
     * 
     * @param int $id
     * @return $this
     */
    public function setId($id);

    /**
     * Get category name
     * 
     * @return string
     */
    public function getName();

    /**
     * Set category name
     * 
     * @param string $name
     * @return $this
     */
    public function setName($name);

    /**
     * Check whether category is active
     * 
     * @return bool|null
     */
    public function getIsActive();

    /**
     * Set whether category is active
     * 
     * @param bool $isActive
     * @return $this
     */
    public function setIsActive($isActive);

    /**
     * Check whether category is featured
     * 
     * @return bool|null
     */
    public function getIsFeatured();

    /**
     * Set whether category is featured
     * 
     * @param bool $isFeatured
     * @return $this
     */
    public function setIsFeatured($isFeatured);

    /**
     * Get category include in sidebar
     * 
     * @return bool|null
     */
    public function getIncludeInSidebar();

    /**
     * Set whether category include in sidebar
     * 
     * @param bool $includeInSidebar
     * @return $this
     */
    public function setIncludeInSidebar($includeInSidebar);

    /**
     * Get category image
     * 
     * @return string|null
     */
    public function getImage();

    /**
     * Set category image
     * 
     * @param string $image
     * @return $this
     */
    public function setImage($image);

    /**
     * Get category image content
     * 
     * @return mixed|string
     */
    public function getImageContent();

    /**
     * Set category image content
     * 
     * @param mixed|string $image
     * @return $this
     */
    public function setImageContent($imageContent);

    /**
     * Get category description
     * 
     * @return string|null
     */
    public function getDescription();

    /**
     * Set category description
     * 
     * @param string $description
     * @return $this
     */
    public function setDescription($description);

    /**
     * Get category meta title
     * 
     * @return string|null
     */
    public function getMetaTitle();

    /**
     * Set category meta title
     * 
     * @param string $metaTitle
     * @return $this
     */
    public function setMetaTitle($metaTitle);

    /**
     * Get category meta key words
     * 
     * @return string|null
     */
    public function getMetaKeywords();

    /**
     * Set category meta title
     * 
     * @param string $metaKeywords
     * @return $this
     */
    public function setMetaKeywords($metaKeywords);

    /**
     * Get category meta description
     * 
     * @return string|null
     */
    public function getMetaDescription();

    /**
     * Set category meta description
     * 
     * @param string $metaDescription
     * @return $this
     */
    public function setMetaDescription($metaDescription);

    /**
     * Get category position
     * 
     * @return int|null
     */
    public function getPosition();

    /**
     * Set category position
     * 
     * @param string $position
     * @return $this
     */
    public function setPosition($position);

    /**
     * Get category url
     * 
     * @return string
     */
    public function getUrlKey();

    /**
     * Set category url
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
     * Retrieve existing extension attributes object or create a new one.
     *
     * @return \Magezon\ShopByBrand\Api\Data\CategoryExtensionInterface|null
     */
    public function getExtensionAttributes();

    /**
     * Set an extension attributes object.
     *
     * @param \Magezon\ShopByBrand\Api\Data\CategoryExtensionInterface $extensionAttributes
     * @return $this
     */
    public function setExtensionAttributes(\Magezon\ShopByBrand\Api\Data\CategoryExtensionInterface $extensionAttributes);
}
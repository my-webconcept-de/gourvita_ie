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

namespace Magezon\ShopByBrand\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchVersionInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Api\AttributeRepositoryInterface;
use Magezon\ShopByBrand\Setup\BrandSetupFactory;

class AddBrandIdsProductAttribute implements DataPatchInterface, PatchVersionInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    private $moduleDataSetup;

    /**
     * @var EavSetupFactory
     */
    private $eavSetupFactory;

    /**
     * @var AttributeRepositoryInterface
     */
    private $attributeRepository;

    /**
     * @var BrandSetupFactory
     */
    private $brandSetupFactory;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param EavSetupFactory $eavSetupFactory
     * @param AttributeRepositoryInterface $attributeRepository
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory,
        AttributeRepositoryInterface $attributeRepository,
        BrandSetupFactory $brandSetupFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
        $this->attributeRepository = $attributeRepository;
        $this->brandSetupFactory = $brandSetupFactory;
    }

    /**
     * {@inheritdoc}
     */
    public function apply()
    {
        /** @var \Magezon\ShopByBrand\Setup\BrandSetup $brandSetup */
        $brandSetup = $this->brandSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $brandSetup->installEntities();

        $entityType = \Magento\Catalog\Model\Product::ENTITY;
        $attributeCode = 'brand_ids';
        //$attribute = $this->attributeRepository->get($entityType, $attributeCode);
        try {
            $attribute = $this->attributeRepository->get($entityType, $attributeCode);
        } catch (\Exception $e) {}

        if (!isset($attribute) || !$attribute || !$attribute->getAttributeId()) {
            /** @var EavSetup $eavSetup */
            $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);

            /**
             * Install eav entity types to the eav/entity_type table
             */
            $eavSetup->addAttribute(
                $entityType,
                $attributeCode,
                [
                    'type'                  => 'static',
                    'label'                 => 'Brands',
                    'global'                => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                    'backend'               => \Magezon\ShopByBrand\Model\Product\Attribute\Backend\Brand::class,
                    'required'              => false,
                    'sort_order'            => 9,
                    'visible'               => true,
                    'group'                 => 'General',
                    'is_used_in_grid'       => false,
                    'is_visible_in_grid'    => false,
                    'is_filterable_in_grid' => false,
                    'is_filterable'         => true
                ]
            );
        }
    }

    /**
     * {@inheritdoc}
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public static function getVersion()
    {
        return '2.0.0';
    }

    /**
     * {@inheritdoc}
     */
    public function getAliases()
    {
        return [];
    }
}

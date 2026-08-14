<?php

/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace FME\CheckoutOrderAttributesFields\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Patch is mechanism, that allows to do atomic upgrade data changes
 */
class DataPatch implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface $moduleDataSetup
     */
    private $moduleDataSetup;
    /**
     * @var \FME\CheckoutOrderAttributesFields\Setup\CheckoutOrderAttributesFieldsSetupFactory
     */
    private $checkoutorderattributesfieldsSetupFactory;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param \FME\CheckoutOrderAttributesFields\Setup\CheckoutOrderAttributesFieldsSetupFactory $checkoutorderattributesfieldsSetupFactory
     */
    public function __construct(ModuleDataSetupInterface $moduleDataSetup, \FME\CheckoutOrderAttributesFields\Setup\CheckoutOrderAttributesFieldsSetupFactory $checkoutorderattributesfieldsSetupFactory)
    {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->checkoutorderattributesfieldsSetupFactory = $checkoutorderattributesfieldsSetupFactory;
    }

    /**
     * Do Upgrade
     *
     * @return void
     */
    public function apply()
    {
        /** @var \Magento\Catalog\Setup\CheckoutOrderAttributesFieldsSetup $checkoutorderattributesfieldsSetup */
        $checkoutorderattributesfieldsSetup = $this->checkoutorderattributesfieldsSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $checkoutorderattributesfieldsSetup->installEntities();
    }

    /**
     * @inheritdoc
     */
    public function getAliases()
    {
        return [];
    }

    /**
     * @inheritdoc
     */
    public static function getDependencies()
    {
        return [];
    }
}

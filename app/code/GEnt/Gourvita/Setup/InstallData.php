<?php
/**
 * This file is part of something not seen so far
 * (c) Michael Grüner <info@gruener-entwickler.de>
 * All rights reserved
 *
 * Reuse or modification of this source code is allowed
 * without written permission from the author
 *
 * @category   GEnt
 * @package    GEnt_MODULE
 * @copyright  Copyright (c) 2020 Michael Grüner (https://gruener-entwickler.de)
 * @author     Michael Grüner <info@gruener-entwickler.de>
 */

namespace GEnt\Gourvita\Setup;

use Magento\Framework\Setup\InstallDataInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Sales\Model\Order;

class InstallData implements InstallDataInterface
{
    /**
     * @var \Magento\Sales\Setup\SalesSetupFactory
     */
    protected $salesSetupFactory;



    /**
     * @param \Magento\Sales\Setup\SalesSetupFactory $salesSetupFactory
     */
    public function __construct(
        \Magento\Sales\Setup\SalesSetupFactory $salesSetupFactory
    )
    {
        $this->salesSetupFactory = $salesSetupFactory;
    }



    /**
     * {@inheritDoc}
     */
    public function install(ModuleDataSetupInterface $setup, ModuleContextInterface $context)
    {
        $installer = $setup;

        $installer->startSetup();

        $salesSetup = $this->salesSetupFactory->create(['resourceName' => 'sales_setup', 'setup' => $installer]);

        $salesSetup->addAttribute(Order::ENTITY, 'is_alcohol', [
            'type' => \Magento\Framework\DB\Ddl\Table::TYPE_BOOLEAN,
            'visible' => true,
            'nullable' => true
        ]);
        $salesSetup->addAttribute(Order::ENTITY, 'is_dsgvo_tracking', [
            'type' => \Magento\Framework\DB\Ddl\Table::TYPE_BOOLEAN,
            'visible' => true,
            'nullable' => true
        ]);
        $salesSetup->addAttribute(Order::ENTITY, 'wunschdatum', [
            'type' => \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
            'visible' => true,
            'nullable' => true
        ]);
        $salesSetup->addAttribute(Order::ENTITY, 'erstbesteller', [
            'type' => \Magento\Framework\DB\Ddl\Table::TYPE_BOOLEAN,
            'visible' => true,
            'nullable' => true
        ]);

        $installer->getConnection()->addColumn(
            $installer->getTable('sales_order_grid'),
            'is_alcohol',
            [
                'type' => \Magento\Framework\DB\Ddl\Table::TYPE_BOOLEAN,
                'comment' => 'Alkohol enthalten'
            ]
        );
        $installer->getConnection()->addColumn(
            $installer->getTable('sales_order_grid'),
            'is_dsgvo_tracking',
            [
                'type' => \Magento\Framework\DB\Ddl\Table::TYPE_BOOLEAN,
                'comment' => 'DSGVO Tracking'
            ]
        );
        $installer->getConnection()->addColumn(
            $installer->getTable('sales_order_grid'),
            'wunschdatum',
            [
                'type' => \Magento\Framework\DB\Ddl\Table::TYPE_TEXT,
                'comment' => 'Wunschdatum'
            ]
        );

        $installer->endSetup();
    }
}
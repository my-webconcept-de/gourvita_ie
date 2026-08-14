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

namespace Magezon\ShopByBrand\Block\Adminhtml;

class TopMenu extends \Magezon\Core\Block\Adminhtml\TopMenu
{
	/**
	 * Init menu items
	 * 
	 * @return array
	 */
	public function intLinks()
	{
		$links = [
			[
				[
					'title'    => __('Add New Category'),
					'link'     => $this->getUrl('shopbybrand/category/new'),
					'resource' => 'Magezon_ShopByBrand::category_save'
				],
				[
					'title'    => __('Manage Categories'),
					'link'     => $this->getUrl('shopbybrand/category'),
					'resource' => 'Magezon_ShopByBrand::category'
				],
				[
					'title'    => __('Settings'),
					'link'     => $this->getUrl('adminhtml/system_config/edit/section/shopbybrand'),
					'resource' => 'Magezon_ShopByBrand::settings'
				]
			],
			[
				[
					'title'    => __('Add New Brand'),
					'link'     => $this->getUrl('shopbybrand/brand/new'),
					'resource' => 'Magezon_ShopByBrand::brand_save'
				],
				[
					'title'    => __('Manage Brands'),
					'link'     => $this->getUrl('shopbybrand/brand'),
					'resource' => 'Magezon_ShopByBrand::brand'
				],
				[
					'title'    => __('Flush Images Cache'),
					'link'     => $this->getUrl('shopbybrand/cache/cleanImages'),
					'resource' => 'Magezon_ShopByBrand::brand'
				]
			],
			[
				'class' => 'separator'
			],
			[
				'title'  => __('User Guide'),
				'link'   => 'https://magezon.com/pub/media/productfile/shopbybrand-v1.0.0-installation-guides.pdf',
				'target' => '_blank'
			],
			[
				'title'  => __('Change Log'),
				'link'   => 'https://www.magezon.com/magento-2-shop-by-brand-extension.html#release_notes',
				'target' => '_blank'
			],
			[
				'title'  => __('Get Support'),
				'link'   => $this->getSupportLink(),
				'target' => '_blank'
			]
		];
		return $links;
	}
}
<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace MyWebconcept\Extend\Helper\Product;

use Magento\Framework\App\ObjectManager;
use Magento\Framework\Escaper;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Catalog\Helper\Product\Configuration\ConfigurationInterface;
use Magento\Framework\App\Helper\AbstractHelper;

/**
 * Helper for fetching properties by product configurational item
 *
 * @SuppressWarnings(PHPMD.LongVariable)
 */
class Configuration extends \Magento\Catalog\Helper\Product\Configuration
{
    /**
     * Filter manager
     *
     * @var \Magento\Framework\Filter\FilterManager
     */
    protected $filter;

    /**
     * Product option factory
     *
     * @var \Magento\Catalog\Model\Product\OptionFactory
     */
    protected $_productOptionFactory;

    /**
     * Magento string lib
     *
     * @var \Magento\Framework\Stdlib\StringUtils
     */
    protected $string;

    /**
     * @var Json
     */
    private $serializer;

    /**
     * @var Escaper
     */
    private $escaper;

    protected $gentHelper;



    /**
     * @param \Magento\Framework\App\Helper\Context $context
     * @param \Magento\Catalog\Model\Product\OptionFactory $productOptionFactory
     * @param \Magento\Framework\Filter\FilterManager $filter
     * @param \Magento\Framework\Stdlib\StringUtils $string
     * @param Json $serializer
     * @param Escaper $escaper
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Catalog\Model\Product\OptionFactory $productOptionFactory,
        \Magento\Framework\Filter\FilterManager $filter,
        \Magento\Framework\Stdlib\StringUtils $string,
        Json $serializer = null,
        Escaper $escaper = null,
        \GEnt\Gourvita\Helper\Data $gentHelper
    )
    {
        $this->_productOptionFactory = $productOptionFactory;
        $this->filter = $filter;
        $this->string = $string;
        $this->serializer = $serializer ?: ObjectManager::getInstance()->get(Json::class);
        $this->escaper = $escaper ?: ObjectManager::getInstance()->get(Escaper::class);
        $this->gentHelper = $gentHelper;

        parent::__construct($context, $productOptionFactory, $filter, $string, $serializer, $escaper);
    }



    /**
     * Retrieves product configuration options
     *
     * @param \Magento\Catalog\Model\Product\Configuration\Item\ItemInterface $item
     * @return array
     */
    public function getCustomOptions(\Magento\Catalog\Model\Product\Configuration\Item\ItemInterface $item)
    {
        $product = $item->getProduct();
        $options = [];
        $optionIds = $item->getOptionByCode('option_ids');

        if ($optionIds)
        {
            $options = [];
            foreach (explode(',', $optionIds->getValue()) as $optionId)
            {
                $option = $product->getOptionById($optionId);
                if ($option)
                {
                    $itemOption = $item->getOptionByCode('option_' . $option->getId());
                    /** @var $group \Magento\Catalog\Model\Product\Option\Type\DefaultType */
                    $group = $option->groupFactory($option->getType())
                        ->setOption($option)
                        ->setConfigurationItem($item)
                        ->setConfigurationItemOption($itemOption);

                    if ('file' == $option->getType())
                    {
                        $downloadParams = $item->getFileDownloadParams();
                        if ($downloadParams)
                        {
                            $url = $downloadParams->getUrl();
                            if ($url)
                            {
                                $group->setCustomOptionDownloadUrl($url);
                            }
                            $urlParams = $downloadParams->getUrlParams();
                            if ($urlParams)
                            {
                                $group->setCustomOptionUrlParams($urlParams);
                            }
                        }
                    }
                    $options[] = [
                        'label' => $option->getTitle(),
                        'value' => $group->getFormattedOptionValue($itemOption->getValue()),
                        'print_value' => $group->getPrintableOptionValue($itemOption->getValue()),
                        'option_id' => $option->getId(),
                        'option_type' => $option->getType(),
                        'custom_view' => $group->isCustomizedView(),
                    ];
                }
            }
        }


        $addOptions = $item->getOptionByCode('additional_options');
        if ($addOptions)
        {
            if ($addOptions = $this->serializer->unserialize($addOptions->getValue()))
            {
                foreach ($addOptions as $k => $addOption)
                {
                    if ($addOption['label'] == $this->gentHelper::UNIQUE_ITEM_LABEL)
                    {
                        unset($addOptions[$k]);
                    }
                }
                if (!empty($addOptions))
                {
                    $options = array_merge($options, $addOptions);
                }
            }
        }

        return $options;
    }
}

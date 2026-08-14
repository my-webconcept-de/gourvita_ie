<?php
namespace MyWebconcept\Extend\Block\Theme;

use Magento\Customer\Block\Account\SortLinkInterface;

class LinkSortable extends \Magento\Framework\View\Element\Html\Link implements SortLinkInterface
{
    /**
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Magento\Customer\Model\Url $customerUrl
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * {@inheritdoc}
     * @since 101.0.0
     */
    public function getSortOrder()
    {
        return $this->getData(self::SORT_ORDER);
    }

    /**
     * Get href URL
     *
     * @return string
     */
    public function getHref()
    {
        if(null !== $href = $this->getData('href')) {
            return $href;
        }
        return $this->getUrl($this->getPath());
    }
}

<?php
namespace MyWebconcept\Gourvita\Block;

/**
 * SocialIconLinks
 */
class SocialIconLinks extends \Magento\Framework\View\Element\Template
{
    protected $_pagetypes = [
      'facebook',
      'instagram'
    ];

    protected $_dataHelper;


    /**
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param MyWebconcept\Gourvita\Helper $dataHelper
     * @param array $data
     */
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \MyWebconcept\Gourvita\Helper\Data $dataHelper,
        array $data = []
    )
    {
        $this->_dataHelper = $dataHelper;
        parent::__construct($context, $data);
    }

    /**
     * Get Social-Page-Types
     *
     * @return string
     */
    public function getPageTypes()
    {
        return $this->_pagetypes;
    }

    /**
     * Get Config-Social-Link
     *
     * @return string
     */
    public function getConfigLink($page, $storeId = null)
    {
        return $this->_dataHelper->getGeneralConfig('sociallinks/'. $page, $storeId);
    }

    /**
     * Render block HTML
     *
     * @return string
     */
    protected function _toHtml()
    {
        if (false != $this->getTemplate()) {
            return parent::_toHtml();
        }

        $sociallinks = [];
        foreach($this->getPageTypes() as $pt) {

            if(null === $plink = $this->getConfigLink($pt)) {
                continue;
            }

            $sociallinks[] = '<li><a class="social-icon-link '.$pt.'" href="'.$plink.'" target="_blank" ><img src="'.$this->getViewFileUrl('images/social-icons/'.$pt.'.svg').'" alt="'.$pt.'" class="social-icon-link-img"></a></li>';
        }

        return implode('', $sociallinks);
    }
}
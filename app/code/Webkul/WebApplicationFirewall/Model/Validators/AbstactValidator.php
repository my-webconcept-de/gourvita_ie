<?php
/**
 * Webkul Software.
 *
 * @category Webkul
 * @package Webkul_WebApplicationFirewall
 * @author Webkul
 * @copyright Copyright (c) WebkulSoftware Private Limited (https://webkul.com)
 * @license https://store.webkul.com/license.html
 *
 */
namespace Webkul\WebApplicationFirewall\Model\Validators;

use Webkul\WebApplicationFirewall\Integrations\AbuseIPDBInterface;
use Webkul\WebApplicationFirewall\Api\Data\VulnerabilityInterfaceFactory;

/**
 * Abstract validator model
 */
abstract class AbstactValidator extends \Magento\Framework\DataObject
{
    /**
     * @var \Webkul\WebApplicationFirewall\Helper\Data
     */
    protected $helper;

    /**
     * @var \Webkul\WebApplicationFirewall\Helper\Integration
     */
    protected $integrationHelper;

    /**
     * @var string
     */
    protected $validationType = null;

    /**
     * @var AbuseIPDBInterface
     */
    protected $abuseIPDB;

    /**
     * @var VulnerabilityInterfaceFactory
     */
    protected $vulnerabilityFactory;

    /**
     * @param \Webkul\WebApplicationFirewall\Helper\Data $helper
     * @param \Webkul\WebApplicationFirewall\Helper\Integration $integrationHelper
     * @param AbuseIPDBInterface $abuseIPDB
     * @param VulnerabilityInterfaceFactory $vulnerabilityFactory
     */
    public function __construct(
        \Webkul\WebApplicationFirewall\Helper\Data $helper,
        \Webkul\WebApplicationFirewall\Helper\Integration $integrationHelper,
        AbuseIPDBInterface $abuseIPDB,
        VulnerabilityInterfaceFactory $vulnerabilityFactory
    ) {
        $this->helper = $helper;
        $this->integrationHelper = $integrationHelper;
        $this->abuseIPDB = $abuseIPDB;
        $this->vulnerabilityFactory = $vulnerabilityFactory;
    }

    /**
     * Validate method
     */
    abstract public function validate();
}

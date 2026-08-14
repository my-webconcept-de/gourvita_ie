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
 * @package    GEnt_Gourvita
 * @copyright  Copyright (c) 2021 Michael Grüner (https://gruener-entwickler.de)
 * @author     Michael Grüner <info@gruener-entwickler.de>
 */


namespace GEnt\Gourvita\Plugin\Model;


class MethodList
{
    protected $logger;



    public function __construct(\Psr\Log\LoggerInterface $logger)
    {
        $this->logger = $logger;
    }



    public function afterGetAvailableMethods(\Magento\Payment\Model\MethodList $subject, $result, \Magento\Quote\Api\Data\CartInterface $quote = null)
    {
        // gibt es ein Abo-Produkt im Warenkorb?
        $subscription = false;
        foreach ($quote->getItems() as $item)
        {
            if ($item->getData('is_subscription') == 1)
            {
                $subscription = true;
            }
        }
        $this->logger->debug("Zahlarten: Abo-Produkt? $subscription");

        foreach ($result as $key => $method)
        {
            $this->logger->debug("Zahlart: {$method->getCode()}");
            if ($subscription AND in_array($method->getCode(), []))
            {
                // Zahlart bei Abo-Produkt entfernen
                unset($result[$key]);
            }
            elseif (!$subscription AND in_array($method->getCode(), ['braintree', 'braintree_paypal', 'braintree_paypal_credit', 'braintree_paypal_paylater']))
            {
                // Zahlart ohne Abo-Produkt entfernen
                unset($result[$key]);
            }
        }
        return $result;
    }
}
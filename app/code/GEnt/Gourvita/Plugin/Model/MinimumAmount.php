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


class MinimumAmount
{
    protected $logger;



    public function __construct(\Psr\Log\LoggerInterface $logger)
    {
        $this->logger = $logger;
    }



    public function afterValidateMinimumAmount(\Magento\Quote\Model\Quote $subject, $result)
    {
        // Mindestbestellwert nicht erfüllt, prüfen auf Ausnahme
        if (!$result)
        {
            // gibt es ein Abo-Produkt im Warenkorb?
            foreach ($subject->getAllVisibleItems() as $item)
            {
                if ($item->getData('is_subscription') == 1)
                {
                    $result = true;
                }
            }
            $this->logger->debug("Mindestbestellwert: Abo-Produkt? $result");
        }

        return $result;
    }
}
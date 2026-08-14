<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace GEnt\FilterReview\Plugin\Model;

/**
 * Review model
 */
class Review
{
    protected $logger;



    public function __construct(\Psr\Log\LoggerInterface $logger)
    {
        $this->logger = $logger;
    }



    /**
     * Validate review summary fields
     *
     * @return bool|string[]
     */
    public function afterValidate(\Magento\Review\Model\Review $subject, $result)
    {
        if ($result)
        {
            // Validierung klappt => unerwünschte Zeichen rausfiltern
            $this->logger->debug("Review filtern");
            $pattern = '/[^A-Za-z0-9äöüÄÖÜß€\s\.\*\?,\-\/]/';
            $subject->setTitle(preg_replace($pattern, '', $subject->getTitle()));
            $subject->setNickname(preg_replace($pattern, '', $subject->getNickname()));
            $subject->setDetail(preg_replace($pattern, '', $subject->getDetail()));
        }

        return $result;
    }
}

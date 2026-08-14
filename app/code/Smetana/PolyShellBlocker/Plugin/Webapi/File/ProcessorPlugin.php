<?php

declare(strict_types=1);

namespace Smetana\PolyShellBlocker\Plugin\Webapi\File;

use Magento\Catalog\Model\Webapi\Product\Option\Type\File\Processor;
use Magento\Framework\Api\ImageContentInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Blockiert REST/WebAPI-Uploads für Custom-Option Typ „Datei“ (u. a. Base64/PolyShell-Pfad).
 */
class ProcessorPlugin
{
    /**
     * @param Processor $subject
     * @param ImageContentInterface $imageContent
     * @return void
     * @throws LocalizedException
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeProcessFileContent(Processor $subject, ImageContentInterface $imageContent): void
    {
        throw new LocalizedException(
            __('File uploads for product custom options are disabled for security reasons.')
        );
    }
}

<?php

declare(strict_types=1);

namespace Smetana\PolyShellBlocker\Plugin\Catalog\Product\Option\Type\File;

use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Type\File\ValidatorFile;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\HTTP\Adapter\FileTransferFactory;

/**
 * Blockiert Storefront-Uploads (multipart), nur wenn wirklich eine Datei gesendet wird.
 */
class ValidatorFilePlugin
{
    /**
     * @var FileTransferFactory
     */
    private $httpFactory;

    public function __construct(FileTransferFactory $httpFactory)
    {
        $this->httpFactory = $httpFactory;
    }

    /**
     * @param ValidatorFile $subject
     * @param callable $proceed
     * @param DataObject $processingParams
     * @param Option $option
     * @return array
     * @throws LocalizedException
     */
    public function aroundValidate(
        ValidatorFile $subject,
        callable $proceed,
        DataObject $processingParams,
        Option $option
    ): array {
        $upload = $this->httpFactory->create();
        $file = $processingParams->getFilesPrefix() . 'options_' . $option->getId() . '_file';
        if ($upload->isUploaded($file)) {
            throw new LocalizedException(
                __('File uploads for product custom options are disabled for security reasons.')
            );
        }

        return $proceed($processingParams, $option);
    }
}

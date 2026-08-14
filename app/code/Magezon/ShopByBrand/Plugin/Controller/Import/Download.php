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

namespace Magezon\ShopByBrand\Plugin\Controller\Import;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\ImportExport\Controller\Adminhtml\Import as ImportController;
use Magento\Framework\App\Filesystem\DirectoryList;

class Download
{
    const SAMPLE_FILES_MODULE = 'Magezon_ShopByBrand';

    /**
     * @var \Magento\Framework\Controller\Result\RawFactory
     */
    protected $resultRawFactory;

    /**
     * @var \Magento\Framework\Filesystem\Directory\ReadFactory
     */
    protected $readFactory;

    /**
     * @var \Magento\Framework\Component\ComponentRegistrar
     */
    protected $componentRegistrar;

    /**
     * @var \Magento\Framework\App\Response\Http\FileFactory
     */
    protected $fileFactory;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\App\Response\Http\FileFactory $fileFactory
     * @param \Magento\Framework\Controller\Result\RawFactory $resultRawFactory
     * @param \Magento\Framework\Filesystem\Directory\ReadFactory $readFactory
     * @param ComponentRegistrar $componentRegistrar
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\App\Response\Http\FileFactory $fileFactory,
        \Magento\Framework\Controller\Result\RawFactory $resultRawFactory,
        \Magento\Framework\Filesystem\Directory\ReadFactory $readFactory,
        \Magento\Framework\Component\ComponentRegistrar $componentRegistrar
    ) {
		$this->fileFactory        = $fileFactory;
		$this->resultRawFactory   = $resultRawFactory;
		$this->readFactory        = $readFactory;
		$this->componentRegistrar = $componentRegistrar;
    }

	public function afterExecute(\Magento\ImportExport\Controller\Adminhtml\Import\Download $object, $result)
	{
		$fileName = $object->getRequest()->getParam('filename');

		if ($fileName == 'shopbybrand_brand') {
			$fileName         = $fileName . '.csv';
			$moduleDir        = $this->componentRegistrar->getPath(ComponentRegistrar::MODULE, self::SAMPLE_FILES_MODULE);
			$fileAbsolutePath = $moduleDir . '/Files/Sample/' . $fileName;
			$directoryRead    = $this->readFactory->create($moduleDir);
			$filePath         = $directoryRead->getRelativePath($fileAbsolutePath);

	        $fileSize = isset($directoryRead->stat($filePath)['size'])
            ? $directoryRead->stat($filePath)['size'] : null;

	        $this->fileFactory->create(
	            $fileName,
	            null,
	            DirectoryList::VAR_DIR,
	            'application/octet-stream',
	            $fileSize
	        );

	        /** @var \Magento\Framework\Controller\Result\Raw $resultRaw */
	        $resultRaw = $this->resultRawFactory->create();
	        $resultRaw->setContents($directoryRead->readFile($filePath));
	        return $resultRaw;
		}

		return $result;
	}
}
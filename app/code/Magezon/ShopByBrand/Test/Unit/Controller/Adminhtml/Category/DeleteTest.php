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

namespace Magezon\ShopByBrand\Test\Unit\Controller\Adminhtml\Category;

use Magento\Framework\TestFramework\Unit\Helper\ObjectManager as ObjectManagerHelper;

class DeleteTest extends \PHPUnit\Framework\TestCase
{
	protected function setUp()
	{
		$context = $this->createMock(\Magento\Backend\App\Action\Context::class);
		$resultRedirectFactory = $this->createPartialMock(
            \Magento\Backend\Model\View\Result\RedirectFactory::class,
            ['create']
        );
        $this->requestMock = $this->getMockForAbstractClass(
            \Magento\Framework\App\RequestInterface::class,
            [],
            '',
            false,
            true,
            true,
            ['getParam', 'getPost']
        );
        $this->eventManagerMock = $this->getMockForAbstractClass(
            \Magento\Framework\Event\ManagerInterface::class,
            [],
            '',
            false,
            true,
            true,
            ['dispatch']
        );
        $this->messageManagerMock = $this->getMockForAbstractClass(
            \Magento\Framework\Message\ManagerInterface::class,
            [],
            '',
            false,
            true,
            true,
            ['addSuccess']
        );
        $this->categoryRepository = $this->createMock(\Magezon\ShopByBrand\Api\CategoryRepositoryInterface::class);

        $context->expects($this->any())
            ->method('getRequest')
            ->will($this->returnValue($this->requestMock));
        $context->expects($this->any())
            ->method('getMessageManager')
            ->will($this->returnValue($this->messageManagerMock));
        $context->expects($this->any())
            ->method('getEventManager')
            ->will($this->returnValue($this->eventManagerMock));

        $context->expects($this->once())->method('getResultRedirectFactory')->willReturn($resultRedirectFactory);

        $this->resultRedirect = $this->createMock(\Magento\Backend\Model\View\Result\Redirect::class);
        $resultRedirectFactory->expects($this->any())->method('create')->willReturn($this->resultRedirect);

        $this->unit = (new ObjectManagerHelper($this))->getObject(
            \Magezon\ShopByBrand\Controller\Adminhtml\Category\Delete::class,
            [
				'context'            => $context,
				'categoryRepository' => $this->categoryRepository
            ]
        );
	}

	public function testDeleteWithoutCategoryId()
	{
		$this->requestMock->expects($this->once())
            ->method('getParam')
            ->with('id')
            ->willReturn(null);

        $this->messageManagerMock->expects($this->never())
            ->method('addSuccess');
        $this->messageManagerMock->expects($this->once())
            ->method('addError')
            ->with(__('We can\'t find a category to delete.'));

		$this->resultRedirect->expects($this->once())
            ->method('setPath')
            ->with('*/*/');

        $this->categoryRepository->expects($this->never())
            ->method('get');

        $this->unit->execute();
	}

	public function testDelete()
	{
        $categoryId = 5;

        $this->requestMock->expects($this->once())
            ->method('getParam')
            ->with('id')
            ->willReturn($categoryId);

        $category = $this->createPartialMock(\Magezon\ShopByBrand\Model\Category::class, []);
        $this->categoryRepository->expects($this->once())
            ->method('get')
            ->with($categoryId)
            ->willReturn($category);
        $this->categoryRepository->expects($this->once())
            ->method('delete');

        $this->messageManagerMock->expects($this->once())
            ->method('addSuccess')
            ->with(__('You deleted the category.'));
        $this->messageManagerMock->expects($this->never())
            ->method('addError');

        $this->eventManagerMock->expects($this->once())
            ->method('dispatch')
            ->with('shopbybrand_controller_category_delete',
                ['category' => $category, 'status' => 'success']
            );

        $this->resultRedirect->expects($this->once())
            ->method('setPath')
            ->with('*/*/')
            ->willReturnSelf();

		$this->unit->execute();
	}

    public function testDeleteActionThrowsException()
    {
        $categoryId = 5;
        $errorMsg   = 'Can\'t delete the category';

        $this->requestMock->expects($this->once())
            ->method('getParam')
            ->with('id')
            ->willReturn($categoryId);

        $category = $this->createPartialMock(\Magezon\ShopByBrand\Model\Category::class, []);
        $this->categoryRepository->expects($this->once())
            ->method('get')
            ->with($categoryId)
            ->willReturn($category);
        $this->categoryRepository->expects($this->once())
            ->method('delete')
            ->willThrowException(new \Exception(__($errorMsg)));

        $this->eventManagerMock->expects($this->once())
            ->method('dispatch')
            ->with('shopbybrand_controller_category_delete',
                ['status' => 'fail']
            );

        $this->messageManagerMock->expects($this->once())
            ->method('addError')
            ->with($errorMsg);
        $this->messageManagerMock->expects($this->never())
            ->method('addSuccess');

        $this->unit->execute();
    }
}
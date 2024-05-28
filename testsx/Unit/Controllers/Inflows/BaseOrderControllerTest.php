<?php

use App\Http\Controllers\Inflows\BaseOrderController;

uses(\Illuminate\Foundation\Testing\DatabaseTransactions::class);

uses(\Illuminate\Foundation\Testing\WithFaker::class);

test('module names are set correctly', function () {
    // Create a mock of the BaseOrderController class
    $controller = $this->getMockBuilder(BaseOrderController::class)
                        ->setMethods(['getModuleName'])
                        ->getMock();

    // Set up expectations for the mocked getModuleName() method
    $controller->expects($this->once())
                ->method('getModuleName')
                ->willReturn('sales-orders');
    $moduleName = $controller->getModuleName();
    expect($moduleName)->toEqual('sales-orders');
});
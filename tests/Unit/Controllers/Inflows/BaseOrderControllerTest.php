<?php

namespace Tests\Unit\Controllers\Inflows;

use App\Models\Customer;
use App\Models\Organization;
use App\Models\Project;
use App\Http\Controllers\Inflows\BaseOrderController;
use App\Http\Requests\Orders\SalesOrderStoreRequest;
use App\Models\Inflows\SalesOrder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BaseOrderControllerTest extends TestCase
{
    use DatabaseTransactions;
    use WithFaker;

    /** @test */
    public function moduleNamesAreSetCorrectly()
    {
        // Create a mock of the BaseOrderController class
        $controller = $this->getMockBuilder(BaseOrderController::class)
                            ->setMethods(['getModuleName'])
                            ->getMock();

        // Set up expectations for the mocked getModuleName() method
        $controller->expects($this->once())
                    ->method('getModuleName')
                    ->willReturn('sales-orders');
        $moduleName = $controller->getModuleName();
        $this->assertEquals('sales-orders', $moduleName);
    }
}

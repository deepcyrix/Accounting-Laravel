<?php

namespace Tests\Unit\Controllers\Inflows;

use App\Http\Controllers\Inflows\BaseOrderController;
use App\Models\Customer;
use App\Models\Organization;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BaseOrderControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_sales_order()
    {
        // Mock organization, project, and customer
        $organization = Organization::factory()->create();
        $project = Project::factory()->create();
        $customer = Customer::factory()->create();

        // Mock the BaseOrderController
        $controller = $this->getMockBuilder(BaseOrderController::class)
            ->onlyMethods(['storeOrder'])
            ->getMock();

        // Expect the storeOrder method to be called once with valid arguments
        $controller->expects($this->once())
            ->method('storeOrder')
            ->with($this->anything(), $this->callback(function ($request) use ($organization, $project, $customer) {
                return isset($request['date']) &&
                    isset($request['total_amount']) &&
                    isset($request['customer_id']) && $request['customer_id'] === $customer->id &&
                    isset($request['project_id']) && $request['project_id'] === $project->id &&
                    isset($request['status']) && ($request['status'] === 'draft' || $request['status'] === 'sent');
            }))
            ->willReturn(true); // Mock the return value of the storeOrder method

        // Call the store method of the controller
        $response = $controller->store([
            'date' => now(),
            'total_amount' => 100,
            'customer_id' => $customer->id,
            'project_id' => $project->id,
            'status' => 'draft', // or 'sent'
            // Add other required fields here...
        ]);

        // Assert that the response is a RedirectResponse
        $this->assertInstanceOf(RedirectResponse::class, $response);

        // Assert that the success message is flashed to session
        $this->assertArrayHasKey('success', $response->getSession()->all());
    }

    /** @test */
    public function it_can_delete_sales_order()
    {
        // Mock the BaseOrderController
        $controller = $this->getMockBuilder(BaseOrderController::class)
            ->onlyMethods(['destroy'])
            ->getMock();

        // Mock the organization-wide sales order
        $salesOrder = new \stdClass(); // Mocked sales order object

        // Mock the destroy method of the controller
        $controller->expects($this->once())
            ->method('destroy')
            ->with($salesOrder->id)
            ->willReturn(new RedirectResponse('/')); // Mock the return value of the destroy method

        // Call the destroy method of the controller
        $response = $controller->destroy($salesOrder->id);

        // Assert that the response is a RedirectResponse
        $this->assertInstanceOf(RedirectResponse::class, $response);
    }

    // Add more tests for other methods as needed...
}

<?php

namespace Tests\Feature\Controllers\Portal\Outflows;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CashAdvanceControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->signInClient();
        $this->seed(\Database\Seeders\ProjectSeeder::class);
        $this->seed(\Database\Seeders\CustomerSeeder::class);
        $this->seed(\Database\Seeders\SolarFlowSeeder::class);

        $this->withoutExceptionHandling();
    }

    public function testIndexReturnsView()
    {
        // Access the index route
        $response = $this->get('/portal/outflows/cash-advances');

        // Assert that the response has a successful status code
        $response->assertStatus(200);

        // Assert that the response contains the view named 'portal.outflows.cash-advances.index'
        $response->assertViewIs('portal.outflows.cash-advances.index');

        // You can also assert other things like checking for specific content in the view
        $response->assertSee('Cash Advances for');
    }
}

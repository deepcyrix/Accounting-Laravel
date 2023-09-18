<?php

namespace Tests\Feature\Controllers\Inflows;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SalesInvoiceControllerTest extends TestCase
{
    use DatabaseTransactions, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $signedIn = $this->signInClient();
    }

    public function test_it_can_access_sales_invoices_index()
    {
        $response = $this->get('/portal/inflows/sales-invoices');
        $response->assertStatus(200);
        $response->assertViewIs('portal.inflows.sales-invoices.index');
        $response->assertSee('Sales Invoices');

        $response->assertViewHas('organization');
        $response->assertViewHas('breadcrumbs');
        $response->assertViewHas('invoices');
        $response->assertViewHas('customers');
        $response->assertViewHas('listedStatus');
    }

    public function test_it_can_access_sales_invoices_create_page()
    {
        $response = $this->get('/portal/inflows/sales-invoices/create');
        $response->assertStatus(200);
        $response->assertViewIs('portal.inflows.sales-invoices.create');
        $response->assertSee('Sales Invoices');

        $response->assertViewHas('organization');
        $response->assertViewHas('breadcrumbs');
        $response->assertViewHas('orders');
        $response->assertViewHas('taxcodes');
    }
}

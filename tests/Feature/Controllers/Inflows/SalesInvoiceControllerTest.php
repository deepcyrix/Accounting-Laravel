<?php

namespace Tests\Feature\Controllers\Inflows;

use App\Models\Customer;
use App\Models\Inflows\Invoice;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SalesInvoiceControllerTest extends TestCase
{
    use DatabaseTransactions, WithFaker;

    private $signedIn;

    protected function setUp(): void
    {
        parent::setUp();
        $this->signedIn = $this->signInClient();
    }

    protected function getOrganization()
    {
        return $this->signedIn->organization;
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

    public function test_it_can_store_sales_invoice_draft()
    {
        // $organization = $this->getOrganization();
        // $customer = Customer::where('organization_id', $organization->id)->first();

        $requestData = [
            'customer_id' => 1,
            'inv_date' => '2024-03-13',
            'due_date' => '2023-12-06',
            'project_id' => '1',
            'vat_type' => 'VATable',
            'public_notes' => '<p><em>Laborum</em> distinctio <strong>dolores</strong> dolores. Quas culpa aperiam repellendus amet accusantium. <u>Optio</u> possimus harum maiores.</p>',
            'invStatus' => 'draft',
            'invLines' => json_encode([
                [
                    'item' => 'Vanessa Boyer',
                    'description' => 'Deleniti ex repellat quasi aspernatur libero ex occaecati.',
                    'quantity' => '535',
                    'unit_cost' => '11',
                    'subtotal' => 5885,
                    'vat_type' => 'VATable',
                ],
            ]),
            'subtotal' => '280464',
            'vatable' => '161131.25',
            'vatz' => '99997.00',
            'vatx' => '0.00',
            'subtotalSales' => '261128.25',
            'vat' => '19335.75',
            'total' => '280464.00',
            'tax_code_id' => '93',
            'ewt' => '39169.24',
            'totalDue' => '241294.76',
            'signatories' => [
                [
                    'sign_title' => null,
                    'sign_name' => null,
                    'sign_position' => null,
                ],
                [
                    'sign_title' => 'Internal Metrics Coordinator',
                    'sign_name' => 'Tara Hamill',
                    'sign_position' => 'Culpa nostrum accusamus earum maxime ullam incidunt.',
                ],
                [
                    'sign_title' => 'Future Group Agent',
                    'sign_name' => 'Brigitte Thompson',
                    'sign_position' => 'Aspernatur odit molestiae nostrum.',
                ],
                [
                    'sign_title' => 'Lead Program Liaison',
                    'sign_name' => 'Oscar Hoeger',
                    'sign_position' => 'Ratione ducimus esse quaerat explicabo mollitia.',
                ],
            ],
            'private_notes' => 'Officiis esse culpa. Amet rem provident velit. Dolorum sapiente omnis sunt doloribus sit exercitationem culpa ad.',
        ];

        $response = $this->post('/portal/inflows/sales-invoices', $requestData);
        $response->assertStatus(302);

        $newRecord = Invoice::categoryWide('sales-invoices')->latest()->first();
        $createdId = $newRecord->id;
        $response->assertRedirect('/portal/inflows/sales-invoices/' . $createdId);
        $this->assertDatabaseHas('invoices', ['id' => $createdId]);

        $showResponse = $this->get('/portal/inflows/sales-invoices/' . $createdId);
        $showResponse->assertStatus(200);
    }
}

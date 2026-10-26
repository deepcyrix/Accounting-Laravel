<?php

use App\Models\ContractFile;
use App\Models\Customer;
use App\Models\Inflows\ContractTerm;
use App\Models\Inflows\Invoice;
use App\Models\Project;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    config(['database.default' => 'mysql']);

    // CreatesApplication forces the default connection to sqlite, so the
    // DatabaseTransactions trait from TestCase only wraps sqlite. These tests
    // write to mysql, so wrap mysql ourselves to keep test data out of the
    // real database.
    DB::connection('mysql')->beginTransaction();

    $this->signInClient();

    // Unique suffix so the search below matches only the project created here.
    $this->suffix = uniqid();

    $this->project = Project::create([
        'name' => 'Sunrise Tower Project ' . $this->suffix,
        'amount' => 1000000,
    ]);

    ContractTerm::create([
        'project_id' => $this->project->id,
        'term' => 'First billing',
        'percentage' => 40,
        'amount' => 400000,
    ]);

    ContractTerm::create([
        'project_id' => $this->project->id,
        'term' => 'Final billing',
        'percentage' => 60,
        'amount' => 600000,
    ]);
});

afterEach(function () {
    DB::connection('mysql')->rollBack();
});

/**
 * Returns the raw HTML of the Project Name cell of the row whose project name matches.
 */
function projectNameCell($html, $projectName)
{
    preg_match('/' . preg_quote($projectName, '/') . '(.*?)<\/td>/s', $html, $matches);

    return $matches[1] ?? null;
}

/**
 * Fetches the projects table filtered down to the given search term.
 */
function projectsTableFor($test, string $search, array $filters = [])
{
    return $test->get(route('portal.projects.index', array_merge(['search' => $search], $filters)), [
        'X-Requested-With' => 'XMLHttpRequest',
    ])->assertOk();
}

test('project name cell shows a compact signal line for completion percent and contract file', function () {
    ContractFile::create([
        'project_id' => $this->project->id,
        'organization_id' => auser()->active_organization_id,
        'contract_date' => now()->toDateString(),
        'is_active' => true,
    ]);

    $response = projectsTableFor($this, $this->suffix);

    $cell = projectNameCell($response->getContent(), $this->project->name);

    expect($cell)->not->toBeNull()
        ->toContain('Has contract file')
        ->not->toContain('%')
        ->not->toContain('Progress billing');
});

test('project name cell shows no signal line when the project has no percent, contract file, or progress billing invoices', function () {
    $project = Project::create([
        'name' => 'Empty Signals Project ' . $this->suffix,
        'amount' => 500000,
    ]);

    $response = projectsTableFor($this, $this->suffix);

    $cell = projectNameCell($response->getContent(), $project->name);

    expect($cell)->not->toBeNull()
        ->not->toContain('·')
        ->not->toContain('%');
});

test('project name cell includes progress billing when the project has progress billing invoices', function () {
    $customer = Customer::create([
        'organization_id' => auser()->active_organization_id,
    ]);

    $invoice = new Invoice([
        'organization_id' => auser()->active_organization_id,
        'customer_id' => $customer->id,
        'project_id' => $this->project->id,
        'category' => 'progress-billing',
        'inv_date' => now()->toDateString(),
        'due_date' => now()->addWeek()->toDateString(),
        'total' => 5000,
    ]);
    $invoice->creator_id = auser()->id;
    $invoice->save();

    $response = projectsTableFor($this, $this->suffix);

    $cell = projectNameCell($response->getContent(), $this->project->name);

    expect($cell)->not->toBeNull()
        ->toContain('1% · Progress billing');
});

test('status column renders a colored badge matching the project status', function () {
    DB::table('projects')->where('id', $this->project->id)->update(['status' => 'in-progress']);

    projectsTableFor($this, $this->suffix)
        ->assertSee('<span class="badge badge-outline text-blue text-capitalize fw-normal fs-6">In Progress</span>', false);
});

test('status column renders a muted badge for the default not-started status', function () {
    projectsTableFor($this, $this->suffix)
        ->assertSee('<span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Not Started</span>', false);
});

test('status column falls back to a muted badge for a status the badge helper does not know', function () {
    DB::table('projects')->where('id', $this->project->id)->update(['status' => 'legacy-status']);

    projectsTableFor($this, $this->suffix)
        ->assertSee('<span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Legacy Status</span>', false);
});

test('status filter shows only active projects', function () {
    $active = Project::create(['name' => 'Active Status Project ' . $this->suffix, 'amount' => 100]);
    $inactive = Project::create(['name' => 'Inactive Status Project ' . $this->suffix, 'amount' => 100]);
    DB::table('projects')->where('id', $inactive->id)->update(['is_active' => false]);

    projectsTableFor($this, $this->suffix, ['status' => 'active'])
        ->assertSee($active->name)
        ->assertDontSee($inactive->name);
});

test('status filter shows only inactive projects', function () {
    $active = Project::create(['name' => 'Active Status Project ' . $this->suffix, 'amount' => 100]);
    $inactive = Project::create(['name' => 'Inactive Status Project ' . $this->suffix, 'amount' => 100]);
    DB::table('projects')->where('id', $inactive->id)->update(['is_active' => false]);

    projectsTableFor($this, $this->suffix, ['status' => 'deactivated'])
        ->assertSee($inactive->name)
        ->assertDontSee($active->name);
});

test('missing doc filter shows only projects without a contract file and with an amount', function () {
    $missing = Project::create(['name' => 'Missing Doc Project ' . $this->suffix, 'amount' => 1000]);
    $hasFile = Project::create(['name' => 'Has Doc Project ' . $this->suffix, 'amount' => 1000]);
    $zeroAmount = Project::create(['name' => 'Zero Amount Project ' . $this->suffix, 'amount' => 0]);

    ContractFile::create([
        'project_id' => $hasFile->id,
        'organization_id' => auser()->active_organization_id,
        'contract_date' => now()->toDateString(),
        'is_active' => true,
    ]);

    projectsTableFor($this, $this->suffix, ['data_quality' => 'missing_files'])
        ->assertSee($missing->name)
        ->assertDontSee($hasFile->name)
        ->assertDontSee($zeroAmount->name);
});

test('vendor filter shows only projects related to the selected vendor', function () {
    $vendor = Vendor::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Filter Vendor ' . $this->suffix,
    ]);

    $linked = Project::create(['name' => 'Vendor Linked Project ' . $this->suffix, 'amount' => 100]);
    $unlinked = Project::create(['name' => 'Vendor Less Project ' . $this->suffix, 'amount' => 100]);
    $linked->vendors()->attach($vendor->id);

    projectsTableFor($this, $this->suffix, ['vendor_id' => $vendor->id])
        ->assertSee($linked->name)
        ->assertDontSee($unlinked->name)
        ->assertDontSee($this->project->name);
});

test('customer filter shows projects related by customer id or customer pivot', function () {
    $customer = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Filter Customer ' . $this->suffix,
    ]);

    $byCustomerId = Project::create(['name' => 'Customer Id Project ' . $this->suffix, 'amount' => 100]);
    DB::table('projects')->where('id', $byCustomerId->id)->update(['customer_id' => $customer->id]);

    $byPivot = Project::create(['name' => 'Customer Pivot Project ' . $this->suffix, 'amount' => 100]);
    $byPivot->customers()->attach($customer->id, ['is_progress_billing' => false]);

    $unrelated = Project::create(['name' => 'Customer Less Project ' . $this->suffix, 'amount' => 100]);

    projectsTableFor($this, $this->suffix, ['customer_id' => $customer->id])
        ->assertSee($byCustomerId->name)
        ->assertSee($byPivot->name)
        ->assertDontSee($unrelated->name);
});

test('projects page filter panel lists organization vendors and customers by name', function () {
    $this->signIn();

    $vendor = Vendor::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Vendor Option ' . $this->suffix,
    ]);

    $customer = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Customer Option ' . $this->suffix,
    ]);

    $this->get(route('portal.projects.index'))
        ->assertOk()
        ->assertSee('id="filtercanvas"', false)
        ->assertSee('name="vendor_id"', false)
        ->assertSee('name="customer_id"', false)
        ->assertSee($vendor->company_name)
        ->assertSee($customer->company_name);
});

test('project vendor and customer filters use searchable task selects', function () {
    $this->signIn();

    Vendor::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Task Select Vendor ' . $this->suffix,
    ]);

    Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Task Select Customer ' . $this->suffix,
    ]);

    $html = $this->get(route('portal.projects.index'))->assertOk()->getContent();

    // Livewire task-select root, one per filter.
    expect(substr_count($html, 'data-ts-uid="vendor_id-'))->toBe(1)
        ->and(substr_count($html, 'data-ts-uid="customer_id-'))->toBe(1)
        // both are rendered with the search box enabled
        ->and(substr_count($html, 'ts-search-input"'))->toBeGreaterThanOrEqual(2)
        // and the client-side search script is actually printed on the page
        ->and($html)->toContain('window.__tsSearch')
        // the hidden selects still submit the filter with the form
        ->and($html)->toContain('<select name="vendor_id"')
        ->and($html)->toContain('<select name="customer_id"');
});

test('project task selects preselect the vendor and customer currently filtered', function () {
    $this->signIn();

    $vendor = Vendor::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Selected Vendor ' . $this->suffix,
    ]);

    $customer = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Selected Customer ' . $this->suffix,
    ]);

    $html = $this->get(route('portal.projects.index', [
        'vendor_id' => $vendor->id,
        'customer_id' => $customer->id,
    ]))->assertOk()->getContent();

    expect($html)->toMatch('/<option value="' . $vendor->id . '"\s+selected>/')
        ->and($html)->toMatch('/<option value="' . $customer->id . '"\s+selected>/')
        // trigger text shows the names, not the placeholder
        ->and($html)->toMatch('/class="ts-selected-text"[^>]*>' . preg_quote($vendor->company_name, '/') . '</')
        ->and($html)->toMatch('/class="ts-selected-text"[^>]*>' . preg_quote($customer->company_name, '/') . '</');
});

test('duplicate ids include every project sharing a normalized name', function () {
    $name = 'Dupe Name ' . $this->suffix;
    $first = Project::create(['name' => $name, 'amount' => 100]);
    $second = Project::create(['name' => '  ' . strtoupper(str_replace(' ', '   ', $name)) . '  ', 'amount' => 100]);
    $unique = Project::create(['name' => 'Unique Name ' . $this->suffix, 'amount' => 100]);

    $ids = Project::duplicateIds();

    expect($ids)->toContain($first->id)
        ->and($ids)->toContain($second->id)
        ->and($ids)->not->toContain($unique->id);
});

test('duplicate filter shows only projects with a duplicated name', function () {
    $name = 'Dupe Filter ' . $this->suffix;
    $first = Project::create(['name' => $name, 'amount' => 100]);
    $second = Project::create(['name' => strtoupper($name), 'amount' => 100]);
    $unique = Project::create(['name' => 'Solo Filter ' . $this->suffix, 'amount' => 100]);

    projectsTableFor($this, $this->suffix, ['data_quality' => 'duplicates'])
        ->assertSee($first->name)
        ->assertSee($second->name)
        ->assertDontSee($unique->name);
});

test('project widget shows a duplicates card with the duplicate count and filter link', function () {
    $name = 'Widget Dupe ' . $this->suffix;
    Project::create(['name' => $name, 'amount' => 100]);
    Project::create(['name' => $name, 'amount' => 100]);

    $view = (new \App\Widgets\Masterlist\Project())->run();
    $card = collect($view->getData()['layouts'])->firstWhere('header', 'Duplicates');

    expect($card)->not->toBeNull()
        ->and($card['content'])->toBeGreaterThanOrEqual(2)
        ->and($card['url'])->toContain('data_quality=duplicates');
});

test('projects page renders the duplicates card', function () {
    $this->signIn();

    $this->get(route('portal.projects.index'))
        ->assertOk()
        ->assertSee('data_quality=duplicates', false);
});

test('duplicate rows show a warning icon explaining which projects are duplicated', function () {
    $name = 'Dupe Table ' . $this->suffix;
    $first = Project::create(['name' => $name, 'amount' => 100]);
    $second = Project::create(['name' => strtoupper($name), 'amount' => 100]);

    $response = projectsTableFor($this, $this->suffix, ['data_quality' => 'duplicates'])
        ->assertSee('Duplicate detected!')
        ->assertSee($first->code)
        ->assertSee($second->code)
        ->assertSee('also in: ' . $second->code);

    expect(substr_count($response->getContent(), 'ti-alert-triangle dupe-icon'))->toBe(2);
});

test('duplicate warning icons only show on the duplicates view', function () {
    $name = 'Dupe Hidden ' . $this->suffix;
    Project::create(['name' => $name, 'amount' => 100]);
    Project::create(['name' => $name, 'amount' => 100]);

    projectsTableFor($this, $this->suffix)
        ->assertDontSee('ti-alert-triangle dupe-icon');
});

test('projects page shows duplicate warnings when filtering duplicates', function () {
    $this->signIn();

    $name = 'Page Dupe ' . $this->suffix;
    Project::create(['name' => $name, 'amount' => 100]);
    Project::create(['name' => $name, 'amount' => 100]);

    $this->get(route('portal.projects.index', ['data_quality' => 'duplicates']))
        ->assertOk()
        ->assertSee('Duplicate detected!');
});

test('projects page names the selected vendor and customer in the active filter chips', function () {
    $this->signIn();

    $vendor = Vendor::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Chip Vendor ' . $this->suffix,
    ]);

    $customer = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Chip Customer ' . $this->suffix,
    ]);

    $this->get(route('portal.projects.index', [
        'status' => 'active',
        'vendor_id' => $vendor->id,
        'customer_id' => $customer->id,
    ]))
        ->assertOk()
        ->assertSee('Status - Active')
        ->assertSee('Vendor - ' . $vendor->company_name)
        ->assertSee('Customer - ' . $customer->company_name);
});

test('project attachments filter matches projects by the documents they have', function () {
    $organizationId = auser()->active_organization_id;
    $creatorId = auser()->id;

    $vendor = Vendor::create([
        'organization_id' => $organizationId,
        'company_name' => 'Attachments Vendor ' . $this->suffix,
    ]);

    $customer = Customer::create([
        'organization_id' => $organizationId,
        'company_name' => 'Attachments Customer ' . $this->suffix,
    ]);

    $makeProject = fn (string $label) => Project::create([
        'name' => $label . ' ' . $this->suffix,
        'amount' => 100,
    ]);

    $projectAttachment = [
        'progress_billing_invoice' => $makeProject('PBI Project'),
        'sales_invoice' => $makeProject('Sales Project'),
        'service_billing' => $makeProject('Service Project'),
        'acknowledgement_receipt' => $makeProject('AR Project'),
        'payment_request' => $makeProject('PR Project'),
        'project_cash_advance' => $makeProject('PCA Project'),
        'budget_allocation' => $makeProject('BA Project'),
    ];

    $noAttachment = $makeProject('No Attachment Project');

    foreach (['progress-billing', 'sales', 'service'] as $category) {
        $attachment = [
            'progress-billing' => 'progress_billing_invoice',
            'sales' => 'sales_invoice',
            'service' => 'service_billing',
        ][$category];

        DB::table('invoices')->insert([
            'organization_id' => $organizationId,
            'customer_id' => $customer->id,
            'project_id' => $projectAttachment[$attachment]->id,
            'category' => $category,
            'code' => 'INV-' . strtoupper(substr($category, 0, 3)) . '-' . $this->suffix,
            'creator_id' => $creatorId,
            'inv_date' => now()->toDateString(),
            'due_date' => now()->addWeek()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    DB::table('acknowledgement_receipts')->insert([
        'organization_id' => $organizationId,
        'project_id' => $projectAttachment['acknowledgement_receipt']->id,
        'code' => 'AR-' . $this->suffix,
        'creator_id' => $creatorId,
        'received_from' => 'Client',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('payment_requests')->insert([
        'organization_id' => $organizationId,
        'project_id' => $projectAttachment['payment_request']->id,
        'code' => 'PR-' . $this->suffix,
        'creator_id' => $creatorId,
        'payee_id' => $vendor->id,
        'mop' => 'chv',
        'type' => 'pca',
        'request_date' => now()->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('project_cash_advances')->insert([
        'organization_id' => $organizationId,
        'project_id' => $projectAttachment['project_cash_advance']->id,
        'code' => 'PCA-' . $this->suffix,
        'creator_id' => $creatorId,
        'requestor' => 'Requestor',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('budget_allocations')->insert([
        'organization_id' => $organizationId,
        'project_id' => $projectAttachment['budget_allocation']->id,
        'code' => 'BA-' . $this->suffix,
        'creator_id' => $creatorId,
        'payee_id' => $vendor->id,
        'request_date' => now()->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    foreach ($projectAttachment as $attachment => $project) {
        $response = projectsTableFor($this, $this->suffix, ['attachments' => [$attachment]])
            ->assertSee($project->name)
            ->assertDontSee($noAttachment->name);

        foreach ($projectAttachment as $otherAttachment => $otherProject) {
            if ($otherAttachment !== $attachment) {
                $response->assertDontSee($otherProject->name);
            }
        }
    }
});

test('project attachments filter matches any of the selected documents', function () {
    $organizationId = auser()->active_organization_id;
    $creatorId = auser()->id;

    $vendor = Vendor::create([
        'organization_id' => $organizationId,
        'company_name' => 'Or Vendor ' . $this->suffix,
    ]);

    $customer = Customer::create([
        'organization_id' => $organizationId,
        'company_name' => 'Or Customer ' . $this->suffix,
    ]);

    $pbiProject = Project::create(['name' => 'Or Pbi Project ' . $this->suffix, 'amount' => 100]);
    $prProject = Project::create(['name' => 'Or Pr Project ' . $this->suffix, 'amount' => 100]);
    $salesProject = Project::create(['name' => 'Or Sales Project ' . $this->suffix, 'amount' => 100]);
    $noneProject = Project::create(['name' => 'Or None Project ' . $this->suffix, 'amount' => 100]);

    DB::table('invoices')->insert([
        'organization_id' => $organizationId,
        'customer_id' => $customer->id,
        'project_id' => $pbiProject->id,
        'category' => 'progress-billing',
        'code' => 'INV-OR-PBI-' . $this->suffix,
        'creator_id' => $creatorId,
        'inv_date' => now()->toDateString(),
        'due_date' => now()->addWeek()->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('invoices')->insert([
        'organization_id' => $organizationId,
        'customer_id' => $customer->id,
        'project_id' => $salesProject->id,
        'category' => 'sales',
        'code' => 'INV-OR-SLS-' . $this->suffix,
        'creator_id' => $creatorId,
        'inv_date' => now()->toDateString(),
        'due_date' => now()->addWeek()->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('payment_requests')->insert([
        'organization_id' => $organizationId,
        'project_id' => $prProject->id,
        'code' => 'PR-OR-' . $this->suffix,
        'creator_id' => $creatorId,
        'payee_id' => $vendor->id,
        'mop' => 'chv',
        'type' => 'pca',
        'request_date' => now()->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    projectsTableFor($this, $this->suffix, ['attachments' => ['progress_billing_invoice', 'payment_request']])
        ->assertSee($pbiProject->name)
        ->assertSee($prProject->name)
        ->assertDontSee($salesProject->name)
        ->assertDontSee($noneProject->name);
});

test('project attachments filter renders a multiple task select in the filter panel', function () {
    $this->signIn();

    $html = $this->get(route('portal.projects.index', [
        'attachments' => ['payment_request', 'budget_allocation'],
    ]))->assertOk()->getContent();

    expect(substr_count($html, 'data-ts-uid="attachments-'))->toBe(1)
        ->and($html)->toContain('Project Attachments')
        ->and($html)->toMatch('/<select name="attachments\[\]"[^>]*multiple/')
        ->and($html)->toMatch('/<option value="payment_request"\s+selected>/')
        ->and($html)->toMatch('/<option value="budget_allocation"\s+selected>/');

    foreach ([
        'Has Progress Billing Invoice',
        'Has Sales Invoice',
        'Has Service Billing',
        'Has Acknowledgement Receipt',
        'Has Payment Request',
        'Has Project Cash Advance',
        'Has Budget Allocation',
    ] as $label) {
        expect($html)->toContain($label);
    }
});

test('project attachments filter labels the selected attachments in the active filter chips', function () {
    $this->signIn();

    $this->get(route('portal.projects.index', [
        'attachments' => ['progress_billing_invoice', 'payment_request'],
    ]))
        ->assertOk()
        ->assertSee('Project Attachments - Has Progress Billing Invoice, Has Payment Request');
});

test('progress billing project name cell shows the customer name above the signal line', function () {
    $customer = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Project Customer ' . $this->suffix,
    ]);

    $project = Project::create([
        'name' => 'Customer Info Project ' . $this->suffix,
        'amount' => 100,
        'has_progress_billing' => true,
    ]);
    $project->customer_id = $customer->id;
    $project->save();

    ContractFile::create([
        'project_id' => $project->id,
        'organization_id' => auser()->active_organization_id,
        'contract_date' => now()->toDateString(),
        'is_active' => true,
    ]);

    $cell = projectNameCell(projectsTableFor($this, $this->suffix)->getContent(), $project->name);

    expect($cell)->not->toBeNull()
        ->toContain($customer->company_name)
        ->toContain('Has contract file')
        ->and(strpos($cell, $customer->company_name))->toBeLessThan(strpos($cell, 'Has contract file'));
});

test('non progress billing project name cell does not show the customer name', function () {
    $customer = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Hidden Project Customer ' . $this->suffix,
    ]);

    $project = Project::create([
        'name' => 'No Customer Info Project ' . $this->suffix,
        'amount' => 100,
        'has_progress_billing' => false,
    ]);
    $project->customer_id = $customer->id;
    $project->save();

    $cell = projectNameCell(projectsTableFor($this, $this->suffix)->getContent(), $project->name);

    expect($cell)->not->toBeNull()
        ->not->toContain($customer->company_name);
});

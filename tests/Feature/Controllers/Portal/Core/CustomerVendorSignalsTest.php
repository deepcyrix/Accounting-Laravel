<?php

use App\Models\Customer;
use App\Models\CustomerFile;
use App\Models\Vendor;
use App\Models\VendorFile;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    config(['database.default' => 'mysql']);

    // CreatesApplication forces the default connection to sqlite, so wrap the
    // mysql writes ourselves to keep test data out of the real database.
    DB::connection('mysql')->beginTransaction();

    $this->signInClient();
    $this->suffix = uniqid();
});

afterEach(function () {
    DB::connection('mysql')->rollBack();
});

function entryCellTextFor(string $html, string $name): ?string
{
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
    $xpath = new DOMXPath($dom);

    foreach ($xpath->query('//td[contains(@class, "wrap-requestor")]') as $cell) {
        if (str_contains($cell->textContent, $name)) {
            return preg_replace('/\s+/', ' ', trim($cell->textContent));
        }
    }

    return null;
}

function insertProgressInvoice(int $customerId, string $category, string $suffix): void
{
    DB::table('invoices')->insert([
        'organization_id' => auser()->active_organization_id,
        'customer_id' => $customerId,
        'category' => $category,
        'code' => strtoupper(substr($category, 0, 3)) . '-SIGNAL-' . $suffix,
        'creator_id' => auser()->id,
        'inv_date' => now()->toDateString(),
        'due_date' => now()->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

test('customer entry shows a contract file signal only when a contract file exists', function () {
    $withFile = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Signal With File ' . $this->suffix,
    ]);

    $withoutFile = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Signal No File ' . $this->suffix,
    ]);

    CustomerFile::create([
        'customer_id' => $withFile->id,
        'organization_id' => auser()->active_organization_id,
        'name' => 'Signed contract',
        'contract_date' => now()->toDateString(),
    ]);

    $html = $this->get(route('portal.customers.index', ['search' => $this->suffix]), [
        'X-Requested-With' => 'XMLHttpRequest',
    ])->assertOk()->getContent();

    expect(entryCellTextFor($html, $withFile->company_name))->toContain('Has Contract File')
        ->and(entryCellTextFor($html, $withoutFile->company_name))->not->toContain('Has Contract File');
});

test('customer entry shows a progress billing invoice signal only for progress billing invoices', function () {
    $withProgressBilling = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Signal Pbi ' . $this->suffix,
    ]);

    $withSalesInvoice = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Signal Sales ' . $this->suffix,
    ]);

    insertProgressInvoice($withProgressBilling->id, 'progress-billing', $this->suffix);
    insertProgressInvoice($withSalesInvoice->id, 'sales', $this->suffix);

    $html = $this->get(route('portal.customers.index', ['search' => $this->suffix]), [
        'X-Requested-With' => 'XMLHttpRequest',
    ])->assertOk()->getContent();

    expect(entryCellTextFor($html, $withProgressBilling->company_name))->toContain('Has Progress Billing Invoice')
        ->and(entryCellTextFor($html, $withSalesInvoice->company_name))->not->toContain('Has Progress Billing Invoice');
});

test('customer entry shows both signals when both exist', function () {
    $customer = Customer::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Signal Both ' . $this->suffix,
    ]);

    CustomerFile::create([
        'customer_id' => $customer->id,
        'organization_id' => auser()->active_organization_id,
        'name' => 'Signed contract',
        'contract_date' => now()->toDateString(),
    ]);

    insertProgressInvoice($customer->id, 'progress-billing', $this->suffix);

    $html = $this->get(route('portal.customers.index', ['search' => $this->suffix]), [
        'X-Requested-With' => 'XMLHttpRequest',
    ])->assertOk()->getContent();

    expect(entryCellTextFor($html, $customer->company_name))
        ->toContain('Has Contract File · Has Progress Billing Invoice');
});

test('vendor entry shows a contract file signal only when a contract file exists', function () {
    $withFile = Vendor::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Vendor Signal With File ' . $this->suffix,
    ]);

    $withoutFile = Vendor::create([
        'organization_id' => auser()->active_organization_id,
        'company_name' => 'Vendor Signal No File ' . $this->suffix,
    ]);

    VendorFile::create([
        'vendor_id' => $withFile->id,
        'organization_id' => auser()->active_organization_id,
        'name' => 'Signed contract',
        'contract_date' => now()->toDateString(),
    ]);

    $html = $this->get(route('portal.vendors.index', ['search' => $this->suffix]), [
        'X-Requested-With' => 'XMLHttpRequest',
    ])->assertOk()->getContent();

    expect(entryCellTextFor($html, $withFile->company_name))->toContain('Has Contract File')
        ->and(entryCellTextFor($html, $withoutFile->company_name))->not->toContain('Has Contract File')
        // Vendors have no progress billing invoices relation.
        ->and($html)->not->toContain('Has Progress Billing Invoice');
});

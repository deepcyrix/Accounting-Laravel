<?php

use App\Exports\Inflows\InvoicePerTransaction;
use App\Exports\Inflows\OtherInflowExport;
use App\Exports\Outflows\BudgetAllocationExport;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowPeriod;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use Illuminate\Support\Facades\DB;
use Tests\Support\BankReconDatabaseTestCase;

uses(BankReconDatabaseTestCase::class);

beforeEach(function () {
    $this->createBankReconSchema();
});

it('filters the invoice transaction export by bank recon status', function () {
    $fullyReconciled = DB::table('invoices')->insertGetId([
        'organization_id' => 1,
        'category' => 'sales',
        'total' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $partiallyReconciled = DB::table('invoices')->insertGetId([
        'organization_id' => 1,
        'category' => 'sales',
        'total' => 200,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->reconcile(Invoice::class, $fullyReconciled, 100);
    $this->reconcile(Invoice::class, $partiallyReconciled, 50, outstanding: 150);

    $fully = new InvoicePerTransaction(1, '', null, null, 'sales', '', null, null, null, 'Fully Reconciled');
    $partially = new InvoicePerTransaction(1, '', null, null, 'sales', '', null, null, null, 'Partially Reconciled');

    expect($fully->query()->pluck('id')->all())->toBe([$fullyReconciled])
        ->and($partially->query()->pluck('id')->all())->toBe([$partiallyReconciled]);
});

it('ignores soft deleted reconciled bank transactions when calculating bank recon status', function () {
    $deletedAllocation = DB::table('invoices')->insertGetId([
        'organization_id' => 1,
        'category' => 'sales',
        'total' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $activeAllocation = DB::table('invoices')->insertGetId([
        'organization_id' => 1,
        'category' => 'sales',
        'total' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->reconcile(Invoice::class, $deletedAllocation, 100, active: false);
    $this->reconcile(Invoice::class, $activeAllocation, 100);

    $fully = Invoice::query()->bankReconStatus('Fully Reconciled', 'total')->pluck('id')->all();
    $unreconciled = Invoice::query()->bankReconStatus('Unreconciled', 'total')->pluck('id')->all();

    expect($fully)->toBe([$activeAllocation])
        ->and($unreconciled)->toBe([$deletedAllocation]);
});

it('filters other inflow exports using the period reconciliation status', function () {
    $partialPeriod = DB::table('other_inflow_periods')->insertGetId([
        'organization_id' => 1,
        'grand_total' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $fullPeriod = DB::table('other_inflow_periods')->insertGetId([
        'organization_id' => 1,
        'grand_total' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $partialFirstChild = DB::table('other_inflows')->insertGetId([
        'organization_id' => 1,
        'other_inflow_period_id' => $partialPeriod,
        'total_expected_amt' => 60,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $partialSecondChild = DB::table('other_inflows')->insertGetId([
        'organization_id' => 1,
        'other_inflow_period_id' => $partialPeriod,
        'total_expected_amt' => 40,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $fullChild = DB::table('other_inflows')->insertGetId([
        'organization_id' => 1,
        'other_inflow_period_id' => $fullPeriod,
        'total_expected_amt' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->reconcile(OtherInflow::class, $partialFirstChild, 60, outstanding: 40);
    $this->reconcile(OtherInflow::class, $fullChild, 100);

    $fully = new OtherInflowExport(1, '', null, null, '', 'Fully Reconciled');
    $partially = new OtherInflowExport(1, '', null, null, '', 'Partially Reconciled');

    expect($fully->query()->pluck('id')->all())->toBe([$fullChild])
        ->and($partially->query()->pluck('id')->sort()->values()->all())->toBe([$partialFirstChild, $partialSecondChild]);
});

it('filters budget allocation exports using the period reconciliation status', function () {
    $partialPeriod = DB::table('budget_allocation_periods')->insertGetId([
        'organization_id' => 1,
        'grand_total' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $fullPeriod = DB::table('budget_allocation_periods')->insertGetId([
        'organization_id' => 1,
        'grand_total' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $partialFirstChild = DB::table('budget_allocations')->insertGetId([
        'organization_id' => 1,
        'budget_allocation_period_id' => $partialPeriod,
        'total_amt' => 60,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $partialSecondChild = DB::table('budget_allocations')->insertGetId([
        'organization_id' => 1,
        'budget_allocation_period_id' => $partialPeriod,
        'total_amt' => 40,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $fullChild = DB::table('budget_allocations')->insertGetId([
        'organization_id' => 1,
        'budget_allocation_period_id' => $fullPeriod,
        'total_amt' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->reconcile(BudgetAllocation::class, $partialFirstChild, 60, outstanding: 40);
    $this->reconcile(BudgetAllocation::class, $fullChild, 100);

    $fully = new BudgetAllocationExport(1, '', null, null, '', 'Fully Reconciled');
    $partially = new BudgetAllocationExport(1, '', null, null, '', 'Partially Reconciled');

    expect($fully->query()->pluck('id')->all())->toBe([$fullChild])
        ->and($partially->query()->pluck('id')->sort()->values()->all())->toBe([$partialFirstChild, $partialSecondChild]);
});

it('excludes soft deleted bank transactions from the period reconciliation status', function () {
    $period = DB::table('other_inflow_periods')->insertGetId([
        'organization_id' => 1,
        'grand_total' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $child = DB::table('other_inflows')->insertGetId([
        'organization_id' => 1,
        'other_inflow_period_id' => $period,
        'total_expected_amt' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->reconcile(OtherInflow::class, $child, 100, active: false);

    expect(OtherInflowPeriod::bankReconPeriodIds('Fully Reconciled'))->toBe([])
        ->and(OtherInflowPeriod::bankReconPeriodIds('Unreconciled'))->toBe([$period]);
});

it('does not show an active filter chip for All or empty bank recon status', function (string $status) {
    request()->merge(['recon_status' => $status]);

    $html = view('_partials.alert-filter', [
        'allowedQueryParams' => [
            ['display' => 'Bank Recon Status', 'paramName' => 'recon_status'],
        ],
    ])->render();

    expect($html)->not->toContain('Bank Recon Status');
})->with(['All', 'all', '']);

it('shows an active filter chip for a selected bank recon status', function () {
    request()->merge(['recon_status' => 'Partially Reconciled']);

    $html = view('_partials.alert-filter', [
        'allowedQueryParams' => [
            ['display' => 'Bank Recon Status', 'paramName' => 'recon_status'],
        ],
    ])->render();

    expect($html)->toContain('Bank Recon Status - Partially Reconciled');
});

<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

$documentTables = [
    'invoices',
    'sales_orders',
    'acknowledgement_receipts',
    'other_inflows',
    'other_inflow_periods',
    'cash_advances',
    'project_cash_advances',
    'payment_requests',
    'cash_vouchers',
    'check_vouchers',
    'petty_cash_vouchers',
    'telex_vouchers',
    'vouchers',
    'budget_allocations',
    'budget_allocation_periods',
];

function insertDocumentRow(string $table, int $organizationId, ?int $branchId = null): void
{
    $date = now()->toDateString();

    $row = match ($table) {
        'invoices' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'customer_id' => 1,
            'creator_id' => 1,
            'inv_date' => $date,
            'due_date' => $date,
            'category' => 'sales',
        ],
        'sales_orders' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'customer_id' => 1,
            'creator_id' => 1,
            'date' => $date,
            'category' => 'sales',
        ],
        'acknowledgement_receipts' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'received_from' => 'Test Payer',
            'creator_id' => 1,
        ],
        'other_inflows' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'customer_id' => 1,
            'description' => 'Test inflow',
            'creator_id' => 1,
        ],
        'other_inflow_periods' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'customer_id' => 1,
            'description' => 'Test inflow period',
            'creator_id' => 1,
        ],
        'cash_advances' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'creator_id' => 1,
            'requestor' => 'Test Requestor',
        ],
        'project_cash_advances' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'creator_id' => 1,
            'requestor' => 'Test Requestor',
        ],
        'payment_requests' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'payee_id' => 1,
            'creator_id' => 1,
            'type' => 'ca',
            'mop' => 'cav',
            'request_date' => $date,
        ],
        'cash_vouchers' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'payee_id' => 1,
            'creator_id' => 1,
            'date' => $date,
        ],
        'check_vouchers' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'payee_id' => 1,
            'creator_id' => 1,
            'date' => $date,
        ],
        'petty_cash_vouchers' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'payee_id' => 1,
            'payor' => 'Test Payer',
            'creator_id' => 1,
        ],
        'telex_vouchers' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'payee_id' => 1,
            'creator_id' => 1,
            'date' => $date,
        ],
        'vouchers' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'payee_id' => 1,
            'creator_id' => 1,
            'date' => $date,
        ],
        'budget_allocations' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'payee_id' => 1,
            'creator_id' => 1,
            'request_date' => $date,
        ],
        'budget_allocation_periods' => [
            'organization_id' => $organizationId,
            'organization_branch_id' => $branchId,
            'vendor_id' => 1,
            'creator_id' => 1,
        ],
    };

    DB::table($table)->insert($row + ['code' => 'T-'.$table.'-'.uniqid()]);
}

beforeEach(function () {
    config(['database.default' => 'mysql']);

    DB::connection()->beginTransaction();
    DB::connection('mysql2')->beginTransaction();
});

afterEach(function () {
    DB::connection('mysql2')->rollBack();
    DB::connection()->rollBack();
});

test('maxima:apply-branch-code sets head-office branch on null rows only for head-office orgs', function () {
    $headOrgId = DB::connection('mysql2')->table('organizations')->insertGetId([
        'code' => 'HO-'.time(),
        'name' => 'Head Org',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $noHeadOrgId = DB::connection('mysql2')->table('organizations')->insertGetId([
        'code' => 'NH-'.time(),
        'name' => 'No Head Org',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $headBranchId = DB::connection('mysql2')->table('organization_branches')->insertGetId([
        'organization_id' => $headOrgId,
        'branch_code' => '001',
        'name' => 'Head Office',
        'is_head_office' => true,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    insertDocumentRow('invoices', $headOrgId);
    insertDocumentRow('invoices', $headOrgId, 88888);
    insertDocumentRow('invoices', $noHeadOrgId);

    Artisan::call('maxima:apply-branch-code');

    $updated = DB::table('invoices')
        ->where('organization_id', $headOrgId)
        ->where('organization_branch_id', $headBranchId)
        ->count();
    $kept = DB::table('invoices')
        ->where('organization_id', $headOrgId)
        ->where('organization_branch_id', 88888)
        ->count();
    $untouched = DB::table('invoices')
        ->where('organization_id', $noHeadOrgId)
        ->whereNull('organization_branch_id')
        ->count();

    expect($updated)->toBe(1)
        ->and($kept)->toBe(1)
        ->and($untouched)->toBe(1);
});

test('maxima:apply-branch-code fills null branch on all document tables for head-office orgs', function () use ($documentTables) {
    $headOrgId = DB::connection('mysql2')->table('organizations')->insertGetId([
        'code' => 'HO-'.time(),
        'name' => 'Head Org',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $headBranchId = DB::connection('mysql2')->table('organization_branches')->insertGetId([
        'organization_id' => $headOrgId,
        'branch_code' => '001',
        'name' => 'Head Office',
        'is_head_office' => true,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    foreach ($documentTables as $table) {
        insertDocumentRow($table, $headOrgId);
    }

    Artisan::call('maxima:apply-branch-code');

    foreach ($documentTables as $table) {
        $filled = DB::table($table)
            ->where('organization_id', $headOrgId)
            ->where('organization_branch_id', $headBranchId)
            ->count();

        expect($filled)->toBe(1, "expected one null row filled in {$table}");
    }
});

test('maxima:apply-branch-code ignores inactive and soft-deleted head-office branches', function () {
    $inactiveOrgId = DB::connection('mysql2')->table('organizations')->insertGetId([
        'code' => 'IN-'.time(),
        'name' => 'Inactive Branch Org',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $softDeletedOrgId = DB::connection('mysql2')->table('organizations')->insertGetId([
        'code' => 'SD-'.time(),
        'name' => 'Soft-Deleted Branch Org',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::connection('mysql2')->table('organization_branches')->insert([
        'organization_id' => $inactiveOrgId,
        'branch_code' => '003',
        'name' => 'Inactive Head Office',
        'is_head_office' => true,
        'status' => 'inactive',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::connection('mysql2')->table('organization_branches')->insert([
        'organization_id' => $softDeletedOrgId,
        'branch_code' => '004',
        'name' => 'Soft-Deleted Head Office',
        'is_head_office' => true,
        'status' => 'active',
        'deleted_at' => now(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    insertDocumentRow('invoices', $inactiveOrgId);
    insertDocumentRow('invoices', $softDeletedOrgId);

    Artisan::call('maxima:apply-branch-code');

    $inactiveStillNull = DB::table('invoices')
        ->where('organization_id', $inactiveOrgId)
        ->whereNull('organization_branch_id')
        ->count();
    $softDeletedStillNull = DB::table('invoices')
        ->where('organization_id', $softDeletedOrgId)
        ->whereNull('organization_branch_id')
        ->count();

    expect($inactiveStillNull)->toBe(1)
        ->and($softDeletedStillNull)->toBe(1);
});

test('maxima:apply-branch-code aborts when an org has multiple active head offices', function () {
    $duplicateOrgId = DB::connection('mysql2')->table('organizations')->insertGetId([
        'code' => 'DU-'.time(),
        'name' => 'Duplicate Head Org',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    foreach (['005', '006'] as $branchCode) {
        DB::connection('mysql2')->table('organization_branches')->insert([
            'organization_id' => $duplicateOrgId,
            'branch_code' => $branchCode,
            'name' => 'Head Office '.$branchCode,
            'is_head_office' => true,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    insertDocumentRow('invoices', $duplicateOrgId);

    $exitCode = Artisan::call('maxima:apply-branch-code');

    $stillNull = DB::table('invoices')
        ->where('organization_id', $duplicateOrgId)
        ->whereNull('organization_branch_id')
        ->count();

    expect($exitCode)->not->toBe(0)
        ->and($stillNull)->toBe(1);
});

test('maxima:apply-branch-code --dry-run does not modify rows', function () {
    $headOrgId = DB::connection('mysql2')->table('organizations')->insertGetId([
        'code' => 'HO-'.time(),
        'name' => 'Head Org',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::connection('mysql2')->table('organization_branches')->insert([
        'organization_id' => $headOrgId,
        'branch_code' => '002',
        'name' => 'Head Office',
        'is_head_office' => true,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    insertDocumentRow('invoices', $headOrgId);

    Artisan::call('maxima:apply-branch-code', ['--dry-run' => true]);

    $stillNull = DB::table('invoices')
        ->where('organization_id', $headOrgId)
        ->whereNull('organization_branch_id')
        ->count();

    expect($stillNull)->toBe(1);
});

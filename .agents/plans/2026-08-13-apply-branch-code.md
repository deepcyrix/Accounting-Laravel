# Apply Main Branch Code to Documents Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Backfill `organization_branch_id` on all document rows so that every document belonging to an organization that has a head-office branch gets the head-office branch id, leaving other rows untouched.

**Architecture:** A single artisan command `maxima:apply-branch-code` (stub already at `app/Console/Commands/applyBranchCode.php`). It reads head-office branches from the `mysql2` connection (`organization_branches` where `is_head_office = true` AND `status = 'active'`), then for each of the 15 document tables (default connection) updates rows where `organization_id` matches a head-office org AND `organization_branch_id IS NULL`. A `--dry-run` option prints per-table counts without writing.

**Tech Stack:** Laravel artisan command, `Illuminate\Support\Facades\DB`, Pest/PHPUnit feature tests, `vendor/bin/pint`.

**Spec:** `docs/superpowers/specs/2026-08-13-apply-branch-code-design.md`

## Global Constraints

- `organization_branches` lives on the `mysql2` connection; the 15 document tables live on the default connection. Never mix them up.
- Only update rows where `organization_branch_id IS NULL` — existing branch assignments are preserved.
- Only touch documents whose `organization_id` has a head-office branch. Orgs without one (e.g. 6, 4, 14, 29, 31 in dev) must be skipped entirely.
- Head-office = `is_head_office = true` AND `status = 'active'`.
- Command signature stays `maxima:apply-branch-code`; description must be meaningful (replace the stub's "Command description").
- Run `vendor/bin/pint --test` (or `vendor/bin/pint`) and `php -l` on every changed PHP file before committing.

---

### Task 1: Write the failing feature test

**Files:**
- Create: `tests/Feature/Console/ApplyBranchCodeCommandTest.php`

**Interfaces:**
- Consumes: existing `App\Models\OrganizationBranch` model (mysql2 connection, `organization_id`, `branch_code`, `name`, `is_head_office`, `status`), the 15 document tables on the default connection.
- Produces: automated proof that the command fills only NULL branch rows for head-office orgs and leaves everything else alone. Later Task 2 implements the command to satisfy these assertions.

- [ ] **Step 1: Create the test file**

NOTE (defects found during execution): 
1. `organization_branches` on the mysql2 connection has a foreign key `organization_id -> organizations.id` AND a unique key on `(organization_id, branch_code)`. The test MUST create real `Organization` rows first and use their real ids.
2. The base TestCase's `DatabaseTransactions` only wraps the default connection captured at setUp time, but `beforeEach` switches the default to `mysql`. Therefore rows written to `mysql` (document tables) and `mysql2` (orgs/branches) are NOT auto-rolled-back and would leak into the real DBs. The test must wrap BOTH connections in explicit `beginTransaction()`/`rollBack()`.
3. `Organization::factory()->create()` triggers a Telescope bootstrap error (`Target class [env] does not exist`) in the test environment. Insert organization rows directly via the query builder instead.

`tests/Feature/Console/ApplyBranchCodeCommandTest.php`:

```php
<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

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

    DB::table('invoices')->insert([
        ['organization_id' => $headOrgId, 'organization_branch_id' => null, 'code' => 'T-1-'.time(), 'customer_id' => 1, 'creator_id' => 1, 'inv_date' => now()->toDateString(), 'due_date' => now()->toDateString(), 'category' => 'sales'],
        ['organization_id' => $headOrgId, 'organization_branch_id' => 88888, 'code' => 'T-2-'.time(), 'customer_id' => 1, 'creator_id' => 1, 'inv_date' => now()->toDateString(), 'due_date' => now()->toDateString(), 'category' => 'sales'],
        ['organization_id' => $noHeadOrgId, 'organization_branch_id' => null, 'code' => 'T-3-'.time(), 'customer_id' => 1, 'creator_id' => 1, 'inv_date' => now()->toDateString(), 'due_date' => now()->toDateString(), 'category' => 'sales'],
    ]);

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

    DB::table('invoices')->insert([
        ['organization_id' => $headOrgId, 'organization_branch_id' => null, 'code' => 'T-4-'.time(), 'customer_id' => 1, 'creator_id' => 1, 'inv_date' => now()->toDateString(), 'due_date' => now()->toDateString(), 'category' => 'sales'],
    ]);

    Artisan::call('maxima:apply-branch-code', ['--dry-run' => true]);

    $stillNull = DB::table('invoices')
        ->where('organization_id', $headOrgId)
        ->whereNull('organization_branch_id')
        ->count();

    expect($stillNull)->toBe(1);
});
```

- [ ] **Step 2: Run the test to verify it fails**

Run: `php artisan test --filter=ApplyBranchCodeCommandTest`
Expected: FAIL — the command is still a stub, so `organization_branch_id` stays NULL and the assertions fail.

- [ ] **Step 3: Commit the failing test**

```bash
git add tests/Feature/Console/ApplyBranchCodeCommandTest.php
git commit -m "test: apply branch code command behavior"
```

---

### Task 2: Implement the command

**Files:**
- Modify: `app/Console/Commands/applyBranchCode.php`

**Interfaces:**
- Consumes: `mysql2.organization_branches` (head-office rows), the 15 document tables (default connection).
- Produces: `maxima:apply-branch-code` with optional `--dry-run`; exit code 0 on success. Satisfies the Task 1 test assertions.

- [ ] **Step 1: Replace the stub body**

Overwrite `app/Console/Commands/applyBranchCode.php` with:

```php
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class applyBranchCode extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:apply-branch-code {--dry-run : Preview the rows that would be updated without writing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set the head-office branch code on documents for organizations that have a main office';

    /**
     * Document tables that carry the organization_branch_id column.
     *
     * @var array
     */
    private array $tables = [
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

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $headBranches = DB::connection('mysql2')
            ->table('organization_branches')
            ->where('is_head_office', true)
            ->where('status', 'active')
            ->pluck('id', 'organization_id');

        if ($headBranches->isEmpty()) {
            $this->info('No head-office branches found. Nothing to do.');

            return self::SUCCESS;
        }

        $this->info('Head-office branches found for organizations: '.$headBranches->keys()->implode(', '));
        $this->newLine();

        $dryRun = (bool) $this->option('dry-run');
        $grandTotal = 0;
        $rows = [];

        foreach ($this->tables as $table) {
            $tableTotal = 0;

            foreach ($headBranches as $organizationId => $branchId) {
                $query = DB::table($table)
                    ->where('organization_id', $organizationId)
                    ->whereNull('organization_branch_id');

                $count = $query->count();

                if ($count === 0) {
                    continue;
                }

                if ($dryRun) {
                    $this->line("[dry-run] {$table}: {$count} row(s) for org {$organizationId} would be set to branch {$branchId}");
                } else {
                    $query->update(['organization_branch_id' => $branchId]);
                }

                $tableTotal += $count;
            }

            if ($tableTotal > 0) {
                $rows[] = [$table, $tableTotal];
            }

            $grandTotal += $tableTotal;
        }

        if (! empty($rows)) {
            $this->table(['Table', 'Rows updated'], $rows);
        }

        $this->newLine();
        $this->info(($dryRun ? '[dry-run] ' : '')."Total rows affected: {$grandTotal}");

        return self::SUCCESS;
    }
}
```

- [ ] **Step 2: Run the tests to verify they pass**

Run: `php artisan test --filter=ApplyBranchCodeCommandTest`
Expected: both tests PASS (null rows filled for head-office orgs, existing branch kept, non-head-office org untouched, dry-run writes nothing).

- [ ] **Step 3: Lint and commit**

```bash
vendor/bin/pint --test
php -l app/Console/Commands/applyBranchCode.php
git add app/Console/Commands/applyBranchCode.php
git commit -m "feat: apply head-office branch code to documents"
```

---

### Task 3: Verify against real data and finish

**Files:**
- Modify: none

**Interfaces:**
- Consumes: Task 2 command.
- Produces: confirmation the command behaves correctly against the dev database before the user runs it for real.

- [ ] **Step 1: Dry-run against the dev database**

NOTE (verified during execution): the real dry-run found head-office branches only for org 9 (branch `00000`) — 2,405 rows total. Orgs 34–41 did NOT match the head-office criteria, and orgs without a head office (6, 4, 14, 29, 31) were untouched. The verified behavior below is what actually happens, not the earlier ~25k estimate.

Run: `php artisan maxima:apply-branch-code --dry-run`
Expected: lists rows per table for org 9 (branch `00000`) only, totalling 2,405 rows. Rows for orgs without a head office (6, 4, 14, 29, 31) must NOT appear.

NOTE: the head-office branch query also filters `deleted_at IS NULL` (added during review) so soft-deleted head offices are never assigned.

- [ ] **Step 2: Spot-check the real run**

If the user approves the dry-run numbers, run: `php artisan maxima:apply-branch-code`
Then verify:
```bash
php artisan tinker --execute="echo \DB::table('invoices')->whereNull('organization_branch_id')->count();"
```
Expected: no more NULL rows for orgs that have a head office; non-head-office org rows still NULL.

- [ ] **Step 3: Run the broader related suite**

Run: `php artisan test --filter=ApplyBranchCodeCommandTest`
Expected: still PASS.

# Outflows Branch Code Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add the `org-branch` branch-code selector to all nine outflow modules, pre-filling it from the source document for UX (CA/PCA → PR, PR → Voucher) with no enforcement.

**Architecture:** Mirror the already-shipped inflow branch-code pattern exactly: one migration adds a nullable `organization_branch_id` to all outflow tables; each model gets `BranchCodeTrait` + fillable; each create/edit form includes `_partials.displays.org-branch`; controllers persist the value; attach flows warn (but allow) on branch mismatch. The branch partial reads `branchOwner?->organization_branch_id` so passing the source model is the entire prefill mechanism.

**Tech Stack:** Laravel 10/11, Livewire, Blade, Pest/PHPUnit feature tests, `vendor/bin/pint`.

**Spec:** `docs/superpowers/specs/2026-08-12-outflows-branch-code-design.md`

## Global Constraints

- `organization_branch_id` is nullable on every table; no NOT NULL, no index enforcement, no mismatch blocking.
- Branch prefill is UX-only. Connected documents may hold different branch codes; never block a save or attach on a mismatch — warn at most.
- Do NOT touch show pages, document/PDF previews, `liquidize` pages, or add livewatching to CA/PCA dropdowns (all spec out-of-scope).
- Copy the branch validation rule verbatim from `app/Http/Requests/Invoices/InvoiceStoreRequest.php` (with `Rule::exists('mysql2.organization_branches', 'id')->where('organization_id', auser()->active_organization_id)`).
- Run `vendor/bin/pint --test` (or `vendor/bin/pint`) and `php -l <file>` on every changed PHP file before committing.

---

### Task 1: Migration + outflow models

**Files:**
- Create: `database/migrations/2026_08_12_000000_add_organization_branch_id_to_outflows_tables.php`
- Modify (9 models — add `BranchCodeTrait` import + trait + `'organization_branch_id'` fillable):
  - `app/Models/Outflows/CashAdvance.php`
  - `app/Models/Outflows/ProjectCashAdvance.php`
  - `app/Models/Outflows/PaymentRequest.php`
  - `app/Models/Outflows/CashVoucher.php`
  - `app/Models/Outflows/CheckVoucher.php`
  - `app/Models/Outflows/PettyCashVoucher.php`
  - `app/Models/Outflows/TelexVoucher.php`
  - `app/Models/Outflows/Voucher.php`
  - `app/Models/Outflows/BudgetAllocation.php`

**Interfaces:**
- Produces: every outflow model exposes `organizationBranch()` (belongsTo `OrganizationBranch`) and `branch_code` accessor via `BranchCodeTrait`, and has `organization_branch_id` fillable + DB column. Controllers and blades in later tasks rely on `->organization_branch_id` and `->organizationBranch?->branch_code`.

- [ ] **Step 1: Create the migration**

`database/migrations/2026_08_12_000000_add_organization_branch_id_to_outflows_tables.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'cash_advances',
        'project_cash_advances',
        'payment_requests',
        'cash_vouchers',
        'check_vouchers',
        'petty_cash_vouchers',
        'telex_vouchers',
        'vouchers',
        'budget_allocations',
    ];

    public function up()
    {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->unsignedBigInteger('organization_branch_id')->nullable()->after('organization_id');
            });
        }
    }

    public function down()
    {
        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('organization_branch_id');
            });
        }
    }
};
```

- [ ] **Step 2: Add `BranchCodeTrait` to all 9 models**

For each of the 9 model files (match the existing `App\Concerns\*` import grouping, e.g. right after `use App\Concerns\StatusFlagTrait;`):

```php
use App\Concerns\BranchCodeTrait;
```

And inside the class trait `use` block (e.g. next to `use StatusFlagTrait;`):

```php
    use BranchCodeTrait;
```

This matches the existing pattern in `app/Models/Inflows/Invoice.php` (import at line 8, `use BranchCodeTrait;` at line 47).

- [ ] **Step 3: Add `'organization_branch_id'` to each model's `$fillable`**

Insert `'organization_branch_id',` immediately after `'organization_id',` in each `$fillable` array. Reference lists (current state):

- `CashAdvance` / `ProjectCashAdvance`: first entry is `'organization_id'`.
- `PaymentRequest`: first entry is `'organization_id'`.
- `CashVoucher` / `TelexVoucher` / `Voucher`: contains `'organization_id'` (add after it).
- `CheckVoucher`: contains `'organization_id'` (add after it).
- `PettyCashVoucher`: contains `'organization_id'` (add after it).
- `BudgetAllocation`: first entry is `'organization_id'`.

- [ ] **Step 4: Run the migration forward and verify**

Run: `php artisan migrate`
Expected: 9 `ALTER TABLE ... ADD organization_branch_id` statements succeed. Verify each column exists:

```bash
php artisan db:table cash_advances --columns | grep organization_branch_id
php artisan db:table payment_requests --columns | grep organization_branch_id
```

- [ ] **Step 5: Verify rollback is reversible**

```bash
php artisan migrate:rollback --step=1
php artisan db:table cash_advances --columns | grep -c organization_branch_id   # expect 0
php artisan migrate
```

Expected: rollback drops the column cleanly on all tables; re-migrate restores it.

- [ ] **Step 6: Lint and commit**

```bash
vendor/bin/pint --test
php -l database/migrations/2026_08_12_000000_add_organization_branch_id_to_outflows_tables.php
git add database/migrations/2026_08_12_000000_add_organization_branch_id_to_outflows_tables.php app/Models/Outflows
git commit -m "feat: add organization_branch_id to outflows tables and models"
```

---

### Task 2: Validation rules on outflow requests

**Files:**
- Modify (add `use Illuminate\Validation\Rule;` import + a nullable `organization_branch_id` rule):
  - `app/Http/Requests/Advances/CashAdvanceStoreRequest.php`
  - `app/Http/Requests/Advances/ProjectCashAdvanceStoreRequest.php`
  - `app/Http/Requests/Advances/CashAdvanceQuickRequest.php`
  - `app/Http/Requests/Advances/ProjectCashAdvanceQuickRequest.php`
  - `app/Http/Requests/Vouchers/BaseVoucherFormRequest.php`
  - `app/Http/Requests/PaymentRequest/PrfStoreRequest.php`
  - `app/Http/Requests/AllocationStoreRequest.php`
  - `app/Http/Requests/AllocationUpdateRequest.php`

**Interfaces:**
- Consumes: Task 1 models/columns.
- Produces: all outflow store/update/quick requests accept an optional `organization_branch_id` (validated against the active org's branches). Controllers in Tasks 3–6 read `$request->organization_branch_id`.

- [ ] **Step 1: Add the `Rule` import to each request file**

None of the 8 files currently import `Illuminate\Validation\Rule`. Add it with the other `use` imports:

```php
use Illuminate\Validation\Rule;
```

- [ ] **Step 2: Add the rule to each `rules()` array**

In each `rules()` method, add this entry (copy verbatim from `InvoiceStoreRequest`; insert right before `'code_optional'` in the `$rules` array where present, otherwise at the top of the array):

```php
'organization_branch_id' => [
    'nullable',
    Rule::exists('mysql2.organization_branches', 'id')
        ->where('organization_id', auser()->active_organization_id),
],
```

For `BaseVoucherFormRequest`, the array is built with conditions; add the entry to the main `$rules` array near `'code_optional'`. For `PrfStoreRequest`, `AllocationStoreRequest`, `AllocationUpdateRequest`, add it to `$rules` as a normal key.

- [ ] **Step 3: Lint and commit**

```bash
vendor/bin/pint --test
php -l app/Http/Requests/Advances/CashAdvanceStoreRequest.php
git add app/Http/Requests/Advances app/Http/Requests/Vouchers app/Http/Requests/PaymentRequest/PrfStoreRequest.php app/Http/Requests/AllocationStoreRequest.php app/Http/Requests/AllocationUpdateRequest.php
git commit -m "feat: validate organization_branch_id on outflow requests"
```

---

### Task 3: Cash Advance / Project Cash Advance controller plumbing

**Files:**
- Modify: `app/Http/Controllers/Outflows/BaseCashAdvanceController.php` (three insertion points: `quickStore()`, `store()`, `update()`)

**Interfaces:**
- Consumes: Task 2 request validation.
- Produces: `organization_branch_id` persisted on `cash_advances` / `project_cash_advances` from `$request->organization_branch_id`.

- [ ] **Step 1: `quickStore()`**

After `$advanceEntry->purpose = $request->purpose;` (line ~231) add:

```php
            $advanceEntry->organization_branch_id = $request->organization_branch_id;
```

- [ ] **Step 2: `store()`**

After `$advanceEntry->purpose = $request->purpose;` (line ~291, before the `if ($this->kbModulePlural == 'project-cash-advances')` block) add:

```php
            $advanceEntry->organization_branch_id = $request->organization_branch_id;
```

- [ ] **Step 3: `update()`**

After `$advanceEntry->purpose = $request->purpose;` (line ~438) add:

```php
            $advanceEntry->organization_branch_id = $request->organization_branch_id;
```

- [ ] **Step 4: Lint and commit**

```bash
vendor/bin/pint --test
php -l app/Http/Controllers/Outflows/BaseCashAdvanceController.php
git add app/Http/Controllers/Outflows/BaseCashAdvanceController.php
git commit -m "feat: persist organization_branch_id on cash advances"
```

---

### Task 4: Voucher controllers plumbing + attach warning

**Files:**
- Modify: `app/Http/Controllers/Outflows/BaseVoucherController.php` (store, update, attachPrf)

**Interfaces:**
- Consumes: Task 1 model `organizationBranch()` accessor, Task 2 request validation.
- Produces: `organization_branch_id` persisted on all 5 voucher types; `attachPrf()` flashes a warning (attach still succeeds) when PR and voucher branches differ.

- [ ] **Step 1: `store()`**

After `$voucher->tax_code_id = $request->tax_code_id;` (line ~318) add:

```php
            $voucher->organization_branch_id = $request->organization_branch_id;
```

- [ ] **Step 2: `update()`**

After `$voucher->tax_code_id = $request->tax_code_id;` (line ~539) add:

```php
            $voucher->organization_branch_id = $request->organization_branch_id;
```

- [ ] **Step 3: Warn-but-allow on `attachPrf()`**

The method ends with (line ~1158):

```php
        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been attached to a Payment Request.");
```

Replace that return block with:

```php
        $prBranch = $paymentRequest->organizationBranch?->branch_code;
        $voucherBranch = $voucher->organizationBranch?->branch_code;

        $redirect = redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been attached to a Payment Request.");

        if ($prBranch && $voucherBranch && $prBranch !== $voucherBranch) {
            $redirect->withWarning(
                "Linked PR {$paymentRequest->code} is on branch {$prBranch} while this $this->ucModuleSingle is branch {$voucherBranch}."
            );
        }

        return $redirect;
```

- [ ] **Step 4: Lint and commit**

```bash
vendor/bin/pint --test
php -l app/Http/Controllers/Outflows/BaseVoucherController.php
git add app/Http/Controllers/Outflows/BaseVoucherController.php
git commit -m "feat: persist organization_branch_id on vouchers and warn on attach mismatch"
```

---

### Task 5: Payment Request controller plumbing + branchOwner prefill

**Files:**
- Modify: `app/Http/Controllers/Outflows/PaymentRequestController.php` (create, store, update)

**Interfaces:**
- Consumes: `CashAdvance`/`ProjectCashAdvance` models (already imported), Task 1 models.
- Produces:
  - `create()` passes `$branchOwner` (nullable source advance model) to the create view.
  - `store()`/`update()` persist `organization_branch_id` on `payment_requests`.
  - Blade Task 8 reads `$branchOwner`.

- [ ] **Step 1: Resolve `$branchOwner` in `create()`**

In `create(Request $request)` (line ~157), after the existing `$projectCashAdvances` query (line ~178) and before the `return view(...)` (line ~180), add:

```php
        $branchOwner = null;
        if ($request->has('model_type') && $request->has('caid')) {
            $modelType = null;
            $code = null;
            try {
                $modelType = decrypt($request->get('model_type'));
                $code = decrypt($request->get('caid'));
            } catch (\Throwable $e) {
                $modelType = null;
                $code = null;
            }
            if ($code) {
                $branchOwner = match ($modelType) {
                    'CashAdvance' => CashAdvance::whereCode($code)->first(),
                    'ProjectCashAdvance' => ProjectCashAdvance::whereCode($code)->first(),
                    default => null,
                };
            }
        }
```

Then change the `compact(...)` in the `return view(...)` to include `'branchOwner'`:

```php
        return view(
            $this->getReturnPath('create', 1),
            compact('breadcrumbs', 'organization', 'cashAdvances', 'projectCashAdvances', 'taxCodes', 'branchOwner')
        );
```

- [ ] **Step 2: `store()`**

After `$pr->code_optional = $request->code_optional;` (line ~197) add:

```php
            $pr->organization_branch_id = $request->organization_branch_id;
```

- [ ] **Step 3: `update()`**

After `$pr->code_optional = $request->code_optional;` (line ~515) add:

```php
            $pr->organization_branch_id = $request->organization_branch_id;
```

- [ ] **Step 4: Lint and commit**

```bash
vendor/bin/pint --test
php -l app/Http/Controllers/Outflows/PaymentRequestController.php
git add app/Http/Controllers/Outflows/PaymentRequestController.php
git commit -m "feat: persist and prefill organization_branch_id on payment requests"
```

---

### Task 6: Budget Allocation controller plumbing + attach warning

**Files:**
- Modify: `app/Http/Controllers/Outflows/BudgetAllocationController.php` (storeAllocation, attachPrf)

**Interfaces:**
- Consumes: Task 1 `BudgetAllocation::organizationBranch()`, Task 2 `AllocationStoreRequest`.
- Produces: `organization_branch_id` persisted on `budget_allocations` (covers both create and update, since `update()` delegates to `storeAllocation()`); `attachPrf()` warns on mismatch but allows.

- [ ] **Step 1: Persist in `storeAllocation()`**

`storeAllocation()` sets fields at line ~190–202. After `$ba->notes = $request->notes;` (line ~202) add:

```php
        $ba->organization_branch_id = $request->organization_branch_id;
```

Note: `update()` calls `storeAllocation()` for every frequency, so no separate change is needed in `update()`.

- [ ] **Step 2: Warn-but-allow on `attachPrf()`**

The method ends with (line ~1035):

```php
        return redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been attached to a Payment Request.");
```

Replace that return block with:

```php
        $prBranch = $paymentRequest->organizationBranch?->branch_code;
        $allocationBranch = $allocation->organizationBranch?->branch_code;

        $redirect = redirect()
            ->route($this->getReturnPath('show'), $cipher)
            ->withSuccess("$this->ucModuleSingle entry has been attached to a Payment Request.");

        if ($prBranch && $allocationBranch && $prBranch !== $allocationBranch) {
            $redirect->withWarning(
                "Linked PR {$paymentRequest->code} is on branch {$prBranch} while this $this->ucModuleSingle is branch {$allocationBranch}."
            );
        }

        return $redirect;
```

- [ ] **Step 3: Lint and commit**

```bash
vendor/bin/pint --test
php -l app/Http/Controllers/Outflows/BudgetAllocationController.php
git add app/Http/Controllers/Outflows/BudgetAllocationController.php
git commit -m "feat: persist organization_branch_id on budget allocations and warn on attach mismatch"
```

---

### Task 7: Advances forms — add Branch Code field

**Files:**
- Modify (add a Branch Code `<tr>` as the first row inside `<tbody>`):
  - `resources/views/portal/outflows/cash-advances/create.blade.php` (no branchOwner)
  - `resources/views/portal/outflows/cash-advances/edit.blade.php` (branchOwner = `$advanceEntry`)
  - `resources/views/portal/outflows/cash-advances/quick-create.blade.php` (no branchOwner)
  - `resources/views/portal/outflows/project-cash-advances/create.blade.php` (no branchOwner)
  - `resources/views/portal/outflows/project-cash-advances/edit.blade.php` (branchOwner = `$advanceEntry`)
  - `resources/views/portal/outflows/project-cash-advances/quick-create.blade.php` (no branchOwner)

**Interfaces:**
- Consumes: `_partials/displays/org-branch.blade.php`, Task 1 models.
- Produces: `organization_branch_id` submit field on each form; edit pages prefill from `$advanceEntry`.

- [ ] **Step 1: Add the branch row to each file**

In each file, locate `<tbody>` followed by the first `<tr>` (the Reference Code row). Insert immediately before that first `<tr>`:

For **create** and **quick-create**:

```blade
                          <tr>
                            <td class="col-3 trlabel no-bb ps-2">Branch Code:</td>
                            <td class="col-9 p-1 no-bb">
                              @include('_partials.displays.org-branch')
                            </td>
                          </tr>
```

For **edit** (uses `$advanceEntry`):

```blade
                          <tr>
                            <td class="col-3 trlabel no-bb ps-2">Branch Code:</td>
                            <td class="col-9 p-1 no-bb">
                              @include('_partials.displays.org-branch', ['branchOwner' => $advanceEntry])
                            </td>
                          </tr>
```

- [ ] **Step 2: Verify blades compile**

Run: `php artisan view:cache`
Expected: no Blade compile errors. Then `php artisan view:clear` to restore normal rendering.

- [ ] **Step 3: Manual render check**

Load `/portal/outflows/cash-advances/create` and `/portal/outflows/project-cash-advances/create` in the browser (authenticated). Expected: a "Branch Code:" select at the top of the form; empty on create. Edit an existing entry: select shows the saved branch.

- [ ] **Step 4: Commit**

```bash
git add resources/views/portal/outflows/cash-advances resources/views/portal/outflows/project-cash-advances
git commit -m "feat: add branch code field to cash and project cash advance forms"
```

---

### Task 8: Payment Request forms — add Branch Code field

**Files:**
- Modify:
  - `resources/views/portal/outflows/payment-requests/create.blade.php` (branchOwner = `$branchOwner`)
  - `resources/views/portal/outflows/payment-requests/edit.blade.php` (branchOwner = `$pr`)

**Interfaces:**
- Consumes: Task 5 `$branchOwner` variable on create; `_partials/displays/org-branch.blade.php`.
- Produces: `organization_branch_id` submit field; create page pre-selects the CA/PCA branch when opened via `caid`/`model_type`; edit page pre-selects the PR's own branch.

- [ ] **Step 1: Add the branch row to `create.blade.php`**

Locate `<tbody>` (line ~51). Insert immediately before `<tr id="ca-widget" ...>`:

```blade
                                                    <tr>
                                                        <td class="col-3 trlabel ps-2">Branch Code:</td>
                                                        <td class="col-9 ps-2">
                                                            @include('_partials.displays.org-branch', ['branchOwner' => $branchOwner ?? null])
                                                        </td>
                                                    </tr>
```

- [ ] **Step 2: Add the branch row to `edit.blade.php`**

Locate `<tbody>`. Insert immediately before the first visible `<tr>` (the Reference Code row; the ca/pca widget rows are earlier in the file):

```blade
                                                    <tr>
                                                        <td class="col-3 trlabel ps-2">Branch Code:</td>
                                                        <td class="col-9 ps-2">
                                                            @include('_partials.displays.org-branch', ['branchOwner' => $pr])
                                                        </td>
                                                    </tr>
```

- [ ] **Step 3: Verify blades compile**

Run: `php artisan view:cache` then `php artisan view:clear`.
Expected: no Blade compile errors.

- [ ] **Step 4: Manual render + prefill check**

1. Open `/portal/outflows/payment-requests/create` standalone → Branch Code select empty.
2. From an uploaded Cash Advance's show page, click "New" (Create Payment Request) → the PR form's Branch Code is pre-selected with that advance's branch; change it and save a draft → value persists on the show page and on edit.
3. Repeat step 2 with a Project Cash Advance.

- [ ] **Step 5: Commit**

```bash
git add resources/views/portal/outflows/payment-requests
git commit -m "feat: add branch code field to payment request forms with source prefill"
```

---

### Task 9: Voucher forms — add Branch Code field (5 modules)

**Files:**
- Modify (each create + each edit; insert a `form-group row` after the `row d-flex justify-content-between` header div closes and before the `cvitem-repeater` row):
  - `resources/views/portal/outflows/cash-vouchers/create.blade.php` (branchOwner = `$pr ?? null`)
  - `resources/views/portal/outflows/cash-vouchers/edit.blade.php` (branchOwner = `$voucher`)
  - `resources/views/portal/outflows/check-vouchers/create.blade.php` (branchOwner = `$pr ?? null`)
  - `resources/views/portal/outflows/check-vouchers/edit.blade.php` (branchOwner = `$voucher`)
  - `resources/views/portal/outflows/petty-cash-vouchers/create.blade.php` (branchOwner = `$pr ?? null`)
  - `resources/views/portal/outflows/petty-cash-vouchers/edit.blade.php` (branchOwner = `$voucher`)
  - `resources/views/portal/outflows/telex-vouchers/create.blade.php` (branchOwner = `$pr ?? null`)
  - `resources/views/portal/outflows/telex-vouchers/edit.blade.php` (branchOwner = `$voucher`)
  - `resources/views/portal/outflows/vouchers/create.blade.php` (branchOwner = `$pr ?? null`)
  - `resources/views/portal/outflows/vouchers/edit.blade.php` (branchOwner = `$voucher`)

**Interfaces:**
- Consumes: `_partials/displays/org-branch.blade.php`, Task 1 models.
- Produces: `organization_branch_id` submit field on every voucher form; voucher create pre-selects the source PR's branch when opened via `?prid=`; edit pre-selects the voucher's own branch.

- [ ] **Step 1: Add the branch field to each create form**

All create forms share the shape: `@include('_partials.displays.org-info')` … `<div class="row d-flex justify-content-between"> ... </div>` then `<div class="row cvitem-repeater repeater">`. Insert between the `justify-content-between` closing `</div>` and the `cvitem-repeater` opening `<div>`:

```blade
                <div class="form-group row">
                  <label class="form-label col-3">Branch Code:</label>
                  <div class="col">
                    @include('_partials.displays.org-branch', ['branchOwner' => $pr ?? null])
                  </div>
                </div>
```

Note: for `check-vouchers/create.blade.php` the structure differs slightly (`<div class="row cvitem-repeater repeater">` at line 81 follows the header `</div>` at line 80; the extra `</div>` at line 87 closes the card-body). Insert the block after the header `</div>` and before the `cvitem-repeater` `<div>`, keeping the existing `</div>`s intact.

- [ ] **Step 2: Add the branch field to each edit form**

Same insertion point (after the `justify-content-between` closing `</div>`, before the `cvitem-repeater` row), using the voucher model:

```blade
                <div class="form-group row">
                  <label class="form-label col-3">Branch Code:</label>
                  <div class="col">
                    @include('_partials.displays.org-branch', ['branchOwner' => $voucher])
                  </div>
                </div>
```

- [ ] **Step 3: Verify blades compile**

Run: `php artisan view:cache` then `php artisan view:clear`.
Expected: no Blade compile errors.

- [ ] **Step 4: Manual render + prefill check**

1. Open each voucher create page standalone → Branch Code select empty.
2. From an approved PR's show page, create a voucher (the `?prid=` flow) → the voucher's Branch Code is pre-selected with the PR's branch; editable.
3. Edit an existing voucher → shows the saved branch.

- [ ] **Step 5: Commit**

```bash
git add resources/views/portal/outflows/cash-vouchers resources/views/portal/outflows/check-vouchers resources/views/portal/outflows/petty-cash-vouchers resources/views/portal/outflows/telex-vouchers resources/views/portal/outflows/vouchers
git commit -m "feat: add branch code field to voucher forms with PR prefill"
```

---

### Task 10: Budget Allocation forms — add Branch Code field

**Files:**
- Modify:
  - `resources/views/portal/outflows/budget-allocations/create.blade.php` (no branchOwner)
  - `resources/views/portal/outflows/budget-allocations/edit.blade.php` (branchOwner = `$ba`)

**Interfaces:**
- Consumes: `_partials/displays/org-branch.blade.php`, Task 1 model.
- Produces: `organization_branch_id` submit field on the allocation form; edit pre-selects the allocation's branch.

- [ ] **Step 1: Add the branch row to `create.blade.php`**

Locate `<tbody>` (line ~47). Insert immediately before the first `<tr>` (the Project/Client Name row):

```blade
                      <tr>
                        <td class="col-4 trlabel ps-2">Branch Code:</td>
                        <td class="col-8 p-1">
                          @include('_partials.displays.org-branch')
                        </td>
                      </tr>
```

- [ ] **Step 2: Add the branch row to `edit.blade.php`**

Locate `<tbody>` (line ~45). Insert immediately before the first `<tr>` (the Project/Client Name row):

```blade
                    <tr>
                        <td class="col-4 trlabel ps-2">Branch Code:</td>
                        <td class="col-8 p-1">
                          @include('_partials.displays.org-branch', ['branchOwner' => $ba])
                        </td>
                    </tr>
```

- [ ] **Step 3: Verify blades compile**

Run: `php artisan view:cache` then `php artisan view:clear`.
Expected: no Blade compile errors.

- [ ] **Step 4: Manual render check**

Open `/portal/outflows/budget-allocations/create?type=onetime` → Branch Code select empty; pick one and save → persists. Edit the allocation → shows saved branch.

- [ ] **Step 5: Commit**

```bash
git add resources/views/portal/outflows/budget-allocations
git commit -m "feat: add branch code field to budget allocation forms"
```

---

### Task 11: Feature smoke tests + final verification

**Files:**
- Create: `tests/Feature/Controllers/Portal/Outflows/OutflowBranchCodeTest.php`
- Modify: none

**Interfaces:**
- Consumes: Tasks 1–10 (columns, controllers, blades).
- Produces: automated coverage that every outflow create page renders the Branch Code field; a documented manual QA checklist for prefill + attach-warning behaviors (which are view/UX flows best verified by hand).

- [ ] **Step 1: Write the smoke test**

```php
<?php

use App\Models\OrganizationBranch;

beforeEach(function () {
    $this->signInClient();
    $this->seed(\Database\Seeders\ProjectSeeder::class);
    $this->seed(\Database\Seeders\CustomerSeeder::class);
    $this->seed(\Database\Seeders\SolarFlowSeeder::class);

    $this->withoutExceptionHandling();
});

test('outflow create pages render the Branch Code field', function () {
    $cases = [
        ['/portal/outflows/cash-advances/create', null],
        ['/portal/outflows/project-cash-advances/create', null],
        ['/portal/outflows/payment-requests/create', null],
        ['/portal/outflows/cash-vouchers/create', null],
        ['/portal/outflows/check-vouchers/create', null],
        ['/portal/outflows/petty-cash-vouchers/create', null],
        ['/portal/outflows/telex-vouchers/create', null],
        ['/portal/outflows/vouchers/create', null],
        ['/portal/outflows/budget-allocations/create?type=onetime', null],
    ];

    foreach ($cases as [$uri, $_]) {
        $this->get($uri)
            ->assertOk()
            ->assertSee('Branch Code', false);
    }
});

test('payment request create prefills branch from cash advance source', function () {
    $branch = OrganizationBranch::factory()->create([
        'organization_id' => auser()->active_organization_id,
        'status' => 'active',
    ]);
    $ca = \App\Models\Outflows\CashAdvance::factory()->create([
        'organization_id' => auser()->active_organization_id,
        'organization_branch_id' => $branch->id,
    ]);

    $this->get('/portal/outflows/payment-requests/create?'.http_build_query([
        'caid' => encrypt($ca->code),
        'model_type' => encrypt('CashAdvance'),
    ]))
        ->assertOk()
        ->assertSee($branch->branch_code, false);
});
```

Note: if `OrganizationBranch::factory()` does not exist, create the branch via `App\Models\OrganizationBranch::create([...])` with a real `organization_id`, `branch_code`, `name`, `status => 'active'` instead, or replace this second test with the manual checklist below. Adjust the create-route assertions if a specific page returns 302 for policy reasons under the seeded client — if so, drop that case and verify it manually.

- [ ] **Step 2: Run the test suite**

```bash
vendor/bin/pint --test
php artisan view:cache && php artisan view:clear
php artisan test --filter=OutflowBranchCodeTest
```

Expected: all smoke tests pass. Fix any failures before continuing.

- [ ] **Step 3: Run the broader outflow test suite**

Run: `php artisan test --filter=CashAdvanceControllerTest`
Expected: existing tests still pass (migrations/models did not break store flows).

- [ ] **Step 4: Manual QA checklist (documented, not automated)**

Verify by hand in the running app:

1. CA/PCA → PR: PR create opened from an uploaded CA/PCA show page pre-selects the source branch; change it; save draft; branch persists on show + edit.
2. PR → Voucher: voucher create via `?prid=` pre-selects the PR's branch; editable.
3. Attach mismatch: attach an approved PR (on a different branch) to a voucher/allocation → warning flashed, attach succeeds.
4. Standalone creates for all 9 modules: empty select; saving with no branch leaves the column null.
5. `php artisan migrate:rollback --step=1` then `php artisan migrate` is clean (no data loss on dev DB with seed data for columns being added is expected — columns are additive and nullable).

- [ ] **Step 5: Commit**

```bash
git add tests/Feature/Controllers/Portal/Outflows/OutflowBranchCodeTest.php
git commit -m "test: outflow branch code create-page smoke tests"
```

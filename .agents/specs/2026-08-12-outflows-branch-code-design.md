# Outflows Branch Code Design

**Date:** 2026-08-12
**Status:** Approved

## Overview

Add the existing `org-branch` display partial (branch code selector) to all outflows modules. The branch code propagates from a source document to a downstream document **for UX prefill only** — every outflow document keeps its own branch and the user can always change it. There is no enforcement; connected documents may hold different branch codes.

Modules in scope:

- Cash advances
- Project cash advances
- Payment requests
- Cash vouchers
- Check vouchers
- Petty cash vouchers
- Telex vouchers
- Disbursement vouchers
- Budget allocations

## Principle

> "Where it is from will inherit the branch code."

The branch selector is pre-selected with the source document's branch so the user does not have to type it every time. It remains fully editable. Different modules can carry different branch codes even when connected; no mismatch blocking.

## Section 1 — Data layer

Nine outflow tables get a nullable `organization_branch_id` column, mirroring the recent inflow migrations (e.g. `2026_08_10_000000_add_organization_branch_id_to_invoices_table.php`):

| Module | Model | Table |
|---|---|---|
| Cash advances | `App\Models\Outflows\CashAdvance` | `cash_advances` |
| Project cash advances | `App\Models\Outflows\ProjectCashAdvance` | `project_cash_advances` |
| Payment requests | `App\Models\Outflows\PaymentRequest` | `payment_requests` |
| Cash vouchers | `App\Models\Outflows\CashVoucher` | `cash_vouchers` |
| Check vouchers | `App\Models\Outflows\CheckVoucher` | `check_vouchers` |
| Petty cash vouchers | `App\Models\Outflows\PettyCashVoucher` | `petty_cash_vouchers` |
| Telex vouchers | `App\Models\Outflows\TelexVoucher` | `telex_vouchers` |
| Disbursement vouchers | `App\Models\Outflows\Voucher` | `vouchers` |
| Budget allocations | `App\Models\Outflows\BudgetAllocation` | `budget_allocations` |

- One new migration: `2026_08_12_000000_add_organization_branch_id_to_outflows_tables.php`. It defines the nullable column on all 9 tables (`after('organization_id')`). `down()` drops the column on all 9 tables.
- Each model: add `'organization_branch_id'` to `$fillable` and use the existing `App\Concerns\BranchCodeTrait` (provides `organizationBranch()` relation and `branch_code` accessor).

## Section 2 — Form placement

Add `@include('_partials.displays.org-branch', ['branchOwner' => ...])` as a labeled "Branch Code" row/field in every **create** and **edit** form, matching each module's layout:

- **Cash advances, Project cash advances, Payment requests, Budget allocations** (table layouts): add a `<tr>` with `Branch Code:` label as the first table row under the org-info header, containing the partial.
- **Cash/Check/Petty cash/Telex/Disbursement vouchers** (card/form-group layouts): add a `Branch Code:` form-group row in the top card near the other header fields.
- **Quick-create** forms for CA/PCA get the same `<tr>` as their regular create forms (same table layout).
- `liquidize` pages are out of scope (they manage liquidation line items, not document header data).

Context for `branchOwner`:

- **Standalone create** → no owner → empty select; user must pick (default may be null if untouched).
- **Create-from-source** → source model (see Section 3).
- **Edit** → the model being edited (e.g. `['branchOwner' => $voucher]`); `old()` overrides on validation failure.

## Section 3 — Inheritance (UX prefill) rules

All prefill is UX-only; no enforcement. Each document keeps its own branch after save.

1. **CA/PCA → Payment Request**
   - `PaymentRequestController::create()` receives `caid` + `model_type` query params. It decrypts/looks up the source advance and passes it as `$branchOwner`, so the PR's Branch Code select opens pre-selected with the advance's branch. Still editable.
   - No live-sync when the CA dropdown changes after page load.
   - PR edit form passes the `$pr` itself as `$branchOwner`.

2. **Payment Request → Voucher**
   - `BaseVoucherController::create()`/`edit()` already resolve the source `$pr` when `?prid=` is present. Pass it as `$branchOwner` so the voucher preselects the PR's branch. Still editable. No `prid` → empty select.

3. **Attach flows (Voucher ↔ PR, Allocation ↔ PR)**
   - After a successful attach where the two branches differ (both set), redirect flashes a warning describing both branches. The attach still succeeds.

## Section 4 — Controller & validation plumbing

Save `organization_branch_id` from the request in every create/update path:

| Controller method | Change |
|---|---|
| `BaseCashAdvanceController::store()` / `update()` / `quickStore()` | set on `$advanceEntry` |
| `BaseVoucherController::store()` / `update()` | set on `$voucher` |
| `PaymentRequestController::store()` / `update()` | set on `$pr`; `create()` resolves source advance and passes `$branchOwner` |
| `BudgetAllocationController::storeAllocation()` / `update()` | set on `$allocation` |

Validation — add a nullable `organization_branch_id` rule to the following request classes, mirroring `InvoiceStoreRequest`:

```php
'organization_branch_id' => ['nullable', Rule::exists('mysql2.organization_branches', 'id')
    ->where('organization_id', auser()->active_organization_id)],
```

- `app/Http/Requests/Advances/CashAdvanceStoreRequest.php`
- `app/Http/Requests/Advances/ProjectCashAdvanceStoreRequest.php`
- `app/Http/Requests/Advances/CashAdvanceQuickRequest.php`
- `app/Http/Requests/Advances/ProjectCashAdvanceQuickRequest.php`
- `app/Http/Requests/Vouchers/BaseVoucherFormRequest.php`
- `app/Http/Requests/PaymentRequest/PrfStoreRequest.php`
- `app/Http/Requests/AllocationStoreRequest.php`
- `app/Http/Requests/AllocationUpdateRequest.php`

**Attach-flow warning (warn but allow):**

- `BaseVoucherController::attachPrf()`
- `BudgetAllocationController::attachPrf()`

After a successful attach, compare `$paymentRequest->organization_branch_id` with the document's. If both set and different, flash a warning such as: "Linked PR {code} is on branch {X} while this {module} is branch {Y}." The attach still completes.

## Section 5 — Definition of done / verification

1. `php artisan migrate` runs cleanly; `migrate:rollback` reverses cleanly.
2. Every outflow **create** and **edit** page renders a Branch Code select wired to `organization_branch_id`.
3. CA/PCA → PR: PR page opens with source branch pre-selected; editable; saved value persists on show/edit.
4. PR → Voucher: voucher page opens with PR branch pre-selected and editable.
5. Standalone creates show an empty select; picking is optional (null allowed), whatever is picked persists.
6. Cross-branch attach flashes a warning but succeeds.
7. Manual QA of at least one storage path per module type (advance, PR, voucher, allocation).

## Out of scope

- Show pages and document/PDF previews do not display branch code (matches inflows, where branch is only on forms).
- Livewatching/auto-updating the branch when a CA/PCA dropdown changes in the PR form.
- Any branch matching enforcement on attach flows.
- `liquidize` pages.
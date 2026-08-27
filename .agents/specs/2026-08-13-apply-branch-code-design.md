# Apply Main Branch Code to Documents — Design

## Goal

Create a Laravel artisan command `maxima:apply-branch-code` (stub already exists at `app/Console/Commands/applyBranchCode.php`) that backfills the `organization_branch_id` column on all document tables for organizations that have a head-office branch.

## Background

- `mysql2.organization_branches` holds branches with `is_head_office`, `branch_code`, `status`, `organization_id`.
- A prior migration (`2026_08_12_000002_add_organization_branch_id_to_tables.php`) added a nullable `organization_branch_id` column to 15 document tables on the default `maxima` connection.
- Most rows are still NULL because the column was added after documents were created.

## Logic

1. Query `mysql2.organization_branches` for rows where `is_head_office = true` AND `status = 'active'`, keyed by `organization_id` (the head-office branch id per org).
2. For each such organization, update every document table: set `organization_branch_id = <head branch id>` WHERE `organization_id = <org id>` AND `organization_branch_id IS NULL`.
3. Organizations without a head-office branch are skipped entirely — their documents are left untouched.

## Tables

Same 15 tables from the migration:

- `invoices`
- `sales_orders`
- `acknowledgement_receipts`
- `other_inflows`
- `other_inflow_periods`
- `cash_advances`
- `project_cash_advances`
- `payment_requests`
- `cash_vouchers`
- `check_vouchers`
- `petty_cash_vouchers`
- `telex_vouchers`
- `vouchers`
- `budget_allocations`
- `budget_allocation_periods`

## Command behavior

- Signature: `maxima:apply-branch-code`
- Options: `--dry-run` — preview per-table row counts that would be updated without writing anything.
- Normal run updates only rows where `organization_branch_id IS NULL` (existing branch assignments preserved).
- Prints a summary table of rows updated per document table, plus total.

## Verification data (dev DB)

- Head-office orgs: 9, 34, 35, 36, 37, 38, 39, 40, 41.
- Orgs with documents but no head office: 6, 4, 14, 29, 31 — must be untouched.
- Current NULL counts across tables: ~25k rows total (e.g. invoices 1710, budget_allocations 17452).

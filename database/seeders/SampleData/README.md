# Sample Data Seeders

Test/demo data maker for Maxima. Edit the config in `SampleDataSeeder.php`, then run one command to seed sample data for a specific organization.

## Quick Start

1. Open `database/seeders/SampleData/SampleDataSeeder.php`.
2. Edit the **EDIT THESE VALUES** section.
3. Run:

```bash
php artisan db:seed --class="Database\Seeders\SampleData\SampleDataSeeder"
```

## What It Seeds

The orchestrator runs module seeders for inflows, outflows, and banking. Each module creates realistic sample records with statuses, approvals, signatories, attachments, and audit trails depending on config.

| Module key | Seeder | What it creates |
|---|---|---|
| `invoices` | `InflowInvoiceSeeder` | Invoices, items, statuses, collections/email/journal as applicable |
| `acknowledgement-receipts` | `InflowAcknowledgementReceiptSeeder` | Acknowledgement receipts and related records |
| `other-inflows` | `InflowOtherInflowSeeder` | Other inflow periods/inflows/items |
| `payment-requests` | `OutflowPaymentRequestSeeder` | Payment requests and items |
| `cash-advances` | `OutflowCashAdvanceSeeder` | Cash advances, linked PRs, liquidations/refunds as applicable |
| `project-cash-advances` | `OutflowProjectCashAdvanceSeeder` | Project cash advances and related records |
| `cash-vouchers` | `OutflowCashVoucherSeeder` | Cash vouchers, items, linked payment requests |
| `check-vouchers` | `OutflowCheckVoucherSeeder` | Check vouchers, items, linked payment requests |
| `petty-cash-vouchers` | `OutflowPettyCashVoucherSeeder` | Petty cash vouchers, items, linked payment requests |
| `telex-vouchers` | `OutflowTelexVoucherSeeder` | Telex vouchers, items, linked payment requests |
| `vouchers` | `OutflowVoucherSeeder` | Disbursement vouchers, items, linked payment requests |
| `budget-allocations` | `OutflowBudgetAllocationSeeder` | Budget allocation periods/allocations/items/linked PRs |
| `banking` | `BankingSeeder` | Bank account prep, statements, transactions, balances, recons |

## Configuration

All primary config lives in `SampleDataSeeder.php`.

### Target / Scope

| Property | Default | Notes |
|---|---:|---|
| `organizationId` | `9` | Primary single-org target. |
| `organizationIds` | `[]` | Backward-compatible/multi-org. If non-empty, this wins over `organizationId`. |
| `only` | `[]` | Run only these module keys. Empty means all modules. |
| `creatorId` | `null` | Optional explicit creator user id; must be an org member. |

### Counts

| Property | Default | Notes |
|---|---:|---|
| `defaultCount` | `10` | Default rows per module. |
| `moduleCounts` | `[]` | Per-module overrides, e.g. `['invoices' => 25, 'banking' => 5]`. |
| `countPerSeeder` | `10` | Deprecated alias for `defaultCount`; kept for backward compatibility. |

`countFor(module)` resolves as `moduleCounts[module] ?? defaultCount` (with legacy `countPerSeeder` fallback).

### Mode

| Property | Default | Notes |
|---|---:|---|
| `mode` | `append` | `append` creates new rows each run. `replace` reconciles the module sample set to target count. |

**Append mode**: counts mean *new rows created this run*. Existing sample batches are kept.
**Replace mode**: counts mean *target total sample set size*. Sample rows beyond the target for that module/prefix are reconciled/trimmed.

### Date / Amount / Status

| Property | Default | Notes |
|---|---:|---|
| `from` | `2024-01-01` | Start of random date range. |
| `to` | `2027-03-31` | End of random date range. |
| `amountRanges` | per-module ranges | Min/max amount per module, e.g. `'invoices' => [12000, 230500]`. |
| `statusMode` | `random` | `random`, `mixed`, or a specific status key/display/alias depending on module. |

### Behavior Flags

| Property | Default | Notes |
|---|---:|---|
| `withApprovals` | `true` | Seed assignees/reviews/approver stamps. |
| `withAttachments` | `true` | Seed sample attachment records. |
| `withStamps` | `true` | Seed document signatories/stamp settings. |
| `withAudit` | `true` | Seed sample activity log entries. |
| `uploadFiles` | `true` | Upload generated sample files to SFTP when attachments are enabled. |

## Environment Overrides

File config is primary. These env vars are optional overrides:

| Env var | Effect |
|---|---|
| `SEEDER_DATE_FROM` | Overrides `from` (falls back to legacy `SEED_DATE_FROM`) |
| `SEEDER_DATE_TO` | Overrides `to` (falls back to legacy `SEED_DATE_TO`) |
| `SEED_STATUS_MODE` | Overrides `statusMode` |
| `SEED_SFTP_UPLOAD` | Overrides `uploadFiles` (`true`/`false`) |

Example:

```bash
SEED_SFTP_UPLOAD=false php artisan db:seed --class="Database\Seeders\SampleData\SampleDataSeeder"
```

## Rerun Behavior

- **Append (default)**: safe for repeated runs when you want more data. Each run adds a new batch by advancing sample sequence indexes.
- **Replace**: useful when you want a fixed-size sample set. It reconciles sample rows for the configured module count.

The seeder is **not a no-op idempotent seed**. Even in replace mode, random dates/amounts/statuses may regenerate values depending on module logic.

## Notes / Caveats

- Bank account preparation runs as an idempotent prerequisite before selected data seeders, even when `only` excludes `banking`.
- If the org has no customer/vendor/project where needed, some seeders create factory fallback records.
- If workflow actors are missing, the seeder may attach fallback user `1` to the org and warn.
- With `uploadFiles=true`, reruns can trigger SFTP uploads for sample attachments.
- Sample records use `SAMPLE-*` keys/codes for identification and reconciliation.
- `BankingSeeder` is special: in append mode it adds new transaction/balance/ref batches and avoids deleting previous batch links.

## Troubleshooting

- **"no usable organizations found"**: create the target org and at least one org user, or set `organizationId`.
- **"no users found for organization..."**: assign users to the org.
- **SFTP/file upload failures**: set `SEED_SFTP_UPLOAD=false` or `uploadFiles=false` for local runs.
- **Too much data after reruns**: use `mode='replace'` for a fixed set, or lower per-module counts.
- **Need only one module**: set `only = ['invoices']` (or another module key).
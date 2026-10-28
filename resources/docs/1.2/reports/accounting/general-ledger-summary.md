# General Ledger Summary Report

- [Overview](#overview)
- [How to Access](#how-to-access)
- [How Reports Get Their Data](#how-reports-get-their-data)
- [How to Read the Report](#how-to-read-the-report)
- [How to Use the Report](#how-to-use-the-report)
- [How to Filter Data](#how-to-filter-data)
- [How to Export](#how-to-export)
- [Viewing Account Details (Drill-Down)](#viewing-account-details)

---

<a name="overview"></a>
## Overview

The **General Ledger Summary Report** is a concise report that condenses your company's main financial records. It shows the **total debits, total credits, and running balance** for each account over a specific period.

Think of it as a **summary version of the Trial Balance** — instead of showing beginning balances and ending balances separately, it shows the **net activity** (total debits and credits) for each account during the period.

---

<a name="how-to-access"></a>
## How to Access

### Step 1: Go to Reports

From the top navigation bar, click **Reports**.

![Navigate to Reports](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782102947/Maxima/Reports/Accounting/General%20Ledger%20Summary/reports-gls_uuoaxp.png)

### Step 2: Find General Ledger Summary

Under the **Accounting** section, click **General Ledger Summary Report**.

![Navigate to General Ledger Summary](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782102947/Maxima/Reports/Accounting/General%20Ledger%20Summary/genral-ledger-summary_vzvgpw.png)

> {info} If you don't see the General Ledger Summary option, make sure you have the proper permissions. Contact your system administrator if needed.

---

<a name="how-reports-get-their-data"></a>
## How Reports Get Their Data

### Where Does the Data Come From?

The General Ledger Summary Report gets its data from **posted Journal Entries**. Every time a journal entry is posted, it updates the general ledger accounts.

### How Data Flows to the General Ledger Summary

1. **Transaction is Created** — A transaction is recorded in any module (e.g., Sales Invoice, Payment Request, Cash Voucher)

2. **Journal Entry is Created** — The transaction generates a journal entry with debits and credits

3. **Journal Entry is Posted** — The journal entry is finalized (status changes to "Posted")

4. **Account Balances are Updated** — The debits and credits are applied to the corresponding accounts

5. **General Ledger Summary is Generated** — The report pulls all posted journal entries and summarizes them by account


### Example Walkthrough

| Step | Action | Result |
|------|--------|--------|
| 1 | Create a Sales Invoice for ₱10,000 | Transaction is saved in the system |
| 2 | System generates a Journal Entry | Debit: Accounts Receivable ₱10,000 / Credit: Sales Revenue ₱10,000 |
| 3 | Journal Entry is posted | Status changes to "Posted" |
| 4 | Account balances are updated | Accounts Receivable increases by ₱10,000 / Sales Revenue increases by ₱10,000 |
| 5 | General Ledger Summary is generated | Report shows ₱10,000 in Accounts Receivable (debit) and ₱10,000 in Sales Revenue (credit) |

### What Transactions Feed This Report?

| Source | Description |
|--------|-------------|
| **Journal Entries** | All posted journal entries (manual or from modules) |
| **Sales Invoices** | Revenue transactions |
| **Service Invoices** | Revenue transactions |
| **Payment Requests** | Expense/purchase transactions |
| **Cash Advances** | Cash disbursement transactions |
| **Vouchers** | Cash disbursement transactions |
| **Collections** | Cash receipt transactions |
| **Debit Notes** | Adjustment transactions |

### How Data is Computed

| Column | Source / Computation |
|--------|---------------------|
| **DEBIT** | Sum of all debit entries for the account during the period |
| **CREDIT** | Sum of all credit entries for the account during the period |
| **RUNNING BALANCE** | Cumulative balance of the account (debits - credits) |

### The Rule of Debits and Credits

The running balance is updated based on the account type:

| Account Type | Debit Effect | Credit Effect |
|--------------|--------------|---------------|
| **Asset** | Increases (+) | Decreases (-) |
| **Expense** | Increases (+) | Decreases (-) |
| **Liability** | Decreases (-) | Increases (+) |
| **Equity** | Decreases (-) | Increases (+) |
| **Revenue/Income** | Decreases (-) | Increases (+) |

> {info} The **Running Balance** shows the current balance of each account after all transactions in the selected period.

---

<a name="how-to-read-the-report"></a>
## How to Read the Report

### Understanding Each Column

When you open the report, you'll see a table with these columns:

| Column | What It Means |
|--------|---------------|
| **CODE** | The unique code for each account (e.g., 1000FY1003 for Cash in Hand) |
| **ACCOUNT TITLE** | The name of the account (e.g., Cash in Hand, Accounts Receivable) |
| **DEBIT** | Total debits recorded for this account during the selected period |
| **CREDIT** | Total credits recorded for this account during the selected period |
| **RUNNING BALANCE** | Current balance of the account (positive for debit balances, negative for credit balances) |

### Sample Report View

Here's what the report looks like with actual data:

![General Ledger Summary Sample](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782103707/Maxima/Reports/Accounting/General%20Ledger%20Summary/genral-ledger-summary-sample-report_sumqqb.png)

### Reading the Running Balance

- **Positive amounts** (e.g., 1,000.00) = The account has a **debit balance** (typical for assets and expenses)
- **Negative amounts** (e.g., (1,000.00)) = The account has a **credit balance** (typical for liabilities, equity, and revenue)

> {info} **Example:** If Cash in Hand has a DEBIT of 1,000 and a CREDIT of 0, the RUNNING BALANCE is **1,000.00** (positive). If Cash in Bank has a DEBIT of 0 and a CREDIT of 1,000, the RUNNING BALANCE is **(1,000.00)** (negative).

---

<a name="how-to-use-the-report"></a>
## How to Use the Report

### 1. Verify That Total Debits Equal Total Credits

Scroll down to the bottom of the report and look at the **TOTALS** row. The **Total Debit** and **Total Credit** should be equal.

If they are not equal:
- There is an error in one or more journal entries
- Some transactions may not have been posted
- A journal entry may have been saved with unequal debits and credits

> {warning} If the Total Debit and Total Credit do NOT match, do not proceed with financial reporting until you find and fix the error.

### 2. Monitor Account Balances

Use the report to:
- **Track cash balances** — ensure Cash in Hand and Cash in Bank have the expected balances
- **Monitor receivables** — check Accounts Receivable for unusual balances
- **Review payables** — check Accounts Payable for outstanding amounts

### 3. Prepare for Financial Statements

The General Ledger Summary is used to prepare:
- **Balance Sheet** — uses asset, liability, and equity accounts
- **Income Statement** — uses revenue and expense accounts

> {info} Run the General Ledger Summary before closing the books each month to ensure account balances are accurate.

---

<a name="how-to-filter-data"></a>
## How to Filter Data

### Step 1: Open the Filter Section

Click the **Filter** button to open the filter options.

![General Ledger Summary Filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782103874/Maxima/Reports/Accounting/General%20Ledger%20Summary/filter-gls_ruuj2p.png)

### Step 2: Select Your Filters

You can filter by:

| Filter | What It Does |
|--------|--------------|
| **Date Range** | Show transactions within a specific date range |


![General Ledger Summary Filter Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782103874/Maxima/Reports/Accounting/General%20Ledger%20Summary/filter-modal-gls_dfk1e9.png)

### Step 3: Generate the Report

Click **Generate** to apply your filters and refresh the report.

![Generate Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947651/Maxima/Reports/Inflow/AR%20Aging%20Report/GENERATE_rfsa51.png)

> {info} Filters affect both the displayed data and exported files.

---

<a name="how-to-export"></a>
## How to Export

### Export to Excel

1. Click **Export → Excel**
2. The file will download automatically
3. Open it in Excel for further analysis or manipulation

![Export Excel](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781853783/Maxima/Reports/Accounting/Trial%20Balance/export-tb_ksxped.png)

---

<a name="viewing-account-details"></a>
## Viewing Account Details (Drill-Down)

### How to View Detailed Transactions for a Specific Account

From the General Ledger Summary report, you can **click on any Account Code** to see the detailed transactions for that specific account.

![General Ledger Summary - Clickable Account Code](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782104067/Maxima/Reports/Accounting/General%20Ledger%20Summary/account-code-gls_xu8wk2.png)


### What You Will See

When you click an account code (e.g., **1000FY1003** for Cash in Hand), you will be taken to the **General Ledger - Account Profile** page for that account.

![General Ledger - Account Profile](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781853963/Maxima/Reports/Accounting/Trial%20Balance/genral-ledger-cah-in-hand_jt4jmg.png)

### Understanding the Account Profile Page

The Account Profile page shows:

| Section | Description |
|---------|-------------|
| **Account Title** | The name of the account (e.g., Cash in Hand) |
| **Account Type** | The account classification (e.g., ASSET) |
| **Account Code** | The unique account identifier |
| **Account Group** | The hierarchy path (e.g., Asset > Current Assets > Cash and Cash Equivalents) |
| **Period** | The selected period for the report |
| **Ending Balance** | The account balance at the end of the period |

### Transactions Table

The main table shows all journal entries posted to this account:

| Column | What It Means |
|--------|---------------|
| **DATE** | When the transaction was recorded |
| **JEID** | Journal Entry ID (unique identifier) |
| **SOURCE DOCUMENT** | The document that generated the entry |
| **DESCRIPTION** | Brief explanation of the transaction |
| **DEBIT** | Debit amount for this transaction |
| **CREDIT** | Credit amount for this transaction |
| **RUNNING BALANCE** | Updated balance after each transaction |

> {info} The **Source Document** link is clickable. You can click it to view the original document that created the journal entry.

---

<a name="notes"></a>
## Notes

- **Data Source:** Posted Journal Entries
- **Draft transactions** do NOT appear in the report
- Reports update **automatically** the moment a transaction is posted
- Clicking an **Account Code** takes you to the Account Profile
- The **Source Document** link takes you to the original transaction
- Use filters to view data for specific periods or accounts
- All reports can be **exported** to Excel or PDF
- Regular review of the General Ledger Summary ensures accurate financial records

> {info} **Need help?** If you encounter issues with the General Ledger Summary or Account Profile, contact your system administrator or accounting team for assistance.

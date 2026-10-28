# Cash Receipts Journal Report

- [Overview](#overview)
- [How to Access](#how-to-access)
- [Understanding the Report](#understanding-the-report)
- [How Cash Receipts Journal Entries Are Created](#how-cash-receipts-journal-entries-are-created)
- [Viewing Journal Entry Details](#viewing-journal-entry-details)
- [How to Filter Data](#how-to-filter-data)
- [How to Export](#how-to-export)

---

<a name="overview"></a>
## Overview

The **Cash Receipts Journal Report** provides a complete record of all cash collections and incoming cash transactions recorded within the system. This includes all **Acknowledgement Receipts** and **Other Inflows**.

This report helps users:

- Monitor cash collections
- Review customer payments
- Verify accounting entries
- Track cash inflows
- Support audit and reconciliation processes

Cash Receipts Journal entries are automatically generated whenever a cash collection transaction is recorded and approved within the system.

---

<a name="how-to-access"></a>
## How to Access

### Step 1: Go to Reports

From the top navigation bar, click **Reports**.

![Navigate to Reports](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781852887/Maxima/Reports/Accounting/Trial%20Balance/reports_tab_dtykuj.png)

### Step 2: Open Cash Receipts Journal Report

Under the **Accounting** section, click **Cash Receipts Journal Report**.

![Cash Receipts Journal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782128140/Maxima/Reports/Cash%20Receipt%20Journal/CRJournal-.drawio_iyun54.png)

> {info} If you don't see the Cash Receipts Journal option, make sure you have the proper permissions. Contact your system administrator if needed.

---

<a name="understanding-the-report"></a>
## Understanding the Report

The Cash Receipts Journal Report displays all recorded cash receipt transactions within the selected reporting period.

![Cash Receipts Journal Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782128141/Maxima/Reports/Cash%20Receipt%20Journal/CRJournal-report.drawio_vidsho.png)

### What You Will See in This Report

| Column | Description |
|--------|-------------|
| **DATE** | The date the journal entry was created |
| **JEID** | Journal Entry ID (unique identifier) |
| **SOURCE DOCUMENT** | The receipt that generated the journal entry (e.g., AR260619WZN800019 for Acknowledgement Receipt) |
| **PROJECT** | The project associated with the receipt (if applicable) |
| **DESCRIPTION** | Brief explanation of the transaction |
| **DEBIT AMOUNT** | The debit amount for this journal entry |
| **CREDIT AMOUNT** | The credit amount for this journal entry |
| **STATUS** | Current status of the journal entry (Draft, For Review, Posted) |

### Purpose of the Report

This report helps accounting personnel:

- Verify collection transactions
- Review customer payments
- Monitor incoming cash
- Support bank reconciliation activities
- Prepare financial reports

---

<a name="how-cash-receipts-journal-entries-are-created"></a>
## How Cash Receipts Journal Entries Are Created

Cash Receipts Journal entries are automatically generated whenever a cash collection transaction is recorded and approved within the system.

### What Transactions Feed This Report?

| Source | Description |
|--------|-------------|
| **Acknowledgement Receipt** | Payments received from customers against invoices |
| **Other Inflow** | Other cash inflows not tied to invoices (e.g., deposits, refunds, interest income) |

### Process Flow

#### Step 1: Create a Cash Receipts Transaction

The user creates a cash receipt transaction through:

- **Acknowledgement Receipt** — when recording customer payments
- **Other Inflow** — when recording other cash inflows (e.g., deposits, refunds, etc.)

#### Step 2: Save and Approve the Transaction

The transaction is reviewed and approved according to the company's approval workflow.

#### Step 3: System Generates Journal Entries

The system automatically creates the corresponding debit and credit journal entries.

#### Step 4: Post to the General Ledger

Once posted, the journal entry updates the General Ledger balances and becomes part of the accounting records.

![Cash Receipts Journal Process](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782128142/Maxima/Reports/Cash%20Receipt%20Journal/ManualJournal-createnewentry.drawio_jl9i7x.png)


### Example Walkthrough

| Step | Action | Result |
|------|--------|--------|
| 1 | Create an Acknowledgement Receipt for ₱15,897,845 | Receipt is saved in the system |
| 2 | System generates a Journal Entry | Debit: Cash in Bank ₱15,897,845 / Credit: Accounts Receivable ₱15,897,845 |
| 3 | Journal Entry is posted | Status changes to "Posted" |
| 4 | Cash Receipts Journal is updated | Entry appears in the Cash Receipts Journal report |

> {info} Generated journal entries follow the accounting rules configured within the system.

---

<a name="viewing-journal-entry-details"></a>
## Viewing Journal Entry Details

### Step 1: Locate the Transaction

Find the desired transaction from the Cash Receipts Journal Report.

### Step 2: Open the Journal Entry

Click the **JEID** (Journal Entry ID) to view the generated accounting entry.

![Cash Receipts Journal Entry Details](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782128142/Maxima/Reports/Cash%20Receipt%20Journal/CRJournal-viewjournalentry.drawio_z4i0zk.png)

### Information Available

You may view:

| Field | Description |
|---------|-------------|
| Journal Entry Number | Unique journal entry identifier |
| Transaction Date | Date of the collection |
| Reference Number | Source transaction reference |
| Account Code | General Ledger account code |
| Account Title | General Ledger account title |
| Debit Amount | Debit entry amount |
| Credit Amount | Credit entry amount |

> {info} Journal entries displayed here are automatically generated by the system based on the cash receipt transaction.

---

<a name="how-to-filter-data"></a>
## How to Filter Data

### Step 1: Open the Filter Section

Click the **Filter** button.

![Cash Receipts Journal Filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782128141/Maxima/Reports/Cash%20Receipt%20Journal/CRJournal-filter.drawio_rn8gp2.png)

### Step 2: Select Your Filters

You can filter by:

| Filter | What It Does |
|--------|--------------|
| **Search** | Search by keyword (entry ID, description, project, etc.) |
| **Status** | Show entries from a specific status (e.g., Draft, For Review, Posted) |
| **Date Range** | Show entries within a specific date range |

### Step 3: Generate the Report

Click **Generate** to apply the selected filters and refresh the report.

![Generate Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947651/Maxima/Reports/Inflow/AR%20Aging%20Report/GENERATE_rfsa51.png)

> {info} Filters affect both the displayed data and exported files.

---

<a name="how-to-export"></a>
## How to Export

### Export to Excel

1. Open the Cash Receipts Journal Report.
2. Click **Export → Excel**.
3. The file will download automatically.
4. Open it in Microsoft Excel for further analysis.

![Export Excel](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782277309/Maxima/Reports/Accounting/export-tb_vtozpa.png)


### Benefits of Exporting

Exported reports can be used for:

- Audit preparation
- Financial analysis
- Management review
- Data backup
- External reporting

> {info} Exported files contain the currently filtered report data.

---

<a name="notes"></a>
## Notes

- **Data Source:** Journal entries from Acknowledgement Receipts and Other Inflows
- **Draft transactions** do NOT appear in the report (journal entry must be generated)
- Reports update **automatically** the moment a journal entry is created
- Clicking a **JEID** takes you to the View Journal Entry page
- Use filters to view data for specific periods, sources, or statuses
- All reports can be **exported** to Excel

> {info} **Need help?** If you encounter issues with the Cash Receipts Journal, contact your system administrator or accounting team for assistance.

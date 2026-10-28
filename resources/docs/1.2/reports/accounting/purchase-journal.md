# Purchases Journal Report

- [Overview](#overview)
- [How to Access](#how-to-access)
- [Understanding the Report](#understanding-the-report)
- [How Purchases Journal Entries Are Created](#how-purchases-journal-entries-are-created)
- [Viewing the Source Document (Payment Request)](#viewing-the-source-document)
- [Viewing Journal Entry Details](#viewing-journal-entry-details)
- [How to Filter Data](#how-to-filter-data)
- [How to Export](#how-to-export)

---

<a name="overview"></a>
## Overview

The **Purchases Journal Report** provides a complete record of all purchase transactions recorded within the system. This includes all journal entries generated from **Payment Requests**.

This report helps users:

- Monitor purchase activities
- Review supplier/vendor transactions
- Verify accounting entries
- Track expenses and purchases
- Support audit and reconciliation processes

Purchases Journal entries are automatically generated whenever a purchase transaction is recorded and approved within the system.

---

<a name="how-to-access"></a>
## How to Access

### Step 1: Go to Reports

From the top navigation bar, click **Reports**.

![Navigate to Reports](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781852887/Maxima/Reports/Accounting/Trial%20Balance/reports_tab_dtykuj.png)

### Step 2: Open Purchases Journal Report

Under the **Accounting** section, click **Purchases Journal Report**.

![Purchases Journal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782127440/Maxima/Reports/Purchase%20Journal/purchasejournal-.drawio_yxlahu.png)

> {info} If you don't see the Purchases Journal option, make sure you have the proper permissions. Contact your system administrator if needed.

---

<a name="understanding-the-report"></a>
## Understanding the Report

The Purchases Journal Report displays all recorded purchase transactions within the selected reporting period.

![Purchases Journal ](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782278604/Maxima/Reports/Accounting/Purchase%20Journal%20Entry/purchase_journal_vvpojn.png)

### What You Will See in This Report

| Column | Description |
|--------|-------------|
| **DATE** | The date the journal entry was created |
| **JEID** | Journal Entry ID (unique identifier) |
| **SOURCE DOCUMENT** | The Payment Request that generated the journal entry (e.g., PR260622D2ISV00069) |
| **PROJECT** | The project associated with the Payment Request (if applicable) |
| **DESCRIPTION** | Brief explanation of the transaction |
| **DEBIT AMOUNT** | The debit amount for this journal entry |
| **CREDIT AMOUNT** | The credit amount for this journal entry |
| **STATUS** | Current status of the journal entry (Draft, For Review, Posted) |

### Purpose of the Report

This report helps accounting personnel:

- Verify purchase transactions
- Review supplier/vendor purchases
- Monitor purchasing activity
- Support accounts payable reconciliation
- Prepare financial reports

---

<a name="how-purchases-journal-entries-are-created"></a>
## How Purchases Journal Entries Are Created

Purchases Journal entries are automatically generated whenever a purchase transaction is recorded and approved within the system.

### What Transactions Feed This Report?

| Source | Description |
|--------|-------------|
| **Payment Request** | All approved Payment Requests for vendor payments, reimbursements, and other payables |

### Process Flow

#### Step 1: Create a Purchase Transaction

The user records a purchase transaction through:

- **Payment Request** — for vendor payments, reimbursements, and disbursements

#### Step 2: Save and Approve the Transaction

The transaction is reviewed and approved according to the company's approval workflow.

#### Step 3: System Generates Journal Entries

The system automatically creates the corresponding debit and credit journal entries.

#### Step 4: Post to the General Ledger

Once posted, the journal entry updates the General Ledger balances and becomes part of the accounting records.


### Example Walkthrough

| Step | Action | Result |
|------|--------|--------|
| 1 | Create a Payment Request for ₱123,123 | Payment Request is saved in the system |
| 2 | Payment Request is approved | Status changes to "Approved" |
| 3 | System generates a Journal Entry | Debit: Expense Account ₱123,123 / Credit: Cash/Bank ₱123,123 |
| 4 | Journal Entry is posted | Status changes to "Posted" |
| 5 | Purchases Journal is updated | Entry appears in the Purchases Journal report |

> {info} Generated journal entries follow the accounting rules configured within the system.

---

<a name="viewing-the-source-document"></a>
## Viewing the Source Document (Payment Request)

### Step 1: Locate the Transaction

Find the desired transaction from the Purchases Journal Report.

![Purchases Journal Source](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782278866/Maxima/Reports/Accounting/Purchase%20Journal%20Entry/source-doc-pj_tvs7ph.png)

### Step 2: Open the Source Document

Click the **SOURCE DOCUMENT** link (e.g., PR260622D2ISV00069) to view the original Payment Request that generated the journal entry.

![Purchases Journal Payment Req](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782278948/Maxima/Reports/Accounting/Purchase%20Journal%20Entry/payment_req-pj_eqxt6j.png)

> {info} The **SOURCE DOCUMENT** link takes you to the original Payment Request where you can view complete details such as payee, amount, purpose, and approval status.

---

<a name="viewing-journal-entry-details"></a>
## Viewing Journal Entry Details

### Step 1: Locate the Transaction

Find the desired transaction from the Purchases Journal Report.

### Step 2: Open the Journal Entry

Click the **JEID** (Journal Entry ID) to view the generated accounting entry.

![Purchases Journal Entry Details](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782127442/Maxima/Reports/Purchase%20Journal/purchasejournal-id.drawio_bdtuhb.png)

### Step 3: View the Journal Entry

![Purchases Journal Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782127441/Maxima/Reports/Purchase%20Journal/purchasejournal-form.drawio_p7zv5a.png)


> {info} Journal entries displayed here are automatically generated by the system based on the Payment Request.

---

<a name="how-to-filter-data"></a>
## How to Filter Data

### Step 1: Open the Filter Section

Click the **Filter** button.

![Purchases Journal Filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782127441/Maxima/Reports/Purchase%20Journal/purchasejournal-filter.drawio_vhm5mz.png)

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

1. Open the Purchases Journal Report.
2. Click **Export → Excel**.
3. The file will download automatically.
4. Open it in Microsoft Excel for further analysis.

![Export Purchases Journal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782127441/Maxima/Reports/Purchase%20Journal/purchasejournal-export.drawio_lvc5pp.png)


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

- **Data Source:** Journal entries from approved Payment Requests
- **Draft Payment Requests** do NOT appear in the report (must be approved)
- Reports update **automatically** the moment a journal entry is created
- Clicking a **JEID** takes you to the View Journal Entry page
- Clicking a **SOURCE DOCUMENT** takes you to the original Payment Request
- Use filters to view data for specific periods, projects, or statuses
- All reports can be **exported** to Excel

> {info} **Need help?** If you encounter issues with the Purchases Journal, contact your system administrator or accounting team for assistance.

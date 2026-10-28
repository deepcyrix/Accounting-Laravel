# Journal Entry Summary List

- [Overview](#overview)
- [How to Access](#how-to-access)
- [Understanding the Tabs](#understanding-the-tabs)
- [How to Read the Report](#how-to-read-the-report)
- [How to Use the Report](#how-to-use-the-report)
- [How to Filter Data](#how-to-filter-data)
- [How to Export](#how-to-export)
- [Viewing Journal Entry Details (Drill-Down)](#viewing-journal-entry-details)

---

<a name="overview"></a>
## Overview

The **Journal Entry Summary List** provides a comprehensive listing of all Journal Entries that have been created in the system, along with a summary of pending Journal Entries grouped by source module. This report helps you track, monitor, and manage all journal entries from one central location.

Think of it as a **command center for journal entries** — you can see everything at a glance, from the number of entries per module to the status of each individual entry.

---

<a name="how-to-access"></a>
## How to Access

### Step 1: Go to Reports

From the top navigation bar, click **Reports**.

![Navigate to Reports](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781852887/Maxima/Reports/Accounting/Trial%20Balance/reports_tab_dtykuj.png)

### Step 2: Find Journal Entry Summary List

Under the **Accounting** section, click **Journal Entry Summary List**.

![Navigate to Journal Entry Summary List](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782190471/Maxima/Reports/Accounting/Journal%20Entry%20Summary%20List/jesl_lqze5j.png)

> {info} If you don't see the Journal Entry Summary List option, make sure you have the proper permissions. Contact your system administrator if needed.

---

<a name="understanding-the-tabs"></a>
## Understanding the Tabs

The Journal Entry Summary List has **four tabs** that allow you to view journal entries based on their status:

| Tab | Description |
|-----|-------------|
| **All** | Displays all journal entries regardless of status |
| **Draft** | Shows journal entries that are still in Draft status (not yet submitted) |
| **For Review** | Shows journal entries that are pending review |
| **For Posting** | Shows journal entries that are ready to be posted |
| **Posted** | Shows journal entries that have been finalized and posted |

> {info} Use the tabs to quickly filter entries by their current status. This is especially useful for identifying entries that need action.

---

<a name="how-to-read-the-report"></a>
## How to Read the Report

### Pending Journal Entry Summary

The top section of the report provides a **summary of pending journal entries grouped by source module**. This gives you a quick overview of which modules have pending entries and their total amounts.

**What you'll see:**

| Column | Description |
|--------|-------------|
| **Source Module** | The module where the journal entry originated (e.g., Sales Invoice, Service Invoice, Payment Request) |
| **Amount** | Total amount of pending entries for that module |
| **Entries / Percentage** | Number of entries and their percentage of the total |

**Example:** Sales Invoice shows ₱24,619,312 with 22 entries (13% of total) — this means there are 22 pending journal entries from Sales Invoices totaling ₱24,619,312.

![Pending Journal Entry Summary](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782190610/Maxima/Reports/Accounting/Journal%20Entry%20Summary%20List/jesl-pending_cxab3e.png)

### Journal Entry Documents Table

The bottom section shows a **detailed list of all journal entries** with the following columns:

| Column | Description |
|--------|-------------|
| **CODE / REFERENCE** | The unique journal entry ID (e.g., JE2606225IOV600103) |
| **DATE** | The date the journal entry was created |
| **PROJECT** | The project associated with the entry |
| **DESCRIPTION** | Brief description of the transaction |
| **DEBIT AMOUNT** | Total debit amount for the entry |
| **CREDIT AMOUNT** | Total credit amount for the entry |
| **STATUS** | Current status (Draft, For Review, For Posting, Posted) |
| **SOURCE MODULE** | The module that generated the entry |
| **BANK RECON ID** | Bank reconciliation reference (if applicable) |

![Journal Entry Documents Table](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782190852/Maxima/Reports/Accounting/Journal%20Entry%20Summary%20List/jesl_table_xjirvc.png)

---

<a name="how-to-use-the-report"></a>
## How to Use the Report

### 1. Monitor Pending Entries

Use the **Pending Journal Entry** summary to quickly see:
- Which modules have the most pending entries
- How much total amount is pending from each module
- The percentage breakdown of pending entries

This helps you prioritize which modules to focus on first.

### 2. Track Entry Status

Use the **tabs** to filter entries by status:

| Tab | When to Use |
|-----|-------------|
| **All** | View everything in one place |
| **Draft** | See entries that need to be completed and submitted |
| **For Review** | See entries that need your review and approval |
| **For Posting** | See entries that are ready to be posted |
| **Posted** | See entries that have been finalized |

### 3. Drill Down for Details

Click on any **CODE / REFERENCE** to view the complete details of that journal entry.

### 4. Perform Bulk Actions

The Journal Entry Summary List allows you to perform **bulk actions** on multiple journal entries at once. This is useful for processing multiple entries simultaneously.

**How to Perform Bulk Actions:**

1. Select the checkboxes next to the journal entries you want to manage
2. Click the **Bulk Actions** button
3. Choose your action from the dropdown menu

![Bulk Actions Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782191143/Maxima/Reports/Accounting/Journal%20Entry%20Summary%20List/jesl-bulk_drlefb.png)

**Available Bulk Actions:**

| Action | Description |
|--------|-------------|
| **Delete Selected** | Permanently remove multiple journal entries at once (only available for Draft entries) |
| **For Posting Selected** | Move selected entries from any status to **For Posting** status |
| **Post Selected** | Post multiple entries at once (entries must be in For Posting status) |
| **Unpost Selected** | Revert multiple Posted entries back to For Posting status |


---

<a name="how-to-filter-data"></a>
## How to Filter Data

### Step 1: Open the Filter Section

Click the **Filter** button or use the search bar to open the filter options.

![Journal Entry Summary List Filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782191397/Maxima/Reports/Accounting/Journal%20Entry%20Summary%20List/jesl-filter_mo6dco.png)


### Step 2: Select Your Filters

You can filter by:

| Filter | What It Does |
|--------|--------------|
| **Search** | Search by keyword (entry ID, description, project, etc.) |
| **Date Range** | Show entries within a specific date range |
| **Module / Source** | Show entries from a specific module (e.g., Sales Invoice, Payment Request) |

![Journal Entry Summary List Filter Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782191396/Maxima/Reports/Accounting/Journal%20Entry%20Summary%20List/jesl-filter-modal_vl2qcb.png)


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

<a name="viewing-journal-entry-details"></a>
## Viewing Journal Entry Details (Drill-Down)

### How to View Detailed Information for a Specific Journal Entry

From the Journal Entry Summary List, you can **click on any CODE / REFERENCE** to see the complete details of that journal entry.

![Journal Entry Summary List - Clickable Code](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782191629/Maxima/Reports/Accounting/Journal%20Entry%20Summary%20List/jesl-clickable-code_cgqeqh.png)

### What You Will See

When you click a journal entry code (e.g., **JE2606225IOV600103**), you will be taken to the **View Journal Entry** page.

![View Journal Entry](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1782191627/Maxima/Reports/Accounting/Journal%20Entry%20Summary%20List/jesl-view-journal-entry_eyupsf.png)


### Understanding the Journal Entry Details Page

The View Journal Entry page shows:

| Section | Description |
|---------|-------------|
| **Journal Entry ID** | The unique identifier for the entry |
| **Project** | The project associated with the entry |
| **Description** | Brief explanation of the transaction |
| **Transaction Date** | The date of the transaction |
| **Tax & VAT Information** | Tax classification and VAT details |
| **Entry Breakdown** | Line-by-line breakdown of accounts, debits, and credits |
| **Change History** | Log of all changes made to the entry |
| **Document Activity** | Activity log showing who created and modified the entry |

### Entry Breakdown Table

The main table shows the detailed line items of the journal entry:

| Column | What It Means |
|--------|---------------|
| **#** | Line number |
| **ACCOUNT** | The account affected by this line |
| **CUSTOMER** | The customer associated with this line (if applicable) |
| **DEBIT** | Debit amount for this line |
| **CREDIT** | Credit amount for this line |

> {info} The **Total** row at the bottom shows the sum of all debits and credits. They must be equal for the entry to be balanced.

---

<a name="notes"></a>
## Notes

- **Data Source:** All Journal Entries created in the system (manual or from modules)
- **Draft entries** appear in the Draft tab
- **For Review entries** appear in the For Review tab
- **For Posting entries** appear in the For Posting tab
- **Posted entries** appear in the Posted tab
- Reports update **automatically** the moment a journal entry is created or its status changes
- Clicking an entry's **CODE / REFERENCE** takes you to the View Journal Entry page
- Use filters to view data for specific periods or modules
- All reports can be **exported** to Excel
- Regular review of the Journal Entry Summary List ensures timely posting of entries

> {info} **Need help?** If you encounter issues with the Journal Entry Summary List, contact your system administrator or accounting team for assistance.

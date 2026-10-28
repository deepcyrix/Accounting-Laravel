# Trial Balance Report

- [Overview](#overview)
- [How to Access](#how-to-access)
- [Understanding the Tabs](#understanding-the-tabs)
- [How to Read the Report](#how-to-read-the-report)
- [How to Use the Report](#how-to-use-the-report)
- [How to Filter Data](#how-to-filter-data)
- [How to Export](#how-to-export)
- [Viewing Account Details (Drill-Down)](#viewing-account-details)

---

<a name="overview"></a>
## Overview

The **Trial Balance Report** is one of the most important reports in accounting. Its main job is to **check if your bookkeeping is mathematically correct** by making sure that **total debits equal total credits**.

Think of it as a **health check for your accounting records**. If debits don't equal credits, something is wrong — and this report helps you find it.

### What You Will See in This Report

The report shows a list of all your accounts with:
- How much the account had at the **beginning** of the period
- How much was **debited** during the period
- How much was **credited** during the period
- How much the account has at the **end** of the period

### Special Note About Retained Earnings

The **Retained Earnings** account is **automatically computed** by the system. You don't need to enter it manually. The formula is:
Retained Earnings = Total Sales - Total Expenses

This means the system calculates your net income or loss and reflects it in Retained Earnings.

---

<a name="how-to-access"></a>
## How to Access

### Step 1: Go to Reports

From the top navigation bar, click **Reports**.

![Navigate to Reports](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781852887/Maxima/Reports/Accounting/Trial%20Balance/reports_tab_dtykuj.png)

### Step 2: Find Trial Balance

Under the **Accounting** section, click **Trial Balance Report**.

![Navigate to Trial Balance](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781852887/Maxima/Reports/Accounting/Trial%20Balance/trail-b-tab_nsbr6p.png)

> {info} If you don't see the Trial Balance option, make sure you have the proper permissions. Contact your system administrator if needed.

---

<a name="understanding-the-tabs"></a>
## Understanding the Tabs

The Trial Balance Report has **four tabs**. Each tab shows the data in a slightly different way.

### Which Tab Should You Use?

| If you want to... | Use this tab |
|---|---|
| See the full year with **only posted** entries | **Annually Posted** |
| See the full year with **posted and pending** entries | **Annually For Posting** |
| See a specific month with **only posted** entries | **Monthly Posted** |
| See a specific month with **posted and pending** entries | **Monthly For Posting** |

### What's the Difference Between "Posted" and "For Posting"?

- **Posted** = Journal entries that have been finalized and are already part of your accounting records
- **For Posting** = Journal entries that are still pending (not yet finalized). These are included so you can see what your balances will look like once they are posted.

> {info} Use the **"For Posting"** tabs to preview what your trial balance will look like before you finalize entries. This helps you catch errors early.

### Annually Posted Tab

Displays account balances for the fiscal year including **only posted entries**.

![Trial Balance - Annually Posted](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781853105/Maxima/Reports/Accounting/Trial%20Balance/annually-posted_xgqweo.png)

### Annually For Posting Tab

Displays account balances for the fiscal year including **posted and pending** entries. This shows you what the trial balance will look like once pending entries are posted.

![Trial Balance - Annually For Posting](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781853106/Maxima/Reports/Accounting/Trial%20Balance/annually-for-posting_vjso0r.png)

### Monthly Posted Tab

Displays account balances for the selected month including **only posted entries**.

![Trial Balance - Monthly Posted](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781853104/Maxima/Reports/Accounting/Trial%20Balance/monthly-posted_zr8hc9.png)

### Monthly For Posting Tab

Displays account balances for the selected month including **posted and pending** entries.

![Trial Balance - Monthly For Posting](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781853103/Maxima/Reports/Accounting/Trial%20Balance/monthly-for-posting_kbjfoq.png)

---

<a name="how-to-read-the-report"></a>
## How to Read the Report

### Understanding Each Column

When you open the report, you'll see a table with these columns:

| Column | What It Means |
|--------|---------------|
| **#** | Row number (just for counting) |
| **ACCOUNT CODE** | The unique code for each account (e.g., 1000FY1003 for Cash in Hand) |
| **ACCOUNT TITLE** | The name of the account (e.g., Cash in Hand, Accounts Receivable) |
| **BEGINNING GL BALANCE** | How much the account had at the start of the period |
| **DEBIT** | Total debits recorded for this account during the period |
| **CREDIT** | Total credits recorded for this account during the period |
| **ENDING GL BALANCE** | How much the account has at the end of the period |

### How the Ending Balance is Computed

The system calculates the Ending Balance using this formula:

**ENDING GL BALANCE = BEGINNING GL BALANCE + (DEBIT - CREDIT)**


**Example:** 
- Beginning Balance: ₱50,000
- Debit: ₱13,000
- Credit: ₱112
- Ending Balance: ₱50,000 + (₱13,000 - ₱112) = **₱62,888**

> {info} **Negative balances** are shown in parentheses, like this: **(10,000.00)**. This means the account has a credit balance (for asset accounts) or a debit balance (for liability accounts).


---

<a name="how-to-use-the-report"></a>
## How to Use the Report

### 1. Verify That Debits Equal Credits

Scroll down to the bottom of the report and look at the **Total** row. The **Total Debit** and **Total Credit** should be equal.

If they are not equal:
- There is an error in one or more journal entries
- Some transactions may not have been posted
- A journal entry may have been saved with unequal debits and credits

> {warning} If the Total Debit and Total Credit do NOT match, do not proceed with financial reporting until you find and fix the error.

### 2. Identify Accounts with Unusual Balances

Look for accounts that have:
- **Negative balances** where they should be positive (e.g., Cash in Hand showing a negative amount)
- **Zero balances** that should have activity (e.g., no activity in Accounts Receivable when you have sales)
- **Unexpectedly large balances** that don't make sense

### 3. Prepare for Financial Statements

The Trial Balance is the starting point for preparing:
- **Income Statement** (Profit & Loss) — uses revenue and expense accounts
- **Balance Sheet** — uses asset, liability, and equity accounts

> {info} Run the Trial Balance before closing the books each month to ensure accuracy.

---

<a name="how-to-filter-data"></a>
## How to Filter Data

### Step 1: Open the Filter Section

Click the **Filter** button to open the filter options.

![Trial Balance Filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781853573/Maxima/Reports/Accounting/Trial%20Balance/tb-filter-btn_yxk7b1.png)

### Step 2: Select Your Filters

You can filter by:

| Filter | What It Does |
|--------|--------------|
| **As Of Date** | Show balances as of a specific date |
![Trial Balance Filter Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781853630/Maxima/Reports/Accounting/Trial%20Balance/filter-tb_a5gydt.png)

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

From the Trial Balance report, you can **click on any Account Code** to see the detailed transactions for that specific account.

![Trial Balance - Clickable Account Code](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781853964/Maxima/Reports/Accounting/Trial%20Balance/cash-on-hand-account-code_gznidd.png)


### What You Will See

When you click an account code (e.g., **1000FY1003** for Cash in Hand), you will be taken to the **General Ledger - Account Profile** page for that account.

![General Ledger - Account Profile](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1781853963/Maxima/Reports/Accounting/Trial%20Balance/genral-ledger-cah-in-hand_jt4jmg.png)



### Transactions Table

The main table shows all journal entries posted to this account:

| Column | What It Means |
|--------|---------------|
| **DATE** | When the transaction was recorded |
| **JEID** | Journal Entry ID (unique identifier) |
| **SOURCE DOCUMENT** | The document that generated the entry (e.g., CV260618DLIS900088 for Cash Voucher) |
| **DESCRIPTION** | Brief explanation of the transaction |
| **DEBIT** | Debit amount for this transaction |
| **CREDIT** | Credit amount for this transaction |
| **RUNNING BALANCE** | Updated balance after each transaction |



> {info} **Need help?** If you encounter issues with the Trial Balance or Account Profile, contact your system administrator or accounting team for assistance.

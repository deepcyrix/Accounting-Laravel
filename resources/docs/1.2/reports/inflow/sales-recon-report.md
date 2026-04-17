# Sales Recon Report

- [Sales Recon Report](#sales-recon-report)
  - [Overview](#overview)
  - [How Reports Get Their Data](#how-reports-get-their-data)
  - [Prerequisites](#prerequisites)
  - [Computation](#computation)
  - [Columns](#columns)
  - [Filtering Guide](#filtering-guide)
  - [Export Guide](#export-guide)

---

<a name="overview"></a>
## Overview

The Sales Recon Report reconciles sales vs collections to identify discrepancies. It provides a side-by-side view of invoiced amounts, collected amounts, and remaining balances per transaction.

---

**How to Access**

1. From the top navigation bar, click **Reports**

![Navigate Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774944551/Maxima/Reports/Inflow/AR%20Aging%20Report/NAVIGATE_REPORT_dlwan1.png)


2. Under **Inflows**, click **Sales Recon Report**

![Navigate to Sales Recon Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965167/Maxima/Reports/Inflow/Sales%20Recon%20Report/Sales_Recon_l47ovt.png)

> {info} The **Inflows** menu (Sales Invoices, Service Invoices, Progress Billing Invoices, etc.) is where transactions are *recorded*. The **Reports** menu is where you *view and analyze* those transactions.

---

<a name="how-reports-get-their-data"></a>
## How Reports Get Their Data

Think of reports as a **mirror** — they only show what has already been recorded in the system. Reports update **automatically** the moment a transaction is saved. There is no need to click a "Refresh" or "Generate" button.

> {info} **Draft invoices do NOT appear in any report.** Only invoices with the following statuses are included:<br>
> • Sent to Client<br>
> • Approved<br>
> • Partially Collected

> {info} If you don't see data in a report, check the following:<br>
> • Is the invoice saved and not in Draft status?<br>
> • Has a payment been recorded in Collection History?<br>
> • Have Debit Notes (if any) been applied to the invoice?

**Data Sources**

| Source | Description |
|--------|-------------|
| **Sales Invoices** | Sales-based billing to customers |
| **Service Invoices** | Service-based billing to customers |
| **Progress Billing Invoices** | Billing based on project milestones |
| **Collections** | Payments recorded in Collection History |
| **Debit Notes** | Adjustments (Increase or Decrease) applied to invoices |

---

**Purpose**

Reconciles **sales vs collections** to identify discrepancies.

---

<a name="prerequisites"></a>
## Prerequisites

Data appears in this report when:
- Invoice has been created and saved
- Payment has been recorded in **Collection History**
- Debit Notes (if any) have been created and applied to the invoice

---

<a name="computation"></a>
## Computation

- `Balance = Invoice Amount - Collected - Debit Notes`
- Debit Notes can be **Increase** or **Decrease** type — both affect the balance

> {info} **Example:** Invoice: ₱10,000 | Payment recorded: ₱6,000. The report shows Balance: **₱4,000** (still owed).

---

<a name="columns"></a>
## Columns

| Column | Description |
|--------|-------------|
| **INVID** | Invoice ID |
| **STATUS** | Payment status |
| **CUSTOMER** | Customer name |
| **PROJECT** | Associated project |
| **INVOICE DATE** | Date invoice was issued |
| **DUE DATE** | Payment due date |
| **INVOICE AMOUNT** | Total invoice amount |
| **COLLECTED** | Amount collected |
| **BALANCE** | Remaining balance |

![Sales Recon Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965170/Maxima/Reports/Inflow/Sales%20Recon%20Report/Sales_Recon_Table_ezygd0.png)

---

<a name="filtering-guide"></a>
## Filtering Guide

1. Locate the **Filter Section**

   ![filter icon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947423/Maxima/Reports/Inflow/AR%20Aging%20Report/FILTER_x4mwch.png)

2. Select:
   - Search
   - Customer
   - Invoice to View
   - Date Range

   ![filter modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965166/Maxima/Reports/Inflow/Sales%20Recon%20Report/Sales_Recon_Filter_ssxz2g.png)

3. Click **Generate**

![Generate filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947651/Maxima/Reports/Inflow/AR%20Aging%20Report/GENERATE_rfsa51.png)

> {info} Filters affect both the displayed data and exported files. Ensure you are in the correct organization context before filtering.

---

<a name="export-guide"></a>
## Export Guide

**Export to Excel**

1. Click **Export → Excel**
   
   ![Export Excel](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947833/Maxima/Reports/Inflow/AR%20Aging%20Report/EXPORT_EXCEL_hbv3g8.png)

2. File downloads automatically
3. Open in spreadsheet software for further analysis

**Export to PDF**

1. Click **Export → PDF**
   
     ![Export PDF](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947832/Maxima/Reports/Inflow/AR%20Aging%20Report/EXPORT_PDF_rqns4g.png)

2. Generates a formatted report
3. Suitable for printing and sharing


---

**Use Case**

- Identify mismatches between invoiced and collected amounts
- Support reconciliation process

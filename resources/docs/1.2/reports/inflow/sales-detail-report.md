# Sales Detail Report

- [Sales Detail Report](#sales-detail-report)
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

The Sales Detail Report provides a detailed, line-by-line view of each sales transaction. It is a raw data report that shows every invoice line as it was entered, with no aggregation.

---

**How to Access**

1. From the top navigation bar, click **Reports**

![Navigate Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774944551/Maxima/Reports/Inflow/AR%20Aging%20Report/NAVIGATE_REPORT_dlwan1.png)

2. Under **Inflows**, click **Sales Detail Report**

![Navigate to Sales Detail Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965463/Maxima/Reports/Inflow/Sales%20Detail%20Report/Sales_Detail_Report_odwysf.png)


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
> • Is the invoice linked to the correct customer?

**Data Sources**

| Source | Description |
|--------|-------------|
| **Sales Invoices** | Sales-based billing line items |
| **Service Invoices** | Service-based billing line items |
| **Progress Billing Invoices** | Project milestone billing line items |

---

**Purpose**

Provides a **detailed, line-by-line view of each sales transaction**.

---

<a name="prerequisites"></a>
## Prerequisites

Data appears in this report when:
- Invoice is **saved** (not Draft)
- No additional conditions — this is a raw data report that shows every invoice line as it was entered

---

<a name="computation"></a>
## Computation

- Line-by-line listing of every invoice
- No aggregation — each item appears separately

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
| **BILLED AMOUNT** | Total billed amount |
| **EX OF VAT** | Amount excluding VAT |
| **VAT** | VAT amount |
| **TOTAL SALES** | Total sales amount |

![Sales Detail Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965468/Maxima/Reports/Inflow/Sales%20Detail%20Report/Sales_Detail_Table_quzuqa.png)

---

<a name="filtering-guide"></a>
## Filtering Guide

1. Locate the **Filter Section**

   ![filter icon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947423/Maxima/Reports/Inflow/AR%20Aging%20Report/FILTER_x4mwch.png)

2. Select:
   - Search
   - Customer to View
   - Project to View
   - Invoice to View
   - Date Range

   ![filter modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965466/Maxima/Reports/Inflow/Sales%20Detail%20Report/Sales_Detail_Filter_bffyyx.png)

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

- Drill-down analysis
- Audit and verification of transactions

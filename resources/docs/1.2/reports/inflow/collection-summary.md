# Collection Summary Report

- [Collection Summary Report](#collection-summary-report)
  - [Overview](#overview)
  - [How Reports Get Their Data](#how-reports-get-their-data)
  - [Prerequisites](#prerequisites)
  - [Computation](#computation)
  - [Tabs and Breakdown](#tabs-and-breakdown)
  - [Filtering Guide](#filtering-guide)
  - [Export Guide](#export-guide)

---

<a name="overview"></a>
## Overview

The Collection Summary Report summarizes all cash inflows (collections) within a selected period. It provides a clear picture of payments received, grouped by date, customer, or transaction type.

---

**How to Access**

1. From the top navigation bar, click **Reports**

![Navigate Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774944551/Maxima/Reports/Inflow/AR%20Aging%20Report/NAVIGATE_REPORT_dlwan1.png)

2. Under **Inflows**, click **Collection Summary**

![Navigate to Collection Summary](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774950614/Maxima/Reports/Inflow/Collection%20Summary%20Report/Collection_SUmmary_omqtip.png)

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
> • Is the payment saved and not in Draft status?<br>
> • Does the payment date fall within the selected date range?<br>
> • Is the payment linked to the correct customer?

**Data Sources**

| Source | Description |
|--------|-------------|
| **Sales Invoice Collections** | Payments recorded against Sales Invoices |
| **Service Invoice Collections** | Payments recorded against Service Invoices |
| **Progress Billing Collections** | Payments recorded against Progress Billing Invoices |
| **Other Inflows** | Payments not tied to invoices (e.g., deposits) |

---

**Purpose**

Summarizes **cash inflows (collections)** within a period.

---

<a name="prerequisites"></a>
## Prerequisites

Data appears in this report when:
- A payment has been **saved** in Collection History
- The payment date falls within the **selected date range**

---

<a name="computation"></a>
## Computation

- `Sales Invoice Collections` = Sum of payments applied to Sales Invoices
- `Service Invoice Collections` = Sum of payments applied to Service Invoices
- `Progress Billing Collections` = Sum of payments applied to Progress Billing Invoices
- `Other Inflows` = Payments not tied to invoices (e.g., deposits)
- `Total Collected` = Sum of all payments within the selected date range

> {info} **Example:** You record ₱5,000 for a Sales Invoice and ₱3,000 for a Service Invoice today. The report shows **₱8,000** under today's date.

---

<a name="tabs-and-breakdown"></a>
## Tabs and Breakdown

| Tab | Description |
|-----|-------------|
| **Consolidated** | Combined view of all collections grouped by date |
| **Detailed** | Line-by-line listing of individual collection transactions |
| **Per Customer** | Summary grouped by customer |

**Consolidated Tab — Rows**

| Row | Description |
|-----|-------------|
| **Sales Invoice Collections** | Total payments collected against Sales Invoices per date |
| **Service Invoice Collections** | Total payments collected against Service Invoices per date |
| **Progress Billing Invoice Collections** | Total payments collected against Progress Billing Invoices per date |
| **Total Collected** | Sum of all collection types for each date column |

> {info} Each column in the Consolidated tab represents a specific date. The amounts shown are the total collections recorded on that day.

![Collection Summary - Consolidated Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774951561/Maxima/Reports/Inflow/Collection%20Summary%20Report/Consolidated_Collection_Sum_wwttur.png)

**Detailed Tab — Columns**

| Column | Description |
|--------|-------------|
| **INVID** | Invoice ID linked to the collection |
| **Collection Date** | Date the payment was received |
| **Invoice Date** | Date the original invoice was issued |
| **Customer** | Customer who made the payment |
| **Project** | Project associated with the invoice |
| **Collected Amount** | Amount collected for that transaction |

![Collection Summary - Detailed Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774951561/Maxima/Reports/Inflow/Collection%20Summary%20Report/Detailed_Collection_sum_abvbyj.png)

**Per Customer Tab — Columns**

| Column | Description |
|--------|-------------|
| **INVID** | Invoice ID linked to the collection |
| **Collection Date** | Date the payment was received |
| **Invoice Date** | Date the original invoice was issued |
| **Project** | Project associated with the invoice |
| **Collected Amount** | Amount collected for that transaction |

> {info} The **Per Customer** tab groups all transactions by customer, showing each customer's individual collection entries and their total collected amount.

![Collection Summary - Per Customer Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774951560/Maxima/Reports/Inflow/Collection%20Summary%20Report/per_customer_collection_sum_w9aiog.png)

---

<a name="filtering-guide"></a>
## Filtering Guide

1. Locate the **Filter Section**

   ![filter icon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947423/Maxima/Reports/Inflow/AR%20Aging%20Report/FILTER_x4mwch.png)

2. Select:
   - Period
   - Date Range

   ![filter modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774950550/Maxima/Reports/Inflow/Collection%20Summary%20Report/Collection_S_Filter_modal_idjblh.png)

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

- Monitor cash inflow trends
- Reconcile received payments

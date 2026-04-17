# Sales Summary Report

- [Sales Summary Report](#sales-summary-report)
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

The Sales Summary Report provides a high-level overview of total sales within a selected period. It helps businesses track overall sales performance and compare sales across different periods, customers, VAT types, and categories.

---

**How to Access**

1. From the top navigation bar, click **Reports**

![Navigate Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774944551/Maxima/Reports/Inflow/AR%20Aging%20Report/NAVIGATE_REPORT_dlwan1.png)


2. Under **Inflows**, click **Sales Summary Report**

![Navigate to Sales Summary Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774953743/Maxima/Reports/Inflow/Sales%20Summary%20Report/Sales_Summary_hwcpbw.png)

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
> • Is the correct invoice date set?<br>
> • Is VAT type selected? (required for By VAT Sales Type tab)<br>
> • Is a category assigned? (required for By Category tab)

**Data Sources**

| Source | Description |
|--------|-------------|
| **Sales Invoices** | Sales-based billing to customers |
| **Service Invoices** | Service-based billing to customers |
| **Progress Billing Invoices** | Billing based on project milestones |

---

**Purpose**

Provides a **high-level overview of total sales**.

---

<a name="prerequisites"></a>
## Prerequisites

Data appears in this report when:
- Invoice is **saved** (drafts are excluded)
- Invoice date determines which period it falls under
- VAT type is selected on the invoice (required for **By VAT Sales Type** tab)
- Category is assigned to the project or invoice (required for **By Category** tab)

---

<a name="computation"></a>
## Computation

- `Total Sales` = Sum of all saved invoice amounts grouped according to the selected tab

---

<a name="tabs-and-breakdown"></a>
## Tabs and Breakdown

| Tab | Description |
|-----|-------------|
| **By Period** | Sales grouped by month/year based on invoice date |
| **By VAT Sales Type** | Sales broken down by VAT classification (VAT Sales, Zero Rated, VAT Exempt, Non VAT) |
| **By Customer** | Sales grouped by customer name |
| **By Category** | Sales grouped by category assigned to the Project or directly to the Invoice |

**By Period Tab — Columns**

| Column | Description |
|--------|-------------|
| **By Period** | Month of the invoice date (January to December) |
| **Year columns (e.g., 2026, 2027...)** | Total sales amount for each month within that year |
| **Total** | Grand total of all sales across all months for the year |

![Sales Summary - By Period Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774953721/Maxima/Reports/Inflow/Sales%20Summary%20Report/Sales_Summary_by_period_xoguqj.png)

**By VAT Sales Type Tab — Rows**

| Row | Description |
|-----|-------------|
| **VAT Sales** | Total sales subject to standard VAT |
| **Zero Rated VAT** | Total sales with 0% VAT rate |
| **VAT Exempt** | Total sales exempt from VAT |
| **Non VAT** | Total sales not subject to VAT |
| **Subtotal Sales** | Sum of all VAT sales types (excluding VAT amount) |
| **VAT** | Total VAT amount collected |
| **Total VAT Inc** | Grand total inclusive of VAT |

> {info} For data to appear under this tab, invoices must have a **VAT type** selected. If a VAT type is not set, the invoice will not be counted here.

![Sales Summary - By VAT Sales Type Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774953718/Maxima/Reports/Inflow/Sales%20Summary%20Report/Sales_Summary_by_vat_sales_cb4tay.png)

**By Customer Tab — Columns**

| Column | Description |
|--------|-------------|
| **By Customer** | Name of the customer |
| **Year columns (e.g., 2026, 2027...)** | Total sales billed to that customer within the year |
| **Total** | Grand total of all sales across all customers |

![Sales Summary - By Customer Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774953716/Maxima/Reports/Inflow/Sales%20Summary%20Report/Sales_Summary_by_customer_ruimzl.png)

**By Category Tab — Columns**

| Column | Description |
|--------|-------------|
| **Category** | Category name assigned to the project or invoice (expandable to show sub-categories) |
| **Year columns (e.g., 2026, 2027...)** | Total sales amount for that category within the year |
| **Total** | Grand total across all categories |

> {info} The **By Category** tab may contain multiple sub-tabs (e.g., Branch Segment, Market Segment) depending on the category groups configured in your system. Click on a category row to expand and view sub-category breakdowns.

![Sales Summary - By Category Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774953715/Maxima/Reports/Inflow/Sales%20Summary%20Report/Sales_Summary_by_category_r1izwg.png)


---

<a name="filtering-guide"></a>
## Filtering Guide

1. Locate the **Filter Section**

   ![filter icon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947423/Maxima/Reports/Inflow/AR%20Aging%20Report/FILTER_x4mwch.png)

2. Select:
   - Year
   - Range

   ![filter modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774953781/Maxima/Reports/Inflow/Sales%20Summary%20Report/Sales_Summary_filter_modal_bjemcm.png)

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

- Track overall sales performance
- Compare sales across periods

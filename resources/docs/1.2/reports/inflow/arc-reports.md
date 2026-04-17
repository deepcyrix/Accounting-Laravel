# ARC Report (Accounts Receivable per Contract)

- [ARC Report (Accounts Receivable per Contract)](#arc-report-accounts-receivable-per-contract)
  - [Overview](#overview)
  - [How Reports Get Their Data](#how-reports-get-their-data)
  - [Prerequisites](#prerequisites)
  - [Computation](#computation)
  - [Columns](#columns)
  - [Actionable Steps](#actionable-steps)
  - [Filtering Guide](#filtering-guide)
  - [Export Guide](#export-guide)

---

<a name="overview"></a>
## Overview

The ARC Report (Accounts Receivable per Contract) provides a comprehensive overview of accounts receivable organized by individual and corporate contracts. This facilitates efficient management of receivables by tracking invoice amounts, collections, and outstanding balances associated with specific projects or client agreements.

---

**How to Access**

1. From the top navigation bar, click **Reports**

![Navigate Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774944551/Maxima/Reports/Inflow/AR%20Aging%20Report/NAVIGATE_REPORT_dlwan1.png)

2. Under **Inflows**, click **ARC Report**

![Navigate to ARC Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774949690/Maxima/Reports/Inflow/ARC%20Report/ARC_report_gn2zuc.png)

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
> • Is the transaction saved and not in Draft status?<br>
> • Are all required fields filled in? (e.g., contract price)<br>
> • Is the invoice linked to the correct project?

**Data Sources**

| Source | Description |
|--------|-------------|
| **Projects** | Projects with "Has Progress Billing" enabled |
| **Sales Invoices** | Sales-based billing linked to the project |
| **Service Invoices** | Service-based billing linked to the project |
| **Progress Billing Invoices** | Billing based on project milestones |
| **Collections** | Payments recorded in Collection History against those invoices |

---

**Purpose**

Shows receivables grouped **per contract/project**.

---

<a name="prerequisites"></a>
## Prerequisites

Data appears in this report when:
- A **Project** has been created with **"Has Progress Billing" enabled**
- **Contract Price** is set in the project
- Invoices (Progress Billing, Sales, or Service) are **linked to the project**
- Payments are recorded in **Collection History** against those invoices

> {info} This report is specifically for projects with **"Has Progress Billing" enabled**. Sales Invoices and Service Invoices linked to such a project will also appear here.

---

<a name="computation"></a>
## Computation

- `Unbilled Amount = Contract Price - Total Invoiced Amount`
- `AR per Invoice = Invoice Amount - Collections applied to that invoice`

> {info} **Example:** Project "Mall Renovation" has a contract price of ₱1,000,000. You bill ₱300,000 (30% progress). The report shows: Contract Price: ₱1,000,000 | Invoiced: ₱300,000 | Unbilled: ₱700,000

---

<a name="columns"></a>
## Columns

| Column | Description |
|--------|-------------|
| **Project/Contract ID** | Unique identifier for each project |
| **Name** | Project name |
| **Customer** | Client associated with the receivable |
| **Contract Price** | Total contract value |
| **Invoice Amount** | Total invoiced amount |
| **Collection** | Payments collected |
| **AR per Invoice** | Billed but not yet collected |
| **Unbilled Amount per Contract** | Amount not yet invoiced |
| **Expected Date of Collection** | Projected payment date |
| **Percentage of Completion** | Estimate of contract fulfillment |

![ARC Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774950079/Maxima/Reports/Inflow/ARC%20Report/Detailed_ARC_Report_krkayl.png)

---

<a name="actionable-steps"></a>
## Actionable Steps

- **Regular Review** — Review the ARC Report regularly to monitor the status of accounts receivable and follow up on outstanding invoices
- **Update Records** — Keep receivables data updated with any new collections or adjustments to maintain accurate financial reports
- **Client Follow-Up** — Use the report to identify which clients have outstanding balances and require reminders or follow-up for payment
- **Cash Flow Management** — Leverage the expected date of collection to anticipate incoming funds and manage cash flow effectively
- **Contract Performance Analysis** — Analyze the percentage of completion to assess the progress of contracts and efficiency of billing

---

<a name="filtering-guide"></a>
## Filtering Guide

1. Locate the **Filter Section**

 ![filter icon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947423/Maxima/Reports/Inflow/AR%20Aging%20Report/FILTER_x4mwch.png)

2. Select:
   - Search
   - As of Date
   - Project Status

   ![filter modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774949946/Maxima/Reports/Inflow/ARC%20Report/ARC_Filter_f66a72.png)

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

- Track receivables at project level
- Evaluate contract performance
- Monitor unbilled amounts per project

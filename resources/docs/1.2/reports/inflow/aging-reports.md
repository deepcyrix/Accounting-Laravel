# AR Aging Report

- [AR Aging Report](#ar-aging-report)
  - [Overview](#overview)
  - [How Reports Get Their Data](#how-reports-get-their-data)
  - [Prerequisites](#prerequisites)
  - [Computation](#computation)
  - [Tabs and Breakdown](#tabs-and-breakdown)
  - [Generating Customer Statements](#generating-customer-statements)
  - [Actionable Steps](#actionable-steps)
  - [Filtering Guide](#filtering-guide)
  - [Export Guide](#export-guide)

---

<a name="overview"></a>
## Overview

The Accounts Receivable Aging Report is a critical financial tool used to review the outstanding balances owed by customers, categorized by the length of time the invoices have been outstanding. This report helps businesses manage their accounts receivable and prioritize collection efforts.

---

**How to Access**

1. From the top navigation bar, click **Reports**

![Navigate Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774944551/Maxima/Reports/Inflow/AR%20Aging%20Report/NAVIGATE_REPORT_dlwan1.png)

2. Under **Inflows**, click **AR Aging Report**

![Navigate to AR Aging Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774944551/Maxima/Reports/Inflow/AR%20Aging%20Report/AR_Aging_Report_frf7sl.png)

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
> • Are all required fields filled in? (e.g., due date)<br>
> • Is the transaction linked to the correct customer?

**Data Sources**

| Source | Description |
|--------|-------------|
| **Sales Invoices** | Sales-based billing to customers |
| **Service Invoices** | Service-based billing to customers |
| **Progress Billing Invoices** | Billing based on project milestones |
| **Collections** | Payments recorded in Collection History |

---

**Purpose**

Shows **outstanding receivables** grouped by how long they have been unpaid.

---

<a name="prerequisites"></a>
## Prerequisites

Data appears in this report when:
- A Sales, Service, or Progress Billing Invoice has been **saved** (not Draft) with a status of:
  - **Sent to Client**
  - **Approved**
  - **Partially Collected** (after partial payment)
- The invoice has a **Due Date** set
  - If no due date is set, the **Invoice Date** is used instead

> {info} Payments recorded in **Collection History** automatically reduce the outstanding amount shown in this report.

---

<a name="computation"></a>
## Computation

- `Outstanding Amount = Invoice Amount - Payments Applied`
- Aging buckets are calculated based on **Current Date vs Due Date**
  - If no due date is set, Current Date vs Invoice Date is used instead

| Bucket | Description |
|--------|-------------|
| **Current** | Not yet due |
| **1–30 Days** | 1 to 30 days overdue |
| **31–60 Days** | 31 to 60 days overdue |
| **61–90 Days** | 61 to 90 days overdue |
| **Over 90 Days** | More than 90 days overdue |

> {info} **Example:** You create a Sales Invoice for ₱10,000 due March 31. Today is April 5. The report will show ₱10,000 under the **1–30 Days** column.

---

<a name="tabs-and-breakdown"></a>
## Tabs and Breakdown

| Tab | Description |
|-----|-------------|
| **Detailed** | Line-by-line listing of all invoices with aging buckets |
| **Per Customer** | Summary grouped by customer with aging totals |
| **Statement of Account** | Detailed statement per selected customer |

**Detailed Tab — Columns**

| Column | Description |
|--------|-------------|
| **INV ID** | Unique identifier for each invoice |
| **Invoice Date** | Date the invoice was issued |
| **Customer** | Customer name |
| **Invoice Amount** | Total amount billed |
| **Due Date** | Expected payment date |
| **CWT Receivable (2307)** | Withholding tax amount, if applicable |
| **Outstanding Amount** | Amount that remains unpaid |
| **Days Outstanding** | Number of days the invoice has been overdue |
| **Current / 1–30 / 31–60 / 61–90 / Over 90 Days** | Overdue amount segmented by aging bucket |
| **Total** | Complete amount due from all invoices |

![AR Aging Report - Detailed Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774946969/Maxima/Reports/Inflow/AR%20Aging%20Report/AR_Aging_Conso_hzkcuu.png)

**Per Customer Tab — Columns**

| Column | Description |
|--------|-------------|
| **Current** | Total amount owed that is not yet due |
| **1–30 Days** | Amounts slightly overdue, up to 30 days |
| **31–60 Days** | Invoices more significantly overdue |
| **61–90 Days** | Overdue payments that may need escalation |
| **Over 90 Days** | Severely overdue accounts at risk of non-payment |

![AR Aging Report - Per Customer Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774946968/Maxima/Reports/Inflow/AR%20Aging%20Report/Ar_Aging_per_Customer_mzaqhj.png)

**Statement of Account Tab — Columns**

| Column | Description |
|--------|-------------|
| **Invoice ID** | Unique invoice identifier |
| **Invoice Date** | Date invoice was issued |
| **Due Date** | Payment due date |
| **Invoice Amount** | Total billed amount |
| **Payment Received** | Amount already paid |
| **Outstanding Amount** | Remaining unpaid amount |
| **Days Overdue** | Number of days past due date |

![AR Aging Report - Statement of Account](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774946969/Maxima/Reports/Inflow/AR%20Aging%20Report/AR_Aging_Conso_hzkcuu.png)

---

<a name="generating-customer-statements"></a>
## Generating Customer Statements

1. On the **Statement of Account** tab, use the **Select Customer** dropdown to filter by a specific customer

![Select Customer filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947195/Maxima/Reports/Inflow/AR%20Aging%20Report/filter_cust_ar_aging_oyugg3.png)

2. Click the **Generate** button to create a detailed statement that can be sent to the customer as a reminder of outstanding balances

![Generate button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947282/Maxima/Reports/Inflow/AR%20Aging%20Report/generate_ar_aging_kwhnkl.png)

---

<a name="actionable-steps"></a>
## Actionable Steps

- **Review Regularly** — Make it a practice to review the AR Aging Report regularly to keep a pulse on outstanding receivables
- **Follow Up** — Use the report to follow up with customers on outstanding invoices, especially those in the 31–60 days category and beyond
- **Prioritize Collections** — Focus first on the oldest and largest debts to optimize cash flow
- **Trend Analysis** — Analyze the report to identify patterns in payment behavior, which may indicate the need for revised payment terms or credit policies
- **Risk Assessment** — Assess the financial risk to your business based on the age and amount of outstanding receivables
- **Customer Communication** — Use the detailed aging report as a basis for communicating with customers about specific overdue invoices
- **Documentation** — Keep a record of all communications and payment arrangements made as a result of the aging report

> {info} Adhere to your company's credit control policies when using this report to make decisions regarding customer accounts.

---

<a name="filtering-guide"></a>
## Filtering Guide

1. Locate the **Filter Section**
  
   ![filter icon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947423/Maxima/Reports/Inflow/AR%20Aging%20Report/FILTER_x4mwch.png)

2. Select:
   - Search
   - As of Date
   - Invoice to View
  
  ![filter modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774947551/Maxima/Reports/Inflow/AR%20Aging%20Report/filter_modal_ljfxxe.png)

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

- Monitor overdue accounts
- Identify collection priorities
- Generate customer statements

# Rolling Cash Flow Forecast Report

- [Rolling Cash Flow Forecast Report](#rolling-cash-flow-forecast-report)
  - [Overview](#overview)
  - [Accessing the Report](#accessing-the-report)
  - [Report Tabs](#report-tabs)
  - [Consolidated Tab](#consolidated-tab)
  - [All Projects Tab](#all-projects-tab)
  - [Per Project Tab](#per-project-tab)
  - [By Category Tab](#by-category-tab)
  - [Filtering the Report](#filtering-the-report)
  - [Exporting the Report](#exporting-the-report)
  - [How the Forecast is Computed](#how-the-forecast-is-computed)
  - [Notes](#notes)

---

<a name="overview"></a>
## Overview

Maxima's **Rolling Cash Flow Forecast Report** offers a dynamic, forward-looking view of your organization's liquidity. Unlike static reports that only show historical data, this rolling forecast is continuously updated with actual and expected cash flow data — including **bank balances**, **receivables**, **payables**, and **budget allocations** — helping you assess future cash surplus or deficit with confidence.

> {info} **Key Concept:** A "rolling" forecast means the report automatically extends its horizon as time progresses. For example, if you're viewing a 90-day forecast, each day that passes adds a new future day to the end of the forecast period, ensuring you always have a forward-looking view.

---

<a name="accessing-the-report"></a>
## Accessing the Report

1. Go to the **Reports** section from the main navigation.
2. Select **Rolling Cash Flow Forecast Report** from the list.

![Rolling Cash Flow Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775032059/Maxima/Reports/Rolling%20Cash/Version%201.2/rolling-page1.drawio_u7rbwv.png)

---

<a name="report-tabs"></a>
## Report Tabs

The report is organized into four tabs, each offering a different perspective on your cash flow forecast:

| Tab | Purpose |
|-----|---------|
| **Consolidated** | High-level overview combining all cash position data and forecast schedules |
| **All Projects** | Aggregated forecast across all projects for organization-wide liquidity planning |
| **Per Project** | Detailed project-level breakdown for budget tracking and accountability |
| **By Category** | Categorized view of inflows and outflows for expense analysis |

---

<a name="consolidated-tab"></a>
## Consolidated Tab

The Consolidated Tab provides the complete cash flow forecast, combining actual cash position with projected inflows and outflows.

![Rolling Cash Flow Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775032177/Maxima/Reports/Rolling%20Cash/Version%201.2/rolling-page2.drawio_cmbcgc.png)

The tab is divided into three main sections:

---

**Section 1: Cash Position Report**

This component mirrors the **Cash Position Report**, summarizing the current cash on hand across all active **bank accounts**. It serves as the foundation or starting point for your cash flow forecast.

**What it shows:**
- **Daily closing balances** for each bank account
- **Total cash on hand** across all accounts
- **Date-wise breakdown** of available funds

**How to use:**
- Monitor **daily rolling balances** to evaluate your current cash position before factoring in future inflows and outflows
- Use the **Total row** at the bottom for a consolidated overview of all bank accounts
- Identify which bank accounts have the most liquidity for payment planning

**Key Condition:**

> {info} Only **Reconciled** bank transactions are included in the cash position totals. **Unreconciled** or pending transactions are excluded to ensure the accuracy of the reported cash on hand. This ensures your forecast starts with verified, reliable cash figures.

---

**Section 2: Rolling Cash Flow Forecast Surplus/(Deficit)**

This table forecasts future cash status, factoring in expected inflows and outflows to project whether your organization will have a cash surplus (positive) or deficit (negative) in the coming days, weeks, or months.

**Breakdown of Components:**

| Component | Description | Data Source |
|-----------|-------------|-------------|
| **Cash Position / Running Balance** | The forecasted balance over time, beginning with today's available cash. This is your starting point plus all subsequent additions and subtractions. | Calculated from Cash Position + Inflows - Outflows |
| **Anticipated Additions to Cash** | All expected cash inflows that will increase your available funds. | |
| ↳ **Schedule 1: Projected Invoice Collections** | Expected customer payments based on approved invoices with upcoming due dates. | Receivables / Invoices |
| ↳ **Schedule 2: Other Inflows** | Non-invoice incoming funds such as grants, deposits, loan proceeds, or inter-company transfers. | Manual entries or other modules |
| **Anticipated Disbursements** | All expected cash outflows that will decrease your available funds. | |
| ↳ **Schedule 3: Forecasted Disbursements** | Scheduled payments including vendor bills, salaries, rent, utilities, and other operational expenses. | Payables / Payment Requests |
| ↳ **Schedule 4: Budget Allocations** | Planned budget releases that will be spent on approved projects or departmental expenses. | Budget module |
| **VAT Collection Reserves** | VAT amounts held back from working capital to ensure tax obligations are met when due. This is a regulatory requirement that protects your organization from tax payment shortfalls. | Calculated from applicable transactions |
| **Funds Available for Working Capital** | The final forecasted cash after all inflows, outflows, and VAT considerations. This represents the actual cash you can use for day-to-day operations, investments, or additional payments. | Running Balance - VAT Reserves |

**How to interpret:**

| Result | Action |
|--------|--------|
| **Positive Surplus** | You have more cash coming in than going out. Consider investing excess funds or accelerating payments to vendors. |
| **Negative Deficit** | You have more cash going out than coming in. Plan for funding needs, delay non-essential payments, or arrange credit facilities. |

---

**Section 3: Schedules**

These supporting schedules provide detailed breakdowns of the inflows and outflows summarized in the forecast table. Each schedule allows you to drill down and understand exactly what comprises your projected cash movements.

**Schedule 1: Projected Invoice Collections**

Shows anticipated cash inflows from customer payments, organized by due date. This schedule helps you predict when money will actually hit your bank accounts.

**Columns typically include:**
- **Customer/Vendor Name** – Who will be paying
- **Invoice Number** – Reference to the original transaction
- **Invoice Date** – When the invoice was issued
- **Due Date** – When payment is expected
- **Amount** – Total invoice amount
- **Expected Collection Date** – When you anticipate receiving payment (may differ from due date based on payment terms)

**Schedule 2: Other Inflows**

Captures projected incoming funds that are not tied to customer invoices. These are often irregular or one-time inflows that need to be factored into cash planning.

**Examples include:**
- Grant disbursements
- Loan proceeds
- Security deposit returns
- Inter-company transfers
- Interest income
- Asset sale proceeds

**Schedule 3: Forecasted Disbursements**

Lists expected payments to vendors, employees, and other payees. This schedule is critical for ensuring you have sufficient cash to meet your obligations on time.

**Columns typically include:**
- **Payee/Vendor** – Who will be paid
- **PR ID** – Payment request reference
- **Request Date** – When the payment was requested
- **Due Date** – When payment is required
- **Amount** – Total payment amount
- **Payment Method** – Cash, Check, or Telex/Wire Transfer

**Schedule 4: Budget Allocations**

Displays forecasted budget releases, helping you align planned expenditures with actual cash availability. This is particularly useful for organizations that manage multiple projects or departments with separate budgets.

**Purpose:**
- Match planned expenses with cash availability
- Ensure budgets are released only when funds are available
- Prevent overspending by forecasting cash constraints

---

<a name="all-projects-tab"></a>
## All Projects Tab

This tab provides a **consolidated overview** of the rolling cash flow forecast across all projects. Instead of viewing each project separately, you see the combined financial picture of your entire organization.

![All Projects Output Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775032398/Maxima/Reports/Rolling%20Cash/Version%201.2/rolling-page3.drawio_pkjgcy.png)

**What it includes:**
- **Aggregated Cash Position and Forecast** – A unified forecast of all project-related inflows and outflows combined
- **Schedules Summary** – Combined totals of projected collections, disbursements, and budget allocations across all projects
- **Running Balance** – Reflects the forecasted net cash position over time for the entire organization

**When to use:**
- **Organization-wide liquidity planning** – Understand your total cash position across all initiatives
- **Executive reporting** – Present a high-level cash forecast to leadership or board members
- **Resource allocation** – Determine how much cash is available for new projects or investments

---

<a name="per-project-tab"></a>
## Per Project Tab

This tab breaks down the rolling cash flow forecast **by individual project**, offering more detailed insights for project managers and budget owners.

![Per Project Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775032672/Maxima/Reports/Rolling%20Cash/Version%201.2/rolling-page4.drawio_cggiac.png)

**What it includes:**
- **Project-Specific Forecasts** – Each project displays its own expected inflows, disbursements, and running balances
- **Project-Level Schedules** – Collections, disbursements, and budget allocations specific to each project
- **Project Totals** – Summary of each project's forecasted surplus or deficit

**When to use:**
- **Project cash management** – Ensure individual projects have sufficient funding to continue operations
- **Budget tracking** – Compare actual vs forecasted cash flow at the project level
- **Identifying funding gaps** – Spot projects that may need additional funding before they run out of cash
- **Project performance comparison** – Compare financial health across multiple projects

---

<a name="by-category-tab"></a>
## By Category Tab

This tab organizes the cash flow forecast by expense or income category, providing insights into spending patterns and revenue sources.

![By Category Tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775032673/Maxima/Reports/Rolling%20Cash/Version%201.2/rolling-page5.drawio_cxojqv.png)

**What it includes:**
- **Income Categories** – Grouped by revenue type (e.g., Service Revenue, Product Sales, Grants)
- **Expense Categories** – Grouped by expenditure type (e.g., Salaries, Rent, Utilities, Supplies)
- **Category Totals** – Sum of all inflows and outflows per category

**When to use:**
- **Expense analysis** – Identify which expense categories consume the most cash
- **Revenue analysis** – Understand which income sources contribute most to cash inflows
- **Budget variance analysis** – Compare category-level forecasts against actuals
- **Cost reduction planning** – Identify categories where spending can be optimized

---

<a name="filtering-the-report"></a>
## Filtering the Report

Use the filter panel to customize the data displayed in the report.

![Filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775033123/Maxima/Reports/Rolling%20Cash/Version%201.2/rolling-page6.drawio_asvdiu.png)

**Available Filters:**

| Filter | Description |
|--------|-------------|
| **Date Range** | Select the forecast horizon (e.g., next 30, 60, 90 days, or custom range) |
| **Project** | Filter by specific projects (available in Per Project and By Category tabs) |
| **Category** | Filter by specific income or expense categories |
| **Bank Account** | Select which bank accounts to include in the cash position |
| **Organization** | If multi-entity, select which organization to view |

> {info} Click **Generate** after applying filters to refresh the report with your selected criteria.

---

<a name="exporting-the-report"></a>
## Exporting the Report

To download the report for offline analysis or sharing:

1. Click the **Export** button on the top-right of the report page
2. Choose between available formats:
   - **Excel (.xlsx)** – For spreadsheet analysis, pivot tables, and custom calculations
   - **PDF (.pdf)** – For formatted, print-ready reports suitable for meetings and presentations
3. The exported file will reflect the current filters, tab, and view mode

![Export Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1747904981/Maxima/Reports/Cash%20Position/Version%201.1/sgooji6usuhqcpxvqnbq.png)

> {info} Only visible/loaded data is included in the export. Make sure to **Generate** or apply filters as needed before exporting.

---

**Utilizing the Report**

**Primary Use Cases**

| Use Case | How the Report Helps |
|----------|---------------------|
| **Cash Planning** | Monitor cash availability in the short- and mid-term to ensure you can meet obligations |
| **Anticipate Shortages** | Spot potential deficits early and arrange funding before cash runs out |
| **Anticipate Surpluses** | Identify periods of excess cash to plan investments or debt reduction |
| **Decision Making** | Plan purchases, investments, or credit needs with confidence based on forecasted cash |
| **Risk Mitigation** | Identify cash flow risks before they become critical and develop contingency plans |
| **Strategic Planning** | Use cash insights to support budget planning, resource allocation, and growth initiatives |

**Customization Options**

| Option | Description |
|--------|-------------|
| **Daily View** | See forecast broken down by day for short-term planning (next 30 days) |
| **Weekly View** | See forecast summarized by week for medium-term planning (next 90 days) |
| **Monthly View** | See forecast summarized by month for long-term planning (next 12 months) |
| **Custom Periods** | Define your own date ranges for flexible analysis |

> {info} Click **Generate** after selecting your desired period to refresh the report with the latest transaction data.

---

<a name="how-the-forecast-is-computed"></a>
## How the Forecast is Computed

The Rolling Cash Flow Forecast follows this basic formula for each future period:

**Where:**

| Variable | Description | Data Source |
|----------|-------------|-------------|
| **Starting Cash Position** | Current reconciled bank balance | Bank Transactions (reconciled only) |
| **Total Expected Inflows** | Sum of Schedule 1 + Schedule 2 | Invoices due + Other inflows |
| **Total Expected Outflows** | Sum of Schedule 3 + Schedule 4 | Disbursements due + Budget allocations |
| **VAT Reserves** | VAT portion of applicable transactions held back for tax payments | Calculated from VAT-eligible transactions |
| **Forecast Balance** | Available funds for working capital | Calculated result |

---

**Interactive Elements Summary**

| Element | Location | Action |
|---------|----------|--------|
| **Date Columns** | All tabs | View forecast amounts by specific dates |
| **Schedule Lines** | Consolidated Tab | Click to view detailed breakdown of inflows/outflows |
| **Project Name** | Per Project Tab | Click to filter and view project-specific details |
| **Category Name** | By Category Tab | Click to filter and view category-specific transactions |
| **Generate Button** | Filter panel | Refresh report with current filters |
| **Export Button** | Top-right | Download report as Excel or PDF |

---

<a name="notes"></a>
## Notes

| Area | Recommendation |
|------|----------------|
| **Data Accuracy** | Keep forecasts updated by entering actual transactions promptly and reviewing expected items regularly. |
| **Reconciled Only** | The Cash Position component only includes reconciled transactions to ensure forecast accuracy. Reconcile bank transactions frequently. |
| **Complete Data** | Report accuracy depends on the completeness of invoice, disbursement, and budget data. Ensure all expected inflows and outflows are recorded. |
| **Regular Review** | Review the Rolling Cash Flow Forecast weekly to stay ahead of cash needs and adjust plans as circumstances change. |
| **Export for Reporting** | Use the Export feature to create hard copies for financial reviews, board meetings, or audit documentation. |
| **Rolling Nature** | The forecast automatically extends as time progresses. A 90-day forecast viewed today will show a different set of dates when viewed next week. |

---

> {info} **Need help?** If forecast amounts don't match expectations, verify that all invoices, payment requests, and budget allocations are properly recorded and have valid due dates.

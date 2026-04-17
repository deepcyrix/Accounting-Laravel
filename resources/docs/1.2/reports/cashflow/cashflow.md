# Cash Flow Summary Report

- [Cash Flow Summary Report](#cash-flow-summary-report)
  - [Overview](#overview)
  - [Accessing the Report](#accessing-the-report)
  - [Report Views](#report-views)
  - [Filter Options](#filter-options)
  - [Computation](#computation)
  - [Use Cases](#use-cases)
  - [Actionable Steps](#actionable-steps)
  - [Exporting the Report](#exporting-the-report)
  - [Notes](#notes)

---

<a name="overview"></a>
## Overview

The **Cash Flow Summary Report** in Maxima provides a detailed view of your financial inflows and outflows. This report helps in understanding the financial health of your organization by offering insights into cash collections, other inflows, disbursements, and net cash flow over selected periods.

---

<a name="accessing-the-report"></a>
## Accessing the Report

1. From the main dashboard, navigate to the **Reports** tab
   
   ![Report Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775634583/Maxima/Reports/Cash%20Flow%20Summary/REPORTS_nsl3ao.png)

2. Select **Cash Flow Summary Report** from the available options

   ![Cash Flow Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775634582/Maxima/Reports/Cash%20Flow%20Summary/cashflow_tab_l3xfrr.png)

---

<a name="report-views"></a>
## Report Views

The Cash Flow Summary Report offers four distinct views:

---

**Consolidated View**

The Consolidated View gathers cash flow data across all projects, providing a comprehensive overview of the entire organization's cash position.

![Consolidated Cash Flow Summary](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775634200/Maxima/Reports/Cash%20Flow%20Summary/consolidated_cash_flow_tbgm7x.png)

**Display Options (Views):**

| View Option | Description |
|-------------|-------------|
| **Inflow & Outflow** | Amounts displayed in Gross/Total Price, including VAT portions |
| **Excluding VAT** | Amounts displayed net of VAT collections |
| **With Cash Beginning Balance and Ending** | Shows organization's Cash Beginning Balance and Cash Ending Balance |

**Columns Included:**

| Column | Description |
|--------|-------------|
| **Period** | Time interval (Daily, Weekly, Monthly, Quarterly, Annually) |
| **Actual Invoice Collections** | Cash collected from customer invoices |
| **Actual Other Inflows** | Other cash receipts (loans, investments, etc.) |
| **Actual Cash Inflows** | Total of Invoice Collections + Other Inflows |
| **Actual Disbursements** | Cash paid out for expenses, vendors, etc. |
| **Net Cash Flow** | Actual Cash Inflows minus Actual Disbursements |

**Interactive Features:**

> {info} **Period** – Click to view detailed transactions for that period  
> **Amount Values** – Click to drill down into individual voucher or collection details

---

**All Projects View**

The All Projects View provides a detailed breakdown of cash flow for each project, allowing side-by-side comparison.

![All Projects View](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775634258/Maxima/Reports/Cash%20Flow%20Summary/all_proj_cash_flow_br1jbg.png)

**Columns Included:**

| Column | Description |
|--------|-------------|
| **Project Name** | Name of each project. **Clickable** – clicking switches to Per Project View |
| **Actual Invoice Collections** | Cash collected from project invoices |
| **Actual Other Inflows** | Other cash receipts for the project |
| **Actual Cash Inflows** | Total inflows for the project |
| **Actual Disbursements** | Cash paid out for project expenses |
| **Net Cash Flow** | Net cash position for the project |

**Interactive Features:**

> {info} **Project Name** – Click to view detailed cash flow for that specific project  
> **Amount Values** – Click to view underlying transactions

**Usage:**
- Compare cash flow across projects to identify high-performing and underperforming areas
- Detailed insights into actual invoice collections, other inflows, disbursements, and net cash flow per project

---

**Per Project View**

The Per Project View focuses on the cash flow of an individual project, providing detailed schedules for deeper analysis.

![Per Project View](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775634372/Maxima/Reports/Cash%20Flow%20Summary/PER_PROJECT_CASH_FLOW_z35vbt.png)

**Main Table Columns:**

| Column | Description |
|--------|-------------|
| **Period** | Time interval for the data |
| **Actual Invoice Collections** | Cash collected from project invoices |
| **Actual Other Inflows** | Other cash receipts for the project |
| **Actual Cash Inflows** | Total inflows |
| **Actual Disbursements** | Cash paid out |
| **Net Cash Flow** | Net cash position |

**Detailed Schedules (below main table):**

| Schedule | Description |
|----------|-------------|
| **Schedule 1: Invoice Collections** | Itemized list of invoice payments received |
| **Schedule 2: Other Inflows** | Itemized list of other cash receipts |
| **Schedule 3: Disbursements** | Itemized list of cash payments made |

**Interactive Features:**

> {info} **Schedule Line Items** – Click to view original transaction  
> **Amount Values** – Click to drill down to voucher details

**Usage:**
- Analyze specific project cash flow to ensure it is on track and aligned with the overall budget
- Identify specific inflows and disbursements related to the project

---

**By Category View**

The By Category View breaks down cash flows by expense or revenue category, helping users understand which categories drive cash movement.

**Note:** The By Category View displays cash inflows and outflows grouped by category (e.g., Materials, Labor, Equipment, Subcontractors, Professional Services).

**Columns Included:**

| Column | Description |
|--------|-------------|
| **Category** | Name of the expense or revenue category |
| **Inflows** | Cash received in this category |
| **Outflows** | Cash paid out in this category |
| **Net Cash Flow** | Inflows minus Outflows |

**Common Categories:**

| Category | Typical Inflows | Typical Outflows |
|----------|-----------------|------------------|
| **Operations** | Service revenue | Operating expenses |
| **Materials** | Material sales | Material purchases |
| **Labor** | Labor billings | Payroll disbursements |
| **Equipment** | Equipment sales | Equipment purchases/rentals |
| **Subcontractors** | Subcontractor billings | Subcontractor payments |

**Interactive Features:**

> {info} **Category Name** – Click to filter and show only that category  
> **Amount Values** – Click to view detailed transactions

---

<a name="filter-options"></a>
## Filter Options

Use the filter panel to customize the data displayed in the report.

![Consolidated Filters](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775458279/Maxima/Reports/Cash%20Flow%20Summary/cashflow-page6.drawio_rjypji.png)

**Available Filters:**

| Filter | Description |
|--------|-------------|
| **Select View** | Choose between Inflow & Outflow, Excluding VAT, or With Cash Beginning Balance and Ending |
| **Bank Balance** (only in With Cash Beginning Balance and Ending view) | Option to include unconfirmed balances or only confirmed balances |
| **Period** | Timeframe selection (Daily, Weekly, Monthly, Quarterly, Annually) |
| **Date Range** | Select the specific start and end date for the report |
| **Date View** (All Projects View only) | Choose between As of Date or Custom Date Range |
| **Project** (Per Project View only) | Select the specific project to analyze |

**Generating the Report:**

> {info} Click the **Generate** button to refresh the report with the selected criteria.

---

<a name="computation"></a>
## Computation

| Formula | Description |
|---------|-------------|
| **Actual Cash Inflows** | Actual Invoice Collections + Actual Other Inflows |
| **Net Cash Flow** | Actual Cash Inflows - Actual Disbursements |
| **Cash Ending Balance** | Cash Beginning Balance + Net Cash Flow |
| **Excluding VAT** | Gross Amount ÷ 1.12 (assuming 12% VAT) |

---

<a name="use-cases"></a>
## Use Cases

| Use Case | Description |
|----------|-------------|
| **Cash Management** | Monitor daily cash position to ensure sufficient liquidity |
| **Liquidity Planning** | Forecast future cash needs based on historical patterns |
| **Project Profitability** | Compare cash flow across projects to identify performance |
| **Risk Mitigation** | Identify potential cash flow shortfalls in advance |
| **Strategic Planning** | Support strategic decisions with cash availability insights |
| **VAT Analysis** | Track cash flow with and without VAT for tax planning |

---

<a name="actionable-steps"></a>
## Actionable Steps

1. **Select View** – Choose the appropriate display option (Inflow & Outflow, Excluding VAT, or with Beginning/Ending Balance)
2. **Set Period** – Select Daily, Weekly, Monthly, Quarterly, or Annual aggregation
3. **Choose Date Range** – Specify the start and end dates
4. **Click Generate** – Refresh the report with selected criteria
5. **Analyze Net Cash Flow** – Check the bottom line to see overall increase or decrease
6. **Drill Down** – Click on any amount to view detailed transactions
7. **Export** – Download the report for offline analysis or sharing

---

<a name="exporting-the-report"></a>
## Exporting the Report

Export the report by clicking the **Export** button.

![Export Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775457167/Maxima/Reports/CWT%202307%20Summary/cwt-page5.drawio_ofvug6.png)

**Export Features:**

> {info} Every visible table will be saved. If there are multiple tables, they will be added as separate Excel sheets. Available formats: Excel (.xlsx) and PDF (.pdf).

---

<a name="notes"></a>
## Notes

- **Data Accuracy:** Ensure all collections and disbursements are recorded promptly
- **Timely Updates:** The report reflects real-time data; newly entered transactions appear immediately
- **Regular Review:** Check the report regularly for effective cash management
- **VAT Treatment:** Inflow & Outflow view includes VAT; Excluding VAT view nets it out
- **Beginning Balance:** Only available in the "With Cash Beginning Balance and Ending" view
- **Project Selection:** Per Project View requires a project to be selected from the dropdown

---

> {info} **Need help?** If you don't see data in the report, ensure that collections and disbursements are recorded and fall within the selected date range.

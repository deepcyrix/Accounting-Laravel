# Expense Summary Report

- [Expense Summary Report](#expense-summary-report)
  - [Overview](#overview)
  - [Accessing the Report](#accessing-the-report)
  - [Report Views](#report-views)
  - [Computation](#computation)
  - [Use Cases](#use-cases)
  - [Actionable Steps](#actionable-steps)
  - [Reporting Features](#reporting-features)
    - [Filter Options](#filter-options)
    - [Export Options](#export-options)
  - [Notes](#notes)

---

<a name="overview"></a>
## Overview

The **Expense Summary Report** provides a detailed breakdown of company expenses based on **period**, **vendor**, and **category**. This report helps businesses track cash outflows, compare annual expenses, and identify which suppliers and expense categories receive the most company spending.

---

<a name="accessing-the-report"></a>
## Accessing the Report

1. From the main dashboard, navigate to the **Reports** tab
2. Select **Expense Summary Report** from the available options
3. Use the **Filter** to select the year and date range

![Expense Summary Report Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775453302/Maxima/Reports/Expense%20Summary%20Report/expense-Page-1.drawio_fhdaaj.png)

---

<a name="report-views"></a>
## Report Views

The Expense Summary Report offers three distinct views:

---

**By Period View**

The By Period View provides a monthly breakdown of total expenses, allowing year-over-year comparison of spending patterns.

![By Period Expense Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775453302/Maxima/Reports/Expense%20Summary%20Report/expense-Page-2.drawio_xvyle8.png)

**Columns Included:**

| Column | Description |
|--------|-------------|
| **BY PERIOD** | List of months (January to December) |
| **2025** | Expense amounts for the year 2025 |
| **2026** | Expense amounts or percentages for the year 2026 |

**When No Data is Displayed**

If the By Period View shows no data or appears empty, this indicates that there are no expense vouchers within the selected date range. To populate the report:

1. Navigate to the **Vouchers** section from the main dashboard
2. Create new expense vouchers with proper approval and valid dates
3. Return to the Expense Summary Report and refresh or adjust the date range

> {info} The report pulls data directly from approved expense vouchers. No data will appear until vouchers are created and approved in the system.

---

**By Vendor View**

The By Vendor View offers a granular, line-by-line breakdown of expenses organized by supplier.

![By Vendor Expense Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775453302/Maxima/Reports/Expense%20Summary%20Report/expense-Page-4.drawio_xwcjen.png)

**Columns Included:**

| Column | Description |
|--------|-------------|
| **Item** | Name of the vendor or supplier. **Clickable** – clicking filters to show only this vendor |
| **Amount** | Total expense amount for that vendor |

**Interactive Elements:**

| Element | Action |
|---------|--------|
| **Item/Vendor Name** | Click to filter and show only that vendor's expenses |
| **Amount** | Click to view detailed transactions for that vendor |
| **"Showing X to Y of Z results"** | Click to navigate through paginated results |

---

**By Category View**

The By Category View provides a breakdown of expenses organized by expense type or category, helping businesses understand where money is being spent across different cost centers.

![By Category Expense Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775453303/Maxima/Reports/Expense%20Summary%20Report/expense-Page-5.drawio_wik98t.png)

**Columns Included:**

| Column | Description |
|--------|-------------|
| **Category** | Name of the expense category (e.g., Materials, Labor, Equipment, Subcontractors, etc.) |
| **Amount** | Total expense amount for that category |
| **Percentage** | Proportion of total expenses represented by each category (if applicable) |

**Common Expense Categories:**

| Category | Description |
|----------|-------------|
| **Materials** | Raw materials, supplies, and inventory purchases |
| **Labor** | Direct and indirect labor costs |
| **Equipment** | Equipment purchases, rentals, and maintenance |
| **Subcontractors** | Third-party contractor and subcontractor services |
| **Utilities** | Electricity, water, internet, and other utilities |
| **Transportation** | Shipping, freight, and logistics costs |
| **Professional Services** | Legal, accounting, consulting, and architecture fees |
| **Office Expenses** | Office supplies, rent, and administrative costs |

**Interactive Features:**

| Element | Action |
|---------|--------|
| **Category Name** | Click to filter and show only expenses in that category |
| **Amount** | Click to view detailed transactions for that category |
| **Percentage** | Click to see comparative analysis across categories |

---

<a name="computation"></a>
## Computation

| Formula | Description |
|---------|-------------|
| **Total Expenses (By Period)** | Sum of all expenses for each month/year |
| **Total Expenses (By Vendor)** | Sum of all expenses per vendor |
| **Total Expenses (By Category)** | Sum of all expenses per expense category |
| **Percentage (By Period)** | (Monthly Expense / Total Annual Expense) × 100 |
| **Percentage (By Category)** | (Category Expense / Total All Categories) × 100 |

Each entry includes:
- Expense Amount
- Associated Voucher Reference (when clicked)

---

<a name="use-cases"></a>
## Use Cases

| Use Case | Description |
|----------|-------------|
| **Track Spending Patterns** | Monitor monthly expenses to identify seasonal trends and anomalies |
| **Vendor Spend Analysis** | Identify top vendors and evaluate supplier concentration |
| **Category Spend Analysis** | Understand which expense categories drive the majority of spending |
| **Budget vs Actual Comparison** | Compare actual expenses against budgeted amounts by period or category |
| **Cost Reduction Opportunities** | Identify high-spend categories for potential cost savings |
| **Audit Expense History** | Review historical expense records for audit and compliance purposes |

---

<a name="actionable-steps"></a>
## Actionable Steps

1. **Review Regularly** – Check the report monthly to stay on top of expense trends
2. **Drill Down for Details** – Use clickable month names, vendor names, and category names to investigate specific expenses
3. **Compare Year-over-Year** – Toggle between years to identify significant changes in spending
4. **Analyze by Category** – Use the By Category view to identify cost drivers and savings opportunities
5. **Create Vouchers** – If the report is empty, create expense vouchers in the Vouchers section to populate the data

---

<a name="reporting-features"></a>
## Reporting Features

### Filter Options

Use the filter dialog to customize your report view:

- **Select Year** – Choose a specific year (e.g., 2025, 2026)
- **Select Range** – Choose date range (e.g., 1 Year, 2 Years, Custom Range)

![Filter Dialog](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775453302/Maxima/Reports/Expense%20Summary%20Report/expense-Page-3.drawio_gyrrbe.png)

### Export Options

Export the report data for offline analysis or record-keeping:

| Format | Description |
|--------|-------------|
| **Excel File** | For spreadsheet analysis and reconciliation |
| **PDF File** | For formatted, print-ready reports |

![Export Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775453303/Maxima/Reports/Expense%20Summary%20Report/expense-Page-6.drawio_zmgg2n.png)

---

<a name="notes"></a>
## Notes

- **Data Accuracy:** Ensure all expenses are recorded accurately to maintain report integrity
- **Timely Updates:** The report reflects real-time data; changes to vouchers are immediately reflected
- **Empty Report:** If no data appears, create expense vouchers in the Vouchers section within the selected date range
- **Clickable Elements:** Month names, vendor names, category names, and amount values are interactive for quick navigation
- **Percentages:** Displayed in the current year column (By Period) and By Category view to show proportional spending
- **Categories:** Proper categorization of expenses is essential for meaningful By Category analysis

---

> {info} **Need help?** If you don't see data in the report, ensure that expense vouchers are created, approved, and fall within the selected date range.

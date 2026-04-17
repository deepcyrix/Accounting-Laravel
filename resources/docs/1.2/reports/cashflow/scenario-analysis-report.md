# Scenario Analysis Report

- [Scenario Analysis Report](#scenario-analysis-report)
  - [Overview](#overview)
  - [Accessing the Report](#accessing-the-report)
  - [Report Views](#report-views)
  - [Computation](#computation)
  - [Use Cases](#use-cases)
  - [Reporting Features](#reporting-features)
    - [Filter Options](#filter-options)
    - [Export Options](#export-options)
  - [Interactive Elements Summary](#interactive-elements-summary)
  - [Notes](#notes)

---

<a name="overview"></a>
## Overview

The **Scenario Analysis Report** in Maxima provides a powerful what-if analysis tool that allows users to model different financial scenarios and compare their impact on project or company financials. This report is essential for budgeting, forecasting, and strategic decision-making.

---

<a name="accessing-the-report"></a>
## Accessing the Report

1. From the main dashboard, navigate to the **Reports** tab
2. Select **Scenario Analysis Report** from the available options
3. Choose an existing scenario or create a new one to begin analysis

![Scenario Analysis Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775454666/Maxima/Reports/Screnario%20Analysis%20Report/summary-page1.drawio_y92k2q.png)

---

<a name="report-views"></a>
## Report Views

The Scenario Analysis Report offers multiple views to help users visualize and compare different scenarios:

---

**Summary View**

The Summary View provides a high-level comparison of key financial metrics across multiple scenarios, allowing users to quickly assess the impact of different assumptions.

![Scenario Analysis Summary View](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775454667/Maxima/Reports/Screnario%20Analysis%20Report/summary-page2.drawio_n5bv4v.png)

**Key Metrics Displayed:**

| Metric | Description |
|--------|-------------|
| **Total Revenue** | Projected revenue under each scenario |
| **Total Expenses** | Projected expenses under each scenario |
| **Net Profit** | Calculated as Revenue minus Expenses |
| **Profit Margin** | Net Profit as a percentage of Revenue |
| **ROI** | Return on Investment percentage |
| **Payback Period** | Estimated time to recover initial investment |

**Scenario Types:**

| Scenario Type | Description |
|---------------|-------------|
| **Base Case** | Current projection using standard assumptions |
| **Best Case** | Optimistic scenario with favorable assumptions |
| **Worst Case** | Pessimistic scenario with unfavorable assumptions |
| **Custom Scenario** | User-defined scenario with custom assumptions |

**Interactive Features:**

> {info} **Scenario Name** – Click to view detailed assumptions for that scenario  
> **Metric Values** – Click to drill down into detailed calculations

---

**Detailed Comparison View**

The Detailed Comparison View offers a granular, line-by-line comparison of individual cost and revenue components across different scenarios.

**Columns Included:**

| Column | Description |
|--------|-------------|
| **Line Item** | Specific revenue or expense category |
| **Base Case** | Values under standard assumptions |
| **Best Case** | Values under optimistic assumptions |
| **Worst Case** | Values under pessimistic assumptions |
| **Variance (Best vs Base)** | Difference between Best Case and Base Case |
| **Variance (Worst vs Base)** | Difference between Worst Case and Base Case |

**Common Line Items:**

| Category | Example Line Items |
|----------|-------------------|
| **Revenue** | Product Sales, Service Revenue, Subscription Income |
| **Direct Costs** | Materials, Direct Labor, Subcontractors |
| **Operating Expenses** | Rent, Utilities, Salaries, Marketing |
| **Capital Expenditures** | Equipment, Software, Facilities |
| **Financing Costs** | Interest, Loan Payments |

**Interactive Features:**

> {info} **Line Item** – Click to view historical data or adjust assumptions  
> **Variance Values** – Click to see detailed variance analysis

---

**Sensitivity Analysis View**

The Sensitivity Analysis View shows how changes in key input variables affect overall outcomes, helping users identify which variables have the greatest impact.

**Components:**

| Component | Description |
|-----------|-------------|
| **Input Variable** | The assumption being tested (e.g., material cost, labor rate) |
| **Base Value** | Current assumption value |
| **Range Tested** | Minimum and maximum values tested |
| **Impact on Net Profit** | How changes affect the bottom line |
| **Sensitivity Rating** | Low, Medium, or High impact classification |

**Variable Types Tested:**

| Variable | Typical Range | Impact Level |
|----------|---------------|--------------|
| Material Costs | ±10-20% | High |
| Labor Rates | ±5-15% | High |
| Sales Volume | ±10-30% | Very High |
| Operating Expenses | ±5-10% | Medium |
| Interest Rates | ±1-5% | Low-Medium |

---

 **Scenario Assumptions Editor**

The Scenario Assumptions Editor allows users to create, modify, and save custom scenarios by adjusting key assumptions.

![Scenario Assumptions Editor](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775454668/Maxima/Reports/Screnario%20Analysis%20Report/summary-page6.drawio_ptcjx1.png)

![Detailed Comparison View](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775455579/Maxima/Reports/Screnario%20Analysis%20Report/summary-page7.drawio_n7miyw.png)

**Action Buttons:**

| Button | Function |
|--------|----------|
| **Save Scenario** | Save current assumptions as a new or existing scenario |
| **Clone Scenario** | Create a copy of an existing scenario as a starting point |
| **Reset to Base** | Revert all assumptions to Base Case values |
| **Apply to Report** | Run the report with current scenario assumptions |

---

**Scenario Comparison Matrix**

The Scenario Comparison Matrix provides a visual, color-coded comparison of multiple scenarios across key performance indicators.

---

<a name="computation"></a>
## Computation

| Formula | Description |
|---------|-------------|
| **Net Profit** | Total Revenue - Total Expenses |
| **Profit Margin** | (Net Profit / Total Revenue) × 100 |
| **ROI** | (Net Profit / Total Investment) × 100 |
| **Variance** | Scenario Value - Base Case Value |
| **Variance Percentage** | (Variance / Base Case Value) × 100 |

---

<a name="use-cases"></a>
## Use Cases

| Use Case | Description |
|----------|-------------|
| **Budget Planning** | Test different budget assumptions before finalizing annual plans |
| **Investment Analysis** | Evaluate potential returns under optimistic and pessimistic scenarios |
| **Risk Assessment** | Identify which variables pose the greatest risk to profitability |
| **Strategic Decision Making** | Compare strategic options (e.g., expansion vs. cost-cutting) |
| **Project Bid Analysis** | Model different bid prices and cost structures for competitive bidding |
| **Sensitivity Testing** | Understand how changes in key drivers affect overall outcomes |

---

<a name="reporting-features"></a>
## Reporting Features

### Filter Options

Use the filter panel to customize which scenarios and data appear in the report.

![Filter Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775454667/Maxima/Reports/Screnario%20Analysis%20Report/summary-page3.drawio_nwhbsw.png)

**Available Filters:**

| Filter | Description |
|--------|-------------|
| **Date Range** | Select the time period for analysis |
| **Comparison Period** | Choose between monthly, quarterly, or annual comparison |

### Export Options

Export the report data for offline analysis or record-keeping:

| Format | Description |
|--------|-------------|
| **PDF File** | For formatted, print-ready reports |

![Export Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775454667/Maxima/Reports/Screnario%20Analysis%20Report/summary-page4.drawio_yhogbm.png)

---

<a name="interactive-elements-summary"></a>
## Interactive Elements Summary

| Element | Location | Action |
|---------|----------|--------|
| **Scenario Name** | Summary View | Click to view detailed assumptions |
| **Metric Values** | Summary View | Click to drill down into calculations |
| **Line Item** | Detailed View | Click to view historical data |
| **Variance Values** | Detailed View | Click to see detailed variance analysis |
| **Variable Name** | Sensitivity View | Click to adjust test ranges |
| **Impact Value** | Sensitivity View | Click to view detailed sensitivity chart |
| **KPI Name** | Comparison Matrix | Click to view trend chart |
| **Cell Value** | Comparison Matrix | Click to see calculation details |
| **Save/Clone/Reset** | Assumptions Editor | Click to manage scenarios |

---

<a name="notes"></a>
## Notes

- **Data Accuracy:** Ensure all assumptions are recorded accurately to maintain report integrity
- **Timely Updates:** The report reflects real-time data; changes to assumptions are immediately reflected
- **Empty Report:** If no data appears, create a new scenario in the Assumptions Editor first
- **Clickable Elements:** Scenario names, metric values, line items, and KPI names are interactive for quick navigation

---

> {info} **Need help?** If scenarios don't appear as expected, ensure you have created at least one scenario in the Assumptions Editor before running the report.

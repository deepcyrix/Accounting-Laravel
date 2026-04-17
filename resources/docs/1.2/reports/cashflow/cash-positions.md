# Cash Position Report

- [Cash Position Report](#cash-position-report)
  - [Overview](#overview)
  - [Accessing the Report](#accessing-the-report)
  - [Prerequisites](#prerequisites)
  - [Cash Position Summary](#cash-position-summary)
  - [Reconciled Balances View](#reconciled-balances-view)
  - [Report Controls](#report-controls)
  - [Exporting](#exporting)
  - [Utilizing the Report](#utilizing-the-report)
  - [Interactive Elements](#interactive-elements)
  - [Computation Reference](#computation-reference)
  - [Notes](#notes)

---

<a name="overview"></a>
## Overview

The **Cash Position Report** in **Maxima** offers a real-time summary of your company's available cash across all linked **bank accounts**. It consolidates daily bank balances sourced directly from recorded **Bank Transactions**, providing a clear view of financial liquidity and available cash on hand.

> {info} This report only reflects balances based on actual **Bank Transactions** entered under each **Bank Account**.

---

<a name="accessing-the-report"></a>
## Accessing the Report

1. Navigate to the **Reports** tab in the Maxima interface.
2. Click on **Cash Position** from the list of reports.

![Cash Position Report Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775030459/Maxima/Reports/Cash%20Position/Version%201.2/cashposition-page1.drawio_ti3qu6.png)

---

<a name="prerequisites"></a>
## Prerequisites

Before generating this report, ensure the following setup is completed:

1. **Create Bank Accounts**  
   Navigate to the **Banking** module and register your organization's bank accounts.

2. **Input Bank Transactions**  
   Each bank account must have related **Bank Transactions** (e.g., deposits, withdrawals) recorded. These transactions serve as the source data for the Cash Position Report.

> {warning} Without valid transactions under each bank account, balances may not reflect accurate values.

---

<a name="cash-position-summary"></a>
## Cash Position Summary

This tab presents a **daily summary** of available cash in each bank account. It includes:

- **Date-wise closing balances** for each bank
- **Total cash on hand** across all accounts

![Cash Position Summary](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775030458/Maxima/Reports/Cash%20Position/Version%201.2/cashposition-page9.drawio_bicivm.png)

**How to Use:**

1. Review the **columns per date** to analyze cash movement across accounts.
2. The **Total row** shows the consolidated balance for all banks on a given date.

---

**Color Coding Guide**

The report uses color-coded fonts to distinguish between reconciled and unreconciled balances:

| Font Color | Meaning |
|------------|---------|
| **Black Font** | **Reconciled Balances** – Transactions have been verified and matched with bank statements. These balances are confirmed and reliable. |
| **Blue Font** | **Unreconciled Balances** – Transactions have not yet been verified or matched with bank statements. These balances represent pending or unconfirmed amounts. |

> {info} The color coding helps users quickly identify which balances are fully reconciled and which still require verification.

---

<a name="reconciled-balances-view"></a>
## Reconciled Balances View

To view only reconciled balances (excluding pending or unverified transactions):

1. Use the **Bank Balance Type** dropdown.
2. Select **Reconciled Only**.

This filters out any unreconciled transactions from totals, providing a more accurate financial snapshot.

---

<a name="report-controls"></a>
## Report Controls

Use the top control panel to:

- Filter by **date range**
- Select specific **bank accounts**
- Toggle between **consolidated** and **per-bank views**

![Cash Position Controls](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775030461/Maxima/Reports/Cash%20Position/Version%201.2/cashpostion-page7.drawio_nvy3el.png)

---

<a name="exporting"></a>
## Exporting

To download the report:

1. Click the **Export** button on the top-right of the report page.
2. Choose between available formats (e.g., PDF, Excel).
3. The exported file will reflect the current filters and view mode.

![Export Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1775030461/Maxima/Reports/Cash%20Position/Version%201.2/cashpostion-page6.drawio_byiqx7.png)

---

<a name="utilizing-the-report"></a>
## Utilizing the Report

Customize the report by selecting the desired time frame — day, week, month, quarter, or annual — to suit your analysis needs.

| Use Case | Description |
|----------|-------------|
| **Financial Planning** | Use the report to plan for future cash needs and investments. |
| **Liquidity Management** | Ensure sufficient liquidity is available for day-to-day operations. |
| **Bank Reconciliation** | Assist with the reconciliation process by comparing ledger balances with bank statements. |

---

<a name="interactive-elements"></a>
## Interactive Elements

| Element | Description |
|---------|-------------|
| **Black Font** | Indicates reconciled balances – verified and reliable |
| **Blue Font** | Indicates unreconciled balances – pending verification |
| **Bank Balance Type Dropdown** | Toggle between showing all balances or reconciled only |
| **Date Range Filter** | Adjust the time period for analysis |
| **Bank Account Selection** | Choose specific accounts or view all |

---

<a name="computation-reference"></a>
## Computation Reference

| Formula | Description |
|---------|-------------|
| **Ending Balance** | Beginning Balance + Total Inflows - Total Outflows |
| **Beginning Balance** | Closing balance from the previous period (displayed in black or blue depending on reconciliation status) |
| **Reconciled Balance** | Sum of all bank transactions marked as reconciled |
| **Unreconciled Balance** | Sum of all bank transactions not yet marked as reconciled |

---

<a name="notes"></a>
## Notes

| Area | Recommendation |
|------|----------------|
| **Data Source** | All data originates from **Bank Transactions** recorded in Maxima. |
| **Data Freshness** | Make sure transactions are up to date and properly reconciled for the most accurate output. |
| **Report Type** | Reports are **view-only**—to edit balances or transactions, return to the **Banking** module. |
| **Color Coding** | Black font = reconciled, Blue font = unreconciled. Use this to quickly assess data reliability. |
| **Reconciled Only View** | Use this filter when making payment decisions to ensure you're working with verified balances. |

---

> {info} **Need help?** If balances don't match expectations, verify that all bank transactions are recorded and properly reconciled in the Banking module.

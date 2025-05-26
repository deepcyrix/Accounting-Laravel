# Cash Position Report

- [Overview](#sec-1)
- [Accessing the Report](#sec-2)
- [Prerequisites](#prereq)
- [Cash Position Summary](#summary)
- [Exporting](#export)
- [Utilizing the Report](#usage)
- [Notes](#notes)

<a name="sec-1"></a>
## Overview
---
The **Cash Position Report** in **Maxima** offers a real-time summary of your company's available cash across all linked **bank accounts**. It consolidates daily bank balances sourced directly from recorded **Bank Transactions**, providing a clear view of financial liquidity and available cash on hand.

> **Note:** This report only reflects balances based on actual **Bank Transactions** entered under each **Bank Account**.

<a name="sec-2"></a>
## Accessing the Report
---
1. Navigate to the **Reports** tab in the Maxima interface.
2. Click on **Cash Position** from the list of reports.

<a name="prereq"></a>
## Prerequisites
---
Before generating this report, ensure the following setup is completed:

1. **Create Bank Accounts**  
   Navigate to the **Banking** module and register your organization’s bank accounts.

2. **Input Bank Transactions**  
   Each bank account must have related **Bank Transactions** (e.g., deposits, withdrawals) recorded. These transactions serve as the source data for the Cash Position Report.

> Without valid transactions under each bank account, balances may not reflect accurate values.

<a name="summary"></a>
## Cash Position Summary
---
This tab presents a **daily summary** of available cash in each bank account. It includes:

- **Date-wise closing balances** for each bank
- **Total cash on hand** across all accounts

![Cash Position Summary](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1747904981/Maxima/Reports/Cash%20Position/Version%201.1/guw0fx9uk8pnwsqy0grg.png)

### How to Use:
1. Review the **columns per date** to analyze cash movement across accounts.
2. The **Total row** shows the consolidated balance for all banks on a given date.

#### Color Highlights and Breakdown
- **Blue Cells**: Beginning balances  
- **Yellow Cells**: Unreconciled balances  
- **Gray Cells**: Reconciled Balances
&nbsp;  

![Breakdown Totals](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1747904981/Maxima/Reports/Cash%20Position/Version%201.1/oup6sepsvyelmvqmxze8.png)

### Reconciled Balances View
To view only reconciled balances (excluding pending or unverified transactions):

1. Use the **Bank Balance Type** dropdown.
2. Select **Reconciled Only**.

This filters out any unreconciled transactions from totals, providing a more accurate financial snapshot.

![Cash Position Reconciled Only](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1747904982/Maxima/Reports/Cash%20Position/Version%201.1/qefokt9eb5fmhxxpko1c.png)

### Report Controls
Use the top control panel to:

- Filter by **date range**
- Select specific **bank accounts**
- Toggle between **consolidated** and **per-bank views**

![Cash Position Controls](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1747904981/Maxima/Reports/Cash%20Position/Version%201.1/j0yw1qveqzr3tcqzto4v.png)

<a name="export"></a>
## Exporting
---
To download the report:

1. Click the **Export** button on the top-right of the report page.
2. Choose between available formats (e.g., PDF, Excel).
3. The exported file will reflect the current filters and view mode.

![Export Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1747904981/Maxima/Reports/Cash%20Position/Version%201.1/sgooji6usuhqcpxvqnbq.png)

<a name="usage"></a>
## Utilizing the Report
--------------------
Customize the report by selecting the desired time frame -- day, week, month, quarter, or annual -- to suit your analysis needs.

-   **Financial Planning:** Use the report to plan for future cash needs and investments.
-   **Liquidity Management:** Ensure sufficient liquidity is available for day-to-day operations.
-   **Bank Reconciliation:** Assist with the reconciliation process by comparing ledger balances with bank statements.

<a name="notes"></a>
## Notes
---
- All data originates from **Bank Transactions** recorded in Maxima.
- Make sure that transactions are up to date and properly reconciled for the most accurate output.
- Reports are **view-only**—to edit balances or transactions, return to the **Banking** module.


# Overpayments Report

- [Overpayments Report](#overpayments-report)
  - [Overview](#overview)
  - [How Reports Get Their Data](#how-reports-get-their-data)
  - [Prerequisites](#prerequisites)
  - [Computation](#computation)
  - [Columns](#columns)
  - [Edit Guide](#edit-guide)
  - [Export Guide](#export-guide)

---

## Overview

The Overpayments Report tracks all payments received that exceed the invoice amounts. This report is crucial for managing customer accounts, ensuring refunds or adjustments are made accurately, and maintaining customer satisfaction.

---

**How to Access**

1. From the top navigation bar, click **Reports**

![Navigate Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774944551/Maxima/Reports/Inflow/AR%20Aging%20Report/NAVIGATE_REPORT_dlwan1.png)

2. Under **Inflows**, click **Overpayments**

![Navigate to Overpayments Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709628514/Maxima/Reports/Overpayments/Screenshot_2024-03-05_at_4.47.21_PM_cgjjjx.png)

> {info} The **Inflows** menu (Sales Invoices, Service Invoices, Progress Billing Invoices, etc.) is where transactions are *recorded*. The **Reports** menu is where you *view and analyze* those transactions.

---

## How Reports Get Their Data

Think of reports as a **mirror** — they only show what has already been recorded in the system. Reports update **automatically** the moment a transaction is saved. There is no need to click a "Refresh" or "Generate" button.

> {info} **Draft invoices do NOT appear in any report.** Only invoices with the following statuses are included:<br>
> • Sent to Client<br>
> • Approved<br>
> • Partially Collected

> {info} If you don't see data in a report, check the following:<br>
> • Has a payment been saved in Collection History?<br>
> • Does the payment amount exceed the invoice amount?

**Data Sources**

| Source | Description |
|--------|-------------|
| **Collections** | Payments recorded in Collection History where the payment amount exceeds the invoice amount |

---

**Purpose**

Tracks **payments exceeding invoice amounts**.

---

## Prerequisites

Data appears in this report when:
- A payment recorded in **Collection History** exceeds the invoice amount
- The system automatically captures the excess as an overpayment

---

## Computation

- `Overpayment = Payment Received - Invoice Amount Applied`
- Only appears if the result is greater than zero

> {info} **Example:** Invoice: ₱10,000 | Customer pays: ₱12,000. The report shows **₱2,000** as overpayment with status **"Unapplied"** — this can be applied to a future invoice or refunded to the customer.

---

## Columns

| Column | Description |
|--------|-------------|
| **INVOICE ID** | Invoice identifier |
| **CUSTOMER** | Customer name |
| **DATE COLLECTED** | Date payment was received |
| **AMOUNT** | Overpayment amount |
| **STATUS** | Current status of the overpayment (see below) |
| **REMARKS** | Additional notes |
| **ACTIONS** | Edit icon to manage the overpayment |

**Overpayment Status Options:**

| Status | Description |
|--------|-------------|
| **Unapplied** | Credit is available and can be applied to future invoices |
| **Unclaimed** | Overpayment has not yet been claimed or processed |
| **Refund** | Money has been returned to the customer |

![Overpayments Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774967313/Maxima/Reports/Inflow/Overpayments/Overpayments_Table_x1gkxb.png)

---

## Edit Guide

1. Locate the record you want to update in the report

2. Click the **edit icon (✏️)** under the **Actions** column

   ![Overpayments main view](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774967310/Maxima/Reports/Inflow/Overpayments/Overpayments_Edit_Button_wht9gm.png)

3. The **Edit Overpayment Status** panel will appear on the right side of the screen

4. Update the following fields as needed:
   - **Status** — Select the appropriate status from the dropdown (*Unapplied*, *Unclaimed*, or *Refund*)
   - **Remarks** — Enter any additional notes

   ![Edit Overpayment Status modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774967306/Maxima/Reports/Inflow/Overpayments/Overpayments_Edit_modal_khegty.png)

5. Click **Save changes** to apply, or **Close** to cancel

---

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

- Identify credits available for future use
- Manage refunds or adjustments

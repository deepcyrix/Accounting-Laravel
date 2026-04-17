# Payment Listing Report

- [Payment Listing Report](#payment-listing-report)
  - [Overview](#overview)
  - [Accessing the Report](#accessing-the-report)
  - [Report Views](#report-views)
  - [Computation](#computation)
  - [Use Cases](#use-cases)
  - [Actionable Steps](#actionable-steps)
  - [Reporting Features](#reporting-features)
    - [Export Options](#export-options)
  - [Interactive Elements Summary](#interactive-elements-summary)
  - [Troubleshooting](#troubleshooting)
  - [Notes](#notes)

---

<a name="overview"></a>
## Overview

The **Payment Listing Report** provides a detailed list of all payments made to vendors. This report helps businesses track outgoing cash, audit payment history, and reconcile disbursements.

---

<a name="accessing-the-report"></a>
## Accessing the Report

1. From the main dashboard, navigate to the **Reports** tab
2. Select **Payment Listing Report** from the available options

![Payment Listing Report Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965381/Maxima/Reports/Payment%20Listing%20Report/payment-listing-page4.drawio_bhwqc2.png)

---

<a name="report-views"></a>
## Report Views

The Payment Listing Report offers three distinct views:

---

**Consolidated View**

The Consolidated View provides a high-level summary of all payment obligations across the organization, grouped by payment method type.

![Consolidated Payment Listing Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965238/Maxima/Reports/Payment%20Listing%20Report/payment-listing.drawio_i17md2.png)

**Payment Method Categories:**

| Category | Description |
|----------|-------------|
| **Cash Vouchers** | Total amount of cash payments scheduled for each date |
| **Check Vouchers** | Total amount of check payments scheduled for each date |
| **Telex / Wire Transfer** | Total amount of electronic fund transfers scheduled for each date |

**Interactive Features:**

> {info} The amount values in the Consolidated View are **clickable**. Clicking on any total amount will drill down to show the detailed payment requests that make up that total.

**When No Data is Displayed**

If the Consolidated View shows no data or appears empty, this indicates that there are no existing payment vouchers within the selected date range. To populate the report:

1. Navigate to the **Vouchers** section from the main dashboard
2. Create new vouchers
3. Ensure vouchers are properly approved and have valid required payment dates
4. Return to the Payment Listing Report and refresh or adjust the date range to include the voucher dates

> {info} The report pulls data directly from approved vouchers. No data will appear until vouchers are created and approved in the system.

---

**Detailed View**

The Detailed View offers a granular, line-by-line breakdown of each payment request.

![Detailed Payment Listing Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965238/Maxima/Reports/Payment%20Listing%20Report/payment-listing-page2.drawio_ttjr6i.png)

**Columns Included:**

| Column | Description |
|--------|-------------|
| **PRID** | Unique identifier for each payment request. **Clickable** – clicking opens the detailed payment request. |
| **Request Date** | Date when the payment request was created |
| **Vendor** | Name of the vendor |
| **Payment Method** | Cash, Check, or Telex |
| **Required Payment Date** | Date payment is expected to be made |
| **Date Columns** | Amounts scheduled per specific date |
| **GRAND TOTAL** | Total amount of the payment request |

**Interactive Elements:**

| Element | Action |
|---------|--------|
| **PRID** | Click to view complete payment request details |
| **Vendor Name** | Click to filter and show only that vendor's payments |
| **Amount Cells** | Click to view payments scheduled for that specific date |

---

**Per Vendor View**

The Per Vendor View consolidates payment obligations by vendor.

![Per Vendor Payment Listing Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965237/Maxima/Reports/Payment%20Listing%20Report/payment-listing-page2.drawio_x2ddk5.png)

**Columns Included:**

| Column | Description |
|--------|-------------|
| **Vendor Name** | Name of the vendor. **Clickable** – clicking filters to show only this vendor. |
| **PRID** | Payment request identifiers. **Clickable** – clicking opens the detailed request. |
| **Request Date** | Date each payment request was created |
| **Payment Method** | Cash, Check, or Telex |
| **Required Payment Date** | Scheduled payment date |
| **Date Columns** | Amounts scheduled per date |
| **GRAND TOTAL** | Total outstanding payments for the vendor |

---

<a name="computation"></a>
## Computation

- **Total Payments** = Sum of all disbursements

Each entry includes:
- Payment Amount
- Linked Bill (if applicable)

---

<a name="use-cases"></a>
## Use Cases

| Use Case | Description |
|----------|-------------|
| **Track Outgoing Cash** | Monitor all cash disbursements to maintain visibility on cash outflows |
| **Audit Payment History** | Review historical payment records for audit and compliance purposes |
| **Reconcile Disbursements** | Match payments against bank statements and vendor invoices |

---

<a name="actionable-steps"></a>
## Actionable Steps

1. **Review Regularly** – Check the report weekly to stay on top of payment obligations
2. **Drill Down for Details** – Use clickable PRID links and amount totals to investigate specific payments
3. **Create Vouchers** – If the Consolidated View is empty, create vouchers in the Vouchers section to populate the report

---

<a name="reporting-features"></a>
## Reporting Features

### Export Options

| Format | Description |
|--------|-------------|
| **Excel File** | For spreadsheet analysis and reconciliation |
| **PDF File** | For formatted, print-ready reports |

![Export Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965646/Maxima/Reports/Payment%20Listing%20Report/payment-list-page2.drawio_royaqp.png)

**Date Range Filter**

Adjust the date range to review payment schedules for specific periods.

![Date Range Filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774965647/Maxima/Reports/Payment%20Listing%20Report/payment-list.drawio_kge7ra.png)

**View Toggle**

Easily switch between **Consolidated**, **Detailed**, and **Per Vendor** views.

---

<a name="interactive-elements-summary"></a>
## Interactive Elements Summary

| Element | Location | Action |
|---------|----------|--------|
| **Amount Totals** | Consolidated View | Click to drill down to detailed payment requests |
| **PRID** | Detailed View, Per Vendor View | Click to open complete payment request |
| **Vendor Name** | Detailed View, Per Vendor View | Click to filter and show only that vendor's payments |
| **Amount Cells** | Detailed View (date columns) | Click to filter payments for that specific date |

---

<a name="troubleshooting"></a>
## Troubleshooting

| Issue | Solution |
|-------|----------|
| **No data in Consolidated View** | No vouchers exist in the selected date range. Create new vouchers in the Vouchers section. |
| **Date range shows no results** | Expand date range or verify vouchers exist within the period |

---

<a name="notes"></a>
## Notes

- **Data Accuracy**: Ensure all payments are recorded accurately to maintain report integrity
- **Timely Updates**: The report reflects real-time data; changes to payment requests are immediately reflected
- **Empty Report**: If no data appears, create vouchers in the Vouchers section within the selected date range
- **Clickable Elements**: PRID entries, vendor names, and amount totals are interactive for quick navigation

---

> {info} **Need help?** If you don't see data in the report, ensure that vouchers are created, approved, and fall within the selected date range.

# Accounts Payable Aging Report

- [Accounts Payable Aging Report](#accounts-payable-aging-report)
  - [Overview](#overview)
  - [Accessing the Report](#accessing-the-report)
  - [Report Views](#report-views)
  - [Filtering the Report](#filtering-the-report)
  - [Export Options](#export-options)
  - [Use Cases](#use-cases)
  - [Actionable Steps](#actionable-steps)
  - [Interactive Elements Summary](#interactive-elements-summary)
  - [Notes](#notes)
  - [Troubleshooting](#troubleshooting)
  - [Computation Reference](#computation-reference)

---

<a name="overview"></a>
## Overview

The Accounts Payable Aging Report shows outstanding payables grouped by how long they have been unpaid. This report helps businesses monitor unpaid obligations, prioritize vendor payments, and manage cash flow planning.

---

<a name="accessing-the-report"></a>
## Accessing the Report

1. From the main dashboard, navigate to the **Reports** tab
2. Select **AP Aging Report** from the available options

![AP Aging Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774967075/Maxima/Reports/AP%20Aging/aging-Page-10.drawio_dsr6pb.png)

---

<a name="report-views"></a>
## Report Views

The report is divided into two main tabs: **Detailed** and **Per Vendor**. Both views utilize the **Filter** button to refine the data displayed based on specific criteria.

---

**Detailed Tab**

The **Detailed Tab** provides a granular, line-by-line breakdown of every unpaid payment request.

![Detailed AP Aging Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774963588/Maxima/Reports/AP%20Aging/ap-aging_nasfmx.png)

**Key Columns:**

| Column | Description |
|--------|-------------|
| **PR ID** | Unique identifier for the payment request. **Clickable** – clicking opens the original request for review or editing. |
| **Request Date** | Date the payment request was created or submitted. |
| **Vendor** | Name of the vendor or supplier. **Clickable** – clicking filters the report to show only that vendor's payment requests. |
| **Total Amount** | Gross amount of the payment request. |
| **Required Payment Date** | Date the payment is due based on vendor terms or agreed schedule. |
| **Outstanding Amount** | Remaining balance to be paid (Total Amount minus any partial payments made). |
| **Days Outstanding** | Number of days that have passed since the Required Payment Date. |
| **Current** | Amount that is not yet due (Required Payment Date is in the future). |
| **1-30 Days** | Amount that is 1-30 days past the Required Payment Date. |
| **31-60 Days** | Amount that is 31-60 days past the Required Payment Date. |
| **61-90 Days** | Amount that is 61-90 days past the Required Payment Date. |
| **Over 90 Days** | Amount that is more than 90 days past the Required Payment Date. Highest priority for payment. |

**Interactive Features:**
- **PR ID** – Click to view complete payment request details
- **Vendor Name** – Click to filter and show only that vendor's payment requests
- **Aging Bucket Amounts** – Click on any amount in the aging columns to drill down and view the specific payment requests that make up that total

---

**Per Vendor Tab**

The **Per Vendor Tab** aggregates the data from the Detailed view, summarizing total outstanding balances grouped by vendor.

![Per Vendor AP Aging Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774963696/Maxima/Reports/AP%20Aging/vendor_eojelr.png)

**Key Columns:**

| Column | Description |
|--------|-------------|
| **Vendor** | Name of the vendor. **Clickable** – clicking filters the report to show only this vendor's detailed aging. |
| **Current** | Total amount owed to this vendor that is **not yet due**. **Clickable** – clicking shows the detailed payment requests for this aging bucket. |
| **1-30 Days** | Total amount owed that is **1-30 days past** the Required Payment Date. **Clickable** – clicking shows the detailed payment requests for this aging bucket. |
| **31-60 Days** | Total amount owed that is **31-60 days past** the Required Payment Date. **Clickable** – clicking shows the detailed payment requests for this aging bucket. |
| **61-90 Days** | Total amount owed that is **61-90 days past** the Required Payment Date. **Clickable** – clicking shows the detailed payment requests for this aging bucket. |
| **Over 90 Days** | Total amount owed that is **more than 90 days past** the Required Payment Date. **Clickable** – clicking shows the detailed payment requests for this aging bucket. |

**Interactive Features:**
- **Vendor Name** – Click to drill down and view all payment requests for that vendor
- **Aging Bucket Amounts** – Click on any amount to view the specific payment requests that comprise that total

---

**When No Data is Displayed**

If either the Detailed or Per Vendor tab shows no data or appears empty, this indicates that there are no outstanding payment requests within the selected criteria. To populate the report:

1. Navigate to the **Payables** or **Payment Requests** section from the main dashboard
2. Create new payment requests or bills from vendors
3. Ensure payment requests are properly approved and have valid required payment dates
4. Return to the AP Aging Report and refresh or adjust the date range to include the payment request dates

> {info} The AP Aging Report pulls data directly from approved payment requests. No data will appear until payment requests are created and approved in the system.

---

<a name="filtering-the-report"></a>
## Filtering the Report

Both tabs (Detailed and Per Vendor) can be filtered using the **Filter** button located at the top of the report interface.

![Filter Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774964315/Maxima/Reports/AP%20Aging/aging.drawio_stevq0.png)

**Available Filter Criteria**

| Filter | Description |
|--------|-------------|
| **Date Range** | Review historical data or project future aging based on current payment requests |
| **Vendor** | Focus on a single vendor or a subset of vendors |
| **PR Status** | Filter by specific payment request statuses (e.g., Approved, Pending, Submitted) |

> {info} Filters affect both displayed data and exported files. Ensure the correct organization is selected if multi-entity access is enabled.

---

<a name="export-options"></a>
## Export Options

The report can be exported for offline analysis, meetings, or financial reviews.

| Format | Action |
|--------|--------|
| **Excel Export** | Click `Export → Excel` for spreadsheet analysis, pivot tables, and custom reporting |
| **PDF Export** | Click `Export → PDF` for a formatted, print-ready report suitable for printing and sharing |

![Export Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774964593/Maxima/Reports/AP%20Aging/aging-Page-3.drawio_yvo6gg.png)

---

<a name="use-cases"></a>
## Use Cases

| Use Case | Description |
|----------|-------------|
| **Monitor Unpaid Obligations** | Keep a pulse on all outstanding payables to avoid missed payments |
| **Prioritize Vendor Payments** | Use the aging buckets to focus on oldest obligations first |
| **Manage Cash Flow Planning** | Forecast upcoming cash requirements based on current and aging balances |

---

<a name="actionable-steps"></a>
## Actionable Steps

1. **Review Regularly** – Check the report weekly to stay on top of outstanding obligations
2. **Prioritize Payments** – Focus first on the **Over 90 Days** bucket, then work backward
3. **Drill Down for Details** – Use clickable PR IDs, vendor names, and aging bucket amounts to investigate specific payment requests
4. **Create Payment Requests** – If no data appears, create payment requests in the Payables section to populate the report

---

<a name="interactive-elements-summary"></a>
## Interactive Elements Summary

| Element | Location | Action |
|---------|----------|--------|
| **PR ID** | Detailed Tab | Click to open complete payment request |
| **Vendor Name** | Detailed Tab, Per Vendor Tab | Click to filter and show only that vendor's payment requests |
| **Aging Bucket Amounts** | Detailed Tab, Per Vendor Tab | Click to drill down to specific payment requests in that aging bucket |

---

<a name="notes"></a>
## Notes

| Area | Recommendation |
|------|----------------|
| **Accuracy** | Ensure all payments are recorded accurately in Maxima to maintain the integrity of the aging report. |
| **Policy Adherence** | Adhere to your company's payment policies when using the aging report to make decisions regarding vendor accounts. |
| **Regular Monitoring** | Schedule regular reviews of the AP Aging Report to maintain healthy vendor relationships and optimize cash flow. |
| **Empty Report** | If no data appears, create payment requests in the Payables section within the selected date range. |
| **Clickable Elements** | PR IDs, vendor names, and aging bucket amounts are interactive for quick navigation and investigation. |

---

<a name="troubleshooting"></a>
## Troubleshooting

| Issue | Solution |
|-------|----------|
| **No data in report** | No payment requests exist in the selected date range. Create new payment requests in the Payables section. |
| **PR ID not clickable** | Verify viewing permissions with system administrator |
| **Date range shows no results** | Expand date range or verify payment requests exist within the period |
| **Aging buckets not showing** | Ensure payment requests have valid Required Payment Dates |

---

<a name="computation-reference"></a>
## Computation Reference

- **Outstanding Amount** = Bill Amount - Payments Made
- **Days Outstanding** = Current Date - Required Payment Date (or Bill Date, depending on configuration)
- **Aging Buckets** are calculated based on the number of days outstanding:

| Bucket | Days Outstanding |
|--------|------------------|
| **Current** | Days Outstanding ≤ 0 |
| **1-30 Days** | Days Outstanding between 1 and 30 |
| **31-60 Days** | Days Outstanding between 31 and 60 |
| **61-90 Days** | Days Outstanding between 61 and 90 |
| **Over 90 Days** | Days Outstanding > 90 |

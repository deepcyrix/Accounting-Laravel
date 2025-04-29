# Debit Notes

- [Overview](#overview)
- [Creation](#creation)
- [Document Output](#document-output)
- [Status](#status)
- [Approval](#approval)
- [Reflection on the Invoice](#reflection-on-the-invoice)
- [Notes](#notes)

---

<a name="overview"></a>

## Overview
Debit Notes are issued to formally adjust or increase the amount due on an existing invoice. They are typically used when additional charges need to be applied after the original invoice has been sent (e.g., service add-ons, penalties, or corrections).

Only invoices with a status of **Sent to Client** or **Partially Collected** are eligible for Debit Notes.  
> ⚠️ Invoices marked as **Fully Collected** must first have a collection history entry removed before a Debit Note can be added.

---

<a name="creation"></a>

## Creation

To create a new Debit Note:

1. **Click the "Create" button** on the Debit Note listing page.  
   This will open the Debit Note entry form, where users can begin drafting the adjustment.  

   ![Create Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1745912839/Maxima/Inflows/Debit%20Note/Version%201.1/mtmiiqfihvyh3esmx4yd.png)

2. **Fill out the Debit Note form** with the required information:
   - **Customer and Invoice Selection** – Choose the invoice that needs to be adjusted.
   - **Adjustment Type** – Specify the nature of the Debit Note (increase or decrease in value).
   - **Amount** – Enter the value to be adjusted (either added to or deducted from the invoice).
   - **Reason/Remarks** – Provide context (e.g., pricing error, extra service charges, or return of goods).

   **Unfilled Form View**  
   ![Debit Note Form Unfilled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1745908805/Maxima/Inflows/Debit%20Note/Version%201.1/gg1qcyidkwjqnzvofumh.png)

   **Filled Form Example**  
   ![Debit Note Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1745908805/Maxima/Inflows/Debit%20Note/Version%201.1/xwsfs3ftaqd4deyb6qrq.png)

---

### Increase vs Decrease

A Debit Note can reflect either an **increase** or **decrease** in the amount due on the selected invoice:

- **Increase (Additional Charges)**  
  Used when the seller needs to charge more due to overlooked items, adjustments in pricing, or additional services rendered after the original invoice.  
  This **raises the total due** on the invoice.

- **Decrease (Returns or Cancellations)**  
  Used when the buyer requests a return or reduction due to defective goods, overbilling, or canceled items.  
  This **reduces the total due** on the invoice.

> 🔁 The adjustment is reflected directly on the invoice under a "Debit Notes" section, providing a clear summary of the changes for both parties.

---

### Buyer and Seller Context

Debit Notes can be created from either perspective, depending on the business flow:

- **Issued by a Seller**  
  To notify the buyer of additional amounts payable beyond the original invoice. For example, a charge for delayed pickup or late payment fees.

- **Issued by a Buyer**  
  To request a return of funds or a reduction in payable amounts—often due to incorrect or damaged goods, purchase cancellations, or pricing discrepancies.

This flexibility ensures that the Debit Note serves as a standardized financial document to resolve discrepancies and update the financial obligation between parties in a transparent and traceable manner.

<a name="document-output"></a>

## Document Output

Once saved, the Debit Note is generated as an official document with relevant details such as:

- Invoice reference
- Issued amount
- Remarks or reason
- Reference code and date

![Debit Note Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1745909105/Maxima/Inflows/Debit%20Note/Version%201.1/iflwq1w2nj8hdcrqjowl.png)

---

<a name="status"></a>

## Status

Each Debit Note entry is tagged with a status that reflects its current state:

- **Draft** – Created but not finalized
- **Pending Approval** – Awaiting managerial confirmation
- **Approved** – Final and reflected in the invoice

![Debit Notes Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1745909055/Maxima/Inflows/Debit%20Note/Version%201.1/vn3r5bxehtiipqwghvxw.png)

---

<a name="approval"></a>

## Approval

Users with approval rights can validate the Debit Note using the **"Approve"** button. Once approved, the Debit Note becomes active and will be:

- Reflected in the associated invoice
- Included in financial reports and summaries
- Considered in the customer's updated balance

![Debit Note Approve Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1745912057/Maxima/Inflows/Debit%20Note/Version%201.1/v0ibycw5qboqeismjanz.png)

> ⚠️ **Important:**  
> If the associated invoice is already in a **Fully Collected** status, pending Debit Notes cannot be approved.  
> To proceed, the invoice status must first be reversed to **Partially Collected**, typically by removing or adjusting the related collection history.

This safeguard ensures consistency in financial records and prevents discrepancies between collection and adjustment records.


<a name="reflection-on-the-invoice"></a>

## Reflection on the Invoice

Approved Debit Notes automatically update the associated invoice and are reflected under the **"Debit Notes"** section:

- **Debit Increase**: Adds to the invoice total (e.g., additional charges, corrections).
- **Debit Deducted**: Reduces the invoice total (e.g., returns, cancellations).

> ⚠️ **Note:** Only Debit Notes with a status of **Approved** are reflected in the invoice totals.  
> Drafts, pending approvals, or rejected Debit Notes do **not** affect the invoice computation.

This mechanism ensures:
- Accurate running totals on the invoice
- Transparent adjustments for both parties
- A reliable record for audit and reconciliation

![Invoice with Debit Note Values](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1745913318/Maxima/Inflows/Debit%20Note/Version%201.1/ut90vapxgocrxwqbohoz.png)

<a name="notes"></a>

## Notes

- Debit Notes are **non-reversible** after approval. Always verify details before submitting for approval.
- Only authorized users can approve or cancel Debit Notes.
- System audit logs record all Debit Note activities for traceability.


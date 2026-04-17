# Payment Request

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Creation (Invoice Payment, Reimbursement, Disbursement)](#creation-invoice-payment)
- [Creation (Cash Advances)](#creation-cash-advances)
- [Review](#review-process)
- [Approval](#approval-process)
- [Journal Entries](#journal-entries)
- [Process Mode of Payment](#mode-of-payment)
- [Completion](#completion)

---

<a name="overview"></a>
## Overview

A Payment Request is a document signaling the initiation of a payment process. It outlines the details of the payment needed, including the amount, purpose, and recipient. It is generally created following the approval of an expense or purchase and is the first step towards disbursing funds.

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Payment Request**, certain pre-requisites must be fulfilled to ensure that the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every payment request is tied to a recognized entity.
- **Project**: A project must also be created and available for selection. Each payment request should be associated with a project for proper tracking and reporting.

Without these, the fields for **Vendor** and **Project** will not appear in the Payment Request form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.
- **[Click Here](/{{route}}/{{version}}/masterlists/projects)** to view the full manual for **Project** creation.

---

### Transaction-Specific Requirements
- For **Cash Advance** and **Project Cash Advance** transaction types, the entries must already be in **Approved** or **Pending Liquidation** status before they appear in the Payment Request selection dropdown.
  
This prevents users from requesting payments tied to unvalidated or incomplete advances.

---

### Example of a Completed Payment Request
The image below shows a **sample completed Payment Request** document, which includes both the main request details and the associated voucher:

![Payment Request Sample full Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772716444/Maxima/Outflows/Payment%20Request/Version%201.2/payment-req-full_eoougj.png)


This serves as a reference of how all pre-requisite data (Vendor, Project, and Valid Transaction Types) work together to produce a finalized Payment Request ready for processing.

---

<a name="workflow"></a>
## Workflow of Payment Request

- **Create**: Initiate a Payment Request with relevant details.
- **Review**: Assign reviewer to check the request.
- **Approve**: Obtain necessary signatory approvals to validate the payment.
- **Process Mode of Payment**: Execute the approved payment through the designated mode of payment.
- **Close**: Mark the Payment Request as closed upon completion of the transaction.

---

<a name="creating-payment-request"></a>
## Creating Payment Request

From the 'Outflows' menu, select 'Payment Requests' and click on the 'New' button to start a new form.

![Payment Request Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772722154/Maxima/Outflows/Payment%20Request/Version%201.2/new-payment-req_fmqlzz.png)

When creating a Payment Request in Maxima, there are **two types of forms** depending on the selected **Type of Request**:

- **Invoice Payment / Reimbursement / Disbursement Request** – requires manual entry of breakdowns and expense details.
- **Cash Advances / Project Cash Advances** – auto-fills breakdowns and purposes based on a previously created Cash Advance / Project Cash Advance that is pending liquidation.
  
---

<a name="creation-invoice-payment"></a>
## Create Payment Request (Invoice Payment, Reimbursement, Disbursement)
---

For **Invoice Payment** , **Reimbursement**, or **Disbursement**, you are required to manually fill in all relevant fields. These types require you to provide a **detailed breakdown** of the expenses involved.

### Required Fields:

- **Requested By** – Input the name of the one who requested the fund.
- **Request Date** – Select the date the request is being filed.
- **Purpose of Request** – Clearly explain why the payment is being requested.
- **Payment Required Date** – Enter the date by which the payment is needed.
- **Payee Name** – Specify the recipient (individual or company) of the payment.
- **Expense Description and Breakdown** – Detailed expenses.  
  > 📎 *Note: Later in the process, you will also be required to upload a file or provide a document link as supporting document.*

![Invoice Payment Type Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772722393/Maxima/Outflows/Payment%20Request/Version%201.2/create-payment-req_gtoswu.png)
---

<a name="creation-cash-advances"></a>
## Create Payment Request (Cash Advances)

When selecting **Cash Advance** or **Project Cash Advance** as the type of request, the system will automatically populate the **breakdown and purpose** fields based on the selected **Cash Advance record**.

> The Cash Advance dropdown will only show options that have a **Pending Liquidation** status.

This automation streamlines the process and ensures consistency between the Cash Advance request and the Payment Request.

📎 *Need to create a new Cash Advance first?*  
[Click here](/{{route}}/{{version}}/outflows/cash-advances) to learn how to create a **Cash Advance**.

![Cash Advances Type Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772722545/Maxima/Outflows/Payment%20Request/Version%201.2/cash-advance-form_oeq4g2.png)


---

<a name="atc-code-requirement"></a>
## ATC Code Requirement for Payment Requests

When creating a **Payment Request**, you will encounter an option labeled **"With BIR Form 2307"**.

### How it works:

1. **Select Yes or No**
   - If you select **No**, you can proceed without any tax withholding information.
   - If you select **Yes**, additional fields will appear for you to complete.

2. **When Yes is selected:**
   - A dropdown menu for **ATC Code** will appear where you can choose from various options such as:
     - `WI010: 5%`
     - `WI011: 10%`
     - `WC011: 15%`
     - `WI020: 5%`
     - `WI021: 10%` and more...
   
   - You must select the appropriate ATC code that matches your transaction type.

This ensures proper tax classification and compliance for Expanded Withholding Tax (EWT).

### 📸 Example:

![Payment Request EWT Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773729311/Maxima/Outflows/Payment%20Request/Version%201.2/atc_jnrun2.png)

> **Note:** If you attempt to proceed without selecting or completing the ATC Code pop-up, the system will prevent submission and prompt you to complete the required fields.


---

### Optional Step: Edit Signatories (If Necessary)

In the 'Review & Approval Workflow' at the bottom:

- Click 'Edit Signatories' to add or modify the signatories for the Payment Request.
- Specify the signatory roles, select names, and positions as needed.
- Click 'Done' to save changes or 'Cancel' to exit without saving.

---

### Finalization and Submission

After saving, the request will appear in the **Payment Requests** dashboard.

- If the status is set to **Draft**, the request can still be **edited** by returning to the form.
- This allows you to update most fields such as payee name, purpose, breakdown, or supporting documents.

>{warning} While the request is still in **Draft**, you can edit its details — **but the Type of Request (Invoice Payment, Reimbursement, Cash Advance, or Disbursement Request) cannot be changed** once initially set.  
> Choose the correct request type carefully before saving the form for the first time.

Once "Approved" condition for editing the payment request is only not allowed if the Status is Approved and beyond

---
### Pre-requisite for Review and Approval

For **Invoice Payment**, **Reimbursement**, and **Disbursement Request** types, each breakdown item must have an attached **source document** before the request can be reviewed.

You can either:
- **Upload a PDF file**, or  
- **Paste a document link (URL)**  

This is **required per item**, ensuring that all supporting documentation is available before moving forward.

---

### How to Upload or Link a Document

To attach a file or link:

1. **Click the Edit (Pencil) icon** next to the breakdown item you want to update.

    ![Form PRF Attachments Edit](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754275560/Maxima/Outflows/Payment%20Request/Version%201.1/Screenshot_2025-08-04_at_10.45.25_ncijhs.png)

2. Upload the file **or** paste the document URL in the appropriate input.

    >{info} **Note:** If uploading a file, wait for the **"uploading..."** indicator to finish before saving. Do not click save while it's still uploading.

3. Click the **Save** button to finalize the attachment.

    >{info} **Note:** Attachments must be saved **one-by-one** per breakdown item.

    ![Form PRF Attachments Save](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754275705/Maxima/Outflows/Payment%20Request/Version%201.1/Screenshot_2025-08-04_at_10.47.50_axz4em.png)

---

Once **all required items** have uploaded or linked documents, the request becomes **eligible to be set for review**.

To proceed:

- Click the **"Set for Review"** button to move the request into the review workflow.

 ![For Review](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772723197/Maxima/Outflows/Payment%20Request/Version%201.2/set-for-review.drawio_vkyngl.png)


---
<a name="review-process"></a>
## Review Process

Before a Payment Request can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a **notification** (email and/or in-system) that they have been assigned to review a Payment Request.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document or transaction. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.


### Step-by-Step: Complete Review Flow

1. **Creator submits** Payment Request (status: Draft → For Review)
    ![For Review](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772723509/Maxima/Outflows/Payment%20Request/Version%201.2/add-reviewer.drawio_ne2eiw.png)
   
2. **Select Reviewer** 
    ![Select Reviewer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772724244/Maxima/Outflows/Payment%20Request/Version%201.2/select-reviewer.drawio_wk15fe.png)
 
3. **Reviewer receives notification**: "You have been assigned to review Payment Request #PR260305..."

4. **Reviewer opens document** and chooses an action:
    ![Review Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772724398/Maxima/Outflows/Payment%20Request/Version%201.2/document_review_form_dttnwl.png)


### Important Notes

> {info} The Payment Request will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---

<a name="approval-process"></a>
## Approval of Payment Request

After the Payment Request has been **reviewed**, the next step is to obtain the necessary approvals to proceed with the payment.

---



### Approval Permissions

1. **Authorized Roles**:  
   - If the **Account's Role** includes the permission as `Approver` of Payment Requests, the user will have access to the **Mark as Approved** button.  
   - Clicking this button will immediately approve the document and proceed to the next step in the payment process.   
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772724614/Maxima/Outflows/Payment%20Request/Version%201.2/mark-as-approve.drawio_c0t9cy.png)

2. **Pending Approval**:  
   - If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user with the necessary permissions.  

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability within the approval process.
    ![Approved](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772724796/Maxima/Outflows/Payment%20Request/Version%201.2/approve_mfdewx.png)

---

<a name="journal-entries"></a>
## Journal Entries

Journal entries are automatically generated when a Payment Request is processed, but you can also view and manage them from the Payment Request details page. This feature is typically used by accounting personnel for financial tracking and audit purposes.

### What are Journal Entries?

Journal entries are accounting records that track:
- Debits and credits for each transaction
- Which accounts are affected by the payment
- Financial impact on the company's books

### Viewing Journal Entries

1. Open a Payment Request with **Approved** or **Closed** status.
2. Look for the **Journal Entries** section at the top of the page, which shows the current status of journal entries.

   ![Journal Entries Status Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772724973/Maxima/Outflows/Payment%20Request/Version%201.2/manage-journal-entry_not_existing_-Page-3.drawio_gif90f.png)


3. The **Create Journal Entry** form will appear. Fill in the following details:

   - **Description** – Clear explanation of the journal entry (e.g., "Adjustment for payment variance")
   - **Date** – Effective date of the journal entry
   - **Account** – Select the appropriate account from the dropdown menu
   - **Vendor** – Vendor name (auto-populated from Payment Request)
   - **Debit** – Enter the debit amount for each line
   - **Credit** – Enter the credit amount for each line

   ![Create Journal Entry Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772725059/Maxima/Outflows/Payment%20Request/Version%201.2/create-journal-entry_FORM_not_existing_-Page-5.drawio_jpb5y2.png)

4. The system will automatically calculate the **Total** debits and credits at the bottom.

### Important Rules for Journal Entries

> ⚠️ **Critical Rule:** **Debits and credits must always balance.** This means total debits must equal total credits. If they don't balance, you cannot save the journal entry.

---

<a name="mode-of-payment"></a>
## Processing the Mode of Payment

After the Payment Request is approved, the next step is to process the mode of payment through the creation of the appropriate voucher document. 

Currently the **Payment Request** won't proceed until the Voucher is **Closed** Status.

![PRF Status Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529891/Maxima/Outflows/Payment%20Request/Screenshot_2024-03-04_at_1.24.11_PM_ghmapg.png)

Here's how you can navigate this process:

1. **Create a Voucher**:

   Based on the selected mode of payment, create the corresponding voucher:
   - If **Check Payment** is selected, click on the 'New Check Voucher'
   - If **Cash Payment** is selected, click on the 'New Cash Voucher'
   - If **Petty Cash Voucher** is selected, click on the 'New Petty Cash Voucher'
   - If **Telex Voucher** is selected, click on the 'New Telex Voucher'
   - If **Disbursement Voucher** is selected, click on the 'New Disbursement Voucher'

   This step is essential to ensure that the payment method aligns with the company's financial management procedures and the preferences indicated in the Payment Request.

2. **Voucher Approval**:
    
   - Just like the Payment Request, **each Voucher requires approval**. After creating the voucher, printing the document, and securing the necessary physical signatures, proceed to **scan and upload** the signed copy back into the system.
    
   - The system allows you to **attach multiple vouchers** to a single Payment Request if needed — for example, when the payment is split across different modes or sources. However, the **combined total of all attached vouchers must not exceed the original requested amount**.

   - This flexibility supports partial disbursements or staggered payments, while maintaining control over overpayment.

   ![Example PRF Multi Vouchers](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772725719/Maxima/Outflows/Payment%20Request/Version%201.2/related-cash-voucher.drawio_ph9dxc.png)

---

3. **Closing the Voucher**:
    
   - Once a voucher is approved and the payment has been processed, it must be updated to **`Closed` status** in the system. This indicates that the payment has been fully executed and finalized.

   - **A Payment Request will remain pending until all its associated vouchers are marked as `Closed`.** This is a required step for financial tracking and reporting accuracy.

   - In some cases, **a variance may occur** between the approved amount and the actual released amount (e.g., due to rounding, bank charges, or manual adjustments). The system allows you to **close vouchers even with a small variance**, as long as the payment is properly documented.

   ![Example of PRF with Variance](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754287807/Maxima/Outflows/Payment%20Request/Version%201.1/Screenshot_2025-08-04_at_14.08.05_bkwgnu.png)

   > ⚠️ **Note:** Any variance from the original request should be properly explained or annotated during voucher processing to ensure audit clarity.

> {info} Note: You may refer to the guidance panel on the right side of the screen. This panel details the subsequent actions, such as creation of new vouchers or uploading of signed documents. It also displays a checklist for required documents and actions. This panel serves as a quick reference to guide you through the completion of the process.

---

<a name="completion"></a>
## Completion: Close Payment Request

1. After the associated voucher is closed, return to the Payment Request to close it and complete the payment process.
2. This closure formally concludes the transaction in Maxima and will be reflected into the financial records.

![Payment Request Closed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529915/Maxima/Outflows/Payment%20Request/Screenshot_2024-03-01_at_5.25.00_PM_wvojhk.png)

---

<a name="notes"></a>
## Notes

- Once a Payment Request is set to **"Closed"**, the process is considered complete, and the request is officially closed.
- Throughout the process, ensure that all data entered is accurate to avoid any discrepancies.
- If there are supporting documents needed to be associated with the entry, there's a button for multiple uploads.
- A document activity portion is also available to track document progress and status changes.


# Payment Request

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Creation (Invoice Payment, Reimbursement)](#creation-invoice-payment)
- [Creation (Cash Advances)](#creation-cash-advances)
- [Approval](#approval)
- [Process Mode of Payment](#mode-of-payment)
- [Completion](#completion)

<a name="overview"></a>
## Overview
----

A Payment Request is a document signaling the initiation of a payment process. It outlines the details of the payment needed, including the amount, purpose, and recipient. A Payment Request is generally created following the approval of an expense or purchase and is the first step towards disbursing funds.

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting
---

Before creating a **Payment Request**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every payment request is tied to a recognized entity.
- **Project**: A project must also be created and available for selection. Each payment request should be associated with a project for proper tracking and reporting.

Without these, the fields for **Vendor** and **Project** will not appear in the Payment Request form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.
- **[Click Here](/{{route}}/{{version}}/masterlists/projects)** to view the full manual for **Project** creation.

---

### Transaction-Specific Requirements
- For **Cash Advance** and **Project Cash Advance** transaction types,  
  the entries must already be in **Approved** or **Pending Liquidation** status before they appear in the Payment Request selection dropdown.
  
This prevents users from requesting payments tied to unvalidated or incomplete advances.

---

### Example of a Completed Payment Request
The image below shows a **sample completed Payment Request** document, which includes both the main request details and the associated voucher:

![Payment Request Sample full Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758355331/Maxima/Outflows/Payment%20Request/Version%201.1/FireShot_Capture_057_-_Payment_Request_Details_-_Maxima_-_maxima.test_i0qjea.png)

This serves as a reference of how all prerequisite data (Vendor, Project, and valid transaction types) work together to produce a finalized Payment Request ready for processing.



<a name="workflow"></a>
## Workflow of Payment Request
----

-   **Create**: Initiate a Payment Request with relevant details.
-   **Approve**: Obtain necessary signatory approvals to validate the payment.
-   **Process Mode of Payment**: Execute the approved payment through the designated mode of payment.
-   **Close**: Mark the Payment Request as closed upon completion of the transaction.


![Payment Request Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709194761/Maxima/Workflows/PaymentRequest_vwxxcu.png)

This workflow provides a high-level overview of managing payment disbursements within Maxima, ensuring organized financial operations.

## Creating Payment Request
----

From the 'Outflows' menu, select 'Payment Requests' and click on the 'New' button to start a new form.

![Payment Request Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709528599/Maxima/Outflows/Payment%20Request/Screenshot_2024-03-04_at_1.02.24_PM_mv5m2i.png)


When creating a Payment Request in Maxima, there are **two types of forms** depending on the selected **Type of Request**:

- **Invoice Payment / Reimbursement** – requires manual entry of breakdowns and expense details.
- **Cash Advances** – auto-fills breakdowns and purposes based on a previously created Cash Advance that is pending liquidation.

---

<a name="creation-invoice-payment"></a>
## Create Payment Request (Invoice Payment, Reimbursement)
---

For **Invoice Payment** or **Reimbursement**, you are required to manually fill in all relevant fields. These types require you to provide a **detailed breakdown** of the expenses involved.

### Required Fields:

- **Requested By** – Input the name of the requester.
- **Request Date** – Select the date the request is being filed.
- **Purpose of Request** – Clearly explain why the payment is being requested.
- **Payment Required Date** – Enter the date by which the payment is needed.
- **Payee Name** – Specify the recipient (individual or company) of the payment.
- **Expense Description and Breakdown** – Detail the expenses included.  
  > 📎 *Note: Later in the process, you will also be required to upload a file or provide a document link for supporting proof.*

![Invoice Payment Type Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754044924/Maxima/Outflows/Payment%20Request/Version%201.1/FireShot_Capture_046_-_New_Payment_Request_-_Maxima_-_maxima.test_a1tile.png)

---

<a name="creation-cash-advances"></a>
## Create Payment Request (Cash Advances)
---

When selecting **Cash Advance** as the type of request, the system will automatically populate the **breakdown and purpose** fields based on the selected **Cash Advance record**.

>  The Cash Advance dropdown will only show options that have a **Pending Liquidation** status.

This automation streamlines the process and ensures consistency between the Cash Advance request and the Payment Request.

📎 *Need to create a new Cash Advance first?*  
[Click here](/{{route}}/{{version}}/outflows/cash-advances) to learn how to create a **Cash Advance**.

![Cash Advances Type Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754044937/Maxima/Outflows/Payment%20Request/Version%201.1/FireShot_Capture_047_-_New_Payment_Request_-_Maxima_-_maxima.test_fz8krd.png)

&nbsp;

## ATC Code Requirement for Payment Requests

When creating a **Payment Request**, you will encounter an option labeled **"With BIR Form 2307"**.

### ✅ What happens when you click "Yes":

- A **popup window** will appear.
- You are **required** to select an **ATC Code** from the list.
- You must **fill in all required fields** in the popup before you can proceed.

This ensures proper tax classification and compliance for Expanded Withholding Tax (EWT).

### 📸 Example:

![Payment Request EWT Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1745901814/Maxima/Outflows/Payment%20Request/Version%201.1/gdgxahuc3hyrrpzwo7xu.png)

> **Note:** If you attempt to proceed without selecting or completing the ATC Code popup, the system will prevent submission and prompt you to complete the required fields.


&nbsp; 
#### Optional Step: Edit Signatories (If Necessary)

In the 'Admin Section' at the bottom:

-   Click 'Edit Signatories' to add or modify the signatories for the Payment Request.
-   Specify the signatory roles, select names, and positions as needed.
-   Click 'Done' to save changes or 'Cancel' to exit without saving.


&nbsp; 

Finalization and Submission

After saving, the request will appear in the **Payment Requests** dashboard.

- If the status is **Draft**, the request can still be **edited** by returning to the form.
- This allows you to update most fields such as payee name, purpose, breakdown, or supporting documents.

>{warning} While the request is still in **Draft**, you can edit its details — **but the Type of Request (Invoice Payment, Reimbursement, or Cash Advance) cannot be changed** once initially set.  
> Choose the correct request type carefully before saving the form for the first time.

Once the request is finalized and saved for **printing**, **no further edits are allowed**. This ensures the **integrity of the payment information** as it proceeds through the **approval workflow**.

<a name="approval"></a>
## Approval of Payment Request
---

After creating a Payment Request, the next step is to obtain the necessary approvals to proceed with the payment. Here's how you can manage the approval process in Maxima.

---

### Pre-requisite for Approval

For **Invoice Payment** and **Reimbursement** request types, each breakdown item must have an attached **proof document** before the request can be approved.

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

Once **all required items** have uploaded or linked documents, the request becomes **eligible to be set for approval**.

To proceed:

- Click the **"Set for Approval"** button to move the request into the approval workflow.

![Set for Approval button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754276697/Maxima/Outflows/Payment%20Request/Version%201.1/Screenshot_2025-08-04_at_11.04.24_nzxqco.png)

> {warning} **Reminder:** Ensure every details is correct **before** clicking this button. Once it is set **For Approval** it is no longer eligible for edit.


### Approval Permissions
- If the **Account's Role** includes the permission to **Approver** Payment Requests, the user will have access to the **Mark as Approved** button.  
  - Clicking this button will immediately approve the document and proceed to the next step in the payment process.  

- If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user with the necessary permissions.  
  - In this case, the document will remain in a pending state until it is approved by a higher-ranking user or someone with the appropriate role.


<a name="approval"></a>
## Approval of Payment Request
---
After creating a Payment Request, the next step is to obtain the necessary approvals to proceed with the payment. Here's how you can manage the approval process in Maxima:

### Key Points

1. **Authorized Roles**:  
   - Only accounts with roles that include the `Approver` permission can approve Payment Requests.  
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736860704/Maxima/Outflows/Payment%20Request/Version%201.1/un2lfiqrgcruuymcbfd0.png)

2. **Pending Approval**:  
   - If the current user lacks approval permissions, the system will display the document as pending until it is reviewed and approved by a qualified user.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736860921/Maxima/Outflows/Payment%20Request/Version%201.1/snjugkm6yfygvbmkspfv.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability within the approval process.

By following this structured workflow, Maxima ensures that payment approvals are handled securely and by the appropriate personnel.

&nbsp; 

<a name="mode-of-payment"></a>
## Processing the Mode of Payment
---
After the Payment Request is approved, the next step is to process the mode of payment through the creation of the appropriate voucher document. 

Currently the **Payment Request** won't proceed until the Voucher is **Closed** Status
![PRF Status Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529891/Maxima/Outflows/Payment%20Request/Screenshot_2024-03-04_at_1.24.11_PM_ghmapg.png)

Here's how you can navigate this process:

1.  **Create a Voucher**:

    -   Based on the selected mode of payment, create the corresponding voucher. For example:
        -   If 'Check Payment' is selected, click on the 'New Check Voucher'.
        -   If 'Petty Cash Payment' is selected, click on the 'New Check Voucher'.
        -   If 'Telex Payment' is selected, click on the 'New Telex Voucher'.
        -   If 'Cash Payment' is selected, click on the 'New Cash Voucher'.
        -   If 'Disbursement Voucher' is selected, click on the 'New Disbursement Voucher'.

    -   This step is essential to ensure that the payment method aligns with the company's financial management procedures and the preferences indicated in the Payment Request.

2.  **Voucher Approval**:
    
    -   Just like the Payment Request, **each Voucher requires approval**. After creating the voucher, print the document, secure the necessary physical signatures, and then **scan and upload** the signed copy back into the system.
    
    -   The system allows you to **attach multiple vouchers** to a single Payment Request if needed — for example, when the payment is split across different modes or sources. However, the **combined total of all attached vouchers must not exceed** the original **requested amount**.

    -   This flexibility supports partial disbursements or staggered payments, while maintaining control over overpayment.

    ![Example PRF Multi Vouchers](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754287807/Maxima/Outflows/Payment%20Request/Version%201.1/Screenshot_2025-08-04_at_14.09.30_l9jgci.png)

---

3.  **Close the Voucher**:
    
    -   Once a voucher is approved and the payment has been processed, it must be updated to **`Closed` status** in the system. This indicates that the payment has been fully executed and finalized.

    -   **A Payment Request will remain pending until all its associated vouchers are marked as `Closed`.** This is a required step for financial tracking and reporting accuracy.

    -   In some cases, **a variance may occur** between the approved amount and the actual released amount (e.g., due to rounding, bank charges, or manual adjustments). The system allows you to **close vouchers even with a small variance**, as long as the payment is properly documented.

    ![Example of PRF with Variance](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754287807/Maxima/Outflows/Payment%20Request/Version%201.1/Screenshot_2025-08-04_at_14.08.05_bkwgnu.png)

    > ⚠️ **Note:** Any variance from the original request should be properly explained or annotated during voucher processing to ensure audit clarity.


> {info} Note: You may refer to the guidance panel on the right side of the screen. This panel details the subsequent actions, such as the creation of new vouchers or the uploading of signed documents. It also displays a checklist for required documents and actions. This panel serves as a quick reference to guide you through the completion of the process.


<a name="completion"></a>

## Completion: Close Payment Request
---
1.  After the associated voucher is closed, return to the Payment Request and close it to complete the payment process.
2.  This closure formally concludes the transaction in Maxima, and the financial records will reflect the completed payment.

![Payment Request Closed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529915/Maxima/Outflows/Payment%20Request/Screenshot_2024-03-01_at_5.25.00_PM_wvojhk.png)

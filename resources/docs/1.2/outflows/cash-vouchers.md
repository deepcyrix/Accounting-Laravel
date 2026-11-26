# Cash Vouchers

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Cash Voucher](#create-cash-voucher)
- [Review Process](#review-process)
- [Approval of Cash Voucher](#approval-of-cash-voucher)
- [Link Payment Request](#link-payment-request)
- [Journal Entries](#journal-entries)
- [Close Cash Voucher](#close-cash-voucher)
- [Completion](#completion)

---

<a name="overview"></a>
## Overview

A Cash Voucher serves as a documented authorization for cash disbursements related to various operational expenses. It's a crucial tool for managing cash expenses, ensuring that every cash outflow is recorded, justified, and approved. This process promotes financial accountability and precise tracking of cash-based transactions within the organization.

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Cash Voucher**, certain pre-requisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every cash voucher is tied to a recognized entity.

Without these, **Vendor** fields will not appear in the Cash Voucher form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.

![Cash Voucher Sample full output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795604670/Maxima/Outflows/Cash%20Voucher/Version%201.2/41f12a02-03d0-4e60-9559-1cc0fb974b9c.png)

The example above shows a **Cash Voucher** with the following key points:
- It is **linked to a Payment Request**, ensuring that disbursement is properly authorized and traceable.  
- The **total amount of the Cash Voucher cannot exceed** the total amount specified in the associated Payment Request, enforcing strict financial control.  
- This linkage guarantees that funds released through the voucher shall remain within the approved request, preventing overspending.

---

<a name="workflow"></a>
## Workflow of Cash Voucher

- **Create Cash Voucher**: Initiate the creation of a Cash Voucher by detailing the expense, the amount to be disbursed, and the recipient of the funds.
- **Review**: Assign reviewer to check the request.
- **Approve Cash Voucher**: Submit the Cash Voucher for approval to authorized personnel.
- **Link Payment Request**: Upon approval of the Cash Voucher, link it to an approved Payment Request.
- **Journal Entries**: Automatic accounting entries are generated.
- **Close Cash Voucher**: Mark the Cash Voucher as closed once payment is processed.
- **Close Payment Request**: Finalize the entire transaction.

---

<a name="create-cash-voucher"></a>
## Create Cash Voucher

### Step 1: Starting a New Cash Voucher
- Navigate to the **'Cash Vouchers'** section under **'Outflows'** menu.
  
  ![Cash Voucher Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709263714/Maxima/Outflows/Cash%20Voucher/Screenshot_2024-03-01_at_11.27.20_AM_dwnpdp.png)

- Click on **'+ New'** to begin a new entry.

### Step 2: Filling Out Voucher Details
- **Paid to**: Choose the vendor or person receiving the payment. If they're not listed, use the provided link to add a new vendor.
- **Address**: Fill in the address of the payee.
- **Particulars**: Describe the nature of the transaction.

### Step 3: Adding Transaction Items
- Click on **'Add Item'** to input details of the payment:
  
  ![Cash Voucher Item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795601884/Maxima/Outflows/Cash%20Voucher/Version%201.2/4f0412d3-97da-4397-aef8-26a192c79405.png)
  
  - Enter the nature of the expense under **'Particulars'**.
   - Select an **ATC code** for each invoice item, if applicable. Each item may have a different ATC code or may be left without one.
  - **EWT (Expanded Withholding Tax)** is automatically calculated per item based on the ATC code and taxable base.
  - Specify the amount paid out.
  
  ![Cash Voucher Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795602238/Maxima/Outflows/Cash%20Voucher/Version%201.2/c8d399a8-b50a-4b07-b4ac-414d9db6cd34.png)

  ### Entering Negative Amounts
  - Under **Amount**, enter the amount for each transaction item.
  - To record a deduction or adjustment, **enter a negative value (e.g., -5,000.00)**.

    ![Input Negative Amount](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795602499/Maxima/Outflows/Cash%20Voucher/Version%201.2/824672db-14d6-40ad-bd60-53bba0f42d65.png)

  - **Verify** that the Total is automatically recalculated to reflect the deduction.

    ![Verify Total](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795602605/Maxima/Outflows/Cash%20Voucher/Version%201.2/0bf9f5f4-b87d-43ea-93d4-6422c0504216.png)

### Step 4: Saving the Voucher
- **Save as Draft**: If the voucher isn't ready for final submission, click **'Save as Draft'**. This allows for modifications later

  ![Save as Draft Cash Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773131892/Maxima/Outflows/Cash%20Voucher/Version%201.2/save_as_draft_ncsksh.png)

- **Set for Review**: Once all details are finalized, click **'Set for Review'** to move the request into the review workflow.
 
  ![Set for Review Cash Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773132069/Maxima/Outflows/Cash%20Voucher/Version%201.2/set_for_review_cash_vouch_qkibfr.png)
---

<a name="review-process"></a>
## Review Process

Before a Cash Voucher can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a notification (email and/or in-system) that they have been assigned to review a Cash Voucher.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.

### Step-by-Step: Complete Review Flow

1. **Creator submits** Cash Voucher for review (status: Draft → For Review)

   ![For Review Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773132148/Maxima/Outflows/Cash%20Voucher/Version%201.2/review_to5znl.png)


2. **Select Reviewer**

   ![Select Reviewer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773132190/Maxima/Outflows/Cash%20Voucher/Version%201.2/select-reviewer.drawio_khnwpm.png)


3. **Reviewer receives notification**: "You have been assigned to review Cash Voucher #CV..."

4. **Reviewer opens document** and chooses an action:

   ![Review Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773132292/Maxima/Outflows/Cash%20Voucher/Version%201.2/document_review_form_kxk1iy.png)
   

### Important Notes

> {info} The Cash Voucher will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---

<a name="approval-of-cash-voucher"></a>
## Approval of Cash Voucher

After the Cash Voucher has been **reviewed**, the next step is to obtain the necessary approvals to proceed.

### Approval Permissions

1. **Authorized Roles**: 
   - If the **Account's Role** includes the permission as **Approver** of Cash Vouchers, the user will have access to the **Mark as Approved** button.  
   - Clicking this button will immediately approve the document and proceed to the next step.   
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773132665/Maxima/Outflows/Cash%20Voucher/Version%201.2/mark_as_app_wl8i2z.png)

2. **Pending Approval**:  
   - If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user.  
   - The system will display the document as pending until approved.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773132630/Maxima/Outflows/Cash%20Voucher/Version%201.2/no_access_sn2edx.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability.

Once approved, the status changes to **"Approved"** and the Cash Voucher is ready for linking to a Payment Request.
![Ready for Link](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792658453/Maxima/Outflows/Cash%20Voucher/c010591f-b970-4f13-a4e1-d63db6c2f481.png)

---

<a name="link-payment-request"></a>
## Link Payment Request

> {info} This process is applicable if the Cash Voucher is created first before the Payment Request. If you created the Payment Request first, the voucher is automatically linked.

### Two Approaches:

#### A. Cash Voucher First (Manual Link)

1. Upon approval of the Cash Voucher, the button to link a Payment Request will appear.
2. Click **`+ Link`** button at the right side panel.
  
   ![Link Payment Request Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773131015/Maxima/Outflows/Cash%20Voucher/Version%201.2/link_bal56j.png)

3. A pop-up will appear where you can select a Payment Request.
   
   ![Link Payment Request Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773131084/Maxima/Outflows/Cash%20Voucher/Version%201.2/link-pop-up_rqevnx.png)

4. The Payment Request will only show in the options if:
   - Status is **"Approved"**
   - Has **remaining amount** to be vouchered
   
   ![Link Payment Request Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773131134/Maxima/Outflows/Cash%20Voucher/Version%201.2/link_choices_jxntqr.png)

5. After selecting a Payment Request, click the **`Link`** button.

#### B. Payment Request First (Auto Link)

If you created the Payment Request first:

1. Navigate to the approved Payment Request.
2. Click the **`New Cash Voucher`** button on the right side panel.
3. The system will automatically:
   - Create a new Cash Voucher
   - Fill out the breakdown items and amounts
   - Link the Payment Request to the Cash Voucher

For complete instructions on creating and managing Payment Requests, please refer to the **[Payment Request Documentation](/{{route}}/{{version}}/outflows/payment-requests)**.

---

<a name="journal-entries"></a>
## Journal Entries

Journal entries are automatically generated when a Cash Voucher is processed, but you can also view and manage them from the Cash Voucher details page. This feature is typically used by accounting personnel for financial tracking and audit purposes.

### What are Journal Entries?

Journal entries are accounting records that track:
- Debits and credits for each transaction
- Which accounts are affected by the payment
- Financial impact on the company's books

### Viewing Journal Entries

1. Open a **Cash Voucher** with **Approved** or **Closed** status.
2. Look for the **Journal Entries** section at the top of the page, which shows the current status of journal entries.

   ![Journal Entries Status Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792658637/Maxima/Outflows/Cash%20Voucher/b54afa4a-ed71-4746-8403-b402588898f9.png)


3. The **Create Journal Entry** form will appear. Fill in the following details:

   - **Description** – Clear explanation of the journal entry (e.g., "Adjustment for payment variance")
   - **Date** – Effective date of the journal entry
   - **Account** – Select the appropriate account from the dropdown menu
   - **Vendor** – Vendor name (auto-populated from Payment Request)
   - **Debit** – Enter the debit amount for each line
   - **Credit** – Enter the credit amount for each line

   ![Create Journal Entry Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792658857/Maxima/Outflows/Cash%20Voucher/5b4eda76-85ce-4665-9043-ab4793da35dc.png)

4. The system will automatically calculate the **Total** debits and credits at the bottom.

### Important Rules for Journal Entries

> ⚠️ **Critical Rule:** **Debits and credits must always balance.** This means total debits must equal total credits. If they don't balance, you cannot save the journal entry.

---

<a name="close-cash-voucher"></a>
## Close Cash Voucher

After the Payment Request associated with the Cash Voucher is processed:

1. Return to the associated Cash Voucher by clicking the link from the Related Cash Voucher section.
2. Verify that all transactions and approvals are properly documented and completed.
3. Click on the **'Close Status'** to indicate that the financial transaction related to this voucher has been settled.

![Cash Voucher Closed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709264333/Maxima/Outflows/Cash%20Voucher/Screenshot_2024-03-01_at_11.06.17_AM_t7mn1i.png)

---

<a name="completion"></a>
## Completion: Close Payment Request

1. After the cash voucher is closed, return to the Payment Request and close it to complete the payment process.
2. This closure formally concludes the transaction in Maxima and will be reflected in the financial records.

For detailed instructions on closing Payment Requests, refer to the **[Payment Request Documentation](/{{route}}/{{version}}/outflows/payment-requests)**.

---

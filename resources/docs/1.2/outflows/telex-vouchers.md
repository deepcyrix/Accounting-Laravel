# Telex Vouchers

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Telex Voucher](#create-telex-voucher)
- [Review Process](#review-process)
- [Approval of Telex Voucher](#approval-of-telex-voucher)
- [Link Payment Request](#link-payment-request)
- [Journal Entries](#journal-entries)
- [Close Telex Voucher](#close-telex-voucher)
- [Completion](#completion)

---

<a name="overview"></a>
## Overview

Telex Vouchers in Maxima cater specifically to telecommunications expenses, providing a dedicated process for managing payments related to telecommunication services. This specialized voucher system facilitates the authorization, tracking, and reconciliation of expenses incurred from telecommunication activities, ensuring accurate and efficient financial management.

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Telex Voucher**, certain pre-requisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every telex voucher is tied to a recognized entity.

Without these, **Vendor** fields will not appear in the Telex Voucher form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.

![Telex Voucher Sample full output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795661215/Maxima/Outflows/Telex%20Voucher/Version%201.2/cbd6121c-a6fe-438a-9404-96bff9345415.png)

The example above shows a **Telex Voucher** with the following key points:
- It is **linked to a Payment Request**, ensuring that disbursement is properly authorized and traceable.  
- The **total amount of the Telex Voucher cannot exceed** the total amount specified in the associated Payment Request, enforcing strict financial control.  
- This linkage guarantees that funds released through the voucher remain within the approved request, preventing overspending.

---

<a name="workflow"></a>
## Workflow of Telex Voucher

- **Create Telex Voucher**: Initiate a Telex Voucher for any telecommunication expense, clearly documenting the service details, provider, and amount.
- **Review**: Assign reviewer to check the request.
- **Approve Telex Voucher**: Obtain necessary signatory approvals.
- **Link Payment Request**: Upon approval, link it to an approved Payment Request.
- **Journal Entries**: Automatic accounting entries are generated.
- **Close Telex Voucher**: Mark the voucher as closed once the payment has been processed.
- **Close Payment Request**: Finalize the entire transaction.


There are two approaches in managing the process:  

**A. Creation of Voucher First**: In this approach, a Telex Voucher is created first, and then it is linked to a Payment Request after approval.  

**B. Creation of Payment Request First**: A Payment Request can be created first, allowing the system to automatically generate a Telex Voucher associated with it.  

---

<a name="create-telex-voucher"></a>
## Create Telex Voucher

### Step 1: Starting a New Telex Voucher
- Navigate to the **'Telex Vouchers'** section under **'Outflows'** menu.
  
  ![Telex Voucher Navigate](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709219270/Maxima/Outflows/Telex%20Voucher/Screenshot_2024-02-29_at_11.06.58_PM_eeinyk.png)

- Click on **'+ New'** to begin a new entry.
  ![New Telex Voucher ](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773213745/Maxima/Outflows/Telex%20Voucher/Version%201.2/new_telex_ayxt08.png)

### Step 2: Filling Out Voucher Details
- **Paid to**: Choose the vendor or person receiving the payment. If they're not listed, use the provided link to add a new vendor.
  
  ![Payee Click Here](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709219384/Maxima/Outflows/Telex%20Voucher/Screenshot_2024-02-29_at_11.09.06_PM_z37ujt.png)

- **Address**: Fill in the address of the payee.
- **Particulars**: Describe the nature of the transaction.

### Step 3: Adding Transaction Items
- Click on **'Add Item'** to input details of the payment:
![petty cash Voucher Item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795660172/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/6bb59770-a843-4344-a057-ecaa29853df1.png)
  
  - Enter the nature of the expense under **'Particulars'**.
  - Select an **ATC code** for each invoice item, if applicable. Each item may have a different ATC code or may be left   without one.
  - **EWT (Expanded Withholding Tax)** is automatically calculated per item based on the ATC code and taxable base.
  - Specify the amount paid out.

  ![Telex Voucher Form Fill](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795661489/Maxima/Outflows/Telex%20Voucher/Version%201.2/3abf1352-6401-411f-a616-1d0f1a92d781.png)

   ### Entering Negative Amounts
  - Under **Amount**, enter the amount for each transaction item.
  - To record a deduction or adjustment, **enter a negative value (e.g., -5,000.00)**.

    ![Input Negative Amount](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795661616/Maxima/Outflows/Telex%20Voucher/Version%201.2/8ca5d33d-a15c-4939-9c04-b149de0df114.png)

  - **Verify** that the Total is automatically recalculated to reflect the deduction.

    ![Verify Total](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795661681/Maxima/Outflows/Telex%20Voucher/Version%201.2/42ad5ec6-f85f-4522-a960-a80d8ce34c6b.png)


### Step 4: Saving the Voucher
- **Save as Draft**: If the voucher isn't ready for final submission, click **'Save as Draft'**. This allows for modifications later.
  
  ![Save as Draft Telex Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773213960/Maxima/Outflows/Telex%20Voucher/Version%201.2/save_as_draft_qvlmcb.png)

- **Set for Review**: Once all details are finalized, click **'Set for Review'** to move the request into the review workflow.

  ![Set for Review Telex Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773214046/Maxima/Outflows/Telex%20Voucher/Version%201.2/telex_set_for_review_lvsrtg.png)
 
---

<a name="review-process"></a>
## Review Process

Before a Telex Voucher can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a notification (email and/or in-system) that they have been assigned to review a Telex Voucher.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.

### Step-by-Step: Complete Review Flow

1. **Creator submits** Telex Voucher for review (status: Draft → For Review)

   ![For Review Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773214129/Maxima/Outflows/Telex%20Voucher/Version%201.2/telex_set_reviewer_dk6ber.png)
   

2. **Select Reviewer**

   ![Select Reviewer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773214190/Maxima/Outflows/Telex%20Voucher/Version%201.2/select-reviewer.drawio_rkanio.png)


3. **Reviewer receives notification**: "You have been assigned to review Telex Voucher #TV..."

4. **Reviewer opens document** and chooses an action:

   ![Review Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773214187/Maxima/Outflows/Telex%20Voucher/Version%201.2/document_review_form_qrfgxu.png)

### Important Notes

> {info} The Telex Voucher will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---

<a name="approval-of-telex-voucher"></a>
## Approval of Telex Voucher

After the Telex Voucher has been **reviewed**, the next step is to obtain the necessary approvals to proceed.

### Approval Permissions

1. **Authorized Roles**: 
   - If the **Account's Role** includes the permission as **Approver** of Telex Vouchers, the user will have access to the **Mark as Approved** button.  
   - Clicking this button will immediately approve the document and proceed to the next step.   
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792662458/Maxima/Outflows/Telex%20Voucher/Version%201.2/d7900fde-3f33-4f29-bff0-a96ee492a13d.png)

2. **Pending Approval**:  
   - If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user.  
   - The system will display the document as pending until approved.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792662498/Maxima/Outflows/Telex%20Voucher/Version%201.2/d6ff3d3c-7f25-472b-b90a-6282bf60d95b.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability.
    ![Approved](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795661807/Maxima/Outflows/Telex%20Voucher/Version%201.2/8595ca5a-de8e-4d94-92e0-7d9f26f9d5cf.png)

Once approved, the status changes to **"Approved"** and the Telex Voucher is ready for linking to a Payment Request.

---

<a name="link-payment-request"></a>
## Link Payment Request

> {info} This process is applicable if the Telex Voucher is created first before the Payment Request. If you created the Payment Request first, the voucher is automatically linked.

### Two Approaches:

#### A. Telex Voucher First (Manual Link)

1. Upon approval of the Telex Voucher, the button to link a Payment Request will appear.
2. Click **`+ Link`** button at the right side panel.
  
   ![Link Payment Request Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773214184/Maxima/Outflows/Telex%20Voucher/Version%201.2/link_eemcto.png)

3. A pop-up will appear where you can select a Payment Request.
   
   ![Link Payment Request Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773214182/Maxima/Outflows/Telex%20Voucher/Version%201.2/link-pop-up_kpod33.png)

4. The Payment Request will only show in the options if:
   - Status is **"Approved"**
   - Has **remaining amount** to be vouchered
   
   ![Link Payment Request Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737464770/Maxima/Outflows/Telex%20Voucher/Version%201.1/h97kchdb5m529rocg0lt.png)

5. After selecting a Payment Request, click the **`Link`** button.

#### B. Payment Request First (Auto Link)

If you created the Payment Request first:

1. Navigate to the approved Payment Request.
2. Click the **`New Telex Voucher`** button on the right side panel.
3. The system will automatically:
   - Create a new Telex Voucher
   - Fill out the breakdown items and amounts
   - Link the Payment Request to the Telex Voucher

For complete instructions on creating and managing Payment Requests, please refer to the **[Payment Request Documentation](/{{route}}/{{version}}/outflows/payment-requests)**.

---

<a name="journal-entries"></a>
## Journal Entries

Journal entries are automatically generated when a Telex Voucher is processed, but you can also view and manage them from the Telex Voucher details page. This feature is typically used by accounting personnel for financial tracking and audit purposes.

### What are Journal Entries?

Journal entries are accounting records that track:
- Debits and credits for each transaction
- Which accounts are affected by the payment
- Financial impact on the company's books

### Viewing Journal Entries

1. Open a **Telex Voucher** with **Approved** or **Closed** status.
2. Look for the **Journal Entries** section at the top of the page, which shows the current status of journal entries.

   ![Journal Entries Status Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795661970/Maxima/Outflows/Telex%20Voucher/Version%201.2/94384bee-0fca-4486-b843-32d63d7f5109.png)

3. The **Create Journal Entry** form will appear. Fill in the following details:

   - **Description** – Clear explanation of the journal entry (e.g., "Adjustment for telex expense variance")
   - **Date** – Effective date of the journal entry
   - **Account** – Select the appropriate account from the dropdown menu
   - **Vendor** – Vendor name (auto-populated from Payment Request)
   - **Debit** – Enter the debit amount for each line
   - **Credit** – Enter the credit amount for each line

   ![Create Journal Entry Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792659718/Maxima/Outflows/Telex%20Voucher/Version%201.2/663b9434-97e0-4db3-a891-ae424ea44ff2.png)

4. The system will automatically calculate the **Total** debits and credits at the bottom.

### Important Rules for Journal Entries

> ⚠️ **Critical Rule:** **Debits and credits must always balance.** This means total debits must equal total credits. If they don't balance, you cannot save the journal entry.

---

<a name="close-telex-voucher"></a>
## Close Telex Voucher

After the Payment Request associated with the Telex Voucher is processed:

1. Return to the associated Telex Voucher by clicking the link from the Related Telex Voucher section.
2. Verify that all transactions and approvals are properly documented and completed.
3. Click on the **'Close Status'** to indicate that the financial transaction related to this voucher has been settled.

![Telex Voucher Close](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709262420/Maxima/Outflows/Check%20Voucher/Screenshot_2024-03-01_at_11.06.17_AM_wfyd7c.png)

---

<a name="completion"></a>
## Completion: Close Payment Request

1. After the telex voucher is closed, return to the Payment Request and close it to complete the payment process.
2. This closure formally concludes the transaction in Maxima and will be reflected in the financial records.

For detailed instructions on closing Payment Requests, refer to the **[Payment Request Documentation](/{{route}}/{{version}}/outflows/payment-requests)**.

---

# Disbursement Vouchers

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Disbursement Voucher](#create-disbursement-voucher)
- [Review Process](#review-process)
- [Approval of Disbursement Voucher](#approval-of-disbursement-voucher)
- [Link Payment Request](#link-payment-request)
- [Journal Entries](#journal-entries)
- [Close Disbursement Voucher](#close-disbursement-voucher)
- [Completion](#completion)

---

<a name="overview"></a>
## Overview

Disbursement Vouchers in Maxima cater specifically to telecommunications expenses, providing a dedicated process for managing payments related to telecommunication services. This specialized voucher system facilitates the authorization, tracking, and reconciliation of expenses incurred from telecommunication activities, ensuring accurate and efficient financial management.

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Disbursement Voucher**, certain pre-requisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every Disbursement Voucher is tied to a recognized entity.

Without these, **Vendor** fields will not appear in the Disbursement Voucher form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.

![Disbursement Voucher Sample full output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795663205/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/0b6c66e1-01b8-471e-b44a-7d67732244a1.png)

The example above shows a **Disbursement Voucher** with the following key points:
- It is **linked to a Payment Request**, ensuring that disbursement is properly authorized and traceable.  
- The **total amount of the Disbursement Voucher cannot exceed** the total amount specified in the associated Payment Request, enforcing strict financial control.  
- This linkage guarantees that funds released through the voucher remain within the approved request, preventing overspending.

---

<a name="workflow"></a>
## Workflow of Disbursement Voucher

- **Create Disbursement Voucher**: Initiate a Disbursement Voucher for any telecommunication expense, clearly documenting the service details, provider, and amount.
- **Review**: Assign reviewer to check the request.
- **Approve Disbursement Voucher**: Obtain necessary signatory approvals.
- **Link Payment Request**: Upon approval, link it to an approved Payment Request.
- **Journal Entries**: Automatic accounting entries are generated.
- **Close Disbursement Voucher**: Mark the voucher as closed once the payment has been processed.
- **Close Payment Request**: Finalize the entire transaction.


There are two approaches to managing the process:  

**A. Creation of Voucher First**: In this approach, a Disbursement Voucher is created first, and then it is linked to a Payment Request after approval.  

**B. Creation of Payment Request First**: A Payment Request can be created first, allowing the system to automatically generate a Disbursement Voucher associated with it.  

---

<a name="create-disbursement-voucher"></a>
## Create Disbursement Voucher

### Step 1: Starting a New Disbursement Voucher
- Navigate to the **'Disbursement Vouchers'** section under **'Outflows'** menu.
  
  ![Disbursement Voucher Navigate](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737544341/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/yvrlghdlmomprw7cylmj.png)

- Click on **'+ New'** to begin a new entry.
  ![Disbursement Voucher New](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773285852/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/new_disbursement_voucher_l99pho.png)

### Step 2: Filling Out Voucher Details
- **Paid to**: Choose the vendor or person receiving the payment. If they're not listed, use the provided link to add a new vendor.
  
  ![Payee Click Here](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737544340/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/hf2ydj2avhbsnqxtmcql.png)

- **Address**: Fill in the address of the payee.
- **Particulars**: Describe the nature of the transaction.

### Step 3: Adding Transaction Items
- Click on **'Add Item'** to input details of the payment:
![petty cash Voucher Item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795660172/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/6bb59770-a843-4344-a057-ecaa29853df1.png)
  
  - Enter the nature of the expense under **'Particulars'**.
  - Select an **ATC code** for each invoice item, if applicable. Each item may have a different ATC code or may be left   without one.
  - **EWT (Expanded Withholding Tax)** is automatically calculated per item based on the ATC code and taxable base.
  - Specify the amount paid out.

  ![Disbursement Voucher Form Fill](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795663653/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/d802f705-b8d3-4b84-b003-437717391dd5.png)

   ### Entering Negative Amounts
  - Under **Amount**, enter the amount for each transaction item.
  - To record a deduction or adjustment, **enter a negative value (e.g., -5,000.00)**.

    ![Input Negative Amount](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795664097/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/4d3cd1f6-d470-4fa8-8366-5d11f186eec5.png)

  - **Verify** that the Total is automatically recalculated to reflect the deduction.

    ![Verify Total](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795664199/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/16299626-f36d-4b3d-936e-89157142ca4f.png )



### Step 4: Saving the Voucher
- **Save as Draft**: If the voucher isn't ready for final submission, click **'Save as Draft'**. This allows for modifications later.
  
  ![Save as Draft Disbursement Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773286741/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/save_as_draft_qi758r.png)

- **Set for Review**: Once all details are finalized, click **'Set for Review'** to move the request into the review workflow.

  ![Set for Review Disbursement Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773286844/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/dis_set_for_review_qhlrpp.png)

---

<a name="review-process"></a>
## Review Process

Before a Disbursement Voucher can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a notification (email and/or in-system) that they have been assigned to review a Disbursement Voucher.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.

### Step-by-Step: Complete Review Flow

1. **Creator submits** Disbursement Voucher for review (status: Draft → For Review)

   ![For Review Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773286943/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/dis_select_reviewer_rl3kor.png)


2. **Select Reviewer**

   ![Select Reviewer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773286743/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/select-reviewer.drawio_ilpca8.png)


3. **Reviewer receives notification**: "You have been assigned to review Disbursement Voucher #DV..."

4. **Reviewer opens document** and chooses an action:

   ![Review Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773286742/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/document_review_form_iwompz.png)


### Important Notes

> {info} The Disbursement Voucher will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---

<a name="approval-of-disbursement-voucher"></a>
## Approval of Disbursement Voucher

After the Disbursement Voucher has been **reviewed**, the next step is to obtain the necessary approvals to proceed.

### Approval Permissions

1. **Authorized Roles**: 
   - If the **Account's Role** includes the permission as **Approver** of Disbursement Vouchers, the user will have access to the **Mark as Approved** button.  
   - Clicking this button will immediately approve the document and proceed to the next step.   
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773287215/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/dis_mark_app_eod1nj.png)

2. **Pending Approval**:  
   - If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user.  
   - The system will display the document as pending until approved.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773287217/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/dis_no_access_vjcgnz.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability.

Once approved, the status changes to **"Approved"** and the Disbursement Voucher is ready for linking to a Payment Request.

 ![Approved](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792660908/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/7daffaa6-968f-4256-8688-dcff24b0d9ca.png)

---

<a name="link-payment-request"></a>
## Link Payment Request

> {info} This process is applicable if the Disbursement Voucher is created first before the Payment Request. If you created the Payment Request first, the voucher is automatically linked.

### Two Approaches:

#### A. Disbursement Voucher First (Manual Link)

1. Upon approval of the Disbursement Voucher, the button to link a Payment Request will appear.
2. Click **`+ Link`** button at the right side panel.
  
   ![Link Payment Request Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773286741/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/link_wyqbna.png)


3. A pop-up will appear where you can select a Payment Request.
   
   ![Link Payment Request Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773287532/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/link_dis_d0rrrv.png)


4. The Payment Request will only show in the options if:
   - Status is **"Approved"**
   - Has **remaining amount** to be vouchered
  ![Link Payment Request Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773287693/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/linked_dis_zktt3u.png)
   
1. After selecting a Payment Request, click the **`Link`** button.

#### B. Payment Request First (Auto Link)

If you created the Payment Request first:

1. Navigate to the approved Payment Request.
2. Click the **`New Disbursement Voucher`** button on the right side panel.
3. The system will automatically:
   - Create a new Disbursement Voucher
   - Fill out the breakdown items and amounts
   - Link the Payment Request to the Disbursement Voucher

For complete instructions on creating and managing Payment Requests, please refer to the **[Payment Request Documentation](/{{route}}/{{version}}/outflows/payment-requests)**.

---

<a name="journal-entries"></a>
## Journal Entries

Journal entries are automatically generated when a Disbursement Voucher is processed, but you can also view and manage them from the Disbursement Voucher details page. This feature is typically used by accounting personnel for financial tracking and audit purposes.

### What are Journal Entries?

Journal entries are accounting records that track:
- Debits and credits for each transaction
- Which accounts are affected by the payment
- Financial impact on the company's books

### Viewing Journal Entries

1. Open a **Disbursement Voucher** with **Approved** or **Closed** status.
2. Look for the **Journal Entries** section at the top of the page, which shows the current status of journal entries.

   ![Journal Entries Status Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792660953/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/1df72cf1-6bb3-4de4-8b65-8be67dc4c9b3.png)


3. The **Create Journal Entry** form will appear. Fill in the following details:

   - **Description** – Clear explanation of the journal entry (e.g., "Adjustment for disbursement variance")
   - **Date** – Effective date of the journal entry
   - **Account** – Select the appropriate account from the dropdown menu
   - **Vendor** – Vendor name (auto-populated from Payment Request)
   - **Debit** – Enter the debit amount for each line
   - **Credit** – Enter the credit amount for each line

   ![Create Journal Entry Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792660989/Maxima/Outflows/Disbursement%20Voucher/Version%201.2/2d09e6ce-a0b0-4692-90b5-1af688ddca1b.png)

4. The system will automatically calculate the **Total** debits and credits at the bottom.

### Important Rules for Journal Entries

> ⚠️ **Critical Rule:** **Debits and credits must always balance.** This means total debits must equal total credits. If they don't balance, you cannot save the journal entry.

---

<a name="close-disbursement-voucher"></a>
## Close Disbursement Voucher

After the Payment Request associated with the Disbursement Voucher is processed:

1. Return to the associated Disbursement Voucher by clicking the link from the Related Disbursement Voucher section.
2. Verify that all transactions and approvals are properly documented and completed.
3. Click on the **'Close Status'** to indicate that the financial transaction related to this voucher has been settled.

![Disbursement Voucher Close](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709262420/Maxima/Outflows/Check%20Voucher/Screenshot_2024-03-01_at_11.06.17_AM_wfyd7c.png)

---

<a name="completion"></a>
## Completion: Close Payment Request

1. After the disbursement voucher is closed, return to the Payment Request and close it to complete the payment process.
2. This closure formally concludes the transaction in Maxima and will be reflected in the financial records.

For detailed instructions on closing Payment Requests, refer to the **[Payment Request Documentation](/{{route}}/{{version}}/outflows/payment-requests)**.

---

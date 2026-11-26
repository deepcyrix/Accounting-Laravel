# Check Vouchers

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Check Voucher](#create-check-voucher)
- [Review Process](#review-process)
- [Approval of Check Voucher](#approval-of-check-voucher)
- [Link Payment Request](#link-payment-request)
- [Journal Entries](#journal-entries)
- [Close Check Voucher](#close-check-voucher)
- [Completion](#completion)

---

<a name="overview"></a>
## Overview

A Check Voucher is an integral part of financial documentation, acting as a formal request for the issuance of a check for company-related expenses. It ensures that all expenditures made by check are documented, authorized, and reconciled accurately, maintaining the integrity of the company's financial transactions.

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Check Voucher**, certain pre-requisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every check voucher is tied to a recognized entity.

Without these, **Vendor** fields will not appear in the Check Voucher form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.

![Check Voucher Sample full output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795658533/Maxima/Outflows/Check%20Voucher/Version%201.2/8cd50fc7-b36d-4f3f-84cd-c631575b497e.png)

The example above shows a **Check Voucher** with the following key points:
- It is **linked to a Payment Request**, ensuring that disbursement is properly authorized and traceable.  
- The **total amount of the Check Voucher cannot exceed** the total amount specified in the associated Payment Request, enforcing strict financial control.  
- This linkage guarantees that funds released through the voucher remain within the approved request, preventing overspending.

---

<a name="workflow"></a>
## Workflow of Check Voucher

- **Create Check Voucher**: Begin by detailing the payment information on a new Check Voucher.
- **Review**: Assign reviewer to check the request.
- **Approve Check Voucher**: Obtain necessary signatory approvals.
- **Link Payment Request**: Upon approval, link it to an approved Payment Request.
- **Journal Entries**: Automatic accounting entries are generated.
- **Close Check Voucher**: Mark the Check Voucher as closed once payment is processed.
- **Close Payment Request**: Finalize the entire transaction.


There are two approaches in managing the process:  

**A. Creation of Voucher First**: In this approach, a Check Voucher is created first, and then it is linked to a Payment Request after approval.  


**B. Creation of Payment Request First**: A Payment Request can be created first, allowing the system to automatically generate a Check Voucher associated with it.

---

<a name="create-check-voucher"></a>
## Create Check Voucher

### Step 1: Starting a New Check Voucher
- Navigate to the **'Check Vouchers'** section under **'Outflows'** menu.
  
  ![Check Voucher Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709261613/Maxima/Outflows/Check%20Voucher/Screenshot_2024-03-01_at_10.52.14_AM_zx2r7c.png)

- Click on **'+ New'** to begin a new entry.
  ![New](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773207712/Maxima/Outflows/Check%20Voucher/Version%201.2/new_uvxcm8.png)

### Step 2: Filling Out Voucher Details
- **Paid to**: Choose the vendor or person receiving the payment. If they're not listed, use the provided link to add a new vendor.
- **Address**: Fill in the address of the payee.
- **Particulars**: Describe the nature of the transaction.

### Step 3: Adding Transaction Items
- Click on **'Add Item'** to input details of the payment:
  
  ![Check Voucher Item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795601884/Maxima/Outflows/Cash%20Voucher/Version%201.2/4f0412d3-97da-4397-aef8-26a192c79405.png)
  
  - Enter the nature of the expense under **'Particulars'**.
  - Select an **ATC code** for each invoice item, if applicable. Each item may have a different ATC code or may be left without one.
  - **EWT (Expanded Withholding Tax)** is automatically calculated per item based on the ATC code and taxable base.
  - Specify the amount paid out.
  
  ![Check Voucher Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795658692/Maxima/Outflows/Check%20Voucher/Version%201.2/dc296eaf-c2e5-45ce-8a74-55a84e8dacad.png)

    ### Entering Negative Amounts
  - Under **Amount**, enter the amount for each transaction item.
  - To record a deduction or adjustment, **enter a negative value (e.g., -5,000.00)**.

    ![Input Negative Amount](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795659211/Maxima/Outflows/Check%20Voucher/Version%201.2/d9d22780-88f3-4802-b2b9-ddf970057044.png)

  - **Verify** that the Total is automatically recalculated to reflect the deduction.

    ![Verify Total](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795659287/Maxima/Outflows/Check%20Voucher/Version%201.2/a9437618-b3fa-47c5-90cf-d4ce98e1aab2.png)



### Step 4: Saving the Voucher
- **Save as Draft**: If the voucher isn't ready for final submission, click **'Save as Draft'**. This allows for modifications later.
  
  ![Save as Draft](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773207858/Maxima/Outflows/Check%20Voucher/Version%201.2/save_as_draft_nl8lfm.png)

- **Set for Review**: Once all details are finalized, click **'Set for Review'** to move the request into the review workflow.

  ![Set for Review Check Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773206876/Maxima/Outflows/Check%20Voucher/Version%201.2/set_for_review_check_psypxv.png)


---

<a name="review-process"></a>
## Review Process

Before a Check Voucher can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a notification (email and/or in-system) that they have been assigned to review a Check Voucher.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.

### Step-by-Step: Complete Review Flow

1. **Creator submits** Check Voucher for review (status: Draft → For Review)

   ![For Review Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773206876/Maxima/Outflows/Check%20Voucher/Version%201.2/add_reviewer_uzzht2.png)


2. **Select Reviewer**

   ![Select Reviewer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773207860/Maxima/Outflows/Check%20Voucher/Version%201.2/select-reviewer.drawio_sivg6x.png)
   

3. **Reviewer receives notification**: "You have been assigned to review Check Voucher #CV..."

4. **Reviewer opens document** and chooses an action:

   ![Review Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773207858/Maxima/Outflows/Check%20Voucher/Version%201.2/document_review_form_clyus5.png)


### Important Notes

> {info} The Check Voucher will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---

<a name="approval-of-check-voucher"></a>
## Approval of Check Voucher

After the Check Voucher has been **reviewed**, the next step is to obtain the necessary approvals to proceed.

### Approval Permissions

1. **Authorized Roles**: 
   - If the **Account's Role** includes the permission as **Approver** of Check Vouchers, the user will have access to the **Mark as Approved** button.  
   - Clicking this button will immediately approve the document and proceed to the next step.   
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773206876/Maxima/Outflows/Check%20Voucher/Version%201.2/mark_as_appr_k1i2fc.png)

2. **Pending Approval**:  
   - If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user.  
   - The system will display the document as pending until approved.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792661423/Maxima/Outflows/Check%20Voucher/Version%201.2/387977b8-b9d1-411f-a9cc-dfdd0759f412.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability.

Once approved, the status changes to **"Approved"** and the Check Voucher is ready for linking to a Payment Request.
![Approved](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792660348/Maxima/Outflows/Check%20Voucher/Version%201.2/3b68728e-bf71-4b6b-a52f-c604fb048dac.png)

---

<a name="link-payment-request"></a>
## Link Payment Request

> {info} This process is applicable if the Check Voucher is created first before the Payment Request. If you created the Payment Request first, the voucher is automatically linked.

### Two Approaches:

#### A. Check Voucher First (Manual Link)

1. Upon approval of the Check Voucher, the button to link a Payment Request will appear.
2. Click **`+ Link`** button at the right side panel.
  
   ![Link Payment Request Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773208295/Maxima/Outflows/Check%20Voucher/Version%201.2/link_vuftu7.png)

3. A pop-up will appear where you can select a Payment Request.
   
   ![Link Payment Request Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773208365/Maxima/Outflows/Check%20Voucher/Version%201.2/link-pop-up_gnosoq.png)

4. The Payment Request will only show in the options if:
   - Status is **"Approved"**
   - Has **remaining amount** to be vouchered
   
   ![Link Payment Request Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737460492/Maxima/Outflows/Check%20Voucher/Version%201.1/bb12oz5vjmwiwcjjxbsf.png)

5. After selecting a Payment Request, click the **`Link`** button.

#### B. Payment Request First (Auto Link)

If you created the Payment Request first:

1. Navigate to the approved Payment Request.
2. Click the **`New Check Voucher`** button on the right side panel.
3. The system will automatically:
   - Create a new Check Voucher
   - Fill out the breakdown items and amounts
   - Link the Payment Request to the Check Voucher

For complete instructions on creating and managing Payment Requests, please refer to the **[Payment Request Documentation](/{{route}}/{{version}}/outflows/payment-requests)**.

---

<a name="journal-entries"></a>
## Journal Entries

Journal entries are automatically generated when a Check Voucher is processed, but you can also view and manage them from the Check Voucher details page. This feature is typically used by accounting personnel for financial tracking and audit purposes.

### What are Journal Entries?

Journal entries are accounting records that track:
- Debits and credits for each transaction
- Which accounts are affected by the payment
- Financial impact on the company's books

### Viewing Journal Entries

1. Open a **Check Voucher** with **Approved** or **Closed** status.
2. Look for the **Journal Entries** section at the top of the page, which shows the current status of journal entries.

   ![Journal Entries Status Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792660391/Maxima/Outflows/Check%20Voucher/Version%201.2/b22f3f82-68e8-44b0-90b0-d5fa19b1ee3b.png)

3. The **Create Journal Entry** form will appear. Fill in the following details:

   - **Description** – Clear explanation of the journal entry (e.g., "Adjustment for payment variance")
   - **Date** – Effective date of the journal entry
   - **Account** – Select the appropriate account from the dropdown menu
   - **Vendor** – Vendor name (auto-populated from Payment Request)
   - **Debit** – Enter the debit amount for each line
   - **Credit** – Enter the credit amount for each line

   ![Create Journal Entry Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792660462/Maxima/Outflows/Check%20Voucher/Version%201.2/6cac14f8-9ae6-4619-af07-2fde4092a2b8.png)

4. The system will automatically calculate the **Total** debits and credits at the bottom.

### Important Rules for Journal Entries

> ⚠️ **Critical Rule:** **Debits and credits must always balance.** This means total debits must equal total credits. If they don't balance, you cannot save the journal entry.

---

<a name="close-check-voucher"></a>
## Close Check Voucher

After the Payment Request associated with the Check Voucher is processed:

1. Return to the associated Check Voucher by clicking the link from the Related Check Voucher section.
2. Verify that all transactions and approvals are properly documented and completed.
3. Click on the **'Close Status'** to indicate that the financial transaction related to this voucher has been settled.

![Check Voucher Closed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709262420/Maxima/Outflows/Check%20Voucher/Screenshot_2024-03-01_at_11.06.17_AM_wfyd7c.png)

---

<a name="completion"></a>
## Completion: Close Payment Request

1. After the check voucher is closed, return to the Payment Request and close it to complete the payment process.
2. This closure formally concludes the transaction in Maxima and will be reflected in the financial records.

For detailed instructions on closing Payment Requests, refer to the **[Payment Request Documentation](/{{route}}/{{version}}/outflows/payment-requests)**.

---

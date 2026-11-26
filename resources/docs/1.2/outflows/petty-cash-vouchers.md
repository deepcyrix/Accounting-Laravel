# Petty Cash Vouchers

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Petty Cash Voucher](#create-petty-cash-voucher)
- [Review Process](#review-process)
- [Approval of Petty Cash Voucher](#approval-of-petty-cash-voucher)
- [Link Payment Request](#link-payment-request)
- [Journal Entries](#journal-entries)
- [Close Petty Cash Voucher](#close-petty-cash-voucher)
- [Completion](#completion)

---

<a name="overview"></a>
## Overview

The Petty Cash Voucher system in Maxima is designed for the efficient handling of small, routinary expenses that occur within an organization. This system allows for quick access to funds for minor purchases or reimbursements, streamlining the process of managing incidental expenses with ease and accountability.+++++++++

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Petty Cash Voucher**, certain pre-requisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every Petty Cash Voucher is tied to a recognized entity.

Without these, **Vendor** fields will not appear in the Petty Cash Voucher form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.

![Petty Cash Voucher Sample full output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795659978/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/1bd42c3a-0c90-4940-9121-9e87f5dcf06f.png)

The example above shows a **Petty Cash Voucher** with the following key points:
- It is **linked to a Payment Request**, ensuring that disbursement is properly authorized and traceable.  
- The **total amount of the Petty Cash Voucher cannot exceed** the total amount specified in the associated Payment Request, enforcing strict financial control.  
- This linkage guarantees that funds released through the voucher remain within the approved request, preventing overspending.

---

<a name="workflow"></a>
## Workflow of Petty Cash Voucher

- **Create Petty Cash Voucher**: Begin by detailing the expense including the amount, nature of the expense, and the recipient.
- **Review**: Assign reviewer to check the request.
- **Approve Petty Cash Voucher**: Obtain necessary signatory approvals.
- **Link Payment Request**: Upon approval, link it to an approved Payment Request.
- **Journal Entries**: Automatic accounting entries are generated.
- **Close Petty Cash Voucher**: Mark the voucher as closed once the cash has been disbursed.
- **Close Payment Request**: Finalize the entire transaction.

There are two approaches in managing the process:  

**A. Creation of Voucher First**: In this approach, a Petty Cash Voucher is created first, and then it is linked to a Payment Request after approval.  

**B. Creation of Payment Request First**: A Payment Request can be created first, allowing the system to automatically generate a Petty Cash Voucher associated with it.  

---

<a name="create-petty-cash-voucher"></a>
## Create Petty Cash Voucher

### Step 1: Starting a New Petty Cash Voucher
- Navigate to the **'Petty Cash Vouchers'** section under **'Outflows'** menu.
  
  ![Petty Cash Voucher Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709222879/Maxima/Outflows/Petty%20Cash%20Voucher/Screenshot_2024-02-29_at_11.45.55_PM_lsm9ek.png)

- Click on **'+ New'** to begin a new entry.
  ![New Petty Cash Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773211290/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/new_petty_vcfo1z.png)

### Step 2: Filling Out Voucher Details
- **Paid to**: Choose the vendor or person receiving the payment. If they're not listed, use the provided link to add a new vendor.
- **Address**: Fill in the address of the payee.
- **Particulars**: Describe the nature of the transaction.

### Step 3: Adding Transaction Items
- Click on **'Add Item'** to input details of the payment:
   ![petty cash Voucher Item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795660172/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/6bb59770-a843-4344-a057-ecaa29853df1.png)
  
  - Enter the nature of the expense under **'Particulars'**.
  - Select an **ATC code** for each invoice item, if applicable. Each item may have a different ATC code or may be left without one.
  - **EWT (Expanded Withholding Tax)** is automatically calculated per item based on the ATC code and taxable base.
  - Specify the amount paid out.

  ![Petty Cash Voucher Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795660336/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/a447d696-4383-44af-96b0-0a6e47354617.png)

    ### Entering Negative Amounts
  - Under **Amount**, enter the amount for each transaction item.
  - To record a deduction or adjustment, **enter a negative value (e.g., -5,000.00)**.

    ![Input Negative Amount](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795660443/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/8f0150fa-9fc0-4682-bd8b-1ba4a51e1a7a.png)

  - **Verify** that the Total is automatically recalculated to reflect the deduction.

    ![Verify Total](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795660529/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/873c42b2-0485-4a69-b493-7ff7416a1c3e.png)

### Step 4: Saving the Voucher
- **Save as Draft**: If the voucher isn't ready for final submission, click **'Save as Draft'**. This allows for modifications later.
  
  ![Save as Draft](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773207858/Maxima/Outflows/Check%20Voucher/Version%201.2/save_as_draft_nl8lfm.png)

- **Set for Review**: Once all details are finalized, click **'Set for Review'** to move the request into the review workflow.

  ![Set for Review Petty Cash Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773211720/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/set_for_rev_zyvy75.png)

---

<a name="review-process"></a>
## Review Process

Before a Petty Cash Voucher can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a notification (email and/or in-system) that they have been assigned to review a Petty Cash Voucher.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.

### Step-by-Step: Complete Review Flow

1. **Creator submits** Petty Cash Voucher for review (status: Draft → For Review)

   ![For Review Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773211864/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/add_rev_vmrzx5.png)
   

2. **Select Reviewer**

   ![Select Reviewer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773211921/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/select-reviewer.drawio_onfuod.png)


3. **Reviewer receives notification**: "You have been assigned to review Petty Cash Voucher #PCV..."

4. **Reviewer opens document** and chooses an action:

   ![Review Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773211918/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/document_review_form_i2thqr.png)
   
### Important Notes

> {info} The Petty Cash Voucher will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---

<a name="approval-of-petty-cash-voucher"></a>
## Approval of Petty Cash Voucher

After the Petty Cash Voucher has been **reviewed**, the next step is to obtain the necessary approvals to proceed.

### Approval Permissions

1. **Authorized Roles**: 
   - If the **Account's Role** includes the permission as **Approver** of Petty Cash Vouchers, the user will have access to the **Mark as Approved** button.  
   - Clicking this button will immediately approve the document and proceed to the next step.   
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792661985/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/949deb14-073f-4633-b2f9-cc7100825915.png)

2. **Pending Approval**:  
   - If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user.  
   - The system will display the document as pending until approved.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792662150/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/616b10b8-b278-466e-9c57-24d087abecd0.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability.

Once approved, the status changes to **"Approved"** and the Petty Cash Voucher is ready for linking to a Payment Request.
    ![Approved](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795668713/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/e145c71e-040f-46b5-a13e-4baf111a24b8.png)

---

<a name="link-payment-request"></a>
## Link Payment Request

> {info} This process is applicable if the Petty Cash Voucher is created first before the Payment Request. If you created the Payment Request first, the voucher is automatically linked.

### Two Approaches:

#### A. Petty Cash Voucher First (Manual Link)

1. Upon approval of the Petty Cash Voucher, the button to link a Payment Request will appear.
2. Click **`+ Link`** button at the right side panel.
  
   ![Link Payment Request Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773212406/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/link_iy95aa.png)

3. A pop-up will appear where you can select a Payment Request.
   
   ![Link Payment Request Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737463144/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.1/hu329vbjqmxbuxui1l27.png)

4. The Payment Request will only show in the options if:
   - Status is **"Approved"**
   - Has **remaining amount** to be vouchered
   
   ![Link Payment Request Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737463144/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.1/ufahe9ds0h5gj8sae6bx.png)

5. After selecting a Payment Request, click the **`Link`** button.

#### B. Payment Request First (Auto Link)

If you created the Payment Request first:

1. Navigate to the approved Payment Request.
2. Click the **`New Petty Cash Voucher`** button on the right side panel.
3. The system will automatically:
   - Create a new Petty Cash Voucher
   - Fill out the breakdown items and amounts
   - Link the Payment Request to the Petty Cash Voucher

For complete instructions on creating and managing Payment Requests, please refer to the **[Payment Request Documentation](/{{route}}/{{version}}/outflows/payment-requests)**.

---

<a name="journal-entries"></a>
## Journal Entries

Journal entries are automatically generated when a Petty Cash Voucher is processed, but you can also view and manage them from the Petty Cash Voucher details page. This feature is typically used by accounting personnel for financial tracking and audit purposes.

### What are Journal Entries?

Journal entries are accounting records that track:
- Debits and credits for each transaction
- Which accounts are affected by the payment
- Financial impact on the company's books

### Viewing Journal Entries

1. Open a **Petty Cash Voucher** with **Approved** or **Closed** status.
2. Look for the **Journal Entries** section at the top of the page, which shows the current status of journal entries.

   ![Journal Entries Status Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792658955/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/1414ffa1-603a-40bd-aea8-7f1cdce1f0ff.png)

3. The **Create Journal Entry** form will appear. Fill in the following details:

   - **Description** – Clear explanation of the journal entry (e.g., "Adjustment for petty cash variance")
   - **Date** – Effective date of the journal entry
   - **Account** – Select the appropriate account from the dropdown menu
   - **Vendor** – Vendor name (auto-populated from Payment Request)
   - **Debit** – Enter the debit amount for each line
   - **Credit** – Enter the credit amount for each line

   ![Create Journal Entry Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792659286/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.2/810f205e-016e-47ea-9b8c-c3d65bfff966.png)

4. The system will automatically calculate the **Total** debits and credits at the bottom.

### Important Rules for Journal Entries

> ⚠️ **Critical Rule:** **Debits and credits must always balance.** This means total debits must equal total credits. If they don't balance, you cannot save the journal entry.

---

<a name="close-petty-cash-voucher"></a>
## Close Petty Cash Voucher

After the Payment Request associated with the Petty Cash Voucher is processed:

1. Return to the associated Petty Cash Voucher by clicking the link from the Related Petty Cash Voucher section.
2. Verify that all transactions and approvals are properly documented and completed.
3. Click on the **'Close Status'** to indicate that the financial transaction related to this voucher has been settled.

![Petty Cash Voucher Close](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709262420/Maxima/Outflows/Check%20Voucher/Screenshot_2024-03-01_at_11.06.17_AM_wfyd7c.png)

---

<a name="completion"></a>
## Completion: Close Payment Request

1. After the petty cash voucher is closed, return to the Payment Request and close it to complete the payment process.
2. This closure formally concludes the transaction in Maxima and will be reflected in the financial records.

For detailed instructions on closing Payment Requests, refer to the **[Payment Request Documentation](/{{route}}/{{version}}/outflows/payment-requests)**.

---

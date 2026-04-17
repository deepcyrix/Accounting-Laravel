# Cash Advances

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Cash Advance](#create-cash-advance)
- [Review Process](#review-process)
- [Approval of Cash Advance](#approve-cash-advance)
- [Create Payment Request](#create-payment-request)
- [Journal Entries](#journal-entries)
- [Liquidate Cash Advance](#liquidate-cash-advance)
- [Processing Returns or Reimbursements](#processing-returns-or-reimbursements)
- [Completion](#completion)

---

<a name="overview"></a>
## Overview

A Cash Advance facilitates immediate financial needs by providing employees or departments with funds upfront. It's designed to cover expenditures that cannot wait for the regular payment cycle, such as travel expenses or urgent project costs. A Cash Advance is tracked from issuance to liquidation to ensure accountability and proper usage of funds.

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Unlike other financial modules, **Cash Advances** do not require any pre-setup (such as Vendors or Projects) before creation.  
Users can directly initiate a Cash Advance request as long as they have the necessary authorization.

---

### Example of a Completed Cash Advance

The image below shows a **completed Cash Advance document**:

![Cash Advance Sample full Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772779188/Maxima/Outflows/Cash%20Advance/Version%201.2/cash-advance-full_t5tfcg.png)

- This document includes all the necessary details of the issued advance, along with its liquidation and closing information.  
- In this example, the **Cash Advance has no variance** in its **Cash Return/Reimbursement**, allowing it to be closed smoothly.  
- Once closed, the Cash Advance is fully reconciled, ensuring both accountability and compliance.

---

<a name="workflow"></a>
## Workflow of Cash Advances

- **Create Cash Advance**: Initiate a request for a Cash Advance, detailing the purpose and amount needed.
- **Review**: Assign reviewer to check the request.
- **Approve**: Obtain necessary signatory approvals.
- **Create Payment Request**: Following the approval of the Cash Advance, generate a Payment Request to formalize its disbursement.
- **Liquidate Cash Advance**: Upon the completion of the expenses, itemize the actual expenses incurred.
- **Process Returns/Reimbursements**: If there are unused funds, process the return; or adjust for additional reimbursement.
- **Close**: After liquidation and adjustments are completed, close the Cash Advance.

---

<a name="create-cash-advance"></a>
## Create Cash Advance

### Step 1: Initiate the Cash Advance
From the 'Outflows' menu, select 'Cash Advance' and click on the 'New' button to start a new form.

![Cash Advance Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772779423/Maxima/Outflows/Cash%20Advance/Version%201.2/new-cash-advance.drawio_pja21r.png)

- Choose **'Quick Create'** for a straightforward cash advance without a budget breakdown.
- Opt for **'With Budget Breakdowns'** if you need to allocate funds to specific budgeted items.

**Quick Create Form**

![Cash Advance Quick Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709520139/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-01_at_4.00.00_PM_pwpgcl.png)

![Cash Advance Quick Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772779787/Maxima/Outflows/Cash%20Advance/Version%201.2/new-cahs-advance_rsblor.png)

**With Budget Breakdowns Form**

![Cash Advance Breakdown Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709520138/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-01_at_4.00.49_PM_q0dfwr.png)

![Cash Advance Breakdown Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772779909/Maxima/Outflows/Cash%20Advance/Version%201.2/with_budget_breakdown_h0s7xd.png)

### Step 2: Completing the Form
- Provide the required details such as the requestor's name, date, purpose, and the budget amount.

![Cash Advance Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709524795/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-04_at_10.56.44_AM_exafhi.png)

- If you're using the 'With Budget Breakdown' option, click on 'Add Budget Item' to specify the expenses and their corresponding amounts and purposes.

![Cash Advance Item Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709520761/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-01_at_4.17.27_PM_bb8lan.png)

### Optional Step: Edit Signatories (If Necessary)

In the 'Review & Approval Workflow' at the bottom:

- Click 'Edit Signatories' to add or modify the signatories for the Cash Advances.
- Specify the signatory roles, select names, and positions as needed.
- Click 'Done' to save changes or 'Cancel' to exit without saving.

### Step 3: Save

- **Save as Draft**: If the request is not ready for submission, select 'Save as Draft' to enable future edits.

![Draft](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772782565/Maxima/Outflows/Cash%20Advance/Version%201.2/save_as_draft_i0xfgj.png)

### Step 4: Finalization and Submission

After saving, the request will appear in the 'Cash Advances' dashboard. If saved as a draft, it can still be edited by returning to the form.

Once you're ready to proceed:

- Click the **"Set for Review"** button to move the request into the review workflow.

![Set for Review Cash Advance](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772782915/Maxima/Outflows/Cash%20Advance/Version%201.2/set_for_review.drawio_g2cuzy.png)


---

<a name="review-process"></a>
## Review Process

Before a Cash Advance can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a notification (email and/or in-system) that they have been assigned to review a Cash Advance.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.

### Step-by-Step: Complete Review Flow

1. **Creator submits** Cash Advance for review (status: Draft → For Review)

   ![For Review Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772783038/Maxima/Outflows/Cash%20Advance/Version%201.2/add-reviewer.drawio_1_xwd9ez.png)


2. **Select Reviewer** 

   ![Select Reviewer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772783062/Maxima/Outflows/Cash%20Advance/Version%201.2/select-reviewer.drawio_uzzhfk.png)
   

3. **Reviewer receives notification**: "You have been assigned to review Cash Advance #CA..."

4. **Reviewer opens document** and chooses an action:

   ![Review Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772783126/Maxima/Outflows/Cash%20Advance/Version%201.2/document_review_form_e4pcvj.png)


### Important Notes

> {info} The Cash Advance will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---

<a name="approve-cash-advance"></a>
## Approval of Cash Advance

After the Cash Advance has been **reviewed**, the next step is to obtain the necessary approvals to proceed.

### Approval Permissions

1. **Authorized Roles**: 
   - If the **Account's Role** includes the permission as **Approver** of Cash Advances, the user will have access to the **Mark as Approved** button.  
   - Clicking this button will immediately approve the document and proceed to the next step.   
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772783342/Maxima/Outflows/Cash%20Advance/Version%201.2/mark-approve.drawio_xcpfgd.png)

2. **Pending Approval**:  
   - If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user.  
   - The system will display the document as pending until approved.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772783418/Maxima/Outflows/Cash%20Advance/Version%201.2/pending_wuneu5.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability.

Once approved, the status changes to **"Pending Liquidation"** and the Cash Advance is ready for payment processing.

![Payment req](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772783518/Maxima/Outflows/Cash%20Advance/Version%201.2/payment_req_gl05gz.png)

---

<a name="create-payment-request"></a>
## Create Payment Request

### Initiate the Payment Request

**Option 1:** Use the **'Create Payment Request'** button in the right-side panel for a seamless transition from the Cash Advance to creating its corresponding Payment Request.

![Cash Advance Create PRF](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709521221/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-01_at_11.05.25_AM_oimatz.png)

**Option 2:** Create the payment request from the Payment Request Page. Click 'Outflows' menu, select 'Payment Requests' and tap on the 'New' button. Select the Cash Advance ID from the Related Cash Advance select box.

**[Click here](/{{route}}/{{version}}/outflows/payment-requests)** to learn how to create a **Payment Request**.

>{info} The status of the Cash Advance must be **Pending Liquidation** for the Cash Advance to appear in the selection.

---

<a name="journal-entries"></a>
## Journal Entries

Journal entries are automatically generated when a Cash Advance is processed, but you can also view and manage them from the Cash Advance details page. This feature is typically used by accounting personnel for financial tracking and audit purposes.

### What are Journal Entries?

Journal entries are accounting records that track:
- Debits and credits for each transaction
- Which accounts are affected by the payment
- Financial impact on the company's books

### Viewing Journal Entries

1. Open a **Cash Advance** with **Approved** or **Closed** status.
2. Look for the **Journal Entries** section at the top of the page, which shows the current status of journal entries.

   ![Journal Entries Status Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772783802/Maxima/Outflows/Cash%20Advance/Version%201.2/journal.drawio_duap9n.png)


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

<a name="liquidate-cash-advance"></a>
## Liquidate Cash Advance

- Click on **'Attach Liquidation'** to encode the breakdown of the expenses.

  ![Cash Advance Liquidation Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772784691/Maxima/Outflows/Cash%20Advance/Version%201.2/attach_liquidation.drawio_yee6fp.png)

  > {info} Note: The Attach Liquidation button will only show if the Cash Advance has all the requirements to start the Liquidation process. Look to the right-side panel under 'For Liquidation Requirements' to ensure all pre-requisites are met. 

### Attaching Supporting Documents (Liquidation)

Within the **Manage Attach Liquidation** interface, users can break down the **actual expenses** incurred using the funds from the Cash Advance. Each line item entered represents an expense tied to the approved budget.

You can **add or remove multiple liquidation items** as needed, using the actual breakdown of your expenses.

---

#### Liquidation Rules:

- **Total Budget Amount**: Must **not exceed** the approved Cash Advance amount.
- **Total Actual Amount**: May be **higher or lower** than the budget. If there's a difference:
  - It will be recorded as **Over Budget** if actual exceeds the budget.
  - It will be recorded as **Under Budget** if actual is less than the budget.

---

#### Add Items

- Click **"Add Liquidation Item"** to add a new row for each actual expense.
- Fill in the fields such as:
  - **Date**
  - **Budget Item**
  - **Actual Amount**
  - **Supplier**
  - **Reference Number**
  - **VAT Category**
  - **Deductibility**

![Example liquidation blank form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772786170/Maxima/Outflows/Cash%20Advance/Version%201.2/manage_liquidation_nyavyu.png)

---

#### Saving Items

Each item must be saved **individually** using the **Save (💾) icon button** on the right-hand side of the row.

> **Note:** *If you forget to save an item, it won't be included in the liquidation total.*

![Save Button Liquidation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772786319/Maxima/Outflows/Cash%20Advance/Version%201.2/save_mvsoin.png)

---

#### Submit Liquidation

Once all items have been added and saved, click the **"Submit Liquidation"** button to finalize.

![Submit Liquidation button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772786426/Maxima/Outflows/Cash%20Advance/Version%201.2/submit_liquidation.drawio_yhlyuq.png)

> {warning} Submitting the liquidation will lock the record — **you will no longer be able to edit or remove any items**. Make sure everything is correct and complete before submission.

---

<a name="processing-returns-or-reimbursements"></a>
## Processing Returns or Reimbursements

If a **Cash Advance** has been **liquidated** but resulted in an **Over Budget** or **Under Budget** amount, the user must record the **actual return or reimbursement** before the Cash Advance can be closed.

### When Over/Under Budget Is Detected

When an over/under budget is present, a **validation alert** will prevent the closure of the Cash Advance until the corresponding adjustment is recorded.

To begin:

- Click the **highlighted icon** in the **Actions** column to open the **Return/Reimbursement entry form**.

![No CALF Validation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754304110/Maxima/Outflows/Cash%20Advance/Version%201.1/FireShot_Capture_051_-_Cash_Advance_Details_-_Maxima_-_maxima.test_pd2nuy.png)

> {info}**Note:** You must enter the **exact amount** of the over/under budget to proceed.

---

### Filling the Adjustment Form

Once the entry icon is clicked:

- Enter the amount based on the system-detected over/under budget.
- Provide relevant remarks or documentation as necessary.
- Save the entry to finalize the adjustment.

![CALF Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754304128/Maxima/Outflows/Cash%20Advance/Version%201.1/Screenshot_2025-08-04_at_18.39.05_gstxsk.png)

---

After successfully submitting the adjustment form, the **"Close Status"** button will appear, allowing the user to finalize and close the cash advance transaction.

> {info}**Reminder:** A Cash Advance cannot be closed until all liquidation and return/reimbursement requirements are fulfilled.

---

<a name="completion"></a>
## Completion: Close Cash Advance

- The system will update the cash advance status to reflect the liquidation.
- Verify all entries and attachments are correct and complete.
- Once verified, the cash advance can be marked as **'Liquidated'**.
- If all funds have been accounted for, the process can be marked as **'Closed'**.

![Cash Advance Closed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709525296/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-01_at_5.25.00_PM_cfoe5a.png)

---

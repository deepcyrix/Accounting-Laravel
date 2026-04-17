# Project Cash Advances

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Project Cash Advance](#create-project-cash-advance)
- [Review Process](#review-process)
- [Approval of Project Cash Advance](#approve-project-cash-advance)
- [Create Payment Request](#create-payment-request)
- [Journal Entries](#journal-entries)
- [Liquidate Project Cash Advance](#liquidate-project-cash-advance)
- [Processing Returns or Reimbursements](#processing-returns-or-reimbursements)
- [Completion](#completion)

---

<a name="overview"></a>
## Overview

Project Cash Advance is specifically designed to support the financial requirements of ongoing projects. It provides project teams with immediate access to funds necessary for project-related expenses, facilitating smooth project execution and management. This advance ensures projects can proceed without financial hindrance, emphasizing accountability and precise tracking of fund usage.

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Project Cash Advance**, certain pre-requisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Set-up
- **Project**: A project must be created and available for selection. Each project cash advance should be associated with a project for proper tracking and reporting.

Without these, **Project** field will not appear in the Project Cash Advance form.

- **[Click Here](/{{route}}/{{version}}/masterlists/projects)** to view the full manual for **Project** creation.

![Project Cash Advance Sample full Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758357135/Maxima/Outflows/Project%20Cash%20Advance/Version%201.1/FireShot_Capture_059_-_Project_Cash_Advance_Details_-_Maxima_-_maxima.test_aqtxj9.png)

The example above shows a **Project Cash Advance** that has:
- **Zero Variance** in both **Cash Return** and **Reimbursement**, meaning the full advance amount was properly accounted for.  
- An associated **Payment Request**, which was linked to the project for settlement.  

This illustrates a complete cycle where the cash advance is fully liquidated and tied to the related payment, making it eligible for closure.

---

<a name="workflow"></a>
## Workflow of Project Cash Advances

- **Create Project Cash Advance**: Begin by requesting a Project Cash Advance explicitly for a project, detailing the anticipated expenses and the total amount requested.
- **Review**: Assign reviewer to check the request.
- **Approve**: Obtain necessary signatory approvals.
- **Create Payment Request**: Once approved, formalize the fund's release by generating a Payment Request.
- **Liquidate Project Cash Advance**: After incurring the project expenses, compile and itemize the actual costs.
- **Process Returns/Reimbursements**: Should there be any surplus funds, initiate the return process; or reconcile for reimbursement.
- **Close**: Conclude the process by closing the Project Cash Advance request.

---

<a name="create-project-cash-advance"></a>
## Create Project Cash Advance

### Step 1: Creating a Project Cash Advance
From the 'Outflows' menu, select 'Project Cash Advance' and click on the 'New' button to start a new form.

![Project Cash Advance Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709280250/Maxima/Outflows/Project%20Cash%20Advance/Screenshot_2024-03-01_at_3.27.00_PM_evwljw.png)

- Choose **'Quick Create'** for a straightforward Project Cash Advance without a budget breakdown.
- Opt for **'With Budget Breakdowns'** if you need to allocate funds to specific budget items.

**Quick Create Form**

![Project Cash Advance Quick Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709280256/Maxima/Outflows/Project%20Cash%20Advance/Screenshot_2024-03-01_at_4.00.00_PM_z8ey1n.png)

![Project Cash Advance Quick Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773038700/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/proj-cash-adv-form_py5lyp.png)

**With Budget Breakdowns Form**

![Project Cash Advance Breakdown Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709280259/Maxima/Outflows/Project%20Cash%20Advance/Screenshot_2024-03-01_at_4.00.49_PM_sojw6i.png)

![Project Cash Advance Breakdown Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773038821/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/proj-cash-adv-form-breakdown_uippct.png)

### Step 2: Completing the Form
- Complete the form by providing the required details such as the requestor's name, date, purpose, and the budget amount.

![Project Cash Advance Filled Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773039198/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/pca-fill_imrjlx.png)

- If you're using the 'With Budget Breakdown' option, click on 'Add Budget Item' to specify the expenses and their corresponding amounts and purposes.

![Project Cash Advance Breakdown](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709281077/Maxima/Outflows/Project%20Cash%20Advance/Screenshot_2024-03-01_at_4.17.27_PM_dfuwgf.png)

### Optional Step: Edit Signatories (If Necessary)

In the 'Review & Approval Workflow' at the bottom:

- Click 'Edit Signatories' to add or modify the signatories for the Project Cash Advances.
- Specify the signatory roles, select names, and positions as needed.
- Click 'Done' to save changes or 'Cancel' to exit without saving.

### Step 3: Save

- **Save as Draft**: If the request is not ready for submission, select 'Save as Draft' to enable future edits.

![Save as Draft](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773039284/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/save_as_draft_g9iln3.png)

### Step 4: Finalization and Submission

After saving, the request will appear in the 'Project Cash Advances' dashboard. If saved as a draft, it can still be edited by returning to the form.

Once you're ready to proceed:

- Click the **"Set for Review"** button to move the request into the review workflow.

![Set for Review Project Cash Advance](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773040544/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/pca-set-for-review.drawio_trfvp9.png)

---

<a name="review-process"></a>
## Review Process

Before a Project Cash Advance can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a notification (email and/or in-system) that they have been assigned to review a Project Cash Advance.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.

### Step-by-Step: Complete Review Flow

1. **Creator submits** Project Cash Advance for review (status: Draft → For Review)

   ![For Review Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773040694/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/assign_reviewer_adojnz.png)
   


2. **Select Reviewer**

   ![Select Reviewer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773040786/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/select-reviewer.drawio_zptwtg.png)
   

3. **Reviewer receives notification**: "You have been assigned to review Project Cash Advance #PCA..."

4. **Reviewer opens document** and chooses an action:

   ![Review Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773040836/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/document_review_form_woqq9a.png)
   

### Important Notes

> {info} The Project Cash Advance will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---

<a name="approve-project-cash-advance"></a>
## Approval of Project Cash Advance

After the Project Cash Advance has been **reviewed**, the next step is to obtain the necessary approvals to proceed.

### Approval Permissions

1. **Authorized Roles**: 
   - If the **Account's Role** includes the permission as **Approver** of Project Cash Advances, the user will have access to the **Mark as Approved** button.  
   - Clicking this button will immediately approve the document and proceed to the next step.   
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773041241/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/mark_as_approve_ulakwt.png)

2. **Pending Approval**:  
   - If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user.  
   - The system will display the document as pending until approved.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773041127/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/not_authorized_sygyti.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability.

Once approved, the status changes to **"Pending Liquidation"** and the Project Cash Advance is ready for payment processing.
![Pending Liquidation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773041410/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/pending_liq_nqhnvx.png)

---

<a name="create-payment-request"></a>
## Create Payment Request

### Initiate the Payment Request

**Option 1:** Use the **'Create Payment Request'** button in the right-side panel for a seamless transition from the Project Cash Advance to creating its corresponding Payment Request.

![Project Cash Advance PRF](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709282912/Maxima/Outflows/Project%20Cash%20Advance/Screenshot_2024-03-01_at_11.38.48_AM_vebml1.png)

**Option 2:** Create the payment request from the Payment Request Page. Click 'Outflows' menu, select 'Payment Requests' and tap on the 'New' button. Select the Project Cash Advance ID from the Related Project Cash Advance select box.

**[Click here](/{{route}}/{{version}}/outflows/payment-requests)** to learn how to create a **Payment Request**.

>{info} The status of the Project Cash Advance must be **Pending Liquidation** for the Project Cash Advance to appear in the selection.

---

<a name="journal-entries"></a>
## Journal Entries

Journal entries are automatically generated when a Project Cash Advance is processed, but you can also view and manage them from the Project Cash Advance details page. This feature is typically used by accounting personnel for financial tracking and audit purposes.

### What are Journal Entries?

Journal entries are accounting records that track:
- Debits and credits for each transaction
- Which accounts are affected by the payment
- Financial impact on the company's books

### Viewing Journal Entries

1. Open a **Project Cash Advance** with **Approved** or **Closed** status.
2. Look for the **Journal Entries** section at the top of the page, which shows the current status of journal entries.

   ![Journal Entries Status Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773041584/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/manage_joun_entry_i1ppfh.png)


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

<a name="liquidate-project-cash-advance"></a>
## Liquidate Project Cash Advance

- Click on **'Attach Liquidation'** to encode the breakdown of the expenses.

  ![Project Cash Advance Liquidation Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773041970/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/attach_liquidation_uslelr.png)

  > {info} Note: The Attach Liquidation button will only show if the Project Cash Advance has all the requirements to start the Liquidation process. Look to the right-side panel under 'For Liquidation Requirements' to ensure all prerequisites are met. 

### Attaching Supporting Documents (Liquidation)

Within the **Manage Attach Liquidation** interface, users can break down the **actual expenses** incurred using the funds from the Project Cash Advance. Each line item entered represents an expense tied to the approved budget.

You can **add or remove multiple liquidation items** as needed, using the actual breakdown of your expenses.

---

#### Liquidation Rules:

- **Total Budget Amount**: Must **not exceed** the approved Project Cash Advance amount.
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

![Example liquidation blank form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773042207/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/liquidation_form_cegbei.png)

---

#### Saving Items

Each item must be saved **individually** using the **Save (💾) icon button** on the right-hand side of the row.

> *If you forget to save an item, it won't be included in the liquidation total.*

![Save Button Liquidation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773042288/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/save_liquidation_wltqwy.png)

---

#### Submit Liquidation

Once all items have been added and saved, click the **"Submit Liquidation"** button to finalize.

![Submit Liquidation button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773042414/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/submit_liquidatioon.drawio_i7zipg.png)

> {warning} Submitting the liquidation will lock the record — **you will no longer be able to edit or remove any items**. Make sure everything is correct and complete before submission.

---

<a name="processing-returns-or-reimbursements"></a>
## Processing Returns or Reimbursements

If a **Project Cash Advance** has been **liquidated** but resulted in an **Over Budget** or **Under Budget** amount, the user must record the **actual return or reimbursement** before the Project Cash Advance can be closed.

### When Over/Under Budget Is Detected

When over/under budget is present, a **validation alert** will prevent the closure of the Project Cash Advance until the corresponding adjustment is recorded.

To begin:

- Click the **highlighted icon** in the **Actions** column to open the **Return/Reimbursement entry form**.

![No CALF Validation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773042540/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/over-budget.drawio_cdxrhg.png)

> {info}**Note:** You must enter the **exact amount** of the over/under budget to proceed.

---

### Filling the Adjustment Form

Once the entry icon is clicked:

- Enter the amount based on the system-detected over/under budget.
- Provide relevant remarks or documentation as necessary.
- Save the entry to finalize the adjustment.

![CALF Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773042660/Maxima/Outflows/Project%20Cash%20Advance/Version%201.2/cal_valid_kvloor.png)

---

After successfully submitting the adjustment form, the **"Close Status"** button will appear, allowing the user to finalize and close the project cash advance transaction.

> {info}**Reminder:** A Project Cash Advance cannot be closed until all liquidation and return/reimbursement requirements are fulfilled.

---

<a name="completion"></a>
## Completion: Close Project Cash Advance

- The system will update the project cash advance status to reflect the liquidation.
- Verify all entries and attachments are correct and complete.
- Once verified, the project cash advance can be marked as **'Liquidated'**.
- If all funds have been accounted for, the process can be marked **'Closed'**.

![Project Cash Advance Closed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709285761/Maxima/Outflows/Project%20Cash%20Advance/Screenshot_2024-03-01_at_5.25.00_PM_i684qi.png)

---

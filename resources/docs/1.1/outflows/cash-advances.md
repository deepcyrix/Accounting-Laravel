# Cash Advances

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Cash Advance](#create-cash-advance)
- [Approval of Cash Advance](#approve-cash-advance)
- [Create Payment Request](#create-payment-request)
- [Liquidate Cash Advance](#liquidate-cash-advance)
- [Processing Returns or Reimbursements](#processing-returns-or-reimbursements)
- [Completion](#completion)

<a name="overview"></a>
## Overview
----

A Cash Advance facilitates immediate financial needs by providing employees or departments with funds upfront. It's designed to cover expenditures that cannot wait for the regular payment cycle, such as travel expenses or urgent project costs. A Cash Advance is tracked from issuance to liquidation to ensure accountability and proper use of funds.

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting
---

Unlike other financial modules, **Cash Advances** do not require any pre-setup (such as Vendors or Projects) before creation.  
Users can directly initiate a Cash Advance request as long as they have the necessary authorization.

---

### Example of a Completed Cash Advance

The image below shows a **sample completed Cash Advance document**:

![Cash Advance Sample full Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758355943/Maxima/Outflows/Cash%20Advance/Version%201.1/FireShot_Capture_058_-_Cash_Advance_Details_-_Maxima_-_maxima.test_voy650.png)

- This document includes all the necessary details of the issued advance, along with its liquidation and closing information.  
- In this example, the **Cash Advance has no variance** in its **Cash Return/Reimbursement**, allowing it to be closed smoothly.  
- Once closed, the Cash Advance is fully reconciled, ensuring both accountability and compliance.


<a name="workflow"></a>
## Workflow of Cash Advances
----

-   **Create Cash Advance**: Initiate a request for a Cash Advance, detailing the purpose and amount needed.
-   **Create a Payment Request**: Following the approval of the Cash Advance, generate a Payment Request to formalize the disbursement of the advance.
-   **Liquidate Cash Advance**: Upon the completion of the expenses for which the advance was granted, itemize the actual expenses incurred. If there are any unused funds, process the return to the company or adjust the amount for reimbursement.
-   **Close Cash Advance**: After the liquidation process is complete and all adjustments have been made, close the Cash Advance request to finalize the transaction.

![Cash Advance Workflow Part A](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754297421/Maxima/Outflows/Cash%20Advance/Version%201.1/CA_Process_Flow_v1.1_A_Part_sommku.png)

![Cash Advance Workflow Part B](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754297421/Maxima/Outflows/Cash%20Advance/Version%201.1/CA_Process_Flow_v1.1_B_Part_ovwb2h.png)

This workflow provides a high-level overview of managing Cash Advances within Maxima.

<a name="create-cash-advance"></a>
##Create Cash Advance

#### Step 1: Initiate the Cash Advance
From the 'Outflows' menu, select 'Cash Advance' and click on the 'New' button to start a new form.
![Cash Advance Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709520076/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-04_at_10.18.53_AM_qrucl4.png)
-   Choose ‘Quick Create’ for a straightforward cash advance without a budget breakdown. 
-   Opt for 'With Budget Breakdowns' if you need to allocate funds to specific budget items.

**Quick Create Form**

![Cash Advance Quick Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709520139/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-01_at_4.00.00_PM_pwpgcl.png)

![Cash Advance Quick Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709520221/Maxima/Outflows/Cash%20Advance/FireShot_Capture_018_-_New_Cash_Advance_-_Maxima_-_maxima.deepofficehub.com_nsmorg.png)
&nbsp;

**With Budget Breakdowns Form**

![Cash Advance Breakdown Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709520138/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-01_at_4.00.49_PM_q0dfwr.png)

![Cash Advance Breakdown Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709520212/Maxima/Outflows/Cash%20Advance/FireShot_Capture_019_-_New_Cash_Advance_-_Maxima_-_maxima.deepofficehub.com_cvy1aj.png)


&nbsp; 
#### Step 2: Completing the Form
-   Complete the form by providing the required details such as the requestor's name, date, purpose, and the budget amount.

![Cash Advance Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709524795/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-04_at_10.56.44_AM_exafhi.png)

-   If you're using the 'With Budget Breakdown' option, click on 'Add Budget Item' to specify the expenses and their corresponding amounts and purposes.

![Cash Advance Item Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709520761/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-01_at_4.17.27_PM_bb8lan.png)

&nbsp; 
#### Optional Step: Edit Signatories (If Necessary)

In the 'Admin Section' at the bottom:

-   Click 'Edit Signatories' to add or modify the signatories for the Cash Advances.
-   Specify the signatory roles, select names, and positions as needed.
-   Click 'Done' to save changes or 'Cancel' to exit without saving.


&nbsp; 
#### Step 3: Save Options

-   **Save as Draft**: If the request is not ready for submission, select 'Save as Draft' to enable future edits.
-   **Save for Printing**: Once all details are finalized and you're ready to proceed, choose 'Save for Printing'. This action will generate a printable version and move the request forward in the process.

&nbsp; 
#### Step 4: Finalization and Submission

After saving, the request will appear in the 'Cash Advances' dashboard. If saved as a draft, it can be edited by returning to the form. However, once it is finalized and saved for printing, no further edits can be made. This ensures the integrity of the payment information as it moves to the approval stage.


<a name="approve-cash-advance"></a>
## Approval of Cash Advance
---
After creating a Cash Advance, the next step is to obtain the necessary approvals to proceed with the payment. Here's how you can manage the approval process in Maxima:

### Approval Permissions

- If the **Account's Role** includes the permission to **Approver** Cash Advances, the user will have access to the **Mark as Approved** button.  
  - Clicking this button will immediately approve the document and proceed to the next step in the payment process.  

- If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user with the necessary permissions.  
  - In this case, the document will remain in a pending state until it is approved by a higher-ranking user or someone with the appropriate role.

### Key Points

1. **Authorized Roles**:  
   - Only accounts with roles that include the `Approver` permission can approve Cash Advances.  
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736861432/Maxima/Outflows/Cash%20Advance/Version%201.1/d031xyuxqhycvmlp8alx.png)

2. **Pending Approval**:  
   - If the current user lacks approval permissions, the system will display the document as pending until it is reviewed and approved by a qualified user.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736861476/Maxima/Outflows/Cash%20Advance/Version%201.1/brbkhcayzphazdgx6tt0.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability within the approval process.

By following this structured workflow, Maxima ensures that payment approvals are handled securely and by the appropriate personnel.
&nbsp; 

<a name="create-payment-request"></a>
##Create Payment Request

#### Initiate the Payment Request
**Option 1:** You may use the 'Create Payment Request' button in the right-side panel for a seamless transition from the Cash Advance to creating its corresponding Payment Request.

![Cash Advance Create PRF](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709521221/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-01_at_11.05.25_AM_oimatz.png)

**Option 2:** You may create the payment request from the Payment Request Page: From the 'Outflows' menu, select 'Payment Requests' and click on the 'New' button to start a new form. Select the Cash Advance ID from the Related Cash Advance select box. 

**[Click here](/{{route}}/{{version}}/outflows/payment-requests)** to learn how to create a **Payment Request**.

>{info} The status of the Cash Advance must be **Pending Liquidation** for the Cash Advance to appear in the selection.

<a name="liquidate-cash-advance"></a>

## Liquidate Cash Advance
---

-   Click on 'Attach Liquidation' to begin breaking down the expenses.

  ![Cash Advance Liquidation Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709524564/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-04_at_11.55.48_AM_rysl3d.png)

  > {info} Note: The Attach Liquidation button will only show if the Cash Advance has all the requirements to start the Liquidation process. Look to the right-side panel under 'For Liquidation Requirements' to ensure all prerequisites are met. 


### Attaching Supporting Documents (Liquidation)
---

Within the **Manage Attach Liquidation** interface, users can break down the **actual expenses** incurred using the funds from the Cash Advance. Each line item entered represents an expense tied to the approved budget.

You can **add or remove multiple liquidation items** as needed, using the actual breakdown of your expenses.

---

#### Liquidation Rules:

- **Total Budget Amount**:  
  Must **not exceed** the approved **Cash Advance amount**.

- **Total Actual Amount**:  
  May be **higher or lower** than the budget. If there's a difference:
  - It will be recorded as **Over Budget** if the actual exceeds the budget.
  - It will be recorded as **Under Budget** if the actual is less than the budget.

---

#### Add Items

- Click **"Add Liquidation Item"** to add a new row for each actual expense.
- Fill in the fields such as:
  - **Date**
  - **Budget Item**
  - **Actual Amount**
  - **Supplier**
  - **Reference Number**

![Example liquidation blank form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754301820/Maxima/Outflows/Cash%20Advance/Version%201.1/FireShot_Capture_049_-_Manage_Liquidation_Items_-_Maxima_-_maxima.test_1_uoizh2.png)

---

#### Saving Items

Each item must be saved **individually** using the **Save (💾) icon button** on the right-hand side of the row.

> *If you forget to save an item, it won't be included in the liquidation total.*

![Save Button Liquidation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754301820/Maxima/Outflows/Cash%20Advance/Version%201.1/Screenshot_2025-08-04_at_17.42.30_owpcdm.png)

---

#### Submit Liquidation

Once all items have been added and saved, click the **"Submit Liquidation"** button to finalize.

![Submit Liquidation button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754302139/Maxima/Outflows/Cash%20Advance/Version%201.1/FireShot_Capture_050_-_Manage_Liquidation_Items_-_Maxima_-_maxima.test_ojlrwg.png)

> {warning} Submitting the liquidation will lock the record — **you will no longer be able to edit or remove any items**. Make sure everything is correct and complete before submission.

---

This process ensures accurate tracking of actual expenses versus budgeted amounts and supports financial transparency within your organization.

<a name="processing-returns-or-reimbursements"></a>
## Processing Returns or Reimbursements
---

If a **Cash Advance** has been **liquidated** but resulted in an **Over Budget** or **Under Budget** amount, the user must record the **actual return or reimbursement** before the Cash Advance can be closed.

This process ensures that the financial records accurately reflect any money returned to the company or additional amounts reimbursed to the requester.

---

### When Over/Under Budget Is Detected

When over/under budget is present, a **validation alert** will prevent the closure of the Cash Advance until the corresponding adjustment is recorded.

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



<a name="completion"></a>

## Completion: Close Cash Advance
---

-   The system will update the cash advance status to reflect the liquidation.
-   Verify all entries and attachments are correct and complete.
-   Once verified, the cash advance can be marked as 'Liquidated', and if all funds have been accounted for, the process can be marked 'Closed'

![Cash Advance Closed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709525296/Maxima/Outflows/Cash%20Advance/Screenshot_2024-03-01_at_5.25.00_PM_cfoe5a.png)
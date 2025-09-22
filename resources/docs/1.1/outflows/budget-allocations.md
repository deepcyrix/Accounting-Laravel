# Budget Allocations

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Period](#create-period)
- [Period and Item](#period-and-item)
- [Approve Period](#approve-period)
- [Linking Payment Request](#linking-payment-request)
- [Bank Reconciled](#bank-reconciled)
- [Completion](#completion)

<a name="overview"></a>
## Overview
----

Budget Allocation  in Maxima is designed to plan and record expected future or recurring expenses. This forward-looking tool enables organizations to allocate funds efficiently, ensuring financial resources are earmarked for upcoming expenditures, thereby enhancing budgetary control and financial forecasting.

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting
---

Before creating a **Budget Allocation**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every budget allocation is tied to a recognized entity.
Without these, the fields for **Vendor** will not appear in the Budget Allocation form.
- **Project**: A project must also be created and available for selection. Each budget allocation should be associated with a project for proper tracking and reporting.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.
- **[Click Here](/{{route}}/{{version}}/masterlists/projects)** to view the full manual for **Project** creation.

<a name="workflow"></a>
## Workflow
---

The **Budget Allocation workflow** in Maxima provides a clear view of how funds are earmarked, tracked, and ultimately closed.  

Based on the image above, a Budget Allocation can progress through the following flow:

1. **Create Period** – A budget period is first defined to set the scope and timeframe for the allocation.  
2. **Assign Items** – Specific budget items (e.g., recurring costs, project-related expenses) are added within the period.  
3. **Approval** – Once set, the allocation must be reviewed and approved before it becomes valid for use.  

From here, the process can conclude in **two possible ways**:  
- **Linking to a Payment Request**: The budget allocation serves as the source of funds for a Payment Request. This ensures actual disbursements remain within approved budget limits.  
- **Bank Reconciliation**: Alternatively, the allocation can be closed by reconciling it directly with actual bank transactions, confirming that allocated funds were utilized as intended.  

This dual-path approach allows flexibility: allocations can either be enforced at the request level or reconciled against real financial movements, supporting tighter financial control and transparency.


![Budget Allocation Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758519400/Maxima/Outflows/Budget%20Allocation/Version%201.1/Budget_Allocation_v1.1_Workflow_aeer6g.png)


<a name="create-period"></a>
## Create Period
---

### **Access the Module:**

   - Navigate to the ‘Budget Allocations’ section under ‘Outflows’ menu.
    -   You will see a summary of all entries categorized by their status (Draft, Ongoing, Completed).

### **Add a New Entry:**

-   Click on the "+ New" button to record a Budget Allocation.
![Budget Allocation New Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709216547/Maxima/Outflows/Budget%20Allocation/Screenshot_2024-02-29_at_10.19.50_PM_bztfcs.png)
-    Select the applicable frequency from the dropdown (Onetime, Daily, Weekly, Monthly, Quarterly, and Yearly) on when you expect to pay the budget allocation.
![Budget Allocation New Dropdown](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709216719/Maxima/Outflows/Budget%20Allocation/Screenshot_2024-02-29_at_10.24.01_PM_kglco8.png)
-   You will be directed to the "New Budget Allocation" form where you can input details of the transaction.
![Budget Allocation Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709216932/Maxima/Outflows/Budget%20Allocation/FireShot_Capture_001_-_New_Budget_Allocation_-_Maxima_-_maxima.deepofficehub.com_ofzgcc.png)


&nbsp;
**Filling Out the Budget Allocation Form:**
-  Project/Client Name: Select the project or client for which the budget is being allocated.

-  Payee Name: Choose the vendor or service provider who will receive the payment, or add a new one if necessary.
>{info} Selecting a vendor: choose an existing vendor from the dropdown menu, which displays a list of vendors along with available or related projects.
-  Requested By: Enter the name of the individual requesting the budget allocation.
-  Approximate Date: Set an estimated date for when the funds will be utilized.
-  Purpose: Describe the reason for the budget allocation to ensure clarity and proper tracking.
-  Expense Description and Breakdown: List the expected expenses related to the budget allocation. Use the "+ Add Expense Item" button to detail each item and its anticipated cost.

![Budget Allocation Form Fill up](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709218424/Maxima/Outflows/Budget%20Allocation/Screenshot_2024-02-29_at_10.38.57_PM_k33wjw.png)

&nbsp;
**Save the Entry:**
-   Once all details are filled in, you can save the entry as a draft, or if complete, save it to reflect in the budget allocation records.

Once you've created an entry in the Budget Allocations module, the system will automatically set its status to "Draft" This status indicates that the budget allocation is expected but has not yet been approved.

&nbsp;

<a name="period-and-item"></a>
## Period and Item Overview
---
When creating a new **Budget Allocation** record, the system will automatically redirect you to the **Period Detail Page**. A **Period** serves as a **grouping container** for all related inflow entries created during the session.

Each Period can contain **multiple entries**, representing the individual inflows that belong to that batch.

---

#### 🧾 Viewing Period Table

After creation, you will see the newly created period listed in the table.

![Period Table](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758523121/Maxima/Outflows/Budget%20Allocation/Version%201.1/Screenshot_2025-09-22_at_14.35.37_kwnbfm.png)

- Each row represents a Period.
- To see the entries grouped under a Period, click the **Breakdown** button (highlighted).

---

#### 📂 Breakdown of Entries

Clicking the **Breakdown** icon will expand and show the list of **individual entries** created under that specific period.

![Breakdown Table](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758523123/Maxima/Outflows/Budget%20Allocation/Version%201.1/Screenshot_2025-09-22_at_14.36.05_kc6nw5.png)

- This view helps users confirm which items have been included.
- Each entry contains its own details, such as payor, amount, and document info.

---

#### 📋 Period Document Sample

Here's an example of a completed **Period Document**. The highlighted section shows the breakdown of **entries grouped under this period**.

![Period Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758523075/Maxima/Outflows/Budget%20Allocation/Version%201.1/FireShot_Capture_071_-_Budget_Allocation_Details_-_Maxima_-_maxima.test_knimvx.png)

- This form acts as a summary view for the grouped entries.
- You can review or print this document for records or internal validation.

---

> ✅ **Tip:** Use the breakdown feature to quickly audit all entries under a period without navigating away from the table view.

<a name="approve-period"></a>
## Approve Period
---

### **Approving of Budget Allocation:**

### Approval Permissions

- If the **Account's Role** includes the permission to **Approver** Budget Allocation, the user will have access to the **Mark as Approved** button.  
  - Clicking this button will immediately approve the document and proceed to the next step in the payment process.  

- If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user with the necessary permissions.  
  - In this case, the document will remain in a pending state until it is approved by a higher-ranking user or someone with the appropriate role.

### Key Points

1. **Authorized Roles**:  
   - Only accounts with roles that include the `Approver` permission can approve Budget Allocation.  
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758523585/Maxima/Outflows/Budget%20Allocation/Version%201.1/FireShot_Capture_067_-_Budget_Allocation_Details_-_Maxima_-_maxima.test_oq9ydz.png)

2. **Pending Approval**:  
   - If the current user lacks approval permissions, the system will display the document as pending until it is reviewed and approved by a qualified user.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758523750/Maxima/Outflows/Budget%20Allocation/Version%201.1/Screenshot_2025-09-22_at_14.48.31_ictfwu.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability within the approval process.

By following this structured workflow, Maxima ensures that payment approvals are handled securely and by the appropriate personnel.
&nbsp;

### Approved Period

When a **Budget Allocation Period** is approved, all budget items under that period are **automatically approved as well**. This ensures that allocations are treated as a single cohesive plan, rather than requiring item-by-item approval.  

Once approved, the system provides two possible paths to complete the Budget Allocation:  

1. **Linking to Payment Request** – Approved budget items can be tied directly to a Payment Request, ensuring that disbursements align with pre-approved allocations.  
2. **Bank Reconciliation from Bank Transaction** – Alternatively, the allocation can be closed by matching it with actual transactions during the reconciliation process, confirming that funds were used according to the plan.  

The image below shows an example of an approved period, where items are validated and ready to proceed through either completion option.  

![Approved Item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758521012/Maxima/Outflows/Budget%20Allocation/Version%201.1/FireShot_Capture_068_-_Budget_Allocation_Details_-_Maxima_-_maxima.test_qc70be.png) 


<a name="linking-payment-request"></a>
## Linking Payment Request
---

Linking a **Budget Allocation** to a **Payment Request** formalizes the allocation into an official document. This process helps avoid duplicate expense entries and ensures that allocated funds are properly tied to approved disbursements.  

### How to Link a Payment Request
1. Click the **"Link Payment Request"** button.  
   - A modal window will appear, allowing you to search and select a valid Payment Request.  
   - Only **Approved Payment Requests** are available for linking.  

   ![Modal Link Payment Request](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758520963/Maxima/Outflows/Budget%20Allocation/Version%201.1/Screenshot_2025-09-22_at_13.42.06_w8uicu.png)

2. From the modal, choose the Payment Request entry to link.  
   - Specify the **amount** you want to allocate to that Payment Request.  
   - The system allows partial linking (less than the requested total) or full linking (equal to the requested total).  

   ![Modal Selecting Payment Request](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758520962/Maxima/Outflows/Budget%20Allocation/Version%201.1/Screenshot_2025-09-22_at_13.42.20_lex7hl.png)

### Examples

- **Partial Linking (Not Completed):**  
  If the amount allocated is less than the Payment Request’s total requested amount, the Budget Allocation will remain **incomplete**.  

  ![Budget Allocation Low Amount](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758520963/Maxima/Outflows/Budget%20Allocation/Version%201.1/Screenshot_2025-09-22_at_13.43.10_zech2o.png)

- **Fully Linked (Completed):**  
  When the Budget Allocation total is fully matched (either by one or multiple Payment Requests), the allocation is marked as **completed**.  

  ![Budget Allocation Completed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758521012/Maxima/Outflows/Budget%20Allocation/Version%201.1/FireShot_Capture_069_-_Budget_Allocation_Details_-_Maxima_-_maxima.test_vttzgz.png)

---


<a name="bank-reconciled"></a>
## Bank Reconciled
---

Budget Allocation can also be completed through **Bank Reconciliation**. This option is used when there is no formal document for the expense (e.g., no Payment Request) and the cost was recorded directly from the bank as an **automatic expense**.

![Budget Allocation Bank Recon Option](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758521932/Maxima/Outflows/Budget%20Allocation/Version%201.1/Screenshot_2025-09-22_at_14.13.13_li5s3w.png)

### Steps to Reconcile

1. **Redirect to Bank Transaction**  
   - Click **"Click Here"** from the Budget Allocation details.  
   - You will be redirected to the **Bank Transaction** list.  
   - Locate the specific transaction that corresponds to the expense.  

   ![Bank Transaction Table](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758521937/Maxima/Outflows/Budget%20Allocation/Version%201.1/Screenshot_2025-09-22_at_14.13.52_cd9qko.png)

   > {info} Only **Withdrawal** entries will be considered as expenses for reconciliation. Deposits are not eligible.  

2. **Open the Reconciliation Modal**  
   - Click the **Unreconciled** badge next to the transaction.  
   - A pop-up modal will appear.  
   - Select **Edit** from the upper-right corner of the modal.  

   ![Bank Recon Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758521930/Maxima/Outflows/Budget%20Allocation/Version%201.1/Screenshot_2025-09-22_at_14.15.28_zagwql.png)

3. **Select Budget Allocation**  
   - From the modal, search and select the **Budget Allocation** entry using its **code name**.  
   - Confirm the reconciliation.  

   ![Bank Recon Selected BA](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758521935/Maxima/Outflows/Budget%20Allocation/Version%201.1/Screenshot_2025-09-22_at_14.16.12_eigcaw.png)

### Completion

Once the reconciliation is confirmed, the Budget Allocation will automatically update its status to **Completed**.  

![Budget Allocation Completed via Bank Recon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758521972/Maxima/Outflows/Budget%20Allocation/Version%201.1/FireShot_Capture_070_-_Budget_Allocation_Details_-_Maxima_-_maxima.test_f42a16.png)


<a name="completion"></a>
## Completion of Budget Allocation
---

A **Budget Allocation** can be marked as **Completed** through two possible paths:

1. **Linking to a Payment Request**  
   - When a Budget Allocation is linked to an **Approved Payment Request**, it will automatically update its status to **Completed**.  
   - The Payment Request will now reflect that it is officially tied to the Budget Allocation, preventing duplicate entries of expenses.  
   - The system will display the note: **"Payment Request Initiated"** as confirmation.

2. **Bank Reconciliation**  
   - If the expense is directly recorded in the bank without a formal Payment Request, reconciliation through a **Withdrawal Bank Transaction** will complete the Budget Allocation.  
   - Once confirmed, the status of the Budget Allocation will change to **Completed**.  

&nbsp;

### Period Completion
- For a **Budget Allocation Period** to be considered **Completed**, all individual **items** under that period must reach the **Completed** status.  
- This ensures that no pending or unprocessed allocations remain within the period before it is finalized.  
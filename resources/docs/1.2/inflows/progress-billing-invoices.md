# Progress Billing Invoice

- [Overview](#sec-1)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Email recording to Client](#sec-3)
- [Approval](#sec-4)
- [Collection History](#sec-5)
- [Completion](#sec-6)
- [File Upload Guidelines](#file-upload-guidelines)
- [Adding Debit Note](#debit-note)
- [Notes](#notes)

<a name="sec-1"></a>
## Overview
---

Progress Billing Invoices in Maxima facilitate billing for ongoing projects by issuing invoices at different stages of project completion. This helps in managing cash flow effectively by allowing for partial payments as the project progresses.

<a name="pre-requisiste-setting"></a>
## Pre-requisite Setting
--------

Before creating a **Progress Billing Invoice**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Customer**: A customer must first be created in the system. This ensures that every progress billing invoice is tied to a recognized entity.  
- **Project**: A project must also be created and available for selection. Each progress billing invoice should be associated with a project for proper tracking and reporting. 

### Special Requirements for Progress Billing Projects

For a project to be eligible for Progress Billing, it must meet the following conditions:

1. **Project must be created with "Has Progress Billing" enabled**
   
   When creating a project, ensure that the **"Has Progress Billing"** option is set to **"Yes"**. This flag indicates that the project will use progress billing for its invoicing.

   ![Create Project - Has Progress Billing](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773733531/Maxima/Outflows/Payment%20Request/Version%201.2/has_progress_billing_mnqqje.png)


 2. **Project must have the following defined:**
   - **Contract Price** - The total contract value of the project
   - **Contract Terms** - Payment milestones and terms
   - **Contract Items/Services** - Specific items or services included in the contract

These elements serve as the basis for billing stages, ensuring that invoices reflect the agreed progress of the project.

> {warning} Without these three required elements (**Contract Price**, **Contract Terms**, and **Contract Items/Services**), the project will not appear in the dropdown when creating a Progress Billing Invoice.  

### Where to Find These Requirements

Once the project is created with "Has Progress Billing" enabled, you can set up the contract details by navigating to the project details page.


---

**Setting Up Contract Price**

1. **Navigate to Masterlist**
   - From the main menu, click on **"Manage Masterlist"**.
   
   ![Manage Masterlist](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773732343/Maxima/Outflows/Payment%20Request/Version%201.2/manage_masterlist_nrrwue.png)

2. **Access Projects**
   - Select **"Projects"** from the masterlist options.
   
   ![Projects Menu](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773732401/Maxima/Outflows/Payment%20Request/Version%201.2/projects_zovewm.png)

3. **Open Project Details**
   - Find the project you want to update and click on its **project code** to open the details page.
   
   ![Project Code Link](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772074214/Maxima/Masterlist/Projects/Version%201.2/project-code.drawio_uublne.png)

4. **Edit Contract Info**
   - Click the **three dots** (⋮) at the upper right corner of the Contract Info section.
   - Select **"Edit"** from the dropdown menu.
   
   ![Edit Contract Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773732587/Maxima/Outflows/Payment%20Request/Version%201.2/edit_gxysw3.png)

5. **Fill in Contract Price**
   - In the **"Edit Contract Info"** modal, enter the **Contract Price**.
   - Fill in other required fields.
   - Click **"Save Changes"** to update the contract information.
   
   ![Edit Contract Info Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773732654/Maxima/Outflows/Payment%20Request/Version%201.2/edit_contract_info_r014ag.png)


---

 **Setting Up Contract Terms**

1. **Navigate to Projects**
   - From the main menu, click on **"Manage Masterlist"** then select **"Projects"**.
   
   ![Manage Masterlist](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773732343/Maxima/Outflows/Payment%20Request/Version%201.2/manage_masterlist_nrrwue.png)

2. **Open Project Details**
   - Click on the **project code** of the project you want to update.

3. **Locate Contract Payment Terms**
   - Scroll down to the **"Contract Payment Terms"** section.

4. **Add New Term**
   - Click the **"Add Item"** button in the Contract Payment Terms section.
   
   ![Add Term Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709534840/Maxima/Masterlist/Projects/Screenshot_2024-03-04_at_2.46.44_PM_shjqcc.png)

5. **Fill in Term Details**
   - In the **"New Contract Term"** modal, enter the required fields.

   - Click **"Save Changes"** to add the term to your project.
   
   ![Add Term Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709534930/Maxima/Masterlist/Projects/Screenshot_2024-03-04_at_2.48.11_PM_nijdue.png)

---

**Setting Up Contract Items/Services**

1. **Navigate to Projects**
   - From the main menu, click on **"Manage Masterlist"** then select **"Projects"**.
   
   ![Manage Masterlist](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773732343/Maxima/Outflows/Payment%20Request/Version%201.2/manage_masterlist_nrrwue.png)

2. **Open Project Details**
   - Click on the **project code** of the project you want to update.

3. **Locate Contract Items/Services Section**
   - Scroll down to the **"Contract Items/Services"** section.

4. **Add Line Item**
   - Click the **"+ Line"** button in the Contract Items/Services section.
   
   ![Add Line Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773733295/Maxima/Outflows/Payment%20Request/Version%201.2/contract_item_burs1h.png)

5. **Fill in Item Details**
   - The **"Add Service Item"** modal will open.
   - Fill in all required fields.

   - Click **"Save Changes"** to add the item to your project.
   
   ![Add Service Item Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709539286/Maxima/Masterlist/Projects/Screenshot_2024-03-04_at_4.00.35_PM_mjraza.png)

### Quick Links
- **[Click Here](/{{route}}/{{version}}/masterlists/customers)** to view the full manual for **Customer** creation.  
- **[Click Here](/{{route}}/{{version}}/masterlists/projects)** to view the full manual for **Project** creation.

---

> {info} Make sure to complete all three contract requirements **before** attempting to create a Progress Billing Invoice. The project will only be available for selection once all requirements are met.

---

### Example of a Completed Progress Billing Invoice

The image below shows an example of a **Completed Progress Billing Invoice**. A fully completed progress billing invoice may include the following:  
- **CWT (Creditable Withholding Tax)**: This can be optionally applied, depending on the nature of the project billing.  
- **Collection History**: Payment records must be linked, and the total collection amount should equal the billed progress amount.  
- **Supporting Files**: All required associated files (e.g., project contracts, progress reports, receipts, or other supporting documents) must be uploaded.  
- **Progress Alignment**: The billing amount must align with the defined **Contract Terms** and reflect the correct stage of completion.  

Once all these elements are satisfied, the Progress Billing Invoice will be marked as **Completed** in the system.  

**Non withholding Tax**
![Example Sales Invoice Output non-withholding](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773735811/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/non_withholding_progress_billingf_hunhbb.png)

&nbsp;

**Withholding Tax**
![Example Progress Billing Invoice Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795600970/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/075f3d2a-051a-48f1-b518-c78d4f1c4496.png)



<a name="sec-2"></a>
## Creating a Progress Billing Invoice
---

#### Selecting or Adding a Project:

1.  **Start a New Invoice:** Navigate to the Progress Billing Invoice section and start a new invoice.
![add button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792552768/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/37dc6fdf-6fbd-477a-84dc-6e10914dbd64.png)

2. You'll be taken to the **'New Progress Billing Invoice'** page.

   ![new service page](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795598184/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/f9881b95-87e6-49fa-9674-26e8bd6b30ae.png)

3.  **Invoice To:** Choose the client from the dropdown. If the client is not listed, add them by selecting "Click Here to create."

- **Modal Create Customer**:
    ![create customer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772086380/Maxima/Inflows/Sales%20Order/Screenshot_2024-02-29_at_5.05.09_PM_cglnm0.png)

4.  **Project Selection:**

    -   If the project is listed, select it from the dropdown menu.

    -   If you cannot find the project, click "Click Here to create" to open a modal where you can add a new project.

#### Adding Project Details:

1.  **Invoice Details:** Fill in the auto-generated Invoice Number, Invoice Date, and Due Date.

    -   For a complete guide on setting up contract terms and managing projects, [refer to the full Project Management guide](/docs/1.1/masterlists/projects).

#### Itemizing the Invoice:

-   Once the contract term is added, it will appear in the item dropdown for selection in the Progress Billing Invoice.

-   **Select Items and Percentages:** Choose the items or services that correspond to the billing period or the percentage of term.

-   **VAT Type**: If applicable, select the VAT type from the dropdown.
-   Enter the applicable **Discount** for the invoice item.
-  **ATC Code**: Select an ATC code for each invoice item, if applicable. Each item may have a different ATC code or may be left without one.
-  **EWT (Expanded Withholding Tax)**:  Automatically calculated per item based on the ATC code and taxable base.
-  **EWT** is automatically calculated per item based on the selected ATC code, if applicable. The **Total EWT** is deducted from the discounted invoice total to determine the **Net Payment Amount**.

![progress billing item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795599205/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/8424879d-6531-4f0e-823c-9574cb2c913a.png)

-   Subtotal and total VAT will be calculated automatically based on the entries.


#### Additional Details:

-   **Public Notes:** Any information pertinent to the client.
![Public notes](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211431/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_8.56.54_PM_cw4x92.png)

-   **Private Notes:** Internal notes for your records.
![Private Notes](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211559/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_8.58.54_PM_cbf1ls.png)

-   **Attachments:** Upload any related documents.
![Attachments](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709264737/Maxima/Inflows/Progress%20billing%20invoice/Screenshot_2024-03-01_at_11.45.06_AM_d13auc.png)
![Attachments](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709264768/Maxima/Inflows/Progress%20billing%20invoice/Screenshot_2024-03-01_at_11.45.54_AM_flj1pm.png)

#### Review & Approval Workflow Section:

-   **Signatories Settings:** Add details for personnel involved in the invoice preparation and approval.
![Edit Signatory](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709212135/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.07.14_PM_lfu7fo.png)
![Signatory Setting](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211982/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.06.04_PM_ef6rse.png)

-   Customize any admin-specific settings.

#### Saving and Sending:

- Once the invoice is completed, you can choose to:
- **Save as Draft**: If the invoice isn't ready for final submission, click **'Save as Draft'**. This allows for modifications later.
  
  ![Save as Draft progress billing Invoice](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773306272/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/save_as_draft_rluzsa.png)

- **Set for Review**: Once all details are finalized, click **'Set for Review'** to move the request into the review workflow.

  ![Set for Review Telex Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795600276/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/16b4e4f0-2900-46e6-b8bd-8fda82e3fff3.png)

<a name="review-process"></a>
## Review Process

Before a Progress Billing Invoice can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a notification (email and/or in-system) that they have been assigned to review a Progress Billing Invoice.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.

### Step-by-Step: Complete Review Flow

1. **Creator submits** Progress Billing Invoice for review (status: Draft → For Review)

   ![For Review Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773306927/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/add_reviewer_pb_t4elol.png)


2. **Select Reviewer**

   ![Select Reviewer Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773306278/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/select-reviewer.drawio_choy2l.png)

3. **Reviewer receives notification**: "You have been assigned to review Progress Billing Invoice #PBI..."

4. **Reviewer opens document** and chooses an action:

   ![Reviewer Actions](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773306274/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/document_review_form_zu3hgg.png)


### Important Notes

> {info} The Progress Billing Invoice will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---
<a name="approval"></a>
## Approval of Progress Billing Invoice

After the Progress Billing Invoice has been **reviewed**, the next step is to obtain the necessary approvals.

### Approval Permissions

1. **Authorized Roles**: 
   - If the **Account's Role** includes approver permissions, the user will see the **"Mark as Approved"** button.
   - Clicking this button immediately approves the document.

   ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773307171/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/mark_as_approve_pb_qm3obg.png)

2. After clicking **"Mark as Approved"**, the status changes to **"Approved"**.

3. **Pending Approval**: If the user does not have approver permissions, they must wait for approval from an authorized user.

   ![No access](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773307172/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/no_access_pb_xihkqx.png)

4. **Transparency in Workflow**: All approval actions are logged and tracked.

   ![Approved](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773307276/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/approved_pb_sqjub8.png)

---

<a name="email-recording"></a>
## Email recording to Client

### A. Send to Client Button
![ Send to Client Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773307354/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/send_to_client_o6edzn.png)

When the **Send to Client** option is selected, the system tracks all emails sent for the invoice. The **Email History** section includes:

![Email Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736853626/Maxima/Inflows/Progress%20billing%20invoice/Version%201.1/ft1tea1w8wt3jgtf4der.png)

- **Last Email Sent**: Displays the date and time of the most recent email sent to the client.  
- **Show Email History Button**: Expands the list of previous email records, including date, time, and status (Success, Pending, or Failed).  
- **Resend Email Invoice Button**: Prompt a window to resend the invoice if the client did not receive it.

### Email sending window

![Email Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736854190/Maxima/Inflows/Progress%20billing%20invoice/Version%201.1/hu24t8bzxpugkootqffr.png)

- **To**: The recipient's email address (mandatory, pre-filled with client's email, non-clickable).
- **Cc**: Additional email addresses to receive a copy.
- **Bcc**: Blind Carbon Copy email addresses.
- **Subject**: Default subject line (e.g., "Invoice #XXXX from Organization Name").
- **Email Template**: Dropdown to select template type (Initial Email, Payment Reminder, Tax-Cert Reminder).

### B. Mark as Sent to Client

The **Mark as Sent to Client** option is used when the invoice was sent through external methods. Selecting this updates the system status to **"Sent To Client"**.

   ![Sent To Client Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773307351/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/mark_as_sent_to_client_fx1hlh.png)

#### Additional Requirements for Marking as Sent

Users must upload proof of email communication (screenshot or file showing email subject, recipient, and timestamp).

![Email Upload Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736853626/Maxima/Inflows/Progress%20billing%20invoice/Version%201.1/ibwdewfbypymeb64mqt8.png)

**Steps for Uploading Proof:**
1. Click **"Upload"**.
2. Attach the screenshot/file (accepted formats: `.png`, `.jpg`, `.jpeg`, `.pdf`).
3. Click **"Save"**.

---


<a name="collection-history"></a>
## Recording a Collection History

To record a collection on an approved progress billing invoice:

1. **Verify Invoice Status:** Ensure the invoice is marked as **'Sent to Client'** and has the signed PDF uploaded.

2. **Access Collection History:** Click the **'Add Collection History'** button.

   ![add collection button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773307509/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/collect_pb_ejs2kg.png)

3. **Input Collection Details:**

   ![add collection modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773307507/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/collect_modal_pb_nvbshf.png)

   - **Date**: Select payment date. Payment status auto-updates:
     - **Early Payment:** If payment date is before due date
     - **On-Time Payment:** If payment date is same as due date
     - **Overdue:** If payment date is after due date
     
     ![collection history statuses](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773307507/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/collect_modal_pb_nvbshf.png)
   
   - **Amount Paid**: Enter collected amount.
   - **Mode of Payment**: Select payment method.
   - **Reference No.**: Enter reference number.
   - **Remarks**: Add pertinent notes.
   - **Proof of Payment**: Attach proof of payment files.
   - **Other Notes**: Internal notes (not visible to client).

4. **Amount to Apply**: Read-only field showing portion applied to invoice.

5. **Amount to Credit**: Read-only field showing excess payment (held as customer credit).

6. **Save the Collection History**: Click **'Save'** to record.

When you record a payment that is less than the full invoice amount, the status becomes **"Partially Collected"**.

   ![Partially Collected Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795600766/Maxima/Inflows/Progress%20billing%20invoice/Version%201.2/d7a6d24c-f2ac-4788-958e-6e5fe340f04e.png)


<a name="sec-6"></a>
## Completion
---

### With No Withholding Tax:
If the invoice does not involve withholding tax, the status "Fully Paid" marks the completion of the transaction. There's no need for further tax documentation in this scenario.

### With Withholding Tax:
For invoices subject to withholding tax, the process extends to acquiring and uploading Form 2307. Follow the steps below to complete and close the invoice:

&nbsp;
#### **Tax Certificate Receivable**

Once an invoice is fully settled, the transaction progresses to the "Tax Certificate Receivable" phase. This status indicates the next critical step in tax documentation and compliance, as outlined by the Philippines' Bureau of Internal Revenue (BIR).

&nbsp;
#### Awaiting Form 2307

- **Purpose of Form 2307:** It serves as proof that the client withheld tax from their payment to you, which can be credited against your income tax due.
- **Action Required:** You are awaiting the receipt of Form 2307 from your client, which they are required to furnish as evidence of the withholding tax.
- **Next Steps:**
1. Follow up with your client to ensure the timely issuance of Form 2307.
2. Once received, verify the details against the invoice and the amount paid.
3. File the form along with your quarterly or annual income tax returns to claim the tax credit.

This process is critical as it affects your tax liabilities and ensures compliance with the BIR's regulations.

&nbsp;
#### Completing the Tax Documentation (Tax Cert On-Hand)

-   Uploading Form 2307:
    1.  Once you receive Form 2307 from the client, scan or prepare a PDF version of the document.
    2.  Go to the corresponding invoice record and look for the option to upload tax documents.
    3.  Upload the PDF file of Form 2307, ensuring it is clear and legible.
    ![tax upload](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754036678/Maxima/Inflows/Progress%20billing%20invoice/Version%201.1/Screenshot_2025-08-01_at_16.23.47_oxbvvu.png)

-   Status Update:
    1.  After uploading, the invoice status should be updated to "Tax Cert On-Hand." This indicates that you now have the necessary tax certificate in your possession.
    2.  This status serves as a confirmation that the tax-related documentation for the invoice is complete.

---

<a name="file-upload-guidelines"></a>
## File Upload Guidelines

### Multiple File Upload Interface

![Multiple File Upload Interface](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773734175/Maxima/Inflows/Sales%20Invoice/Screenshot_2026-03-17_155546_dm4mi7.png)

&nbsp; &nbsp;

### Attachment Upload Interface

![Attachment Upload Interface](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773733206/Maxima/Inflows/Sales%20Invoice/Screenshot_2026-03-17_153903_cn06nf.png)

When uploading files to Service Invoice, please follow these guidelines:

### File Upload Limits

- **Maximum Uploads**: You can upload up to **10 files per transaction**.
- **Maximum File Size**: Each file should not exceed **10MB**.

### Accepted File Types

All file types are accepted. Common formats include:
- **Images**: `.jpg`, `.jpeg`, `.png`, `.gif`
- **Documents**: `.pdf`, `.doc`, `.docx`, `.xls`, `.txt`

### How to Upload Files

1. **Locate the Upload Section**: 
   - During invoice creation: Look for the **"Attachments"** section
   - When uploading multiple files: The interface will expand to show the multiple file uploader

2. **Click the Upload Button**: 
   - Click on the **"Choose File"** or **"Browse"** button
   - Alternatively, you can drag and drop files directly into the upload area

3. **Select Files**: 
   - Browse your computer and select the files you want to upload
   - You can select multiple files at once (up to 10) using the multiple file uploader

4. **Confirm Upload**: 
   - Click **"Upload"** or **"Save"** to attach the files to the record
   - Wait for the upload confirmation message

5. **Verify Upload**: 
   - Check that the files appear in the attachments list
   - You should see file names and sizes

### Best Practices

- **File Naming**: Use clear, descriptive file names
- **File Quality**: Ensure scanned documents are legible and clear
- **Organization**: Upload related files together for easier reference
- **Verification**: Double-check that you've uploaded the correct files before saving

> {info} All uploaded files are stored securely and can be accessed from the invoice record at any time. You can also download or delete files as needed.

---


&nbsp;
<a name="debit-note"></a>
## Adding Debit Note on the Invoice

To ensure proper accounting and tracking, Debit Notes can only be added under specific conditions and follow a defined workflow.

#### ⚙️ Workflow & Conditions:

- **Allowed Invoice Statuses**:  
  Debit Notes can only be added if the invoice status is:  
  - **Sent to Client**  
  - **Partially Collected**

- **If the status is _Fully Collected_**:  
  You must first **delete or remove an existing Collection History** linked to the invoice to enable Debit Note creation (This will also revert the status to **Partially Collected**).

- **Manual Entry Process**:  
  Once conditions are met, proceed to create the Debit Note by filling in the required details.

🔗 **[Click Here](/{{route}}/{{version}}/inflows/debit-notes)** to view the full manual for Debit Note creation.


<a name="notes"></a>
## Notes
--- 

-   Once a progress billing invoice is set to "Fully Paid" or "Tax Certificate On-Hand" (for Invoices with Withholding Taxes) the process is considered complete, and the invoice is officially closed.

-   Throughout the process, ensure that all data entered is accurate to avoid any discrepancies in the progress billing invoicing and collection history.

-   If there are supporting documents needed to be associated with the entry, there's a button for multiple uploads. Clicking it will lead to multiple files uploader.

-   A document activity portion is also available to track document progress and status changes.
  
-   **File Upload Limits**: Maximum of 10 files per transaction, with all file types accepted.

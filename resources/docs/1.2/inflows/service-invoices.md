# Service Billing

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Creation](#creation)
- [Review Process](#review-process)
- [Email recording to Client](#email-recording)
- [Approval](#approval)
- [Collection History](#collection-history)
- [Journal Entries](#journal-entries)
- [Completion](#completion)
- [File Upload Guidelines](#file-upload-guidelines)
- [Adding Debit Note](#debit-note)
- [Notes](#notes)

---

<a name="overview"></a>
## Overview

A service Billing is a critical document for service-based businesses. It provides a detailed account of the services rendered, including the time spent and the rates charged. In Maxima, the service Billing module is designed to help you efficiently create, manage, and track your service Billings.

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Service Billing**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Customer**: A customer must first be created in the system. This ensures that every service Billing is tied to a recognized entity.  
- **Project**: A project must also be created and available for selection. Each service Billing should be associated with a project for proper tracking and reporting.  

Without these, the fields for **Customer** and **Project** will not appear in the service Billing form.  

- **[Click Here](/{{route}}/{{version}}/masterlists/customers)** to view the full manual for **Customer** creation.  
- **[Click Here](/{{route}}/{{version}}/masterlists/projects)** to view the full manual for **Project** creation.  

---

### Example of a Completed Service Billing

The image below shows an example of a **Completed Service Billing**. A fully completed service Billing may include the following:  
- **CWT (Creditable Withholding Tax)**: This can be optionally applied, depending on the nature of the service transaction.  
- **Collection History**: Payment records must be linked, and the total collection amount should equal the total amount of the Service Billing.  
- **Supporting Files**: All required associated files (e.g., service contracts, agreements, receipts, or other supporting documents) must be uploaded.  

Once these elements are satisfied, the Service Billing will be marked as **Completed** in the system.  
&nbsp;

**Non withholding Tax**
![Example Sales Billing Output non-withholding](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773735220/Maxima/Inflows/Service%20Invoice/Version%201.2/non_withholding_service_nveb0r.png)

&nbsp;

**Withholding Tax**
![Example Service Billing Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795597459/Maxima/Inflows/Service%20Invoice/Version%201.2/40bf0073-3b8c-4110-8ca0-c4b2cd10106d.png)




---

<a name="creation"></a>
## Creating a Service Billing

To issue a new service billing:

1. Navigate to the Service Billing section and click on the **"+ New"** button.

   ![add service button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792473924/Maxima/Inflows/Service%20Invoice/484445fd-5c95-46d3-927a-2ee5fbd70da7.png)

2. You'll be taken to the **'New Service Billing'** page.

   ![new service page](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795595161/Maxima/Inflows/Service%20Invoice/Version%201.2/db05bf7c-a97d-482f-b81b-7f7e10a2d9c2.png)

### Billing Details:

- **Billing To**: Choose the customer from the dropdown list. If the customer is not present, add them by selecting "Click Here to create."

   **Modal Create Customer**:
   ![create customer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772086380/Maxima/Inflows/Sales%20Order/Screenshot_2024-02-29_at_5.05.09_PM_cglnm0.png)

- **Billing Number**: Auto-generated for reference.
- **Billing Date**: The date the Billing is issued.
- **Due Date**: The expected date of payment.
- **Project**: Optionally associate the Billing with a project.

### Itemization of Sales Invoice:

- Add the items or services provided by clicking on **Add Item**.
- Enter the **Item Name**, **Description**, **Quantity**, and **Amount**.
- **VAT Type**: If applicable, select the VAT type from the dropdown.
- Enter the applicable **Discount** for the invoice item.
- **ATC Code**: Select an ATC code for each invoice item, if applicable. Each item may have a different ATC code or may be left without one.
- **EWT (Expanded Withholding Tax)**:  Automatically calculated per item based on the ATC code and taxable base.
- **EWT** is automatically calculated per item based on the selected ATC code, if applicable. The **Total EWT** is deducted from the discounted invoice total to determine the **Net Payment Amount**.
- Subtotal and total VAT will be calculated automatically based on the entries.

![service invoice item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795595730/Maxima/Inflows/Service%20Invoice/Version%201.2/2ad692dc-2577-4534-8101-8fae424fefee.png)



### Additional Details:

- **Public Notes**: Any information pertinent to the client.
  
  ![Public notes](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211431/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_8.56.54_PM_cw4x92.png)

- **Private Notes**: Internal notes for your records.
  
  ![Private Notes](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211559/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_8.58.54_PM_cbf1ls.png)

- **Attachments**: Upload any related documents or attach links.
  
  ![Attachments](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792475312/Maxima/Inflows/Service%20Invoice/d962cb7c-5fe0-491b-bab3-378af339021b.png)

### Review & Approval Workflow Section:

- **Signatories Settings**: Add details for personnel involved in the Billing preparation and approval.
  
  ![Edit Signatory](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772116313/Maxima/Inflows/Service%20Invoice/Version%201.2/edit-review_approval_workflow.drawio_cojmxs.png)

- Customize any admin-specific settings.

### Saving the Billing

- Once the Billing is completed, you can choose to:
- **Save as Draft**: If the Billing isn't ready for final submission, click **'Save as Draft'**. This allows for modifications later.
  
  ![Save as Draft Sales Billing](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773304162/Maxima/Inflows/Service%20Invoice/Version%201.2/save_as_draft_r8mk5x.png)

- **Set for Review**: Once all details are finalized, click **'Set for Review'** to move the request into the review workflow.

  ![Set for Review Telex Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795595838/Maxima/Inflows/Service%20Invoice/Version%201.2/8ea0de2b-b0f1-4355-b722-94c4d1781739.png)

---

<a name="review-process"></a>
## Review Process

Before a Service Billing can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a notification (email and/or in-system) that they have been assigned to review a Service Billing.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.

### Step-by-Step: Complete Review Flow

1. **Creator submits** Service Billing for review (status: Draft → For Review)

   ![For Review Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795595960/Maxima/Inflows/Service%20Invoice/Version%201.2/93e206aa-3333-4dc5-b1f6-69fa58ba1fc1.png)

2. **Select Reviewer**

   ![Select Reviewer Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773304164/Maxima/Inflows/Service%20Invoice/Version%201.2/select-reviewer.drawio_bjgcnr.png)
   

3. **Reviewer receives notification**: "You have been assigned to review Service Billing #SVI..."

4. **Reviewer opens document** and chooses an action:

   ![Reviewer Actions](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773304163/Maxima/Inflows/Service%20Invoice/Version%201.2/document_review_form_uf6gh7.png)
   

### Important Notes

> {info} The Service Billing will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---

<a name="approval"></a>
## Approval of Service Billing

After the Service Billing has been **reviewed**, the next step is to obtain the necessary approvals.

### Approval Permissions

1. **Authorized Roles**: 
   - If the **Account's Role** includes approver permissions, the user will see the **"Mark as Approved"** button.
   - Clicking this button immediately approves the document.

   ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792551662/Maxima/Inflows/Service%20Invoice/25f5fb45-0fdd-4478-b98b-65b5a8c5d900.png)


2. After clicking **"Mark as Approved"**, the status changes to **"Approved"**.

3. **Pending Approval**: If the user does not have approver permissions, they must wait for approval from an authorized user.
   
   ![Pending Approval](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792551785/Maxima/Inflows/Service%20Invoice/69187a8d-b623-4791-88b5-2af23060da68.png)

4. **Transparency in Workflow**: All approval actions are logged and tracked.

   ![Approved](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795596229/Maxima/Inflows/Service%20Invoice/Version%201.2/211c3b5e-316d-4d04-8f7e-6b9ff9c5e525.png)
---

<a name="email-recording"></a>
## Email recording to Client

### A. Send to Client Button
![Send to Client](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773305122/Maxima/Inflows/Service%20Invoice/Version%201.2/send_to_client_d3ar1m.png)

When the **Send to Client** option is selected, the system tracks all emails sent for the Billing. The **Email History** section includes:

![Email Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736851898/Maxima/Inflows/Service%20Invoice/Version%201.1/lxj1gjl1v6moxzdjjpvt.png)

- **Last Email Sent**: Displays the date and time of the most recent email sent to the client.  
- **Show Email History Button**: Expands the list of previous email records, including date, time, and status (Success, Pending, or Failed).  
- **Resend Email Billing Button**: Prompt a window to resend the Billing if the client did not receive it.

### Email sending window

![Email Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736854038/Maxima/Inflows/Service%20Invoice/Version%201.1/v53z1ufliol7fo7zc5dw.png)

- **To**: The recipient's email address (mandatory, pre-filled with client's email, non-clickable).
- **Cc**: Additional email addresses to receive a copy.
- **Bcc**: Blind Carbon Copy email addresses.
- **Subject**: Default subject line (e.g., "Billing #XXXX from Organization Name").
- **Email Template**: Dropdown to select template type (Initial Email, Payment Reminder, Tax-Cert Reminder).

### B. Mark as Sent to Client

The **Mark as Sent to Client** option is used when the Billing was sent through external methods. Selecting this updates the system status to **"Sent To Client"**.

   ![Sent To Client Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773305121/Maxima/Inflows/Service%20Invoice/Version%201.2/mark_as_sent_to_client_choa2f.png)


#### Additional Requirements for Marking as Sent

Users must upload proof of email communication (screenshot or file showing email subject, recipient, and timestamp).

![Email Upload Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736851911/Maxima/Inflows/Service%20Invoice/Version%201.1/mtyfqynqvgh19viu3ac3.png)

**Steps for Uploading Proof:**
1. Click **"Upload"**.
2. Attach the screenshot/file (accepted formats: `.png`, `.jpg`, `.jpeg`, `.pdf`).
3. Click **"Save"**.

---


<a name="collection-history"></a>
## Recording a Collection History

To record a collection on an approved service Billing:

1. **Verify Billing Status:** Ensure the Billing is marked as **'Sent to Client'** and has the signed PDF uploaded.

2. **Access Collection History:** Click the **'Add Collection History'** button.

   ![add collection](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792553858/Maxima/Inflows/Service%20Invoice/f9d80666-9298-4c91-be1f-3277f97d2a1f.png)

3. **Input Collection Details:**

   ![add collection modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792554049/Maxima/Inflows/Service%20Invoice/9efc2974-c240-4867-90b9-1ec2ba0e258b.png)

   - **Date**: Select payment date. Payment status auto-updates:
     - **Early Payment:** If payment date is before due date
     - **On-Time Payment:** If payment date is same as due date
     - **Overdue:** If payment date is after due date
     
     ![collection history statuses](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736851884/Maxima/Inflows/Service%20Invoice/Version%201.1/q9bzctr6woqetqwzbvox.png)
   
   - **Amount Paid**: Enter collected amount.
   - **Mode of Payment**: Select payment method.
   - **Reference No.**: Enter reference number.
   - **Remarks**: Add pertinent notes.
   - **Proof of Payment**: Attach proof of payment files.
   - **Other Notes**: Internal notes (not visible to client).

4. **Amount to Apply**: Read-only field showing portion applied to Billing.

5. **Amount to Credit**: Read-only field showing excess payment (held as customer credit).

6. **Save the Collection History**: Click **'Save'** to record.

When you record a payment that is less than the full Billing amount, the status becomes **"Partially Collected"**.

   ![Partially Collected Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795597006/Maxima/Inflows/Service%20Invoice/Version%201.2/717d94e7-c65b-46d9-833b-f95df9a015fb.png)

---

<a name="journal-entries"></a>
## Journal Entries

Journal entries are automatically generated when a service Billing is created, but you can also create and manage manual journal entries for adjustments, corrections, or specific accounting requirements.

### Viewing Journal Entries

To view journal entries linked to a service Billing:

1. Navigate to the specific service Billing you want to review.
2. Look for the **Journal Entries** section or tab within the Billing details.
3. You will see a list of all journal entries associated with the Billing:

![Journal Entries List](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792554381/Maxima/Inflows/Service%20Invoice/393837c9-3694-44a7-8d38-b0327ad68465.png)

The journal entries list shows:
- **DATE** - When the journal entry was created
- **JEID** - Journal Entry ID number
- **DESCRIPTION** - Brief explanation of the entry
- **DEBIT AMOUNT** - Total debit amount
- **CREDIT AMOUNT** - Total credit amount
- **STATUS** - Current status (e.g., Draft, Posted)
- **ACTION** - Options to view or edit the entry

### Creating a Manual Journal Entry

If you need to add a manual journal entry:

1. Click the **"+ New"** button in the Journal Entries section.
2. The **Create Journal Entry** form will appear:

![Create Journal Entry Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772177317/Maxima/Inflows/Service%20Invoice/Version%201.2/createjournalentryform.drawio_k4sx36.png)

3. Fill in the following details:
   - **Description**: A clear explanation of the journal entry (e.g., "Adjustment for service correction")
   - **Date**: The effective date of the journal entry
   - **Account**: Select the appropriate account from the dropdown menu
   - **Customer**: The customer associated with the entry (auto-populated from Billing)
   - **Debit**: Enter the debit amount for each line
   - **Credit**: Enter the credit amount for each line

4. **Add multiple lines** by clicking the **"+ Add Line"** button.
5. The system will automatically calculate the **Total** debits and credits - they must balance (equal) before you can save.

### Managing Journal Entries

Once created, you can manage your journal entries:

- **Edit**: Click the edit icon to modify an entry (only available for draft entries)
- **Delete**: Remove an entry if it was created in error
- **Post**: Finalize the entry so it affects your accounting records

![Manage Journal Entries](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772177346/Maxima/Inflows/Service%20Invoice/Version%201.2/managejournalentry.drawio_mt2ixy.png)

> 💡 **Note:** 
> - Debits and credits must always balance (total debits = total credits)
> - Posted entries cannot be edited or deleted
> - Journal entries are permanently recorded for audit purposes

### Automatic Journal Entries

The system automatically creates journal entries when:
- A service Billing is created
- A payment is recorded in Collection History
- A debit note is applied
- Tax adjustments are made

These automatic entries ensure your accounting records stay accurate without manual intervention.

---

<a name="completion"></a>
## Completion

### With No Withholding Tax:
If the Billing does not involve withholding tax, the status "Fully Paid" marks the completion of the transaction. There's no need for further tax documentation in this scenario.

### With Withholding Tax:
For Billings subject to withholding tax, the process extends to acquiring and uploading Form 2307. Follow the steps below to complete and close the Billing:

#### Tax Certificate Receivable

Once an Billing is fully settled, the transaction progresses to the "Tax Certificate Receivable" phase.

#### Awaiting Form 2307

- **Purpose of Form 2307:** It serves as proof that the client withheld tax from their payment to you, which can be credited against your income tax due.
- **Action Required:** You are awaiting the receipt of Form 2307 from your client.
- **Next Steps:**
  1. Follow up with your client for Form 2307.
  2. Once received, verify the details against the Billing.
  3. File the form with your tax returns to claim the tax credit.

#### Completing the Tax Documentation (Tax Cert On-Hand)

- **Uploading Form 2307:**
  1. Once you receive Form 2307 from the client, scan or prepare a PDF version.
  2. Go to the Billing record and upload the document.
  3. Upload the PDF file of Form 2307, ensuring it is clear and legible.

  ![tax upload](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754036393/Maxima/Inflows/Service%20Invoice/Version%201.1/Screenshot_2025-08-01_at_16.19.17_nef0sr.png)

- **Status Update:**
  1. After uploading, the Billing status updates to **"Tax Cert On-Hand."**
  2. This confirms that the tax-related documentation is complete.


---
---

<a name="file-upload-guidelines"></a>
## File Upload Guidelines

### Multiple File Upload Interface

![Multiple File Upload Interface](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773734175/Maxima/Inflows/Sales%20Invoice/Screenshot_2026-03-17_155546_dm4mi7.png)

&nbsp; &nbsp;

### Attachment Upload Interface

![Attachment Upload Interface](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773733206/Maxima/Inflows/Sales%20Invoice/Screenshot_2026-03-17_153903_cn06nf.png)

When uploading files to Service Billing, please follow these guidelines:

### File Upload Limits

- **Maximum Uploads**: You can upload up to **10 files per transaction**.
- **Maximum File Size**: Each file should not exceed **10MB**.

### Accepted File Types

All file types are accepted. Common formats include:
- **Images**: `.jpg`, `.jpeg`, `.png`, `.gif`
- **Documents**: `.pdf`, `.doc`, `.docx`, `.xls`, `.txt`

### How to Upload Files

1. **Locate the Upload Section**: 
   - During Billing creation: Look for the **"Attachments"** section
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

> {info} All uploaded files are stored securely and can be accessed from the Billing record at any time. You can also download or delete files as needed.

---

<a name="debit-note"></a>
## Adding Debit Note on the Billing

To ensure proper accounting and tracking, Debit Notes can only be added under specific conditions and follow a defined workflow.

#### ⚙️ Workflow & Conditions:

- **Allowed Billing Statuses**:  
  Debit Notes can only be added if the Billing status is:  
  - **Sent to Client**  
  - **Partially Collected**

- **If the status is _Fully Collected_**:  
  You must first **delete or remove an existing Collection History** linked to the Billing to enable Debit Note creation (This will also revert the status to **Partially Collected**).

- **Manual Entry Process**:  
  Once conditions are met, proceed to create the Debit Note by filling in the required details.

🔗 **[Click Here](/{{route}}/{{version}}/inflows/debit-notes)** to view the full manual for Debit Note creation.

---

<a name="notes"></a>
## Notes

- Once a service Billing is set to **"Fully Paid"** or **"Tax Certificate On-Hand"**, the process is considered complete, and the Billing is officially closed.
- Throughout the process, ensure that all data entered is accurate to avoid any discrepancies.
- If there are supporting documents needed to be associated with the entry, there's a button for multiple uploads.
- **File Upload Limits**: Maximum of 10 files per transaction, with all file types accepted.
- A document activity portion is also available to track document progress and status changes.

---

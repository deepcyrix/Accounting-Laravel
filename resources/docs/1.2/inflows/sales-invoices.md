# Sales Invoice

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Creation](#creation)
- [Review Process](#review-process)
- [Email recording to Client](#email-recording)
- [Approval](#approval)
- [Collection History](#collection-history)
- [Completion](#completion)
- [File Upload Guidelines](#file-upload-guidelines)
- [Adding Debit Note](#debit-note)
- [Notes](#notes)

---

<a name="overview"></a>
## Overview

A sales invoice is a financial document that records the sale of goods provided by a vendor to a customer. It itemizes the products sold, the quantities, and the agreed prices for products or goods delivered. In Maxima, the sales invoice module assists you in creating, managing, and tracking these invoices, providing precise documentation of sales transactions and supporting effective account management.

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Sales Invoice**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Customer**: A customer must first be created in the system. This ensures that every sales invoice is tied to a recognized entity.  
- **Project**: A project must also be created and available for selection. Each sales invoice should be associated with a project for proper tracking and reporting.  

Without these, the fields for **Customer** and **Project** will not appear in the sales invoice form.  

- **[Click Here](/{{route}}/{{version}}/masterlists/customers)** to view the full manual for **Customer** creation.  
- **[Click Here](/{{route}}/{{version}}/masterlists/projects)** to view the full manual for **Project** creation.  

---

### Example of a Completed Sales Invoice

The image below shows an example of a **Completed Sales Invoice**. A fully completed invoice may include the following:  
- **CWT (Creditable Withholding Tax)**: This can be optionally added, depending on the transaction.  
- **Collection History**: Payment records must be linked and the total collection amount should match the invoice total.  
- **Supporting Files**: All required associated files (e.g., contracts, receipts, or supporting documents) must be uploaded.  

Once all these elements are satisfied, the Sales Invoice can be marked as **Completed** within the system.  
&nbsp;

**Non withholding Tax**
![Example Sales Invoice Output non-withholding](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773303866/Maxima/Inflows/Sales%20Invoice/Version%201.2/full_sales_sswp6w.png)

&nbsp;

**Withholding Tax**
![Example Sales Invoice Output withholding](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795597902/Maxima/Inflows/Sales%20Invoice/Version%201.2/55eaa197-d3e6-4ae8-8a30-dfa0b0303fe6.png)


---

<a name="creation"></a>
## Creating a Sales Invoice

To create a new sales invoice:

1. Click on the **+ New** button to begin creating an invoice.

   ![sales invoice index](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709210103/Maxima/Inflows/Sales%20Invoice/FireShot_Capture_002_-_Sales_Invoices_-_Maxima_-_maxima.deepofficehub.com_sfjh9t.png)

2. You will be directed to the **'New Sales Invoice'** page.

   ![Create Sales Invoice Page](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795590826/Maxima/Inflows/Sales%20Invoice/Version%201.2/8b8b71b8-ddeb-4e92-88be-f25a482a3b73.png)

### Invoice Details:

- **Invoice To**: Select the customer from the dropdown menu. If the customer is not listed, you can add a new one by clicking "Click Here to create."

   **Modal Create Customer**:
   ![create customer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772167144/Maxima/Inflows/Sales%20Invoice/Version%201.2/createcustomermodal.drawio_svopk4.png)
 
- **Invoice Number**: Automatically generated.
- **Invoice Date**: Select the date when the invoice is issued.
- **Due Date**: Select the date by which the payment is expected.
- **Project**: (Optional) If the invoice is associated with a specific project, select it from the dropdown menu.

### Itemization of Sales Invoice:

- Add the items or services provided by clicking on **Add Item**.
- Enter the **Item Name**, **Description**, **Quantity**, and **Amount**.
- **VAT Type**: If applicable, select the VAT type from the dropdown.
- Enter the applicable **Discount** for the invoice item.
- **ATC Code**: Select an ATC code for each invoice item, if applicable. Each item may have a different ATC code or may be left without one.
- **EWT (Expanded Withholding Tax)**:  Automatically calculated per item based on the ATC code and taxable base.
- **EWT** is automatically calculated per item based on the selected ATC code, if applicable. The **Total EWT** is deducted from the discounted invoice total to determine the **Net Payment Amount**.
- Subtotal and total VAT will be calculated automatically based on the entries.

![sales invoice item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795591049/Maxima/Inflows/Sales%20Invoice/Version%201.2/f20fc1c4-6a81-49e0-82f2-c7f6f3a55c0c.png)

### Additional Invoice Details:

- **Public Notes**: Any relevant information that the client should be aware of.
  
  ![Public notes](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211431/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_8.56.54_PM_cw4x92.png)

- **Private Notes**: Internal notes that are not visible to the client.
  
  ![Private Notes](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211559/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_8.58.54_PM_cbf1ls.png)

- **Attachments**: Option to upload any related documents.
  
  ![Attachments](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211689/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.01.07_PM_bwnpdz.png)

### Admin Section:

- **Signatories Settings**: Add the details of the personnel responsible for preparing and approving the invoice.
  
  ![Edit Signatory](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709212135/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.07.14_PM_lfu7fo.png)
  
  ![Signatory Setting](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211982/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.06.04_PM_ef6rse.png)

- Adjust any admin-only settings like invoice customization or approval workflows.

### Saving the Invoice

- Once the invoice is completed, you can choose to:
- **Save as Draft**: If the invoice isn't ready for final submission, click **'Save as Draft'**. This allows for modifications later.
  
  ![Save as Draft Sales Invoice](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773300396/Maxima/Inflows/Sales%20Invoice/Version%201.2/save_as_draft_stgmx4.png)

- **Set for Review**: Once all details are finalized, click **'Set for Review'** to move the request into the review workflow.

  ![Set for Review Telex Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795591803/Maxima/Inflows/Sales%20Invoice/Version%201.2/56cd7e4a-82bd-4109-93e2-4320f425d2aa.png)

---

<a name="review-process"></a>
## Review Process

Before a Sales Invoice can be approved, it must first go through a **review stage**. This ensures that all details are accurate and complete before moving to the approval workflow.

### How Review Works

1. **Assignment** – When you assign a reviewer, they receive a notification (email and/or in-system) that they have been assigned to review a Sales Invoice.

2. **Reviewer Actions** – The reviewer opens the document and has **three options**:

   - **Comment** – Submit general feedback without explicit approval. The document status remains unchanged.
   - **Reviewed** – Confirms your review of this document. This will move the request to **"For Approval"** status and notify the approver.
   - **Request Changes** – Suggest revisions before final approval. This will return the request to **"Draft"** status and notify the creator.

### Step-by-Step: Complete Review Flow

1. **Creator submits** Sales Invoice for review (status: Draft → For Review)

   ![For Review Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795593237/Maxima/Inflows/Sales%20Invoice/Version%201.2/c4694d6c-95ea-4af5-8977-847b018d9b36.png)
   

2. **Select Reviewer**

   ![Select Reviewer Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773300403/Maxima/Inflows/Sales%20Invoice/Version%201.2/select-reviewer.drawio_ks6rup.png)
   

3. **Reviewer receives notification**: "You have been assigned to review Sales Invoice #SI..."

4. **Reviewer opens document** and chooses an action:


   ![Reviewer Actions](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773300399/Maxima/Inflows/Sales%20Invoice/Version%201.2/document_review_form_fatpkq.png)
   

### Important Notes

> {info} The Sales Invoice will remain in **"For Review"** status until the reviewer clicks either **"Reviewed"** (to approve) or **"Request Changes"** (to send back). Simply leaving a comment does not change the status.

> {warning} If the reviewer clicks **"Request Changes"**, the document goes back to **Draft**. The creator must make the necessary revisions and resubmit it for review again.

---

<a name="approval"></a>
## Approval of Sales Invoice

After the Sales Invoice has been **reviewed**, the next step is to obtain the necessary approvals.

### Approval Permissions

1. **Authorized Roles**: 
   - If the **Account's Role** includes approver permissions, the user will see the **"Mark as Approved"** button.
   - Clicking this button immediately approves the document.

   ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773301341/Maxima/Inflows/Sales%20Invoice/Version%201.2/mark_as_approve_sales_invoice_gn8gxz.png)

2. After clicking **"Mark as Approved"**, the status changes to **"Approved"**.

3. **Pending Approval**: If the user does not have approver permissions, they must wait for approval from an authorized user.
   
   ![Pending Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773301317/Maxima/Inflows/Sales%20Invoice/Version%201.2/no_access_sales_lhmuts.png)

4. **Transparency in Workflow**: All approval actions are logged and tracked.
   
   ![Approved](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795593475/Maxima/Inflows/Sales%20Invoice/Version%201.2/9ed28862-86e4-4dcb-aa75-4aea6182c575.png)

---

<a name="email-recording"></a>
## Email recording to Client

### A. Send to Client Button

![send to client](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773302401/Maxima/Inflows/Sales%20Invoice/Version%201.2/send_to_client_henngx.png)

When the **Send to Client** option is selected, the system tracks all emails sent for the invoice. The **Email History** section includes:

![Email Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736849279/Maxima/Inflows/Sales%20Invoice/Version%201.1/g34w16g6gcbx8inlsqed.png)

- **Last Email Sent**: Displays the date and time of the most recent email sent to the client.  
- **Show Email History Button**: Expands the list of previous email records, including date, time, and status (Success, Pending, or Failed).  
- **Resend Email Invoice Button**: Prompt a window to resend the invoice if the client did not receive it.

### Email sending window

![Email Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736850462/Maxima/Inflows/Sales%20Invoice/Version%201.1/pmm52nbybg5ptu1xdjdu.png)

- **To**: The recipient's email address (mandatory, pre-filled with client's email, non-clickable).
- **Cc**: Additional email addresses to receive a copy.
- **Bcc**: Blind Carbon Copy email addresses.
- **Subject**: Default subject line (e.g., "Invoice #XXXX from Organization Name").
- **Email Template**: Dropdown to select template type (Initial Email, Payment Reminder, Tax-Cert Reminder).

### B. Mark as Sent to Client

The **Mark as Sent to Client** option is used when the invoice was sent through external methods. Selecting this updates the system status to **"Sent To Client"**.


![Sent To Client Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773302401/Maxima/Inflows/Sales%20Invoice/Version%201.2/mark_as_sent_to_client_fili7d.png)


#### Additional Requirements for Marking as Sent

Users must upload proof of email communication (screenshot or file showing email subject, recipient, and timestamp).

![Email Upload Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736853506/Maxima/Inflows/Sales%20Invoice/Version%201.1/i2pqoss3ewg5mixsiu8q.png)

**Steps for Uploading Proof:**
1. Click **"Upload"**.
2. Attach the screenshot/file (accepted formats: `.png`, `.jpg`, `.jpeg`, `.pdf`).
3. Click **"Save"**.

---


<a name="collection-history"></a>
## Recording a Collection History

To record a collection on an approved sales invoice:

1. **Verify Invoice Status:** Ensure the invoice is marked as **'Sent to Client'** and has the signed PDF uploaded.

2. **Access Collection History:** Click the **'Add Collection History'** button.

   ![collection button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773302734/Maxima/Inflows/Sales%20Invoice/Version%201.2/add_to_collection_mczr4y.png)

3. **Input Collection Details:**

   ![modal collection history](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773302831/Maxima/Inflows/Sales%20Invoice/Version%201.2/collection_fill_mjpw34.png)

   - **Date**: Select payment date. Payment status auto-updates:
     - **Early Payment:** If payment date is before due date
     - **On-Time Payment:** If payment date is same as due date
     - **Overdue:** If payment date is after due date
     
     ![collection history statuses](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736837209/Maxima/Inflows/Sales%20Invoice/Version%201.1/onk2gnxfc7ruct6vgmhq.png)
   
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

   ![Partially Collected Status](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1795593649/Maxima/Inflows/Sales%20Invoice/Version%201.2/bae4e13d-bd53-43bf-909c-b705f5d01441.png)
   

---

<a name="completion"></a>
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
    ![tax upload](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754036216/Maxima/Inflows/Sales%20Invoice/Version%201.1/Screenshot_2025-08-01_at_16.16.07_u2eoap.png)

-   Status Update:
    1.  After uploading, the invoice status should be updated to "Tax Cert On-Hand." This indicates that you now have the necessary tax certificate in your possession.
    2.  This status serves as a confirmation that the tax-related documentation for the invoice is complete.

&nbsp;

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
-   Once a sales invoice is set to "Fully Paid" or "Tax Certificate On-Hand" (for Invoices with Withholding Taxes) the process is considered complete, and the invoice is officially closed.
-   Throughout the process, ensure that all data entered is accurate to avoid any discrepancies in the sales invoicing and collection history.
-   If there are supporting documents needed to be associated with the entry, there's a button for multiple uploads. Clicking it will lead to multiple files uploader.
-   A document activity portion is also available to track document progress and status changes.
- **File Upload Limits**: Maximum of 10 files per transaction, with all file types accepted.



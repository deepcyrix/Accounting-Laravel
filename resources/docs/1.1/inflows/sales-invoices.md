# Sales Invoice

- [Overview](#sec-1)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Creation](#sec-2)
- [Email recording to Client](#sec-3)
- [Approval](#sec-4)
- [Collection History](#sec-5)
- [Completion](#sec-6)
- [Adding Debit Note](#debit-note)
- [Notes](#notes)

<a name="sec-1"></a>
## Overview
---

A sales invoice is a financial document that records the sale of goods provided by a vendor to a customer. It itemizes the products sold, the quantities, and the agreed prices for products or goods delivered. In Maxima, the sales invoice module assists you in creating, managing, and tracking these invoices, providing precise documentation of sales transactions and supporting effective account management.

<a name="pre-requisiste-setting"></a>
## Pre-requisite Setting
--------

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

![Example Sales Invoice Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758535208/Maxima/Inflows/Sales%20Invoice/Version%201.1/FireShot_Capture_077_-_View_Sales_Invoice_-_Maxima_-_maxima.test_ivzvjd.png)



<a name="workflow"></a>
## Workflow of Sales Invoice
---
![Sales Invoice Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709194763/Maxima/Workflows/SalesInvoice_pkryfz.png)

<a name="sec-2"></a>
## Creating a Sales Invoice
---

To create a new sales invoice:

1.  Click on the + New button to begin creating an invoice.
![sales invoice index](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709210103/Maxima/Inflows/Sales%20Invoice/FireShot_Capture_002_-_Sales_Invoices_-_Maxima_-_maxima.deepofficehub.com_sfjh9t.png)
2.  You will be directed to the 'New Sales Invoice' page.
![Create Sales Invoice Page](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709210241/Maxima/Inflows/Sales%20Invoice/FireShot_Capture_003_-_New_Sales_Invoice_-_Maxima_-_maxima.deepofficehub.com_wgnaqe.png)

&nbsp;
#### Invoice Details:

-   **Invoice To**: Select the customer from the dropdown menu. If the customer is not listed, you can add a new one by clicking "Click Here to create."

    - **Modal Create Customer**:
    ![create customer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709197543/Maxima/Inflows/Sales%20Order/Screenshot_2024-02-29_at_5.05.09_PM_cglnm0.png)
 
-   **Invoice Number**: Automatically generated.
-   **Invoice Date**: Select the date when the invoice is issued.
-   **Due Date**: Select the date by which the payment is expected.
-   **Project**: (Optional) If the invoice is associated with a specific project, select it from the dropdown menu.

&nbsp;
#### Itemization of Sales Invoice:

-   Add the items or services provided by clicking on Add Item.
-   Enter the **Item Name**, **Description**, **Quantity**, and **Amount**.
-   **VAT Type**: If applicable, select the VAT type from the dropdown.
-   Subtotal and total VAT will be calculated automatically based on the entries.

![sales invoice item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211136/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_8.51.39_PM_ks3tgu.png)

&nbsp;
#### Additional Invoice Details:

-   **Public Notes**: Any relevant information that the client should be aware of.
![Public notes](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211431/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_8.56.54_PM_cw4x92.png)
-   **Private Notes**: Internal notes that are not visible to the client.
![Private Notes](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211559/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_8.58.54_PM_cbf1ls.png)
-   **Attachments**: Option to upload any related documents.
![Attachments](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211689/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.01.07_PM_bwnpdz.png)

&nbsp;
#### Admin Section:

-   **Signatories Settings**: Add the details of the personnel responsible for preparing and approving the invoice.
![Edit Signatory](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709212135/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.07.14_PM_lfu7fo.png)
![Signatory Setting](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709211982/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.06.04_PM_ef6rse.png)
-   Adjust any admin-only settings like invoice customization or approval workflows.

&nbsp;
### Saving and Sending the Invoice

-   Once the invoice is completed, you can choose to:
    -   **Save as Draft**: To save the invoice to be finalized later.
    -   **Send to Client**: It will prompt a window to email it directly see the [Email recording to Client](#sec-3) section for reference. (Note: Initial Email template is the **only** available option here.)
    -   **Mark Sent to Client**: To indicate that the invoice has been sent to the client for payment.
    ![Save Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736839207/Maxima/Inflows/Sales%20Invoice/Version%201.1/qyfdosxjmw3ms9otjgqi.png)

&nbsp;
### Viewing a Sales Invoice

-   To view an invoice, go back to the Sales Invoice dashboard.
-   Find the invoice you wish to view and click on it.
![Click for View](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709212507/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.13.44_PM_pygjns.png)
-   Here you can review all details, mark as sent, or edit as necessary.
![show page](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709212589/Maxima/Inflows/Sales%20Invoice/FireShot_Capture_004_-_View_Sales_Invoice_-_Maxima_-_maxima.deepofficehub.com_grk7sc.png)

<a name="sec-3"></a>
## Email recording to Client
---

## A. Send to Client Button
When the **Send to Client** option is selected, the system tracks all emails sent for the invoice. The **Email History** section includes:

![Email Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736849279/Maxima/Inflows/Sales%20Invoice/Version%201.1/g34w16g6gcbx8inlsqed.png)

- **Last Email Sent**:  
  Displays the date and time of the most recent email sent to the client.  

- **Show Email History Button**:  
  Expands the list of previous email records, including:
  - Date and time of each email sent.
  - Status of the email (e.g., Success, Pending, or Failed).  

- **Resend Email Invoice Button**:  
  Prompt a window to resend the invoice if the client did not receive it or requests it again.

### Email sending window

![Email Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736850462/Maxima/Inflows/Sales%20Invoice/Version%201.1/pmm52nbybg5ptu1xdjdu.png)

- **To**:  
  - The recipient’s email address. This is mandatory and filled it with the client's email address.  
  - This field is non-clickable, ensuring the primary recipient cannot be altered unintentionally.

- **Cc**:  
  - Additional email addresses to receive a copy of the email.  
  - Clicking on any of the suggested email options will add them to the field.  

- **Bcc**:  
  - Blind Carbon Copy email addresses to receive the email without being visible to other recipients.  
  - Like the **Cc** field, suggested email options can be clicked to populate this field.  

- **Subject**:  
  - The subject line for the email. This will typically default to a predefined format (e.g., "Invoice #XXXX from (Organization Name)").

- **Email Template**:  
  - A dropdown that allows the user to select the type of email template to use:  
    - **Initial Email**: Used for first-time invoice delivery.  
    - **Payment Reminder**: A follow-up email for unpaid invoices.  
    - **Tax-Cert Reminder**: A reminder email related to tax compliance or certificates.

## B. Mark as Sent to Client

The **Mark as Sent to Client** option is intended for situations where the invoice has already been sent to the client through external methods (e.g., manual email, personal correspondence). Selecting this option allows the user to update the system to reflect that the invoice has been sent.

### Additional Requirements for Marking as Sent

To ensure proper documentation and verification, users are required to upload proof of the email communication with the client when marking the invoice as sent. The system will prompt the user to upload a screenshot or file showing the email correspondence.

![Email Upload Section](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736853506/Maxima/Inflows/Sales%20Invoice/Version%201.1/i2pqoss3ewg5mixsiu8q.png)

#### Steps for Uploading Proof:

1. **Click "Upload"**:  
   This will open a file upload dialog.

2. **Attach the Screenshot/File**:  
   - Accepted formats: `.png`, `.jpg`, `.jpeg`, `.pdf`.  
   - The uploaded file should clearly display the email subject, recipient, and timestamp.

3. **Save Changes**:  
   Once the file is uploaded, click "Save" to complete the process.

#### Notes:
- Uploaded proof will be stored in the system and can be accessed later for auditing purposes.  
- The uploaded file will appear in the **Email History** section alongside other email records.


---


<a name="sec-4"></a>
## Approval/Acknowledgment Process for Sales Invoices
---

Once you have created a sales invoice, it must be approved and acknowledged to ensure its validity and to prepare it for sending to the client or for accounting purposes. Here's a step-by-step guide to the approval process:

#### Step 1: Printing the Sales Invoice

1.  Navigate to the specific sales invoice you wish to approve.
2.  Review the details for accuracy.
3.  Use the print function or your browser to print out the invoice.
![print button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1753962510/Maxima/Inflows/Sales%20Invoice/Version%201.1/Screenshot_2025-07-31_at_19.46.07_krkgng.png)

#### Step 2: Obtaining Signatures

1.  Present the printed invoice to the designated signatories within your company.
2.  Each signatory should sign in the assigned area to indicate their approval.

    -   Ensure that all fields required by your company's invoicing policy are filled out, such as the 'Prepared By' and 'Approved By' sections.
    ![Signatory fields](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709214096/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.41.12_PM_h825yt.png)

#### Step 3: Scanning the Signed Invoice

1.  After obtaining all necessary signatures, scan the signed invoice or take a clear picture of it.
2.  Save the scanned document or picture in PDF format, ensuring that all signatures are visible and legible.

---

#### Step 4: Providing the Signed Sales Order

1. Return to the Sales Order page within Maxima.
2. On the right-hand panel, locate the **"Signed Sales Order"** section.
   ![file attach](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1753962591/Maxima/Inflows/Sales%20Invoice/Version%201.1/Screenshot_2025-07-31_at_19.43.48_mv8791.png)

3. Choose one of the following methods to provide the signed copy:
   - **Upload a scanned copy of the signed form** by clicking on **Choose File**  

   - **Enter a document link** pointing to the signed copy (e.g., Google Drive, Dropbox)


4. After choosing a method:
   - If uploading a file, click **SAVE** to attach it to the system.  

     > ⚠️ **Note:** The file must be in PDF format and should not exceed Maxima's size limit (typically 5MB).

---


<a name="sec-5"></a>
## Recording a Collection History
---

To record a collection on an approved and acknowledged sales invoice in the system, follow these steps:

1.  **Verify Invoice Status:** Before proceeding, ensure that the sales invoice has been marked as 'Sent to Client' and it has been approved with the signed PDF document uploaded in the system.

2.  **Access Collection History:** Locate and click on the 'Add Collection History' button. This button is visible only when the aforementioned conditions are met.
![collection button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709215025/Maxima/Inflows/Sales%20Invoice/Screenshot_2024-02-29_at_9.54.29_PM_xl7ves.png)

3.  **Input Collection Details:**
![modal collection history](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736836872/Maxima/Inflows/Sales%20Invoice/Version%201.1/awlt22cw0zffmbyqahnu.png)

    -   **Date:** Select or input the date when the payment was received, the payment status will automatically changed.

        - Payment Status:
        
        ![collection history statuses](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736837209/Maxima/Inflows/Sales%20Invoice/Version%201.1/onk2gnxfc7ruct6vgmhq.png)   
        - **Early Payment:** If the Collection Date comes first before due date.
        - ***On-Time Payment:** If the collection date is paid on the same day of the due date.
        - **Overdue:** If the collection date comes after the due date.
    -   **Amount Paid:** Enter the amount collected. This should match or be part of the total invoice amount.
    -   **Mode of Payment:** Choose the mode of payment received, such as cash, bank transfer, check, or etc.
    -   **Reference No.:** Provide a reference number or identifier for the collection. This could be a check number, transaction ID, or receipt number.
    -   **Remarks:** Add any pertinent notes regarding the collection, such as details of partial payment or specific conditions related to the payment.
    -   **Proof of Payment:**  Attach any files that serve as proof of payment, such as a screenshot of a bank transfer or a copy of the receipt.
    -   **Other Notes:** Add internal notes that will not be visible to the client. These could include additional details about the transaction or follow-up steps required.

4.  **Amount to Apply:** This field displays the portion of the payment that corresponds to the actual invoiced amount. It's a read-only field, automatically calculated by the system, ensuring that the payment applies up to the total invoiced amount. For instance, if an invoice totals $500 and the payment received is $550, the 'Amount to Apply' will show $500, indicating the invoice can be marked as fully paid.

5.  **Amount to Credit:** This field is also read-only and shows any excess payment that goes beyond the invoiced amount. This amount is typically held as a credit for the customer, to be applied against future invoices. In our example, with a payment of $550 against a $500 invoice, the 'Amount to Credit' would automatically display $50, indicating the leftover amount to be credited.


6.  **Save the Collection History:** After double-checking all the details, click 'Save' to record the collection history. This will update the invoice's collection status and balance.

7.  **Review Updated Invoice:** The invoice will now reflect the collected amount in the 'Collection History' section, and the remaining balance, if any, will be adjusted accordingly.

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
    ![tax upload](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754036216/Maxima/Inflows/Sales%20Invoice/Version%201.1/Screenshot_2025-08-01_at_16.16.07_u2eoap.png)

-   Status Update:
    1.  After uploading, the invoice status should be updated to "Tax Cert On-Hand." This indicates that you now have the necessary tax certificate in your possession.
    2.  This status serves as a confirmation that the tax-related documentation for the invoice is complete.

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
-   Once a sales invoice is set to "Fully Paid" or "Tax Certificate On-Hand" (for Invoices with Withholding Taxes) the process is considered complete, and the invoice is officially closed.
-   Throughout the process, ensure that all data entered is accurate to avoid any discrepancies in the sales invoicing and collection history.
-   If there are supporting documents needed to be associated with the entry, there's a button for multiple uploads. Clicking it will lead to multiple files uploader.
-   A document activity portion is also available to track document progress and status changes.
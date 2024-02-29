# Sales Invoice

- [Overview](#sec-1)
- [Workflow](#workflow)
- [Creation](#sec-2)
- [Approval](#sec-3)
- [Collection History](#sec-4)
- [Completion](#sec-5)
- [Notes](#notes)

<a name="sec-1"></a>
## Overview
---

A sales invoice is a financial document that records the sale of goods provided by a vendor to a customer. It itemizes the products sold, the quantities, and the agreed prices for products or goods delivered. In Maxima, the sales invoice module assists you in creating, managing, and tracking these invoices, providing precise documentation of sales transactions and supporting effective account management.

<a name="workflow"></a>
## Workflow of Sales Invoice
---
![Sales Invoice Workflow](https://private-user-images.githubusercontent.com/51163271/308013501-bd0ecfdf-2000-45cc-99fd-0daa347d8e65.png?jwt=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJnaXRodWIuY29tIiwiYXVkIjoicmF3LmdpdGh1YnVzZXJjb250ZW50LmNvbSIsImtleSI6ImtleTUiLCJleHAiOjE3MDkwOTQ0NTYsIm5iZiI6MTcwOTA5NDE1NiwicGF0aCI6Ii81MTE2MzI3MS8zMDgwMTM1MDEtYmQwZWNmZGYtMjAwMC00NWNjLTk5ZmQtMGRhYTM0N2Q4ZTY1LnBuZz9YLUFtei1BbGdvcml0aG09QVdTNC1ITUFDLVNIQTI1NiZYLUFtei1DcmVkZW50aWFsPUFLSUFWQ09EWUxTQTUzUFFLNFpBJTJGMjAyNDAyMjglMkZ1cy1lYXN0LTElMkZzMyUyRmF3czRfcmVxdWVzdCZYLUFtei1EYXRlPTIwMjQwMjI4VDA0MjIzNlomWC1BbXotRXhwaXJlcz0zMDAmWC1BbXotU2lnbmF0dXJlPTZjYTFkNTBmMzI4YjI5ZDlhYmM1MmJlNWE5Y2E5NGFlMmIxNTQ0ZGE0ZjIwMDdkYWQzMWRhNTQyNmFjZjU2OTAmWC1BbXotU2lnbmVkSGVhZGVycz1ob3N0JmFjdG9yX2lkPTAma2V5X2lkPTAmcmVwb19pZD0wIn0.X3s5jCJHDAMoJAq8-eIC3KhCnQ9KsYIOj8MLLT8JobU)

<a name="sec-2"></a>
## Creating a Sales Invoice
---

To create a new sales invoice:

1.  Click on the + New button to begin creating an invoice.
2.  You will be directed to the 'New Sales Invoice' page.

&nbsp;
#### Invoice Details:

-   **Invoice To**: Select the customer from the dropdown menu. If the customer is not listed, you can add a new one by clicking "Click Here to create."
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

&nbsp;
#### Additional Invoice Details:

-   **Public Notes**: Any relevant information that the client should be aware of.
-   **Private Notes**: Internal notes that are not visible to the client.
-   **Attachments**: Option to upload any related documents.

&nbsp;
#### Admin Section:

-   **Signatories Settings**: Add the details of the personnel responsible for preparing and approving the invoice.
-   Adjust any admin-only settings like invoice customization or approval workflows.

&nbsp;
### Saving and Sending the Invoice

-   Once the invoice is completed, you can choose to:
    -   **Save as Draft**: To save the invoice to be finalized later.
    -   **Mark Sent to Client**: To indicate that the invoice has been sent to the client for payment.

&nbsp;
### Viewing a Sales Invoice

-   To view an invoice, go back to the Sales Invoice dashboard.
-   Find the invoice you wish to view and click on it.
-   Here you can review all details, mark as sent, or edit as necessary.

<a name="sec-3"></a>
## Approval/Acknowledgment Process for Sales Invoices
---

Once you have created a sales invoice, it must be approved and acknowledged to ensure its validity and to prepare it for sending to the client or for accounting purposes. Here's a step-by-step guide to the approval process:

#### Step 1: Printing the Sales Invoice

1.  Navigate to the specific sales invoice you wish to approve.
2.  Review the details for accuracy.
3.  Use the print function or your browser to print out the invoice.

#### Step 2: Obtaining Signatures

1.  Present the printed invoice to the designated signatories within your company.
2.  Each signatory should sign in the assigned area to indicate their approval.

    -   Ensure that all fields required by your company's invoicing policy are filled out, such as the 'Prepared By' and 'Approved By' sections.

#### Step 3: Scanning the Signed Invoice

1.  After obtaining all necessary signatures, scan the signed invoice or take a clear picture of it.
2.  Save the scanned document or picture in PDF format, ensuring that all signatures are visible and legible.

#### Step 4: Uploading the Approved Invoice

1.  Return to the sales invoice page within Maxima.
2.  Locate the 'Sales Invoice File' section on the right-hand side of the screen.
3.  Click on 'Choose File' to select the scanned PDF document from your computer.
4.  Once selected, click 'UPLOAD' to attach the approved invoice to the system.

    -   The file size should not exceed the limit specified by Maxima, typically 5MB.
    -   The supported file format for upload is PDF.

#### Step 5: Finalizing the Approval Process

1.  After uploading, ensure that the document has been attached successfully by viewing the attachment in the 'Sales Invoice File' section.
2.  The status of the invoice can now be updated to reflect that it has been approved and is ready for client review or internal processing.

<a name="sec-4"></a>
## Recording a Collection History
---

To record a collection on an approved and acknowledged sales invoice in the system, follow these steps:

1.  **Verify Invoice Status:** Before proceeding, ensure that the sales invoice has been marked as 'Sent to Client' and it has been approved with the signed PDF document uploaded in the system.

2.  **Access Collection History:** Locate and click on the 'Add Collection History' button. This button is visible only when the aforementioned conditions are met.

3.  **Input Collection Details:**

    -   **Date:** Select or input the date when the payment was received.
    -   **Amount:** Enter the amount collected. This should match or be part of the total invoice amount.
    -   **Collection Type:** Choose the method of payment received, such as cash, bank transfer, check, or others.
    -   **Reference ID:** Provide a reference number or identifier for the collection. This could be a check number, transaction ID, or receipt number.
    -   **Remarks:** Add any pertinent notes regarding the collection, such as details of partial payment or specific conditions related to the payment.

4.  **Amount to Apply:** This field displays the portion of the payment that corresponds to the actual invoiced amount. It's a read-only field, automatically calculated by the system, ensuring that the payment applies up to the total invoiced amount. For instance, if an invoice totals $500 and the payment received is $550, the 'Amount to Apply' will show $500, indicating the invoice can be marked as fully paid.

5.  **Amount to Credit:** This field is also read-only and shows any excess payment that goes beyond the invoiced amount. This amount is typically held as a credit for the customer, to be applied against future invoices. In our example, with a payment of $550 against a $500 invoice, the 'Amount to Credit' would automatically display $50, indicating the leftover amount to be credited.

6.  **Save the Collection History:** After double-checking all the details, click 'Save' to record the collection history. This will update the invoice's collection status and balance.

7.  **Review Updated Invoice:** The invoice will now reflect the collected amount in the 'Collection History' section, and the remaining balance, if any, will be adjusted accordingly.

<a name="sec-5"></a>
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

-   Status Update:
    1.  After uploading, the invoice status should be updated to "Tax Cert On-Hand." This indicates that you now have the necessary tax certificate in your possession.
    2.  This status serves as a confirmation that the tax-related documentation for the invoice is complete.


<a name="notes"></a>
## Notes
--- 
-   Once a sales invoice is set to "Fully Paid" or "Tax Certificate On-Hand" (for Invoices with Withholding Taxes) the process is considered complete, and the invoice is officially closed.
-   Throughout the process, ensure that all data entered is accurate to avoid any discrepancies in the sales invoicing and collection history.
-   If there are supporting documents needed to be associated with the entry, there's a button for multiple uploads. Clicking it will lead to multiple files uploader.
-   A document activity portion is also available to track document progress and status changes.
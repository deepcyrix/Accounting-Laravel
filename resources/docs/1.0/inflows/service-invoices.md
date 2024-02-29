# Service Invoice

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

A service invoice is a critical document for service-based businesses. It provides a detailed account of the services rendered, including the time spent and the rates charged. In Maxima, the service invoice module is designed to help you efficiently create, manage, and track your service invoices.

<a name="workflow"></a>
## Workflow of Service Invoice
------------

![Service Invoice Workflow](https://private-user-images.githubusercontent.com/51163271/308013523-3aaef186-8823-4301-a81b-ba701ea4580b.png?jwt=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJnaXRodWIuY29tIiwiYXVkIjoicmF3LmdpdGh1YnVzZXJjb250ZW50LmNvbSIsImtleSI6ImtleTUiLCJleHAiOjE3MDkwNTIwOTUsIm5iZiI6MTcwOTA1MTc5NSwicGF0aCI6Ii81MTE2MzI3MS8zMDgwMTM1MjMtM2FhZWYxODYtODgyMy00MzAxLWE4MWItYmE3MDFlYTQ1ODBiLnBuZz9YLUFtei1BbGdvcml0aG09QVdTNC1ITUFDLVNIQTI1NiZYLUFtei1DcmVkZW50aWFsPUFLSUFWQ09EWUxTQTUzUFFLNFpBJTJGMjAyNDAyMjclMkZ1cy1lYXN0LTElMkZzMyUyRmF3czRfcmVxdWVzdCZYLUFtei1EYXRlPTIwMjQwMjI3VDE2MzYzNVomWC1BbXotRXhwaXJlcz0zMDAmWC1BbXotU2lnbmF0dXJlPTgyMGY3ZTBmZTg2ODBjZTliMTEyNDM4ZmIxM2FmZDQwNzAyZjEzYjJkZDc4NDA3Zjk4NTczNGM1OTZmYWFjZjEmWC1BbXotU2lnbmVkSGVhZGVycz1ob3N0JmFjdG9yX2lkPTAma2V5X2lkPTAmcmVwb19pZD0wIn0.1VVBDCPoFyJL_xl30BYOeJg-4YoXjon83VtTyIWbRPE)

<a name="sec-2"></a>
## Creating a Service Invoice
---

To issue a new service invoice:

-   Navigate to the Service Invoice section and click on the "+ New" button.

-   You'll be taken to the 'New Service Invoice' page.

#### Invoice Details:

-   **Invoice To:** Choose the customer from the dropdown list. If the customer is not present, add them by selecting "Click Here to create."

-   **Invoice Number:** Auto-generated for reference.

-   **Invoice Date:** The date the invoice is issued.

-   **Due Date:** The expected date of payment.

-   **Project:** Optionally associate the invoice with a project.

#### Itemization:

-   Add the items or services provided by clicking on Add Item.

-   Enter the **Item Name**, **Description**, **Quantity**, and **Amount**.

-   **VAT Type**: If applicable, select the VAT type from the dropdown.

-   Subtotal and total VAT will be calculated automatically based on the entries.

#### Additional Details:

-   **Public Notes:** Any information pertinent to the client.

-   **Private Notes:** Internal notes for your records.

-   **Attachments:** Upload any related documents.

#### Admin Section:

-   **Signatories Settings:** Add details for personnel involved in the invoice preparation and approval.

-   Customize any admin-specific settings.

#### Saving and Sending:

-   Save your work as a draft or mark it as sent to the client.

<a name="sec-3"></a>
## Approval Process for Service Invoices
---

Once you have created a service invoice, it must be approved and acknowledged to ensure its validity and to prepare it for sending to the client or for accounting purposes. Here's a step-by-step guide to the approval process:

#### Step 1: Printing the Service Invoice

1.  Navigate to the specific service invoice you wish to approve.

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

1.  Return to the service invoice page.

2.  Locate the 'Service Invoice File' section on the right-hand side of the screen.

3.  Click on 'Choose File' to select the scanned PDF document from your computer.

4.  Once selected, click 'UPLOAD' to attach the approved invoice to the system.

    -   The file size should not exceed the limit specified by Maxima, typically 5MB.

    -   The supported file format for upload is PDF.

#### Step 5: Finalizing the Approval Process

1.  After uploading, ensure that the document has been attached successfully by viewing the attachment in the 'Service Invoice File' section.

2.  The status of the invoice can now be updated to reflect that it has been approved and is ready for client review or internal processing.

<a name="sec-4"></a>
## Recording a Collection History
---

To record a collection on an approved or acknowledged service invoice in the system, follow these steps:

1.  **Verify Invoice Status:** Before proceeding, ensure that the service invoice has been marked as 'Sent to Client' and it has been approved with the signed PDF document uploaded in the system.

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

-   Once a service invoice is set to "Fully Paid" or "Tax Certificate On-Hand" (for Invoices with Withholding Taxes) the process is considered complete, and the invoice is officially closed.

-   Throughout the process, ensure that all data entered is accurate to avoid any discrepancies in the service invoicing and collection history.

-   If there are supporting documents needed to be associated with the entry, there's a button for multiple uploads. Clicking it will lead to multiple files uploader.

-   A document activity portion is also available to track document progress and status changes.

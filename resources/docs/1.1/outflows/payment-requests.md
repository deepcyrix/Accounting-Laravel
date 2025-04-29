# Payment Request

- [Overview](#sec-1)
- [Workflow](#sec-2)
- [Creation](#sec-3)
- [Approval](#sec-4)
- [Process Mode of Payment](#sec-5)
- [Completion](#sec-6)

<a name="sec-1"></a>
## Overview
----

A Payment Request is a document signaling the initiation of a payment process. It outlines the details of the payment needed, including the amount, purpose, and recipient. A Payment Request is generally created following the approval of an expense or purchase and is the first step towards disbursing funds.


<a name="sec-2"></a>
## Workflow of Payment Request
----

-   **Create**: Initiate a Payment Request with relevant details.
-   **Approve**: Obtain necessary signatory approvals to validate the payment.
-   **Process Mode of Payment**: Execute the approved payment through the designated mode of payment.
-   **Close**: Mark the Payment Request as closed upon completion of the transaction.


![Payment Request Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709194761/Maxima/Workflows/PaymentRequest_vwxxcu.png)

This workflow provides a high-level overview of managing payment disbursements within Maxima, ensuring organized financial operations.

<a name="sec-3"></a>
##Create Payment Request

#### Step 1: Initiate the Payment Request
From the 'Outflows' menu, select 'Payment Requests' and click on the 'New' button to start a new form.

![Payment Request Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709528599/Maxima/Outflows/Payment%20Request/Screenshot_2024-03-04_at_1.02.24_PM_mv5m2i.png)

&nbsp; 
#### Step 2: Completing the Form

-   **Requested By**: Input the name of the person making the request.
-   **Request Date**: Pick the date on which the request is being filed.
-   **Type of Request**: Choose the appropriate category for the payment request, such as invoice payment or cash advance.

>{info} Choosing **Cash Advance** or **Project Cash Advance** type of request will appear a Select box. the selection
of these types will only appear if the status is **Pending Liquidation**.

![Payment Request GIF](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529556/Maxima/Outflows/Payment%20Request/Screen_Recording_2024-03-04_at_11.18.56_AM_fsuyjh.gif)

-   **Mode of Payment**: Select the preferred payment method, including options like check, cash, or bank transfer.
-   **Purpose of Request**: Clearly state the purpose for the payment to provide clarity.
-   **Payment Required Date**: Indicate the deadline for the payment to be completed.
-   **Payee Name**: Enter the name of the entity or person to receive the payment.
-   **Expense Description and Breakdown**: Detail the expenses and attach supporting documents if needed.

![Payment Request Filled Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529681/Maxima/Outflows/Payment%20Request/FireShot_Capture_021_-_New_Payment_Request_-_Maxima_-_maxima.deepofficehub.com_c7bwci.png)

&nbsp;

## ATC Code Requirement for Payment Requests

When creating a **Payment Request**, you will encounter an option labeled **"With BIR Form 2307"**.

### ✅ What happens when you click "Yes":

- A **popup window** will appear.
- You are **required** to select an **ATC Code** from the list.
- You must **fill in all required fields** in the popup before you can proceed.

This ensures proper tax classification and compliance for Expanded Withholding Tax (EWT).

### 📸 Example:

![Payment Request EWT Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1745901814/Maxima/Outflows/Payment%20Request/Version%201.1/gdgxahuc3hyrrpzwo7xu.png)

> **Note:** If you attempt to proceed without selecting or completing the ATC Code popup, the system will prevent submission and prompt you to complete the required fields.


&nbsp; 
#### Optional Step: Edit Signatories (If Necessary)

In the 'Admin Section' at the bottom:

-   Click 'Edit Signatories' to add or modify the signatories for the Payment Request.
-   Specify the signatory roles, select names, and positions as needed.
-   Click 'Done' to save changes or 'Cancel' to exit without saving.


&nbsp; 
#### Step 3: Save Options

-   **Save as Draft**: If the request is not ready for submission, select 'Save as Draft' to enable future edits.
-   **Save for Printing**: Once all details are finalized and you're ready to proceed, choose 'Save for Printing'. This action will generate a printable version and move the request forward in the process.

&nbsp; 
#### Step 4: Finalization and Submission

After saving, the request will appear in the 'Payment Requests' dashboard. If saved as a draft, it can be edited by returning to the form. However, once it is finalized and saved for printing, no further edits can be made. This ensures the integrity of the payment information as it moves to the approval stage.


<a name="sec-4"></a>
## Approval of Payment Request
---
After creating a Payment Request, the next step is to obtain the necessary approvals to proceed with the payment. Here's how you can manage the approval process in Maxima:


### Approval Permissions

- If the **Account's Role** includes the permission to **Approver** Payment Requests, the user will have access to the **Mark as Approved** button.  
  - Clicking this button will immediately approve the document and proceed to the next step in the payment process.  

- If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user with the necessary permissions.  
  - In this case, the document will remain in a pending state until it is approved by a higher-ranking user or someone with the appropriate role.

### Key Points

1. **Authorized Roles**:  
   - Only accounts with roles that include the `Approver` permission can approve Payment Requests.  
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736860704/Maxima/Outflows/Payment%20Request/Version%201.1/un2lfiqrgcruuymcbfd0.png)

2. **Pending Approval**:  
   - If the current user lacks approval permissions, the system will display the document as pending until it is reviewed and approved by a qualified user.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1736860921/Maxima/Outflows/Payment%20Request/Version%201.1/snjugkm6yfygvbmkspfv.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability within the approval process.

By following this structured workflow, Maxima ensures that payment approvals are handled securely and by the appropriate personnel.
&nbsp; 

<a name="sec-5"></a>
## Processing the Mode of Payment
---
After the Payment Request is approved, the next step is to process the mode of payment through the creation of the appropriate voucher document. 

Currently the **Payment Request** won't proceed until the Voucher is **Closed** Status
![PRF Status Voucher](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529891/Maxima/Outflows/Payment%20Request/Screenshot_2024-03-04_at_1.24.11_PM_ghmapg.png)

Here's how you can navigate this process:

1.  **Create a Voucher**:

    -   Based on the selected mode of payment, create the corresponding voucher. For example:
        -   If 'Check Payment' is selected, click on the 'New Check Voucher'.
        -   If 'Petty Cash Payment' is selected, click on the 'New Check Voucher'.
        -   If 'Telex Payment' is selected, click on the 'New Telex Voucher'.
        -   If 'Cash Payment' is selected, click on the 'New Cash Voucher'.
        -   Meanwhile, for 'Bank/Wire Transfer', simply upload the proof of payment file to the Bank/Wire Transfer File section at the right side.
    -   This step is essential to ensure that the payment method aligns with the company's financial management procedures and the preferences indicated in the Payment Request.

2.  **Voucher Approval**:

    -   Just like the Payment Request, the Cash Voucher also requires approval. Print the document, obtain the necessary signatures, scan, and upload the signed form back into the system.
    -   Ensure that the voucher details match the Payment Request information to avoid discrepancies.

3.  **Close the Voucher**:

    -   Once approved and processed, the voucher status needs to be updated to 'Closed' to indicate that the payment has been executed.
    -   This step is crucial as it affects the financial records and should reflect the actual cash flow.

> {info} Note: You may refer to the guidance panel on the right side of the screen. This panel details the subsequent actions, such as the creation of new vouchers or the uploading of signed documents. It also displays a checklist for required documents and actions. This panel serves as a quick reference to guide you through the completion of the process.


<a name="sec-6"></a>

## Completion: Close Payment Request
---
1.  After the associated voucher is closed, return to the Payment Request and close it to complete the payment process.
2.  This closure formally concludes the transaction in Maxima, and the financial records will reflect the completed payment.

![Payment Request Closed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529915/Maxima/Outflows/Payment%20Request/Screenshot_2024-03-01_at_5.25.00_PM_wvojhk.png)

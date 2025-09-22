# Disbursement Vouchers

- [Overview](#overview)
- [Pre-Requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Disbursement Voucher](#create-disbursement-voucher)
- [Approval of Disbursement Voucher](#approval-of-disbursement-voucher)
<!-- - [Linking of Payment Request](#sec-5) -->
- [Create Payment Request](#create-payment-request)
- [Approval of Payment Request](#approval-of-payment-request)
- [Close Disbursement Voucher](#close-disbursement-voucher)
- [Completion: Close Payment Request](#completion)

<a name="overview"></a>
## Overview
----

Disbursement Vouchers in Maxima cater specifically to telecommunications expenses, providing a dedicated process for managing payments related to telecommunication services. This specialized voucher system facilitates the authorization, tracking, and reconciliation of expenses incurred from telecommunication activities, ensuring accurate and efficient financial management.


<a name="pre-requisite-setting"></a>
## Pre-requisite Setting
---

Before creating a **Disbursement Voucher**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every Disbursement Voucher is tied to a recognized entity.
Without these, the fields for **Vendor** will not appear in the Disbursement Voucher form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.


![Disbursement Voucher Sample full output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758362128/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/FireShot_Capture_064_-_Disbursement_Voucher_Details_-_Maxima_-_maxima.test_ekr6n0.png)

The example above shows a **Disbursement Voucher** with the following key points:
- It is **linked to a Payment Request**, ensuring that disbursement is properly authorized and traceable.  
- The **total amount of the Disbursement Voucher cannot exceed** the total amount specified in the associated Payment Request, enforcing strict financial control.  
- This linkage guarantees that funds released through the voucher remain within the approved request, preventing overspending.

<a name="workflow"></a>
## Workflow of Disbursement Voucher
----

-   **Create Disbursement Voucher**: Initiate a Disbursement Voucher for any telecommunication expense, clearly documenting the service details, provider, and amount.
-   **Approve Disbursement Voucher**: Obtain necessary approval from the relevant authority to confirm the expense's validity and compliance with organizational policies.
-   **Link Payment Request**: Upon approval of the Disbursement Voucher, the user can select an already approved **Payment Request** from the system. This allows linking the Disbursement Voucher to a specific Payment Request, ensuring that the disbursement is properly associated with the relevant financial record.
-   **Create Payment Request**: Convert the approved Disbursement Voucher into a Payment Request for the purpose of fund allocation and disbursement.
-   **Close Disbursement Voucher**: Once the payment has been processed, close the Disbursement Voucher to reflect that the telecommunication expense has been fully accounted for.
-   **Close Payment Request**: Finalize the transaction by closing the Payment Request, thereby updating the financial ledger to include the completed payment.

There are two approaches to managing the process:  

1. **Create Voucher First**:  
   In this approach, a Disbursement Voucher is created first, and then it is linked to a Payment Request after approval.  
   ![Disbursement Voucher (Voucher) Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737474971/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/oa0jueaaidcj7vdi1tfk.png)

2. **Create Payment Request First**:  
   Alternatively, a Payment Request can be created first, which allows the system to automatically generate a Disbursement Voucher associated with it.  
   ![Disbursement Voucher (PR) Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737474971/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/ryvkytuqss2scmdqlwxp.png)

This specific workflow for Disbursement Vouchers ensures streamlined handling of all telecommunication-related expenses, enhancing the clarity and control over such specialized expenditures.

<a name="create-disbursement-voucher"></a>
##Create Disbursement Voucher

1. **Starting a New Disbursement Voucher:**
   - Navigate to the Disbursement Vouchers’ section under ‘Outflows’ menu.
   ![Disbursement Voucher Navigate](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737544341/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/yvrlghdlmomprw7cylmj.png)
   - Click on ‘+ New’ to begin a new entry.

2. **Filling Out Voucher Details:**
   - **Paid to**: Choose the vendor or person receiving the payment. If they're not listed, use the provided link to add a new vendor.
   ![Payee Click Here](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737544340/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/hf2ydj2avhbsnqxtmcql.png)
   - **Address**: Fill in the address of the payee.
   - **Particulars**: Describe the nature of the transaction.

3. **Adding Transaction Items:**
   - Click on ‘Add Item’ to input details of the payment:
       - Enter the nature of the expense under ‘Particulars’.
       - Specify the amount paid out.

    ![Disbursement Voucher Form Fill](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737544505/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/wkulqxuofa0wsmxgj8dx.png)

4. **Saving the Voucher:**
   - **Save as Draft**: If the voucher isn't ready for final submission, click ‘Save as Draft’. This allows for modifications later.
   - **Save for Printing**: Once all details are finalized, click ‘Save for Printing’ to create a record for physical filing and to move the process forward.


<a name="approval-of-disbursement-voucher"></a>
## Approval of Disbursement Voucher
---
After creating a Disbursement Voucher, the next step is to obtain the necessary approvals to proceed with the payment. Here's how you can manage the approval process in Maxima:

### Approval Permissions

- If the **Account's Role** includes the permission to **Approver** Disbursement Voucher, the user will have access to the **Mark as Approved** button.  
  - Clicking this button will immediately approve the document and proceed to the next step in the payment process.  

- If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user with the necessary permissions.  
  - In this case, the document will remain in a pending state until it is approved by a higher-ranking user or someone with the appropriate role.

### Key Points

1. **Authorized Roles**:  
   - Only accounts with roles that include the `Approver` permission can approve Disbursement Voucher.  
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737544341/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/com5y8izrsz0at0jywel.png)

2. **Pending Approval**:  
   - If the current user lacks approval permissions, the system will display the document as pending until it is reviewed and approved by a qualified user.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737544341/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/u7b8cfadnjxxk8vhqljd.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability within the approval process.

By following this structured workflow, Maxima ensures that payment approvals are handled securely and by the appropriate personnel.
&nbsp;

<!-- <a name="sec-5"></a>
## Linking a Payment Request:
> {info} This process is only applicable if the Disbursement Voucher is created first before the Payment Request.

1. **Linking a Payment Request**
   - Upon approval of the Disbursement Voucher the button to link a Payment Request will appear.
   - Click `+ Link` button at the right side panel.
   ![Link Payment Request Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737464771/Maxima/Outflows/Telex%20Voucher/Version%201.1/uhfvrvg4i0evqx4ekc8a.png)
2. **Select a Payment Request**
   - A popup will appear with a Selectable options of Payment Request.
   ![Link Payment Request Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737464769/Maxima/Outflows/Telex%20Voucher/Version%201.1/hml1q0m8zlhbebamhkwf.png)
   - The Payment Request will only show in the options if there status is `Approved` and has remaining amount to be vouchered.
   ![Link Payment Request Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737464770/Maxima/Outflows/Telex%20Voucher/Version%201.1/h97kchdb5m529rocg0lt.png)
3. **Completing the Link Process**
   - After Selecting a Payment Request Click the `Link` button of the popup window. -->
   
<a name="create-payment-request"></a>
## Creating a Payment Request:
 
1. **Completing the Payment Request Form:**
   - Ensure all required fields are filled in, such as the payment purpose, amount, and related details.
   - Fill in any additional required fields that weren't auto-populated.
   - Review the form for accuracy.
   - Save the form using the ‘Save as Draft’ or ‘Save for Printing’ options, as appropriate.
   
2. **Approving Payment Request**
   - Review the generated Payment Request
   - Proceed to the approval process for the Payment Request if the account is authorize to approve the document otherwise wait for the approval of the Payment Request
3. **Creating Voucher**
   - Click the `New Disbursement Voucher` button on the right side panel.
   - The system will automatically fill out the breakdown items and its amounts
   - Upon creation of the Disbursement Voucher the Payment Request will automatically be attach to the Disbursement Voucher.

> {info} Throughout the process, users can refer to the guidance panel on the right side for step-by-step instructions, or to verify the required documentation is complete. This ensures an efficient and accurate processing of financial transactions in Maxima.


<a name="approval-of-payment-request"></a>
## Approval of Payment Request
---

Follow the standard procedure for obtaining approval and finalizing the payment request, as previously detailed in the Approval of Disbursement Voucher section above.


<a name="close-disbursement-voucher"></a>

## Close Disbursement Voucher
---
Closing the Disbursement Voucher:

-   After the Payment Request associated with the Disbursement Voucher receives approval, return to the associated Disbursement Voucher by clicking the link from the Related Disbursement Voucher section.
-   Verify that all transactions and approvals are correctly documented and complete.
-   Click on 'Close Status' to officially close the Disbursement Voucher. This indicates that the financial transaction related to this voucher has been settled.

![Disbursement Voucher Close](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737544709/Maxima/Outflows/Disbursement%20Voucher/Version%201.1/rx9ok3lnruigo9wzs2ys.png)

<a name="completion"></a>

## Completion: Close Payment Request
---

1.  After the Disbursement Voucher is closed, return to the Payment Request and close it to complete the payment process.
2.  This closure formally concludes the transaction in Maxima, and the financial records will 
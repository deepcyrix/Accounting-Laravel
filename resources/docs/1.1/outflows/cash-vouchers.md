# Cash Vouchers

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Cash Voucher](#create-cash-voucher)
- [Approval of Cash Voucher](#approval-of-cash-voucher)
- [Linking of Payment Request](#linking-of-payment-request)
- [Create Payment Request](#create-payment-request)
- [Approval of Payment Request](#approval-of-payment-request)
- [Close Cash Voucher](#close-cash-voucher)
- [Completion: Close Payment Request](#completion)

<a name="overview"></a>
## Overview
----

A Cash Voucher serves as a documented authorization for cash disbursements related to various operational expenses. It's a crucial tool for managing cash expenses, ensuring that every cash outflow is recorded, justified, and approved. This process promotes financial accountability and precise tracking of cash-based transactions within the organization.

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting
---

Before creating a **Cash Voucher**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every cash voucher is tied to a recognized entity.
Without these, the fields for **Vendor** will not appear in the Cash Voucher form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.


![Cash Voucher Sample full output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758357863/Maxima/Outflows/Cash%20Voucher/Version%201.1/FireShot_Capture_060_-_Cash_Voucher_Details_-_Maxima_-_maxima.test_ak3reb.png)

The example above shows a **Cash Voucher** with the following key points:
- It is **linked to a Payment Request**, ensuring that disbursement is properly authorized and traceable.  
- The **total amount of the Cash Voucher cannot exceed** the total amount specified in the associated Payment Request, enforcing strict financial control.  
- This linkage guarantees that funds released through the voucher remain within the approved request, preventing overspending.

<a name="workflow-of-cash-voucher"></a>
## Workflow of Cash Voucher
----

-   **Create Cash Voucher**: Initiate the creation of a Cash Voucher by detailing the expense, the amount to be disbursed, and the recipient of the funds.
-   **Approve Cash Voucher**: Submit the Cash Voucher for approval to authorized personnel. Approval signifies verification and authorization of the cash disbursement.
-   **Link Payment Request**: Upon approval of the Cash Voucher, the user can select an already approved **Payment Request** from the system. This allows linking the Cash Voucher to a specific Payment Request, ensuring that the disbursement is properly associated with the relevant financial record.
-   **Create Payment Request**: Following the approval of the Cash Voucher, formalize the disbursement process by creating a Payment Request. This step ensures that the cash disbursement is recorded in Maxima's financial management system.
-   **Close Cash Voucher**: Once the Payment Request is processed and the cash has been disbursed, mark the Cash Voucher as closed. This indicates that the transaction has been completed and the voucher is no longer active.
-   **Close Payment Request**: Finally, close the Payment Request associated with the Cash Voucher. This step finalizes the entire transaction, ensuring that all financial records are up to date and accurately reflect the cash disbursement.

There are two approaches to managing the process:  

1. **Create Voucher First**:  
   In this approach, a Cash Voucher is created first, and then it is linked to a Payment Request after approval.  
   ![Cash Voucher (Voucher) Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737454676/Maxima/Outflows/Cash%20Voucher/Version%201.1/btubcksn1w6rj9krqaf1.png)

2. **Create Payment Request First**:  
   Alternatively, a Payment Request can be created first, which allows the system to automatically generate a Cash Voucher associated with it.  
   ![Cash Voucher (PR) Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737454676/Maxima/Outflows/Cash%20Voucher/Version%201.1/ppqkmg9n1qqlapcpvkrb.png)

This workflow provides a high-level overview of managing Cash Vouchers within Maxima.

<a name="create-cash-voucher"></a>
##Create Cash Voucher

1. **Starting a New Cash Voucher:**
   - Navigate to the ‘Cash Vouchers’ section under ‘Outflows’ menu.
   ![Cash Voucher Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709263714/Maxima/Outflows/Cash%20Voucher/Screenshot_2024-03-01_at_11.27.20_AM_dwnpdp.png)
   - Click on ‘+ New’ to begin a new entry.

2. **Filling Out Voucher Details:**
   - **Paid to**: Choose the vendor or person receiving the payment. If they're not listed, use the provided link to add a new vendor.
   - **Address**: Fill in the address of the payee.
   - **Particulars**: Describe the nature of the transaction.

3. **Adding Transaction Items:**
   - Click on ‘Add Item’ to input details of the payment:
   ![Cash Voucher Item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709264143/Maxima/Outflows/Cash%20Voucher/Screenshot_2024-03-01_at_11.29.55_AM_wesg6d.png)
       - Enter the nature of the expense under ‘Particulars’.
       - Specify the amount paid out.

    ![Cash Voucher Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709264163/Maxima/Outflows/Cash%20Voucher/FireShot_Capture_013_-_New_Cash_Voucher_-_Maxima_-_maxima.deepofficehub.com_fex2fr.png)
4. **Saving the Voucher:**
   - **Save as Draft**: If the voucher isn't ready for final submission, click ‘Save as Draft’. This allows for modifications later.
   - **Save for Printing**: Once all details are finalized, click ‘Save for Printing’ to create a record for physical filing and to move the process forward.


<a name="approval-of-cash-voucher"></a>
## Approval of Cash Voucher
---
After creating a Cash Voucher, the next step is to obtain the necessary approvals to proceed with the payment. Here's how you can manage the approval process in Maxima:

### Approval Permissions

- If the **Account's Role** includes the permission to **Approver** Cash Voucher, the user will have access to the **Mark as Approved** button.  
  - Clicking this button will immediately approve the document and proceed to the next step in the payment process.  

- If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user with the necessary permissions.  
  - In this case, the document will remain in a pending state until it is approved by a higher-ranking user or someone with the appropriate role.

### Key Points

1. **Authorized Roles**:  
   - Only accounts with roles that include the `Approver` permission can approve Cash Voucher.  
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737451727/Maxima/Outflows/Cash%20Voucher/Version%201.1/am9wa1yjxmxwehdmks6e.png)

2. **Pending Approval**:  
   - If the current user lacks approval permissions, the system will display the document as pending until it is reviewed and approved by a qualified user.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737451730/Maxima/Outflows/Cash%20Voucher/Version%201.1/ctqnr5kplszngmejq5cv.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability within the approval process.

By following this structured workflow, Maxima ensures that payment approvals are handled securely and by the appropriate personnel.
&nbsp;

<a name="linking-of-payment-request"></a>
## Linking a Payment Request:
> {info} This process is only applicable if the Cash Voucher is created first before the Payment Request.

1. **Linking a Payment Request**
   - Upon approval of the Cash Voucher the button to link a Payment Request will appear.
   - Click `+ Link` button at the right side panel.
   ![Link Payment Request Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737455919/Maxima/Outflows/Cash%20Voucher/Version%201.1/svm5np6keeijfa874xfe.png)
2. **Select a Payment Request**
   - A popup will appear with a Selectable options of Payment Request.
   ![Link Payment Request Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737455916/Maxima/Outflows/Cash%20Voucher/Version%201.1/dhrwx4edtq2mtrqrljqm.png)
   - The Payment Request will only show in the options if there status is `Approved` and has remaining amount to be vouchered.
   ![Link Payment Request Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737455918/Maxima/Outflows/Cash%20Voucher/Version%201.1/xxscpdn57n7b1bibngrj.png)
3. **Completing the Link Process**
   - After Selecting a Payment Request Click the `Link` button of the popup window.
   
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
   - Click the `New Cash Voucher` button on the right side panel.
   - The system will automatically fill out the breakdown items and its amounts
   - Upon creation of the Cash Voucher the Payment Request will automatically be attach to the Cash Voucher.

> {info} Throughout the process, users can refer to the guidance panel on the right side for step-by-step instructions, or to verify the required documentation is complete. This ensures an efficient and accurate processing of financial transactions in Maxima.


<a name="approval-of-payment-request"></a>
## Approval of Payment Request
---

Follow the standard procedure for obtaining approval and finalizing the payment request, as previously detailed in the Approval of Cash Voucher section above.


<a name="close-cash-voucher"></a>

## Close Cash Voucher
---
Closing the Cash Voucher:

-   After the Payment Request associated with the Cash Voucher receives approval, return to the associated Cash Voucher by clicking the link from the Related Cash Voucher section.
-   Verify that all transactions and approvals are correctly documented and complete.
-   Click on 'Close Status' to officially close the Cash Voucher. This indicates that the financial transaction related to this voucher has been settled.

![Cash Voucher Closed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709264333/Maxima/Outflows/Cash%20Voucher/Screenshot_2024-03-01_at_11.06.17_AM_t7mn1i.png)

<a name="completion"></a>

## Completion: Close Payment Request
---

1.  After the cash voucher is closed, return to the Payment Request and close it to complete the payment process.
2.  This closure formally concludes the transaction in Maxima, and the financial records will 
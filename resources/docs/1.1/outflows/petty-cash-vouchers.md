# Petty Cash Vouchers

- [Overview](#overview)
- [Pre-Requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Petty Cash Voucher](#create-petty-cash-voucher)
- [Approval of Petty Cash Voucher](#approval-of-petty-cash-voucher)
- [Linking of Payment Request](#linking-of-payment-request)
- [Create Payment Request](#create-payment-request)
- [Approval of Payment Request](#approval-of-payment-request)
- [Close Petty Cash Voucher](#close-petty-cash-voucher)
- [Completion: Close Payment Request](#completion)

<a name="overview"></a>
## Overview
----

The Petty Cash Voucher system in Maxima is designed for the efficient handling of small, routine expenses that occur within an organization. This system allows for quick access to funds for minor purchases or reimbursements, streamlining the process of managing incidental expenses with ease and accountability.

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting
---

Before creating a **Petty Cash Voucher**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every Petty voucher is tied to a recognized entity.
Without these, the fields for **Vendor** will not appear in the Petty Cash Voucher form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.


![Petty Cash Voucher Sample full output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758360978/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.1/FireShot_Capture_062_-_Petty_Cash_Voucher_Details_-_Maxima_-_maxima.test_c4d7ow.png)

The example above shows a **Petty Cash Voucher** with the following key points:
- It is **linked to a Payment Request**, ensuring that disbursement is properly authorized and traceable.  
- The **total amount of the Petty Cash Voucher cannot exceed** the total amount specified in the associated Payment Request, enforcing strict financial control.  
- This linkage guarantees that funds released through the voucher remain within the approved request, preventing overspending.


<a name="workflow"></a>
## Workflow of Petty Cash Voucher
----

-   **Create Petty Cash Voucher**: Begin by detailing the expense on a Petty Cash Voucher, including the amount, nature of the expense, and the recipient.
-   **Approve Petty Cash Voucher**: The voucher requires approval from a designated authority to ensure the expense is valid and within policy limits.
-   **Link Payment Request**: Upon approval of the Petty Cash Voucher, the user can select an already approved **Payment Request** from the system. This allows linking the Petty Cash Voucher to a specific Payment Request, ensuring that the disbursement is properly associated with the relevant financial record.
-   **Create Payment Request**: After approval, formalize the disbursement through a Payment Request, specifying the voucher as the payment basis.
-   **Close Petty Cash Voucher**: Mark the voucher as closed once the cash has been disbursed, indicating the expense has been settled.
-   **Close Payment Request**: Complete the process by closing the Payment Request, ensuring all financial records are updated accordingly.

There are two approaches to managing the process:  

1. **Create Voucher First**:  
   In this approach, a Petty Cash Voucher is created first, and then it is linked to a Payment Request after approval.  
   ![Petty Cash Voucher (Voucher) Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737463114/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.1/qjcy2clxy3udepfg7pvw.png)

2. **Create Payment Request First**:  
   Alternatively, a Payment Request can be created first, which allows the system to automatically generate a Petty Cash Voucher associated with it.  
   ![Petty Cash Voucher (PR) Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737463114/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.1/wgl51a84wyxmxvdd5vel.png)

This workflow ensures that petty cash expenses are managed efficiently, from request to reimbursement, maintaining financial integrity.

<a name="create-petty-cash-voucher"></a>
##Create Petty Cash Voucher

1. **Starting a New Petty Cash Voucher:**
   - Navigate to the ‘Petty Cash Vouchers’ section under ‘Outflows’ menu.
   ![Petty Cash Voucher Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709222879/Maxima/Outflows/Petty%20Cash%20Voucher/Screenshot_2024-02-29_at_11.45.55_PM_lsm9ek.png)
   - Click on ‘+ New’ to begin a new entry.

2. **Filling Out Voucher Details:**
   - **Paid to**: Choose the vendor or person receiving the payment. If they're not listed, use the provided link to add a new vendor.
   - **Address**: Fill in the address of the payee.
   - **Particulars**: Describe the nature of the transaction.

3. **Adding Transaction Items:**
   - Click on ‘Add Item’ to input details of the payment:
       - Enter the nature of the expense under ‘Particulars’.
       - Specify the amount paid out.

    ![Petty Cash Voucher Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709223899/Maxima/Outflows/Petty%20Cash%20Voucher/Screenshot_2024-03-01_at_12.10.20_AM_jptonm.png)

4. **Saving the Voucher:**
   - **Save as Draft**: If the voucher isn't ready for final submission, click ‘Save as Draft’. This allows for modifications later.
   - **Save for Printing**: Once all details are finalized, click ‘Save for Printing’ to create a record for physical filing and to move the process forward.


<a name="approval-of-petty-cash-voucher"></a>
## Approval of Petty Cash Voucher
---
After creating a Petty Cash Voucher, the next step is to obtain the necessary approvals to proceed with the payment. Here's how you can manage the approval process in Maxima:

### Approval Permissions

- If the **Account's Role** includes the permission to **Approver** Petty Cash Voucher, the user will have access to the **Mark as Approved** button.  
  - Clicking this button will immediately approve the document and proceed to the next step in the payment process.  

- If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user with the necessary permissions.  
  - In this case, the document will remain in a pending state until it is approved by a higher-ranking user or someone with the appropriate role.

### Key Points

1. **Authorized Roles**:  
   - Only accounts with roles that include the `Approver` permission can approve Petty Cash Voucher.  
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737463145/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.1/tk2u0rbqjfiuj7o1ycmw.png)

2. **Pending Approval**:  
   - If the current user lacks approval permissions, the system will display the document as pending until it is reviewed and approved by a qualified user.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737463145/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.1/vjwyundv4w2mx2gyag6y.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability within the approval process.

By following this structured workflow, Maxima ensures that payment approvals are handled securely and by the appropriate personnel.
&nbsp;

<a name="linking-of-payment-request"></a>
## Linking a Payment Request:
> {info} This process is only applicable if the Petty Cash Voucher is created first before the Payment Request.

1. **Linking a Payment Request**
   - Upon approval of the Petty Cash Voucher the button to link a Payment Request will appear.
   - Click `+ Link` button at the right side panel.
   ![Link Payment Request Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737463145/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.1/vzo4xi4ece2u779s1bgc.png)
2. **Select a Payment Request**
   - A popup will appear with a Selectable options of Payment Request.
   ![Link Payment Request Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737463144/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.1/hu329vbjqmxbuxui1l27.png)
   - The Payment Request will only show in the options if there status is `Approved` and has remaining amount to be vouchered.
   ![Link Payment Request Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737463144/Maxima/Outflows/Petty%20Cash%20Voucher/Version%201.1/ufahe9ds0h5gj8sae6bx.png)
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
   - Click the `New Petty Cash Voucher` button on the right side panel.
   - The system will automatically fill out the breakdown items and its amounts
   - Upon creation of the Petty Cash Voucher the Payment Request will automatically be attach to the Petty Cash Voucher.

> {info} Throughout the process, users can refer to the guidance panel on the right side for step-by-step instructions, or to verify the required documentation is complete. This ensures an efficient and accurate processing of financial transactions in Maxima.


<a name="approval-of-payment-request"></a>
## Approval of Payment Request
---

Follow the standard procedure for obtaining approval and finalizing the payment request, as previously detailed in the Approval of Petty Cash Voucher section above.


<a name="close-petty-cash-voucher"></a>

## Close Petty Cash Voucher
---
Closing the Petty Cash Voucher:

-   After the Payment Request associated with the Petty Cash Voucher receives approval, return to the associated Petty Cash Voucher by clicking the link from the Related Petty Cash Voucher section.
-   Verify that all transactions and approvals are correctly documented and complete.
-   Click on 'Close Status' to officially close the Petty Cash Voucher. This indicates that the financial transaction related to this voucher has been settled.

![Petty Cash Voucher Close](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709223904/Maxima/Outflows/Petty%20Cash%20Voucher/Screenshot_2024-03-01_at_12.24.04_AM_r4ks65.png)

<a name="completion"></a>

## Completion: Close Payment Request
---

1.  After the Petty Cash Voucher is closed, return to the Payment Request and close it to complete the payment process.
2.  This closure formally concludes the transaction in Maxima, and the financial records will 
# Check Vouchers

- [Overview](#overview)
- [Pre-Requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Create Check Voucher](#create-check-voucher)
- [Approval of Check Voucher](#approval-of-check-voucher)
- [Linking of Payment Request](#linking-of-payment-request)
- [Create Payment Request](#create-payment-request)
- [Approval of Payment Request](#approval-of-payment-request)
- [Close Check Voucher](#close-check-voucher)
- [Completion: Close Payment Request](#completion)

<a name="overview"></a>
## Overview
----

A Check Voucher is an integral part of financial documentation, acting as a formal request for the issuance of a check for company-related expenses. It ensures that all expenditures made by check are documented, authorized, and reconciled accurately, maintaining the integrity of the company's financial transactions.

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting
---

Before creating a **Check Voucher**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Vendor**: A vendor (payee) must first be created in the system. This ensures that every check voucher is tied to a recognized entity.
Without these, the fields for **Vendor** will not appear in the Check Voucher form.

- **[Click Here](/{{route}}/{{version}}/masterlists/vendors)** to view the full manual for **Vendor** creation.


![Check Voucher Sample full output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758358850/Maxima/Outflows/Check%20Voucher/Version%201.1/FireShot_Capture_061_-_Check_Voucher_Details_-_Maxima_-_maxima.test_m0fqrf.png)

The example above shows a **Check Voucher** with the following key points:
- It is **linked to a Payment Request**, ensuring that disbursement is properly authorized and traceable.  
- The **total amount of the Check Voucher cannot exceed** the total amount specified in the associated Payment Request, enforcing strict financial control.  
- This linkage guarantees that funds released through the voucher remain within the approved request, preventing overspending.

<a name="workflow"></a>
## Workflow of Check Voucher
----

-   **Create Check Voucher**: Begin by detailing the payment information on a new Check Voucher. This includes the payee's details, the amount, and the reason for the expense.
-   **Approve Check Voucher**: Before a check can be issued, the Check Voucher must be reviewed and signed off by the appropriate authorities within the company, confirming the validity and necessity of the expense.
-   **Link Payment Request**: Upon approval of the Check Voucher, the user can select an already approved **Payment Request** from the system. This allows linking the Check Voucher to a specific Payment Request, ensuring that the disbursement is properly associated with the relevant financial record.
-   **Create Payment Request**: With an approved Check Voucher, proceed to generate a Payment Request. This step is crucial as it records the pending check disbursement in Maxima's financial tracking system.
-   Issue Check: After the Payment Request is approved, the finance department will issue a check based on the details provided in the Check Voucher.
-   **Close Check Voucher**: Post issuance of the check, update the status of the Check Voucher to 'Closed'. This reflects that the requested transaction has been processed and the funds have been allocated.
-   **Close Payment Request**: To complete the cycle, close the Payment Request linked to the Check Voucher. This final action confirms the completion of the payment process and ensures that the financial records are consistent and up-to-date.


There are two approaches to managing the process:  

1. **Create Voucher First**:  
   In this approach, a Check Voucher is created first, and then it is linked to a Payment Request after approval.  
   ![Check Voucher (Voucher) Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737460558/Maxima/Outflows/Check%20Voucher/Version%201.1/oidfjun0ykaziokgyxoz.png)

2. **Create Payment Request First**:  
   Alternatively, a Payment Request can be created first, which allows the system to automatically generate a Check Voucher associated with it.  
   ![Check Voucher (PR) Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737460557/Maxima/Outflows/Check%20Voucher/Version%201.1/jodv528krdftn32qgzhl.png)

This workflow provides a high-level overview of managing Check Vouchers within Maxima.

<a name="create-check-voucher"></a>
##Create Check Voucher

1. **Starting a New Check Voucher:**
   - Navigate to the ‘Check Vouchers’ section under ‘Outflows’ menu.
   ![Check Voucher Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709261613/Maxima/Outflows/Check%20Voucher/Screenshot_2024-03-01_at_10.52.14_AM_zx2r7c.png)
   - Click on ‘+ New’ to begin a new entry.

2. **Filling Out Voucher Details:**
   - **Paid to**: Choose the vendor or person receiving the payment. If they're not listed, use the provided link to add a new vendor.
   - **Address**: Fill in the address of the payee.
   - **Particulars**: Describe the nature of the transaction.

3. **Adding Transaction Items:**
   - Click on ‘Add Item’ to input details of the payment:
   ![Check Voucher Item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709262417/Maxima/Outflows/Check%20Voucher/Screenshot_2024-03-01_at_10.56.20_AM_uaafzd.png)
       - Enter the nature of the expense under ‘Particulars’.
       - Specify the amount paid out.
    ![Check Voucher Form Filled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709262416/Maxima/Outflows/Check%20Voucher/Screenshot_2024-03-01_at_11.02.06_AM_o9ohgp.png)

4. **Saving the Voucher:**
   - **Save as Draft**: If the voucher isn't ready for final submission, click ‘Save as Draft’. This allows for modifications later.
   - **Save for Printing**: Once all details are finalized, click ‘Save for Printing’ to create a record for physical filing and to move the process forward.


<a name="approval-of-check-voucher"></a>
## Approval of Check Voucher
---
After creating a Check Voucher, the next step is to obtain the necessary approvals to proceed with the payment. Here's how you can manage the approval process in Maxima:

### Approval Permissions

- If the **Account's Role** includes the permission to **Approver** Check Voucher, the user will have access to the **Mark as Approved** button.  
  - Clicking this button will immediately approve the document and proceed to the next step in the payment process.  

- If the **Account's Role** does not have the required permission to approve, the user must wait for approval from an authorized user with the necessary permissions.  
  - In this case, the document will remain in a pending state until it is approved by a higher-ranking user or someone with the appropriate role.

### Key Points

1. **Authorized Roles**:  
   - Only accounts with roles that include the `Approver` permission can approve Check Voucher.  
    &nbsp; 
    ![Approver Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737460494/Maxima/Outflows/Check%20Voucher/Version%201.1/ftkdutqnxaexxowltst8.png)

2. **Pending Approval**:  
   - If the current user lacks approval permissions, the system will display the document as pending until it is reviewed and approved by a qualified user.
    &nbsp;
    ![Pending Approver](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737460494/Maxima/Outflows/Check%20Voucher/Version%201.1/rb4jbijiwx5xzra4qtzu.png)

3. **Transparency in Workflow**:  
   - Approval actions are logged and tracked to ensure transparency and accountability within the approval process.

By following this structured workflow, Maxima ensures that payment approvals are handled securely and by the appropriate personnel.
&nbsp;

<a name="linking-of-payment-request"></a>
## Linking a Payment Request:
> {info} This process is only applicable if the Check Voucher is created first before the Payment Request.

1. **Linking a Payment Request**
   - Upon approval of the Check Voucher the button to link a Payment Request will appear.
   - Click `+ Link` button at the right side panel.
   ![Link Payment Request Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737460492/Maxima/Outflows/Check%20Voucher/Version%201.1/ny8i5iztre83pnjpvz14.png)
2. **Select a Payment Request**
   - A popup will appear with a Selectable options of Payment Request.
   ![Link Payment Request Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737460491/Maxima/Outflows/Check%20Voucher/Version%201.1/mvqw7o1locidhiriia8p.png)
   - The Payment Request will only show in the options if there status is `Approved` and has remaining amount to be vouchered.
   ![Link Payment Request Options](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1737460492/Maxima/Outflows/Check%20Voucher/Version%201.1/bb12oz5vjmwiwcjjxbsf.png)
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
   - Click the `New Check Voucher` button on the right side panel.
   - The system will automatically fill out the breakdown items and its amounts
   - Upon creation of the Check Voucher the Payment Request will automatically be attach to the Check Voucher.

> {info} Throughout the process, users can refer to the guidance panel on the right side for step-by-step instructions, or to verify the required documentation is complete. This ensures an efficient and accurate processing of financial transactions in Maxima.


<a name="approval-of-payment-request"></a>
## Approval of Payment Request
---

Follow the standard procedure for obtaining approval and finalizing the payment request, as previously detailed in the Approval of Check Voucher section above.


<a name="close-check-voucher"></a>

## Close Check Voucher
---
Closing the Check Voucher:

-   After the Payment Request associated with the Check Voucher receives approval, return to the associated Check Voucher by clicking the link from the Related Check Voucher section.
-   Verify that all transactions and approvals are correctly documented and complete.
-   Click on 'Close Status' to officially close the Check Voucher. This indicates that the financial transaction related to this voucher has been settled.

![Check Voucher Closed](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709262420/Maxima/Outflows/Check%20Voucher/Screenshot_2024-03-01_at_11.06.17_AM_wfyd7c.png)

<a name="completion"></a>

## Completion: Close Payment Request
---

1.  After the Check Voucher is closed, return to the Payment Request and close it to complete the payment process.
2.  This closure formally concludes the transaction in Maxima, and the financial records will 
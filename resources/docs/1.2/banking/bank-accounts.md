# Banking

- [Banking](#banking)
  - [Overview](#overview)
  - [Bank Accounts](#bank-accounts)
    - [How to Access:](#how-to-access)
    - [Account List Overview](#account-list-overview)
    - [Add an Account](#add-an-account)
    - [Edit an Account](#edit-an-account)
    - [Export Bank Accounts](#export-bank-accounts)
    - [Delete a Bank Account](#delete-a-bank-account)
      - [Deletion Restrictions](#deletion-restrictions)
  - [Workflow of Banking](#workflow-of-banking)
  - [Next Steps](#next-steps)

---

<a name="overview"></a>
## Overview

The Banking module in Maxima provides a centralized platform to manage all your financial accounts and transactions. It allows you to track balances, monitor transactions, and reconcile bank statements efficiently.

---

<a name="bank-accounts"></a>
## Bank Accounts

Manage your bank accounts with ease. This section gives you a clear view of all your financial accounts in one place.

### How to Access:

From the **Banking** menu, select **'Bank Accounts'** to view your complete list of accounts.

![banking tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773640274/Maxima/Banking/Bank%20Accounts/bank_accounts_cf4d1s.png)

---

<a name="account-list-overview"></a>
### Account List Overview

The Bank Accounts page displays a summary of all your accounts through widgets and a detailed list.

**Dashboard Widgets**

The widgets at the top summarize your account details:

- **Total Accounts**: Shows the total balance across all accounts and the number of accounts.
- **Active**: Sum of all active accounts with balance and count.
- **Inactive**: Sum of all inactive accounts with balance and count.
- **Closed**: Sum of all closed accounts with balance and count.

![widgets](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773640363/Maxima/Banking/Bank%20Accounts/widget_bank_account_wjwale.png)

**Account List Table**

Each bank account is listed with the following details:

| Field | Description |
|-------|-------------|
| **Label** | Your nickname for the account |
| **Bank** | Institution holding the account |
| **Code** | Your internal code for the bank |
| **Account Number** | Last digits for identification |
| **Routing Number** | For transactional use (if applicable) |
| **Currency** | The operating currency |
| **Balance** | Available funds |
| **Transaction Date** | Date of last transaction |
| **Created At** | When you added the account |
| **Created By** | Name of user who created the account |
| **Actions** | Options to edit or manage the account |

![table](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773640559/Maxima/Banking/Bank%20Accounts/table-bank_account_awstfc.png)

---

<a name="add-an-account"></a>
### Add an Account

Follow these steps to add a new bank account:

**Step 1: Initiate Account Creation**

Click the **'+ New'** button located at the top of the Bank Accounts page.

![add new button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773640637/Maxima/Banking/Bank%20Accounts/new-bank_account_l5dqxo.png)

**Step 2: Fill in Account Details**

The **'Add Bank Account'** panel will appear. Complete the following fields:

![add account form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773640738/Maxima/Banking/Bank%20Accounts/add_bank_account_modal_vqd2af.png)

| Field | Description |
|-------|-------------|
| **Bank** | Select from the list of available banks |
| **Account Number** | Enter the full account number |
| **Routing Number** | If applicable, add the bank's routing number |
| **Account Label** | Create a nickname for easy identification |
| **Account Type** | Select from options like Savings or Checking |
| **Currency** | Choose the operating currency |
| **Balance Date** | Set the date for the starting balance |
| **Opening Balance** | Enter the account's initial funds |

**Step 3: Save the Account**

After completing all fields, click **'Save'** to add the account to your list.

> {info} Double-check all details, especially the account number and opening balance, as these will be the basis for your future transactions.

---

<a name="edit-an-account"></a>
### Edit an Account

To update an existing bank account:

1. Go to **Bank Accounts** page.
2. Click the **Edit icon** (pencil) next to the account you want to modify.
   
   ![Edit Icon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773643143/Maxima/Banking/Bank%20Accounts/edit_icon_dzgjek.png)

3. Update the necessary fields in the **Edit Bank Account** form:
   - Bank
   - Account Number
   - Routing Number
   - Account Label
   - Account Type
   - Currency
   - Balance Date
   - Opening Balance

   ![Edit Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773643143/Maxima/Banking/Bank%20Accounts/edit_form_jz9mzg.png)

4. Click **'Save'** to apply changes or **'Cancel'** to discard.

> {info} Double-check all details before saving, especially account numbers and balances.

---

<a name="export-bank-accounts"></a>
### Export Bank Accounts

You can export your bank accounts list for reporting, analysis, or record-keeping purposes. The system provides options to export selected accounts or all accounts.

**Export Options**

![Bulk Actions Menu](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773642145/Maxima/Banking/Bank%20Accounts/export_bank_acc_pysuqg.png)

| Option | Description |
|--------|-------------|
| **Export as XLSX** | Download the list as an Excel spreadsheet |
| **Delete Selected** | Remove multiple accounts at once |

**How to Export Bank Accounts**

1. Navigate to the **Bank Accounts** page.
2. Click on the **"Bulk Actions"** button located at the top of the table.
   
   ![Export Bulk Actions Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773642322/Maxima/Banking/Bank%20Accounts/export_bulk_wyphp1.png)

3. Select **"Export as xlsx"** from the dropdown menu.
4. The file will automatically download to your computer.

**Delete Selected Accounts**

1. Check the boxes next to the accounts you want to remove.
2. Click on the **"Bulk Actions"** button.
   
   ![Delete Bulk Actions Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773642321/Maxima/Banking/Bank%20Accounts/delete_bulk_hikigj.png)

3. Select **"Delete Selected"** from the dropdown menu.
4. Confirm the deletion when prompted.

> {warning} Use caution when deleting accounts, as this action is irreversible and will remove all associated data.

**Exported File Contents**

The exported Excel file (XLSX) includes the following columns:

| Column | Description |
|--------|-------------|
| **Label** | Account nickname |
| **Bank** | Institution name |
| **Code** | Internal bank code |
| **Account Number** | Masked account number (last digits) |
| **Routing Number** | Bank routing number (if applicable) |
| **Currency** | Operating currency |
| **Balance** | Current available funds |
| **Transaction Date** | Last transaction date |
| **Created At** | Date account was added |
| **Created By** | User who created the account |

> {info} Exporting is useful for monthly financial reporting, external audit requirements, data backup, and analysis in spreadsheet software.

---

<a name="delete-a-bank-account"></a>
### Delete a Bank Account

To delete a bank account:

1. Locate the bank account you wish to remove from the list.
2. Click the **delete icon** (trash can) in the Actions column.

   ![Delete Icon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774595034/Maxima/Banking/Bank%20Accounts/delete_bank_acc_uqxn1w.png)

3. A confirmation dialog will appear. Click **'Delete'** to confirm, or **'Cancel'** to abort.

> {warning} Use caution when deleting accounts, as this action is irreversible and will remove all associated data.

---

#### Deletion Restrictions

A bank account **cannot be deleted** if it has any **reconciled transactions**. If the account has reconciled transactions, the system will prevent deletion and display the following warning:

![Delete Warning](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774595107/Maxima/Banking/Bank%20Accounts/delete-errtor_wuofyp.png)

> {warning} **This record cannot be deleted because some of its transactions are reconciled.**

**How to Resolve**

To delete the bank account, you must first:

1. **Unreconcile all transactions** – Go to **Bank Transactions**, locate each reconciled transaction, and remove its reconciliation allocation.
   
   ![Unrecon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774595587/Maxima/Banking/Bank%20Accounts/unrecon_tvy4z1.png)

2. **Or delete the bank reconciliation record** – If a reconciliation record exists, delete it from the **Bank Reconciliation** module.

Once all transactions are unreconciled, return to the Bank Accounts page and click the delete icon to remove the account.

> {danger} Deleting a bank account is **permanent and irreversible**. All associated data, including transactions, will be lost. Make sure to export any necessary data before proceeding.

---

<a name="workflow-of-banking"></a>
## Workflow of Banking

The Banking module follows a structured workflow to help you manage your financial transactions effectively:

![Banking Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709209090/Maxima/Workflows/Banking_duszcd.png)

1. **Add Bank Account** – Create and configure your bank accounts
2. **Record Transactions** – Log deposits, withdrawals, and transfers
3. **Reconcile** – Match your records with bank statements
4. **Generate Reports** – View financial summaries and insights

---

<a name="next-steps"></a>
## Next Steps

After successfully adding a Bank Account, you will be automatically redirected to the **Bank Transactions** page of your newly created account.

![bank account page](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773640902/Maxima/Banking/Bank%20Accounts/nak_account_page_n4ptqp.png)

This is where you can begin adding your bank account transactions and managing your financial records.

🔗 **[Click Here](/{{route}}/{{version}}/banking/bank-transactions)** to view the full manual for **Bank Transactions**.

---

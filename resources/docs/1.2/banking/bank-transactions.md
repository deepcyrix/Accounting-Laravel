# Bank Transactions

- [Overview](#overview)
- [Bank Transactions Dashboard](#bank-transactions-dashboard)
- [Set Up Opening Balance](#set-up-opening-balance)
- [Add a New Transaction](#add-a-new-transaction)
- [Import Bank Transactions](#import-bank-transactions)
- [Export Bank Transactions](#export-bank-transactions)
- [Bank Transaction Details](#bank-transaction-details)
- [Bank Statement Attachments](#bank-statement-attachments)
- [Reconciliation Process](#reconciliation-process)
- [Handling Variance and Discrepancies](#handling-variance-and-discrepancies)
- [Completion](#completion)

---

<a name="overview"></a>
## Overview

The Bank Transactions module allows you to record and track all transactions for your selected bank account. The goal of reconciliation is to match your recorded transactions with bank statement entries until the variance reaches zero, then finalize the reconciliation.

---

**Accessing Bank Transactions**

To begin managing transactions for a bank account:

1. Go to the **'Banking'** tab.
2. Select **'Bank Transactions'** from the dropdown menu.

![bank transaction tab](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774229724/Maxima/Banking/banking-Page-2.drawio_txag6s.png)

3. Use the **Select Bank Account** dropdown to choose the account you want to manage.

![select bank account](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774231561/Maxima/Banking/banking-Page-6.drawio_fbz5jc.png)

> {info} Before adding transactions, you must set up an **Opening Balance** for the bank account. This serves as the starting point for your transaction history.

---

<a name="bank-transactions-dashboard"></a>
## Bank Transactions Dashboard

The Bank Transactions dashboard provides a comprehensive view of all transactions for your selected account.

### Unreconciled Inflows & Outflows

The left panel displays a summary of unreconciled transactions grouped by source:

| Source | Description |
|--------|-------------|
| **Sales Invoice** | Unreconciled sales invoice amounts |
| **Service Invoice** | Unreconciled service invoice amounts |
| **Progress Billing Invoice** | Unreconciled progress billing amounts |
| **Other Inflow** | Unreconciled other inflows |
| **Payment Request** | Unreconciled payment requests |
| **Budget Allocation** | Unreconciled budget allocations |

### Transactions Table

The main table displays all transactions with the following details:

| Column | Description |
|--------|-------------|
| **Date** | Transaction date |
| **Description** | Transaction description |
| **Reference ID** | Reference number for the transaction |
| **Withdrawal** | Amount withdrawn |
| **Deposit** | Amount deposited |
| **Running Balance** | Current balance after transaction |
| **Remarks** | Additional notes |
| **Recon Status** | Unreconciled, Reconciled, or Partially Reconciled |

### Action Buttons

At the top of the page, you have the following options:

| Button | Function |
|--------|----------|
| **Export** | Export transactions to a file |
| **Import** | Import transactions from a file |
| **Add Transaction** | Create a new deposit or withdrawal entry |
| **Bulk Actions** | Perform actions on multiple selected transactions |
| **Search** | Filter transactions by keywords |
| **Show All** | Display all transactions without filters |

---

<a name="set-up-opening-balance"></a>
## Set Up Opening Balance

Before adding transactions, you must set up the opening balance:

1. Select your bank account from the dropdown.
2. Click **Set-up Opening Balance**.
3. Enter the starting balance and the date it applies.
4. Save to establish the initial balance for your account.

---

<a name="add-a-new-transaction"></a>
## Add a New Transaction

To enter a new transaction:

1. Click on the **Add Transaction** button.
2. Choose the type of transaction you want to add:
   - Select **Deposit** if you are adding funds to the account.
   - Select **Withdrawal** if funds are being taken out of the account.

### Add Deposit Transaction

Complete the following fields when adding a deposit:

| Field | Description |
|-------|-------------|
| **Bank Code** | Automatically displays the selected bank account |
| **Transaction Date** | Select the date when the deposit was made |
| **Description** | A brief explanation or note about the deposit |
| **Reference ID** | An identifier for the transaction, such as a transaction receipt number |
| **Deposit** | The amount of money being deposited into the bank account |
| **Running Balance** | Automatically calculated by the system after the deposit entry is saved |
| **Remarks** | Any additional information or notes relevant to the transaction |
| **Conversion Rate** | If the deposit involves foreign currency, the exchange rate used |
| **Source Document** | Upload a file or provide a Dropbox/Google Drive link |
| **Statement Date** | The date of the bank statement (if applicable) |
| **Statement Reference** | Reference as it appears on the bank statement |
| **Statement Description** | Description as it appears on the bank statement |

### Add Withdrawal Transaction

Complete the following fields when adding a withdrawal:

| Field | Description |
|-------|-------------|
| **Bank Code** | Automatically displays the selected bank account |
| **Transaction Date** | Select the date when the withdrawal was made |
| **Description** | A brief explanation or note about the withdrawal |
| **Reference ID** | An identifier for the transaction, such as a check number or transaction receipt |
| **Withdrawal** | The amount of money being withdrawn from the bank account |
| **Running Balance** | Automatically calculated by the system after the withdrawal entry is saved |
| **Remarks** | Any additional information or notes relevant to the transaction |
| **Conversion Rate** | If the withdrawal involves foreign currency, the exchange rate used |
| **Source Document** | Upload a file or provide a Dropbox/Google Drive link |
| **Statement Date** | The date of the bank statement (if applicable) |
| **Statement Reference** | Reference as it appears on the bank statement |
| **Statement Description** | Description as it appears on the bank statement |

### Save the Transaction

Click **Save** to finalize and record the transaction. Your new entry will now appear in the bank transactions list with an **Unreconciled** status.

---

<a name="import-bank-transactions"></a>
## Import Bank Transactions

The **Import** feature allows you to upload a file containing multiple bank transactions at once. This is useful for importing bank statements or bulk transactions.

<div style="text-align: center; margin: 30px auto; width: 100%;">
  <video controls autoplay loop muted playsinline style="width: 100%; max-width: 1200px; height: auto; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <source src="https://res.cloudinary.com/dtrlg0rzc/video/upload/v1774603063/Maxima/Banking/Bank%20Transaction/import_sdhcwl.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>

### Import Guidelines

Before importing, please review the following guidelines:

1. **Verify Bank Account** – Ensure that the bank account specified for the import is accurate. Confirm the details before initiating the import process to avoid any discrepancies.

2. **Use Correct File Format** – Ensure that your import file adheres to the correct format. You can download the sample import file (template) for reference or directly input your data into the provided template.

   - **Download Template** – Click this link to get the sample import file.

3. **File Size Limit** – Upload a file less than **30 MB**. Supported file formats: **XLS, XLSX, CSV**.

### Tips for a Successful Import

| Tip | Description |
|-----|-------------|
| **File Format Conversion** | If your files are in different formats, use online or offline converters to convert them into the accepted file format. |
| **Data Consistency** | Ensure that the data in your import file is consistent and follows the required conventions. Inconsistent or improperly formatted data may lead to import errors. |
| **Column Headings Accuracy** | Double-check the accuracy of column headings in your file. Accurate column headings help in seamless mapping and prevent misinterpretation of data during the import process. |
| **Remove Unnecessary Information** | Prior to uploading, remove any unnecessary or redundant information from your file. This streamlines the import process and reduces the risk of errors. |
| **Backup Your Data** | Before initiating the import, consider creating a backup of your data. This precautionary step ensures that you can revert to the previous state in case of unexpected issues. |

> {warning} If the import file is in an incorrect format, it may result in data corruption or processing errors, leading to inaccurate information in your account.

### How to Import

1. Click the **Import** button on the Bank Transactions page.
2. Select the bank account you want to import transactions into.
3. Click **Choose File** and select your import file (XLS, XLSX, or CSV format).
4. Review the import guidelines and tips.
5. Click **Import** to start the import process.

After successful import, the transactions will appear in your transactions list with an **Unreconciled** status.

---

<a name="export-bank-transactions"></a>
## Export Bank Transactions

The **Export** feature allows you to download your bank transactions as an Excel file (XLSX) for reporting, analysis, or record-keeping purposes.

### How to Export

1. Click the **Export** button on the Bank Transactions page.
2. Enter a **File Name** for your exported file (e.g., "sample testing").
3. Click **Export** to download the file.

The exported file will contain all transactions for the selected bank account, including:
- Transaction date
- Description
- Reference ID
- Withdrawal amount
- Deposit amount
- Running balance
- Remarks
- Recon status
- And other relevant fields

---

<a name="bank-transaction-details"></a>
## Bank Transaction Details & Edit Function

Clicking on a transaction row opens the **Bank Transaction Details** page. From here, you can view all transaction information and edit details if needed.

![bank transaction details edit](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774331296/Maxima/Banking/screencapture-maxima-deepofficehub-portal-banking-bank-transactions-2026-03-24-13_47_04_y0aoeg.png)

The **Bank Transaction Details** page is divided into several sections:

### Transaction Details Tab

This tab contains the main transaction information:

| Field | Description |
|-------|-------------|
| **Bank Transaction Code** | Unique system-generated code for the transaction |
| **Transaction Date** | Date when the transaction occurred |
| **Description** | Description of the transaction |
| **Reference ID** | External reference number (e.g., check number, receipt number) |
| **Deposit / Withdrawal** | Amount of the transaction |
| **Running Balance** | Current balance after this transaction |
| **Remarks** | Additional notes |
| **Data Source** | Indicates if the transaction was manually input or imported |
| **Recon Status** | Current reconciliation status (Unreconciled, Partially Reconciled, Reconciled) |
| **Conversion Rate** | Exchange rate if foreign currency is involved |
| **Added At** | Date and time when the transaction was created |
| **Added By** | User who created the transaction |

> {info} Click the **Edit** button to modify transaction details such as description, reference ID, remarks, or other fields.

### Source Document Section

This section allows you to attach supporting documents:

- **Upload a file** – Attach scanned deposit slips, bank statements, or other proof of transaction
- **Provide a link** – Paste a Dropbox or Google Drive link to the document
- **Statement Date, Reference, Description, Remarks** – Optional fields to match the bank statement information

### Recon Details Tab

This tab shows the allocation of the bank transaction to source documents (Sales Invoices, Payment Requests, etc.). When a transaction is partially reconciled, this section displays:
- Which documents have been matched
- How much amount has been allocated to each
- Remaining unallocated amount

### Activity Logs Tab

This tab tracks all changes made to the transaction, including:
- Date and time of each modification
- User who made the change
- Fields updated and previous values
- Reconciliation actions

---

<a name="bank-statement-attachments"></a>
## Bank Statement Attachments

After adding or importing transactions, you can attach supporting documents to provide evidence or reference for the transactions. This helps during the reconciliation process by linking bank statements to your recorded entries.

![bank statement attachments](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774332038/Maxima/Banking/screencapture-maxima-deepofficehub-portal-banking-bank-transactions-2026-03-24-13_53_14_flll8x.png)

### How to Attach Bank Statements

1. Click on a transaction row to open its details.
2. In the **Source Document** section, you can:
   - **Upload a file** – Attach scanned bank statements, deposit slips, or other proof of transaction
   - **Provide a link** – Paste a Dropbox or Google Drive link to the document

3. The **Open Link** button allows you to quickly view attached documents directly from the dashboard.

### Statement Information Fields

When attaching a bank statement, you can also fill in:

| Field | Description |
|-------|-------------|
| **Statement Date** | The date on the bank statement |
| **Reference** | Reference number from the bank statement |
| **Description** | Description as it appears on the bank statement |
| **Remarks** | Additional notes about the statement entry |

This information helps match the bank transaction with its corresponding source document during reconciliation.

---

<a name="reconciliation-process"></a>
## Reconciliation Process

Reconciliation is the process of matching your recorded bank statement transactions with the actual source documents in the system. The goal is to **allocate the bank transaction amount** to one or more existing invoices, payment requests, or other financial entries **until the For Allocation Amount reaches ₽0.00**.

### How Allocation Works

When you reconcile a bank transaction, you are essentially telling the system: *"This bank transaction corresponds to these specific documents."*

The key principle is: **You can allocate a bank transaction to multiple source documents until the total allocated amount equals the transaction amount.**

For example, if you have a bank deposit of ₽500,000.00:
- You can allocate ₽200,000.00 to Sales Invoice #001
- And allocate ₽300,000.00 to Sales Invoice #002
- Total allocated = ₽500,000.00 → Variance = ₽0.00 → Ready to reconcile

### Step-by-Step Reconciliation

#### Step 1: Select an Unreconciled Transaction

From the Bank Transactions dashboard, locate an unreconciled transaction and click on it to view its details.

#### Step 2: View Transaction Details

The transaction details page shows the bank transaction information. Notice the **Recon Status** is **Unreconciled**.

#### Step 3: Start Matching

Click the **Edit** button to open the matching interface and begin allocating the transaction to source documents.

![match transactions](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792384528/Maxima/Banking/Bank%20Transaction/c8c09dbe-9b6d-424b-a183-9665d1ebc255.png)

#### Step 4: Allocate to Source Documents

From the matching interface, you can:
- **Select** the appropriate tab to view the available source documents.
- **Use the Search** field to find specific documents by reference ID or keyword.
- **Review** each available document with its details:
  - Document ID
  - Amount
  - Project name (if applicable)
  - Customer name (if applicable)
  - Description (if applicable)

- **Select** the document(s) that match this bank transaction by clicking the **Select** button next to each entry.

#### Step 5: Track the For Allocation Amount

As you select documents, the **For Allocation Amount** field updates to show the total amount you have allocated so far.

![allocate amount](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792384625/Maxima/Banking/Bank%20Transaction/b83369e4-a60c-40e6-a72a-2b0139dfb881.png)

- The system tracks **how much of the bank transaction amount has been allocated**
- You can allocate to **one or multiple** source documents
- **Partial allocations** are allowed – you can allocate part of the bank transaction to one document and the remainder to another

**Continue selecting documents until the For Allocation Amount equals the Bank Transaction Amount.**

#### Step 6: Confirm Reconciliation

Once the **Allocated Amount** equals the **Bank Transaction Amount** (For Allocation Amount = ₽0.00):

- Click **Confirm Recon** to finalize the reconciliation.
- The transaction status will change to **Reconciled**.
- The allocated documents will be linked to the bank transaction for audit purposes.

If you need to cancel or make changes, click **Cancel** to exit without saving.

---

<a name="handling-variance-and-discrepancies"></a>
## Handling Variance and Discrepancies

When you encounter a variance (imbalance) between your recorded transactions and the bank statement, there are several ways to fix it. The goal is to adjust your records until the **For Allocation Amount** reaches **₽0.00**.

### Ways to Fix Variance

#### Option 1: Edit an Existing Transaction

If a transaction amount, date, or description is incorrect:

1. Click the **Edit** button in the transaction details page.
2. Update the incorrect fields (amount, date, description, reference ID, etc.).
3. Click **Save** to update the record.
4. Check if the variance is now closer to zero.

<a name="variance-video"></a>
**Video Demonstration: Fixing Variance**

<div style="text-align: center; margin: 30px auto; width: 100%;">
  <video controls autoplay loop muted playsinline style="width: 100%; max-width: 1200px; height: auto; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <source src="https://res.cloudinary.com/dtrlg0rzc/video/upload/v1774601578/Maxima/Banking/Bank%20Transaction/variance_li7par.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>

---

#### Option 2: Re-import Bank Statement

If the variance is due to missing or incorrect data in the imported file, you can re-import the bank statement with corrected data:

<a name="import-video"></a>
**Video Demonstration: Import Bank Statement**

<div style="text-align: center; margin: 30px auto; width: 100%;">
  <video controls autoplay loop muted playsinline style="width: 100%; max-width: 1200px; height: auto; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <source src="https://res.cloudinary.com/dtrlg0rzc/video/upload/v1774603063/Maxima/Banking/Bank%20Transaction/import_sdhcwl.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>

**Steps to re-import bank statement:**

1. **Delete existing transactions** that were imported incorrectly (if necessary).
2. Click the **Import** button.
3. Select the corrected bank statement file.
4. Ensure the file follows the correct format (XLS, XLSX, CSV, up to 30MB).
5. Click **Import** to upload the corrected data.
6. The new transactions will appear with an **Unreconciled** status.
7. Proceed with reconciliation as normal.

> {info} Before re-importing, make sure to back up your existing data. You can also export your current transactions for reference.

---

#### Option 3: Delete an Incorrect Transaction

If a transaction was added by mistake or is not present on the bank statement:

<a name="deleting-video"></a>
**Video Demonstration: Deleting a Transaction**

<div style="text-align: center; margin: 30px auto; width: 100%;">
  <video controls autoplay loop muted playsinline style="width: 100%; max-width: 1200px; height: auto; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <source src="https://res.cloudinary.com/dtrlg0rzc/video/upload/v1774601562/Maxima/Banking/Bank%20Transaction/deleting_siehvg.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>

**Steps to delete a transaction:**

1. Select the transaction using the checkbox.
2. Click **Bulk Actions** then **Delete Selected**, OR click the **Delete icon** (trash) next to the transaction.
3. Confirm deletion when prompted.

> {info} After deleting an incorrect transaction, you can create a new, correct transaction to ensure your records match the bank statement. This is often the most efficient way to fix a variance caused by data entry errors.

---

### Summary of Variance Fix Methods

| Method | When to Use | Video Reference |
|--------|-------------|-----------------|
| **Edit Transaction** | When transaction details (amount, date, description) are incorrect | [View Video](#variance-video) |
| **Re-import Bank Statement** | When the import file had missing or incorrect data | [View Video](#import-video) |
| **Delete & Recreate** | When a transaction was added by mistake or needs to be completely replaced | [View Video](#deleting-video) |

---

**Partial Reconciliation**

Sometimes, a bank transaction may not match any single source document exactly. In such cases, you can perform **partial reconciliation**:

- Allocate part of the bank transaction amount to available source documents
- The remaining amount stays as **unallocated**
- The transaction remains **Partially Reconciled** until the remaining amount is allocated

### How to Complete a Partial Reconciliation

1. Allocate as much as you can to available documents.
2. Check the **For Allocation Amount** – it will show the remaining unallocated balance.
3. Create a new transaction or wait for the missing document to be entered into the system.
4. When the missing document becomes available, return to this bank transaction and allocate the remaining amount.
5. Once the total allocated amount equals the bank transaction amount, the status will change to **Reconciled**.

### Editing Allocation

If you need to change the allocation or correct a mistake:

1. Click the **Edit** button in the transaction details page.
2. The matching interface will open showing the current allocation.
3. Add or remove documents as needed.
4. Click **Save** to update the allocation.

### Removing an Incorrect Allocation

If a transaction was allocated incorrectly:
1. Click the **Edit** button.
2. Deselect the incorrectly allocated documents.
3. Click **Save** to update.
4. Re-allocate to the correct documents.

---

<a name="completion"></a>
## Completion

When the allocated amount equals the bank transaction amount and you click **Confirm Recon**:

- The **Recon Status** changes to **Reconciled**
- The reconciliation details are recorded in the activity logs
- The transaction is considered complete and will no longer appear in the Unreconciled view

This process should be performed regularly to maintain accurate financial records.

---

<a name="important-notes"></a>
## Important Notes

- The goal of reconciliation is to achieve **For Allocation Amount = ₽0.00** before finalizing.
- Set up the **Opening Balance** first before adding any transactions.
- Use the **Unreconciled Transactions** filter to focus on pending items.
- You can allocate **one bank transaction** to **multiple source documents**.
- You can allocate **multiple bank transactions** to one source document if needed (e.g., partial payments).
- **Partial reconciliation** allows you to reconcile part of a transaction while waiting for the remaining source document.
- All changes are tracked in **Activity Logs** for audit purposes.
- Click the **Edit** button to modify transaction details or allocation at any time before final confirmation.
- Use the **Bank Statement Attachments** section to upload or link supporting documents for each transaction.
- Use the **Import** feature for bulk transaction uploads and **Export** for reporting.
- Regular reconciliation helps catch discrepancies early and ensures accurate financial records.
- **Deleting and recreating** a transaction is a valid way to fix variance when a transaction was entered incorrectly.
- **Re-importing** the bank statement with corrected data can resolve issues caused by an incorrect import file.

> {info} Always verify the bank account is correct before adding or importing transactions to ensure data is saved in the right context.

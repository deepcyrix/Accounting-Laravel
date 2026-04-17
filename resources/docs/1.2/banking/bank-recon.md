# Bank Reconciliation

- [Bank Reconciliation](#bank-reconciliation)
  - [Overview](#overview)
  - [Accessing Bank Reconciliation](#accessing-bank-reconciliation)
  - [Bank Reconciliation List](#bank-reconciliation-list)
  - [Delete a Bank Reconciliation](#delete-a-bank-reconciliation)
  - [Important Notes](#important-notes)
  - [Related Topics](#related-topics)

---

<a name="overview"></a>
## Overview

Bank Reconciliation is the process of matching your recorded bank transactions with the actual bank statement to ensure accuracy. The goal is to identify and resolve discrepancies until the variance reaches zero, then finalize the reconciliation.

---

<a name="accessing-bank-reconciliation"></a>
## Accessing Bank Reconciliation

To access the Bank Reconciliation module:

1. Go to the **Banking** menu.
2. Select **Bank Recons**.

![Bank Reconciliation List](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774605154/Maxima/Banking/Bank%20Recons/core-Page-16.drawio_w3h1k2.png)

---

<a name="bank-reconciliation-list"></a>
## Bank Reconciliation List

When you open the Bank Recons tab, you will see a list of all reconciliation records. Each record shows:

- **RECON CODE** – Unique identifier for the reconciliation
- **BANK ACCOUNT** – The bank account being reconciled
- **TRANSACTIONS** – Number of transactions included in this reconciliation
- **CREATED** – Date when the reconciliation was created

![Bank Reconciliation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774845156/Maxima/Banking/Bank%20Recons/bank_recon_ct3lse.png)


> {info} This list is also useful when you need to **delete a bank account**. If a bank account has reconciled transactions, you cannot delete it until those transactions are unreconciled. The **TRANSACTIONS** column tells you at a glance whether an account has any reconciled transactions that need to be addressed.
  

- You can search for specific reconciliations using the **Search** bar at the top of the page.

&nbsp;

**Bulk Actions**

You can perform bulk actions on multiple reconciliation records:

- **Delete Selected** – Remove multiple reconciliations at once

![Bank Reconciliation Bulk Delete](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774845346/Maxima/Banking/Bank%20Recons/bank_recon_bulk_delete_lvifbu.png)

---

<a name="delete-a-bank-reconciliation"></a>
## Delete a Bank Reconciliation

To delete a bank reconciliation:

1. Select the **RECON CODE** of the reconciliation you want to delete, or check the box next to multiple records.
   
   ![Bank Reconciliation Code](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774845696/Maxima/Banking/Bank%20Recons/bank_recon_code_gaegj6.png)

2. Click the **Delete Selected** button.

   ![Bank Reconciliation Delete](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774605157/Maxima/Banking/Bank%20Recons/core-Page-20.drawio_pabzms.png)

3. Confirm the deletion when prompted.


---

<a name="important-notes"></a>
## Important Notes

- Reconciliations with existing transactions cannot be deleted
- You must first remove or unreconcile transactions before deleting a reconciliation
- The goal is to achieve **variance = ₽0.00** before finalizing
- **Reconciled transactions** cannot be edited or deleted unless unreconciled first
- Use this list to quickly identify which bank accounts have reconciled transactions when you need to delete a bank account

---

<a name="related-topics"></a>
## Related Topics

- [Bank Accounts](/{{route}}/{{version}}/banking/bank-accounts)
- [Bank Transactions](/{{route}}/{{version}}/banking/bank-transactions)

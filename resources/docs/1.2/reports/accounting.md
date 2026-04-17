# Accounting

---

- [Accounting](#accounting)
  - [Journal Entries](#journal-entries)
  - [Creating a Journal Entry](#creating-a-journal-entry)
  - [Journal Entry from Modules](#journal-entry-from-modules)
  - [](#)
  - [Editing and Deleting](#editing-and-deleting)
  - [](#-1)
  - [General Ledger](#general-ledger)
  - [Trial Balance](#trial-balance)
  - [Key Concepts](#key-concepts)

---

<a name="journal-entries"></a>
## Journal Entries

Journal Entries (JE) are the foundation of double-entry accounting in the system. Every financial transaction is recorded as a journal entry, ensuring that debits and credits always balance.

> {info} Journal Entries can be created **manually** in two ways: **Independent** (from Reports > Accounting > Manual Journal) or **Linked to a Source Document** (from within a transaction module such as Inflows or Outflows).

**Accessing Journal Entries**

To navigate to Journal Entries:

1. Go to the **Main Menu**
2. Navigate to **Reports**
3. Select **Accounting**

![Accounting Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774507596/Maxima/Reports/Accounting/Accounting_Navigation_mpb0mu.png)

Under the **Accounting** section, you will find the following journal types:

| Journal Type | Description |
|---|---|
| **Sales Journal** | Records all sales transactions (invoices, sales orders) |
| **Cash Receipts Journal** | Records all cash payments received from customers |
| **Purchase Journal** | Records all purchase transactions (vendor purchases) |
| **Cash Disbursement Journal** | Records all cash payments made to vendors and other payees |
| **Manual Journal** | For independent journal entries not linked to any source document |

![Journal Type](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774506235/Maxima/Reports/Accounting/Accounting_cvfxhy.png)

---

**JE List View**

Each journal type displays a list of recorded entries with the following columns:

| Column | Description |
|---|---|
| **Date** | The date the entry was recorded |
| **Reference / Code** | Unique identifier or reference code |
| **Description** | Brief description of the transaction |
| **Status** | Current state of the entry (e.g., Draft, For Review, Posted) |
| **Review Status** | Review stage (No Reviews Yet, Approved, etc.) |

You can filter the list by:

- **Date Range** — Show entries within a specific period
- **Status** — Filter by Draft, For Review, Posted, etc.
- **Review Status** — Filter by No Reviews Yet, Approved, etc.
- **Module Source** — Filter by Inflows, Outflows, or other modules

---

![Journal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774507705/Maxima/Reports/Accounting/pending_journal_entry_wx4xg7.png)

---

<a name="creating-a-journal-entry"></a>
## Creating a Journal Entry

**Manual Journal Entry**

To create a manual journal entry:

1. Go to **Reports > Accounting > Manual Journal**
2. Click **Create Journal Entry**
   
   ![Create Journal Entry Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774508188/Maxima/Reports/Accounting/create-new-journal-entry_wxm3zg.png)

3. Fill in the required fields:
   - **Description** — A brief explanation of the entry
   - **Date** — The transaction date
4. Add **Line Items** (see below)
5. Click **Save**

**Adding Line Items**

Each journal entry must contain at least two lines. For every line:

- Select an **Account** from the Chart of Accounts
- Select a **Customer** (if applicable)
- Enter either a **Debit Amount** or a **Credit Amount** (not both on the same line)

| Column | Description |
|---|---|
| **ACCOUNT** | Select the appropriate account from the Chart of Accounts |
| **CUSTOMER** | Select the customer associated with this line (if applicable) |
| **DEBIT** | Enter the debit amount for this line |
| **CREDIT** | Enter the credit amount for this line |
| **ACTION** | Options to edit or delete the line |

To add more lines, click the **+ Add Line** button.

> {warning} **Total Debit must equal Total Credit.** The system will not save an unbalanced entry. Each line must have either a Debit or a Credit value — never both on the same line.

---

<div style="text-align: center; margin: 30px auto; width: 100%;">
  <video controls autoplay loop muted playsinline style="width: 100%; max-width: 1200px; height: auto; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <source src="https://res.cloudinary.com/dtrlg0rzc/video/upload/v1774508623/Maxima/Reports/Accounting/manual_journal_entry_vid_kbqhjq.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>

---

**Validation on Save**

When you click **Save**, the system automatically checks:

- ✅ Total Debit equals Total Credit
- ✅ All required fields are filled
- ✅ Each line has a valid account selected

---

<a name="journal-entry-from-modules"></a>
## Journal Entry from Modules

Journal Entries can be **automatically generated** when transactions occur in linked modules such as:

- **Inflows** (e.g., sales, collections)
- **Outflows** (e.g., purchases, disbursements)

These entries are automatically routed to the appropriate journal:

| Source Module | Journal Destination |
|---|---|
| Sales Invoice, Sales Order | Sales Journal |
| Payment Received (from customer) | Cash Receipts Journal |
| Purchase Order, Vendor Bill | Purchase Journal |
| Payment Request, Cash Advance, Vouchers | Cash Disbursement Journal |

**How It Works**

| Step | Behavior |
|---|---|
| Transaction is created in a module | System maps accounts based on module configuration |
| Journal Entry is auto-generated | Entry is created and linked to the source document |
| Entry appears in the corresponding journal | Traceability maintained; JE references the originating transaction |

---
<div style="text-align: center; margin: 30px auto; width: 100%;">
  <video controls autoplay loop muted playsinline style="width: 100%; max-width: 1200px; height: auto; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <source src="https://res.cloudinary.com/dtrlg0rzc/video/upload/v1774509093/Maxima/Reports/Accounting/journal-entry-linked_xirsu6.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>
---

<a name="editing-and-deleting"></a>
## Editing and Deleting

**Editing a Journal Entry**

You can edit a journal entry if it is **not locked or posted**.

- Update header fields (Description, Date)
- Modify line items (accounts, customers, debit/credit amounts)
- Ensure the entry remains balanced before saving

> {warning} Entries that have been **posted or approved** cannot be edited. Contact your administrator if changes are needed on a locked entry.

---
<div style="text-align: center; margin: 30px auto; width: 100%;">
  <video controls autoplay loop muted playsinline style="width: 100%; max-width: 1200px; height: auto; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <source src="https://res.cloudinary.com/dtrlg0rzc/video/upload/v1774509393/Maxima/Reports/Accounting/editing-journal-entry_hagjxp.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>
---

**Deleting a Journal Entry**

A journal entry can be deleted only if:

- It has **not been posted or approved**
- No system restrictions are in place

> {danger} Deleting a journal entry **permanently removes** it and all its linked line entries. This action cannot be undone.

<div style="text-align: center; margin: 30px auto; width: 100%;">
  <video controls autoplay loop muted playsinline style="width: 100%; max-width: 1200px; height: auto; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <source src="https://res.cloudinary.com/dtrlg0rzc/video/upload/v1774509409/Maxima/Reports/Accounting/delete-journal-entry_jbtcak.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>

---

<a name="general-ledger"></a>
## General Ledger

The **General Ledger** shows a detailed transaction history for each account.

![General Ledger Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774511244/Maxima/Reports/Accounting/general_ledger_navigation_mlaojx.png)

**Filtering the Report**

You can filter the General Ledger by:

- **Date Range** — Select a start and end date to view transactions within a specific period

![General Ledger Filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774510936/Maxima/Reports/Accounting/general_ledger_filter_kobzie.png)

**What it displays:**

| Column | Description |
|---|---|
| **CODE** | Account code |
| **ACCOUNT TITLE** | Name of the account |
| **DEBIT** | Total debit amount for the period |
| **CREDIT** | Total credit amount for the period |
| **RUNNING BALANCE** | Cumulative balance after all transactions |

**Sample Output:**

![General Ledger Summary Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774511029/Maxima/Reports/Accounting/general_ledger_sample_wqtgzh.png)

**How the running balance is computed:**

The running balance updates with every transaction based on the account type:

- For **asset and expense accounts** — Debits increase the balance; Credits decrease it
- For **liability, equity, and income accounts** — Credits increase the balance; Debits decrease it

---

<a name="trial-balance"></a>
## Trial Balance

The **Trial Balance** provides a summary of all account balances for a given period.

![Trial Balance Navigation](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774511366/Maxima/Reports/Accounting/trial-balance-navigation_sv2l3n.png)

**Filtering the Report**

You can filter the Trial Balance by:

- **Date** — Select a date to view account balances within a specific period

![Trial Balance Filter](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774511570/Maxima/Reports/Accounting/trial-balance-filter_thuwfh.png)


**What it displays:**

| Column | Description |
|---|---|
| **ACCOUNT CODE** | Unique account identifier |
| **ACCOUNT TITLE** | Name of the account |
| **BEGINNING GL BALANCE** | Account balance at the start of the period |
| **DEBIT** | Total debit amount for the period |
| **CREDIT** | Total credit amount for the period |
| **ENDING GL BALANCE** | Account balance after all transactions |

**Sample Output:**

![Trial Balance Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774511568/Maxima/Reports/Accounting/trial-balance-sample_aova2a.png)


**How it is computed:**

The system aggregates all journal entries per account and calculates:

**ENDING GL BALANCE = BEGINNING GL BALANCE + (DEBIT - CREDIT)**


The system also ensures that across all accounts:

**Total Debit = Total Credit** for the period.


> {warning} If the Trial Balance is **not balanced**, it indicates an error in one or more journal entries. Review recent entries for missing or incorrect amounts.

---

---

<a name="key-concepts"></a>
## Key Concepts

**Double-Entry Accounting**

Every transaction must affect **at least two accounts**, and the total Debits must always equal total Credits.

```
Example:
  Debit  — Cash Account        500.00
  Credit — Sales Revenue       500.00
  ─────────────────────────────────────
  Total Debit = Total Credit = 500.00  ✅
```
&nbsp;
&nbsp;

**Data Flow**
&nbsp;
```
[Journal Entry Created]
        │
        ├─────────────────────────────────────┐
        ▼                                     ▼
[Independent Journal Entry]         [Journal Entry Linked to
 (Manual Journal)                    Source Document]
        │                                     │
        │                                     │
        ▼                                     ▼
[Entries Stored per Account]    [Source Document Reference
        │                         (Sales Invoice, Payment
        │                         Request, etc.)]
        │                                     │
        └─────────────────┬───────────────────┘
                          ▼
              [General Ledger & Trial Balance]
```
&nbsp;

**Where Journal Entries Are Used**

| Use Case | Description |
|---|---|
| **Financial Reporting** | Source data for income statements, balance sheets |
| **Audit Tracking** | Full trail of all financial transactions |
| **Account Monitoring** | Real-time balance visibility per account |
| **Trial Balance & GL** | Primary data source for all accounting reports |

---

> {info} **Need help?** If you encounter issues creating or balancing a journal entry, contact your system administrator or refer to the module configuration guide.

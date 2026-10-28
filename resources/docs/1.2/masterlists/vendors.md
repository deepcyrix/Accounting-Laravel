
---

# Vendors

- [Vendors](#vendors)
  - [Overview](#overview)
  - [Pre-requisite Setting](#pre-requisite-setting)
    - [Required Setup](#required-setup)
  - [How to Access](#how-to-access)
    - [Step 1: Go to Manage Masterlist](#step-1-go-to-manage-masterlist)
    - [Step 2: Find Vendors](#step-2-find-vendors)
  - [Creating a Vendor](#creating-a-vendor)
    - [Vendor Details:](#vendor-details)
    - [Address Details:](#address-details)
    - [Saving the Vendor](#saving-the-vendor)
  - [Importing Vendors](#importing-vendors)
    - [Import Details:](#import-details)
    - [Uploading the File:](#uploading-the-file)
  - [Exporting Vendors](#exporting-vendors)
  - [Managing Address Book](#managing-address-book)
    - [Address Details:](#address-details-1)
    - [Saving the Address:](#saving-the-address)
  - [Managing Duplicates](#managing-duplicates)
    - [Reviewing Duplicates:](#reviewing-duplicates)
  - [Bulk Actions](#bulk-actions)
  - [How to Filter Data](#how-to-filter-data)
    - [Applying the Filter:](#applying-the-filter)
  - [Viewing Vendor Profile](#viewing-vendor-profile)
    - [Profile Details:](#profile-details)
    - [Managing Address Book (Drill-Down)](#managing-address-book-drill-down)
  - [Notes](#notes)

---

<a name="overview"></a>
## Overview

A vendor is an individual or corporate entity that provides goods or services to your organization. It records the vendor's tax information, contact details, and addresses. In Maxima, the vendor module assists you in creating, managing, and tracking these suppliers, providing precise documentation of your masterlist and supporting effective outflow management.

---

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Vendor**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Manage Masterlist Access**: You must have the proper permissions to access the Manage Masterlist menu.
- **Company Profile**: The system must be configured with your company's details to link the vendor to a specific organization.

---

<a name="how-to-access"></a>
## How to Access

### Step 1: Go to Manage Masterlist

From the top navigation bar, click on your **Profile Icon** and select **Manage Masterlist** from the dropdown menu.

![Navigate to Manage Masterlist](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465975/Maxima/Manage%20Masterlist/m1.drawio_tbsbye.png)

### Step 2: Find Vendors

From the left-hand sidebar under the **SETTINGS** menu, click **Vendors**.

![Navigate to Vendors](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465976/Maxima/Manage%20Masterlist/m2.drawio_m3rhmo.png)

> {info} If you don't see the Vendors option, make sure you have the proper permissions. Contact your system administrator if needed.

---

<a name="creation"></a>
## Creating a Vendor

To create a new vendor:

1. Click on the **+ New** button to begin creating a vendor.

   ![Vendors Index](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465975/Maxima/Manage%20Masterlist/m3.drawio_n52h6i.png)

2. A modal titled **'Create Vendor with Address'** will appear.

   ![Create Vendor Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465981/Maxima/Manage%20Masterlist/m4.drawio_jtkhwh.png)

### Vendor Details:

- **Type**: Select the vendor type from the dropdown menu (Individual or Corporate).
- **TIN**: Enter the Taxpayer Identification Number.
- **Personal Info**: Enter the **First Name**, **Middle Name** (optional), and **Last Name**.
- **Contact Details**: Provide a valid **Email Address** and **Contact Number**.

### Address Details:

- **Address Line**: Enter the Unit number, building, street, etc.
- **Country**: Select the country from the dropdown menu.
- **Region**: Select the region from the dropdown menu.
- **City**: Select the city from the dropdown menu.
- **Zip/Postal Code**: Enter the zip code.

### Saving the Vendor

- Once the vendor details are completed, click the **'Create Vendor'** button.

---

<a name="import"></a>
## Importing Vendors

For bulk uploading of vendors, the system provides an import feature.

1. Click the **Import** button located at the top right of the Vendors page.

   ![Import Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465974/Maxima/Manage%20Masterlist/m5.drawio_o60gto.png)

2. The **Import to Vendor** modal will open.

   ![Import Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465975/Maxima/Manage%20Masterlist/m6.drawio_p0e3lm.png)

### Import Details:

- **Download Template**: Click the **Download Template** button to get the sample import file.
- **Choose File**: Click the **Choose File** button to upload your XLS or XLSX file (Max 30 MB).

### Uploading the File:

- Once the file is selected, click the **'Upload'** button.

> {info} **Note:** If the import file is in incorrect format, it may result in data corruption or processing errors, leading to inaccurate information in your account.

---

<a name="export"></a>
## Exporting Vendors

To export your vendor list to an Excel file:

1. Click the **Bulk Actions** dropdown and select **Export as xlsx**.

   ![Export Option](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465976/Maxima/Manage%20Masterlist/m7.drawio_nn2ajb.png)

2. A modal will appear. Enter the **File Name**.

   ![Export Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465978/Maxima/Manage%20Masterlist/m8.drawio_hzrvtz.png)

3. Click **Export items** to download the file.

---

<a name="managing-address-book"></a>
## Managing Address Book

To manage a vendor's address book:

1. Click on the **Vendor Name** from the list to go to the **Vendor Profile** page.

   ![Vendor Name](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465977/Maxima/Manage%20Masterlist/m10.drawio_oljhvx.png)

2. In the **Address Book** section, click **Manage Address**.

3. A side panel will slide out. Click **+ Add Address**.

   ![Add Address Panel](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465981/Maxima/Manage%20Masterlist/m16.drawio_sijrpq.png)

### Address Details:

- **Type**: Select the address type from the dropdown menu (e.g., Primary).
- **Address Line**: Enter the Unit number, building, street, etc.
- **Country**: Select the country from the dropdown menu.
- **Region**: Select the region from the dropdown menu.
- **City**: Select the city from the dropdown menu.
- **Zip/Postal Code**: Enter the zip code.

### Saving the Address:

- Once the address details are completed, click the **'Save'** button.

---

<a name="managing-duplicates"></a>
## Managing Duplicates

The system automatically flags potential duplicate vendor entries based on similar names, TINs, or email addresses. This helps maintain a clean and accurate masterlist.

To view and resolve potential duplicates:

1. On the Vendor Dashboard, click the **Duplicates** widget at the top of the page.

   ![Duplicates Widget](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792471012/Maxima/Manage%20Masterlist/duplicate1.drawio_d7iq0p.png)

2. A side panel or modal will open showing a list of **flagged duplicate records**. 

   ![Duplicates List](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792471338/Maxima/Manage%20Masterlist/Screenshot_2026-10-20_124105_xkbqom.png)

### Reviewing Duplicates:

- Review the details of the flagged vendors (Name, TIN, Email).
- If they are indeed the same entity, you can choose to **Delete** the redundant record.
- If they are different entities, you can **Dismiss** the duplicate flag.

> {warning} **Important:** Always verify the TIN and Email address before deleting a record. You cannot delete a vendor if they are already linked to a posted transaction. In this case, mark the duplicate record as **Inactive** instead.

---

<a name="bulk-actions"></a>
## Bulk Actions

To perform bulk actions on vendors:

1. Check the boxes next to the vendors you want to manage.

   ![Checkbox](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465978/Maxima/Manage%20Masterlist/m11.drawio_c6jfsk.png)

2. Click the **Bulk Actions** dropdown.

3. Select **Delete Selected** to remove the vendors from the system.

> {warning} **Important:** You cannot delete a vendor if they are already linked to posted transactions. You must mark them as **Inactive** instead.

---

<a name="filtering"></a>
## How to Filter Data

To filter the vendor list:

1. Click the **Filter** icon (funnel) located at the top right of the table.

   ![Filter Icon](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465978/Maxima/Manage%20Masterlist/m12.drawio_upfyxm.png)

2. A side panel will open. You can filter by:
   - **Status**: Show All Status, Active, or Inactive vendors.
   - **Type**: Filter by All Types, Individual, or Corporate.
   - **Data Quality**: Filter based on data completeness.
   - **Document Type**: Filter based on associated documents.

### Applying the Filter:

- Once the filters are selected, click the **'Generate'** button. You can also click **'Reset'** to clear the filters or **'Dismiss'** to close the modal.

---

<a name="vendor-profile"></a>
## Viewing Vendor Profile

To view the vendor profile:

1. Click on the **Vendor Name** from the list.

   ![Vendor Profile Page](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465981/Maxima/Manage%20Masterlist/m13.drawio_mgabdr.png)

### Profile Details:

- **Profile**: Displays the TIN, Email, and Contact Number. Shows an "Active" status badge.
- **Projects**: Shows any projects associated with the vendor.
- **Address Book**: Lists all registered addresses. You can click **Manage Address** to add or edit.
- **Contract Files**: Manage vendor contracts. Click **+ Add File** to upload documents.
- **Acknowledgment Receipts**: Tracks receipts issued to the vendor.
- **Vouchers**: Displays all payment vouchers linked to this vendor (Cash, Check, Petty Cash, Telex, Disbursement).
- **Payment Requests**: Shows pending or approved payment requests.
- **Budget Allocations**: Displays budget allocations linked to the vendor.

> {info} The Vendor Profile page provides a comprehensive view of the vendor's information and transaction history.

### Managing Address Book (Drill-Down)

To manage the addresses from the Vendor Profile:

1. Click the **Manage Address** button in the Address Book section.

   ![Manage Address](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465979/Maxima/Manage%20Masterlist/m14.drawio_cx3sji.png)

2. The **Address Book** page will appear, listing all current addresses.

   ![Address Book Page](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792465980/Maxima/Manage%20Masterlist/m15.drawio_bee2tv.png)

3. Click **+ Add Address** to open the side panel and fill out the details as needed.

---

<a name="notes"></a>
## Notes
--- 
- **Auto-Generated Codes**: Vendor codes (e.g., VND2609227ZJ8600025) are automatically generated by the system.
- **Missing Contracts**: Uploading contract files clears the "Missing Contract Files" flag on the main dashboard.
- **Duplicates Check**: If a vendor is flagged as a duplicate, review the existing records before proceeding to avoid redundancy.
- **Inactive Vendors**: Vendors involved in historical transactions should be marked as Inactive rather than Deleted to preserve audit trails.
- **Data Accuracy**: Ensure the TIN is accurate, as this is critical for BIR compliance (e.g., when generating Form 2307 for withholding taxes).
- A document activity portion is also available to track document progress and status changes.

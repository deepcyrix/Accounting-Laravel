# Customers

<!-- -   [Access Customers Masterlist](#access) -->
- [Customers](#customers)
  - [Overview](#overview)
  - [Add a Customer](#add-a-customer)
  - [Import Customer List](#import-customer-list)
  - [Managing Customer Addresses (Address Book)](#managing-customer-addresses-address-book)
  - [Editing Customer Details](#editing-customer-details)
  - [Deleting a Customer](#deleting-a-customer)
  - [Bulk Actions for Customers](#bulk-actions-for-customers)
  - [Customer Profile](#customer-profile)

<a name="overview"></a>
## Overview

The Customers Masterlist in Maxima is a feature that allows you to maintain a database of all the Customers associated with your organization. This masterlist acts as a central repository to access Customer details, manage addresses, and perform batch actions like editing or deleting multiple entries at once.

**Key Capabilities:**
- **Centralized Storage** - All customer information in one place
- **Address Management** - Maintain multiple addresses per customer
- **Batch Operations** - Edit or delete multiple records simultaneously
- **Quick Access** - Find and view customer details instantly

<a name="add-a-customer"></a>
## Add a Customer

To populate your Organization's Customers List, follow these steps:

1.  **Add a New Customer:**
    - Locate and click the "New" button located at the top of the Customers Masterlist.
    
    ![add button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772030837/Maxima/Masterlist/Customer/Version%201.2/add-new-customer.drawio_j21pky.png)
    
    - The **Create Customer modal** will appear on your screen. This is where you'll enter all the necessary customer information.
    
    ![customer modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772031628/Maxima/Masterlist/Customer/Version%201.2/createcustomer-modal.drawio_wkknro.png)
    
    - Fill in the following details:
      - **Customer Type** - Select whether the customer is an Individual or Company
      - **TIN** - Enter the Tax Identification Number (if applicable)
      - **Personal Information** - Complete all name fields (First Name, Middle Name, Last Name)
      - **Contact Details** - Provide email address and contact number
      - **Address Information** - Enter complete address details
    
    > {info} Fields marked with an asterisk (*) are required. You cannot save the customer record until all required fields are completed.
    
    - After completing all fields, click the **"Create Customer"** button to save the new record to your masterlist.
    
    - The system will confirm the creation, and the new customer will immediately appear in your Customers Masterlist.

<a name="import-customer-list"></a>
## Import Customer List

When you need to add multiple customers at once, use the import feature instead of creating them one by one.

- Click on the **"Import"** button at the top of the Customers Masterlist.

![import button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772031684/Maxima/Masterlist/Customer/Version%201.2/import-new-customer.drawio_paclsr.png)

- The **Import modal** will appear, showing the requirements for your import file.

![import modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709526026/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_12.16.57_PM_glosrl.png)

- **Prepare your import file:**
  - The import file must follow the correct format for successful uploading.
  - Click the **"Download"** button to get a sample XLS template.
  - Open this template and use it as a guide for organizing your data.
  - Populate the template with your customer information, making sure to follow the exact column structure.

- Click on the **"Choose File"** field to browse and select the import file you want to upload.

![choose file](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709528362/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_12.58.37_PM_lgdt6b.png)

- After selecting your file, click the **"Upload"** button to begin the import process.

- The system will process your file and add all customers to the masterlist. You'll receive a confirmation once the import is complete.

> {info} Before uploading, double-check that your import file matches the template format exactly. Common issues include mismatched column headers, extra spaces, or incorrect date formats.

<a name="identifying-duplicate-entries"></a>
## Identifying Duplicate Entries
Use the duplicate entries filter card to identify and display duplicate customer records in the Customers Masterlist. Review the results to identify duplicate entries.

1. Click the **Filter** button in the Customers Masterlist.
![Filter Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792380956/Maxima/Masterlist/Customer/4a2e4c70-47fe-43c3-aae6-96f616944191.png)

2. In the off-canvas panel, **locate the Data Quality dropdown**.
![DQ Dropdown](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792381145/Maxima/Masterlist/Customer/e920911a-5782-472f-80b6-6c745367964a.png)

3. **Select Duplicates** to display duplicate customer records for review.
![Duplicates Opt](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792381298/Maxima/Masterlist/Customer/79d1c471-5e73-4f4c-b0c4-e1a897bf16a7.png)

4. The **Customers Masterlist** will display duplicated customer records for review.
![Duplicated Entries](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1792381479/Maxima/Masterlist/Customer/474fcae9-cda8-4c3c-880f-e15b6073f7a0.png)

<a name="managing-customer-addresses-address-book"></a>
## Managing Customer Addresses (Address Book)

Each customer can have multiple addresses stored in their personal Address Book. This is particularly useful for customers with multiple locations, separate billing and shipping addresses, or branch offices.

To manage a Customer's address:

1. **Navigate to the "Customers" section** from the main menu to access the Customers Masterlist.

![navigate customer](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709528362/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_12.58.37_PM_lgdt6b.png)

2. **Locate the Customer** whose address you want to manage. Look through the list or use the search function to find them quickly.

3. **Click the address book icon** next to the customer's name. This icon resembles a book or a stack of address cards.

![address button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529165/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_1.11.22_PM_uikbu9.png)

4. In the **"Address Book for [Customer Name]"** window, you have three options:

   <a name="add-address"></a>
    **Add Address**
   - Click the **"Add Address"** button to create a new address record.
   - Complete the address form with all required details.
   - Click **Save** to add this address to the customer's address book.
   
   ![add button address](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529478/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_1.16.24_PM_uovjna.png)

   <a name="edit-address"></a>
   **Edit Address**
   - Select an existing address from the list.
   - Click the **edit icon** (usually a pencil) next to that address.
   - Update the necessary fields with the correct information.
   - Click **Save** to apply your changes.
   
   ![edit address](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529543/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_1.18.28_PM_xmybwh.png)

   <a name="delete-address"></a>
   **Delete Address**
   - Choose the address you want to remove.
   - Click the **delete icon** (trash can) next to that address.
   - A confirmation dialog will appear asking you to verify this action.
   - Confirm the deletion to permanently remove the address.
   
   ![delete address](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709529748/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_1.21.42_PM_s9dbu6.png)

> {warning} Deleting an address is permanent. Make sure you're removing the correct address, as this action cannot be undone.

<a name="editing-customer-details"></a>
## Editing Customer Details

Customer information may change over time. When you need to update customer details:

1. **From the Customers Masterlist**, locate the customer you want to update.

2. **Click the edit icon** (pencil symbol) next to the Customer's name. This will open the editing interface.

3. In the **"Update Customer Details"** window, you can modify the following fields:

   - **Customer Type:** Choose between 'Individual' or 'Company' using the dropdown selector.
   
   - **TIN:** Enter or update the Tax Identification Number as needed.
   
   - **Personal Info:** Update the first name, middle name, and last name fields.
   
   - **Contact Details:** Edit the email address and contact number.
   
   - **Address:** Update any part of the address including address lines, country, region, city, and ZIP/postal code.

4. Take a moment to review all changes for accuracy.

5. After making the necessary changes, click **"Update Customer"** to save the updated information to your masterlist.

<div style="text-align: center; margin: 30px auto; width: 100%;">
  <video controls autoplay loop muted playsinline style="width: 100%; max-width: 1200px; height: auto; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <source src="https://res.cloudinary.com/dtrlg0rzc/video/upload/v1772089607/Maxima/Masterlist/Customer/Version%201.2/final-update-ezgif.com-crop-video_djs3qi.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
</div>

<!-- ![edit customer demo](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772087930/Maxima/Masterlist/Customer/Version%201.2/update-customers1-ezgif.com-optimize_lpq4oo.gif) -->

> {info} Regular updates to customer information help maintain accurate records and ensure smooth business operations.

<a name="deleting-a-customer"></a>
## Deleting a Customer

When you need to remove a customer from your database entirely:

1. **In the Customers Masterlist**, locate the Customer you wish to delete. You can scroll through the list or use the search function.

2. **Click the delete icon** (trash can symbol) next to their name.

![delete button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709530818/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_1.39.16_PM_cu0rnb.png)

3. A **confirmation dialog** will appear, warning you that this action will remove all related data including addresses, transaction history, and any associated records.

![delete modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709530915/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_1.41.33_PM_tmolk8.png)

4. Read the warning carefully. If you're certain about deleting this customer, confirm the deletion by clicking **"Delete"** in the dialog box.

5. If you're unsure or want to keep the record, click **"Cancel"** to return to the masterlist without making any changes.

> {danger} Deleting a customer is permanent and irreversible. All associated data will be lost from the system. Consider whether you might need this customer's historical data for reporting or reference before proceeding.

<a name="bulk-actions-for-customers"></a>
## Bulk Actions for Customers

Save time by performing actions on multiple customers at once:

1. **Select customers:**
   - Check the boxes next to the Customers' names you want to manage.
   - You can select individual customers one by one.
   - To select all customers on the current page, use the checkbox at the top of the list.

![bulk select checkbox](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709531090/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_1.43.51_PM_gvrzll.png)

2. **Access bulk actions:**
   - Click on the **"Bulk Actions"** button to see available options.
   - A dropdown menu will appear with all bulk operations.

3. **Choose your action:**

   - **Delete Selected:** Remove multiple Customers at once.
     - Use this option when you need to clean up your database.
     - A confirmation dialog will appear asking you to verify.
     - All selected customers and their associated data will be permanently removed.

   - **Export as XLSX:** Download the list of selected Customers as an Excel spreadsheet.
     - This creates a file with all customer information.
     - Useful for external reporting, analysis, or backup purposes.
     - The file will download automatically to your computer.

![bulk action button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709531206/Maxima/Masterlist/Customer/Screenshot_2024-03-04_at_1.46.04_PM_di4l2b.png)

>{warning} Use extreme caution when deleting Customers in bulk. This action is irreversible and will remove all associated data from the system. Always double-check your selections before confirming.

<a name="customer-profile"></a>
## Customer Profile

The Customer Profile is a dedicated dashboard that consolidates all information and transactions related to a specific customer. You can access it from the main Customers Masterlist.

<a name="accessing-a-customer-profile"></a>
**Accessing a Customer Profile**

1.  Navigate to the **Customers** section from the main menu.
2.  Locate the customer whose profile you want to view in the masterlist.
3.  Click on the customer's **Name** to open their detailed profile page.

<a name="profile-overview"></a>
**Profile Overview**

The Customer Profile page provides a comprehensive view of the customer's involvement with your organization.

![Customer Profile](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1773728422/Maxima/Masterlist/Customer/customer-profile_ar5agj.png)

1.  **Header & Status:** Displays the customer's name (e.g., "Paige Shaun Spara") and their current status (`Active`). Also shows the customer's **Payment Term** (e.g., NET 90).
2.  **Settings Navigation:** The left sidebar provides quick access to other masterlists within the organization, such as **Customers**, **Projects**, **Product items**, **Service items**, **Vendors**, **Categories**, **Chart of Accounts**, and **Approvers**.
3.  **Address Book:** This section displays the customer's saved addresses. You can see the **TYPE** (e.g., Primary), the address details, and the **ACTION** buttons to edit or delete the address entry. Use the "+ New" button to add a new address.
4.  **Contract Files:** This area is for managing customer-related documents. Click the **+ New** button to upload contract files, credentials, or other important documents.
5.  **Sales Orders:** This table lists all sales orders associated with the customer, showing the order **CODE**, **DATE REQUESTED**, **STATUS**, **AMOUNT**, and invoice status.
6.  **Job Orders:** Displays all job orders linked to the customer, including the **CODE**, **DATE REQUESTED**, **STATUS**, **AMOUNT**, and invoice status.
7.  **Sales Invoices:** Shows all sales invoices for the customer, with details like **ID**, **STATUS**, **PROJECT**, **INVOICE DATE**, **DUE DATE**, **TOTAL GROSS**, and **CREATED AT**.
8.  **Service Invoices:** Lists all service invoices associated with the customer, including **ID**, **STATUS**, **PROJECT**, **INVOICE DATE**, **DUE DATE**, **PAID TO DATE**, **TOTAL GROSS**, and **CREATED AT**.

>{info} The Customer Profile is a read-only dashboard for most transactional data (like sales orders and invoices). To edit the customer's core details (name, address, TIN), use the edit icon (pencil) in the main Customers Masterlist.

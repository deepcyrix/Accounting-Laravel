# Sales Order

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Creation](#creation)
- [Approval](#approval)
- [Creating Invoice](#create-invoice)
- [Notes](#notes)

<a name="overview"></a>
## Overview

The Sales Order module is designed to streamline the process of creating, managing, and finalizing sales orders. This document will guide you through the steps required to use the Sales Order module efficiently.

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Sales Order**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Customer**: A customer must first be created in the system. This ensures that every Sales Order is tied to a recognized entity.  
- **Project**: A project must also be created and available for selection. Each Sales Order should be associated with a project for proper tracking and reporting.  

Without these, the fields for **Customer** and **Project** will not appear in the Sales Order form.  

- **[Click Here](/{{route}}/{{version}}/masterlists/customers)** to view the full manual for **Customer** creation.  
- **[Click Here](/{{route}}/{{version}}/masterlists/projects)** to view the full manual for **Project** creation.  

---

### Example of a Completed Sales Order

The image below shows an example of a **Completed Sales Order**. In this case, the total amount of the Sales Order matches the issued **Sales Invoice**, meaning all ordered items have been billed accordingly. This state confirms that the Sales Order has been fully processed and reconciled with its invoice.

![Example Sales Order Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758533159/Maxima/Inflows/Sales%20Order/Version%201.1/FireShot_Capture_072_-_Sales_Order_Details_-_Maxima_-_maxima.test_matlck.png)


<a name="creation"></a>
### 1. Creating a Sales Order: Form Fill-Up

- **Select Customer (Required)**: Choose the customer from the dropdown menu. If the customer is not listed, you can add a new one by clicking "Click Here to create."

  **Modal Create Customer**:
  ![Create Customer Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772104174/Maxima/Inflows/Sales%20Order/Version%201.2/createcustomermodal.drawio_1_zjcjvy.png)

- **Select Project (Optional)**: Choose the relevant project from the dropdown menu. If the project is not listed, you can create a new one by clicking "Click Here to create."
  
  > {info} A customer associated to a project is auto-selected when the project is selected.

  **Modal Create Project**:
  ![Modal Create Project](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772104232/Maxima/Inflows/Sales%20Order/Version%201.2/create-project.drawio_xaenoo.png)

**Add New Order Items**: If more items need to be added, click on "+New Order Item" and repeat the process.
  
  ![Add Item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772100713/Maxima/Inflows/Sales%20Order/Version%201.2/particular.drawio_cx34t0.png)

  - **Fill Order Items**:
  - Enter the **Item** name or identifier.
  - Provide a **Description** for the item.
  - Specify the **Quantity** being ordered.
  - Input the **Unit Cost** of the item.

  > {info} The **Item** field pulls data from your **[Product Items](/{{route}}/{{version}}/masterlists/product-item)** masterlist. Make sure your products are already set up there for faster encoding.

  #### Managing Product Items

  The **"Manage Product Items"** feature allows you to quickly access and manage your product catalog without leaving the Sales Order page. You can:

  - View existing product items
  - Add new products on the fly
  - Edit product details
  - Update pricing and descriptions

  To access this feature, click the **"Manage Product Items"** link next to the Item field. This will open a modal where you can manage your product list.

  ![Manage Product Items](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772100889/Maxima/Inflows/Sales%20Order/Version%201.2/particular.drawio_1_rhdpvo.png)

  For a complete guide on managing your product catalog, please refer to the **[Product Items Documentation](/{{route}}/{{version}}/masterlists/product-item)**.

#### Options during Entry Creation

- **Save as Draft**: If the order is incomplete or requires further editing later, click on the "Save as Draft" button.
- **Mark as Sent to Client**: If the order is complete and ready to be sent to the client, use the "Mark as Sent to Client" button.

![Option Submit](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709202157/Maxima/Inflows/Sales%20Order/Screenshot_2024-02-29_at_6.22.00_PM_yqtlyb.png)

#### Optional

- **Append Signatories**: For internal approval, you may add signatories by navigating to the "Review & Approval Workflow Section" and clicking on "Edit Review & Approval Workflow".

![Signatories](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772101159/Maxima/Inflows/Sales%20Order/Version%201.2/appendsignatories.drawio_jm9sss.png)

<a name="approval"></a>
### 2. Post-Creation Actions

- **Draft Orders**:  
  A draft order can be marked as sent to the client and then printed if needed.

- **Sent Orders**:  
  An order marked as **Sent** can be printed for offline approval.

  The user is given the following options to proceed:

  - **Upload a signed form** (e.g., scanned document)
  - **Enter a link to the signed document** (e.g., Google Drive or Dropbox link)
  - **Directly mark the order as "Approved by Client"**

  > **Note:**  
  > Uploading a file or entering a document link *does not* automatically change the status to **Approved by Client**.  
  > The user must still manually click the **"Mark as Approved by Client"** button to confirm and proceed.

  ![Approved Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1753960948/Maxima/Inflows/Sales%20Order/Version%201.1/Screenshot_2025-07-31_at_19.21.35_dsi8ux.png)

<a name="create-invoice"></a>
### 3. After Client Approval

- **New Sales Invoice**: With the client's approval, you can create a sales invoice by clicking the "New Sales Invoice" button, which will lead to the sales invoice creation page.

For detailed instructions on creating and managing sales invoices, please refer to the **[Sales Invoices Documentation](/{{route}}/{{version}}/inflows/sales-invoices)**.

![create sales invoice](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709203635/Maxima/Inflows/Sales%20Order/Screenshot_2024-02-29_at_6.46.07_PM_pcluda.png)

- **Finalize Order**: After creating the sales invoice, a "Mark as Fulfilled" button will appear. Clicking this indicates that the sales order process has been fulfilled, process-wise and is deemed complete.

![mark fulfilled](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709204272/Maxima/Inflows/Sales%20Order/Screenshot_2024-02-29_at_6.57.05_PM_wxhge5.png)

### 4. Completion

- **Fulfilled Orders**: Once an order is marked as fulfilled, no further actions are necessary within the Sales Order process.

<a name="notes"></a>
## Notes

- Once a sales order is set to "Fulfilled," the process is considered complete, and the order is officially closed.
- Throughout the process, ensure that all data entered is accurate to avoid any discrepancies in the sales order and invoicing.
- If there are supporting documents needed to be associated with the entry, there's a button for multiple uploads. Clicking it will lead to multiple files uploader.
- A document activity portion is also available to track document progress and status changes.

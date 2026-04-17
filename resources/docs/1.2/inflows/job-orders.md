# Job Order

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Creation](#creation)
- [Approval](#approval)
- [Creating Invoice](#create-invoice)
- [Notes](#notes)

<a name="overview"></a>
## Overview

The Job Order module is designed to streamline the process of creating, managing, and finalizing job orders for services. This document will guide you through the steps required to use the Job Order module efficiently.

<a name="pre-requisite-setting"></a>
## Pre-requisite Setting

Before creating a **Job Order**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Customer**: A customer must first be created in the system. This ensures that every Job Order is tied to a recognized entity.  
- **Project**: A project must also be created and available for selection. Each Job Order should be associated with a project for proper tracking and reporting.  

Without these, the fields for **Customer** and **Project** will not appear in the Job Order form.  

- **[Click Here](/{{route}}/{{version}}/masterlists/customers)** to view the full manual for **Customer** creation.  
- **[Click Here](/{{route}}/{{version}}/masterlists/projects)** to view the full manual for **Project** creation.  

---

### Example of a Completed Job Order

The image below shows an example of a **Completed Job Order**. A Job Order is associated with a **Service Invoice**. When the total amount of the Job Order matches the issued **Service Invoice**, it indicates that all requested services have been fully billed and reconciled.

![Example Job Order Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758533607/Maxima/Inflows/Job%20Order/Version%201.1/FireShot_Capture_073_-_Job_Order_Details_-_Maxima_-_maxima.test_yfimh9.png)



<a name="creation"></a>
### 1. Creating a Job Order: Form Fill-Up

- **Select Customer (Required)**: Choose the customer from the dropdown menu. If the customer is not listed, you can add a new one by clicking "Click Here to create."

  **Modal Create Customer**:
  ![Create Customer Modal](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772104174/Maxima/Inflows/Sales%20Order/Version%201.2/createcustomermodal.drawio_1_zjcjvy.png)

- **Select Project (Optional)**: Choose the relevant project from the dropdown menu. If the project is not listed, you can create a new one by clicking "Click Here to create."
  
  > {info} A customer associated to a project is auto-selected when the project is selected.

  **Modal Create Project**:
  ![Modal Create Project](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772104232/Maxima/Inflows/Sales%20Order/Version%201.2/create-project.drawio_xaenoo.png)


- **Add New Order Items**: If more items need to be added, click on "+New Order Item" and repeat the process.
  
  ![Add Item](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772111680/Maxima/Inflows/Job%20Order/Version%201.2/new_-product.drawio_xtp0mw.png)

  - **Fill Order Items**:
    - Enter the **Item** name or identifier.
    - Provide a **Description** for the item.
    - Specify the **Quantity** being ordered.
    - Input the **Unit Cost** of the item.

  > {info} The **Item** field pulls data from your **[Service Items](/{{route}}/{{version}}/masterlists/service-item)** masterlist. Make sure your services are already set up there for faster encoding.

  #### Managing Service Items

  The **"Manage Service Items"** feature allows you to quickly access and manage your service catalog without leaving the Job Order page. You can:

  - View existing service items
  - Add new services on the fly
  - Edit service details
  - Update pricing and descriptions

  To access this feature, click the **"Manage Service Items"** link next to the Item field. This will open a modal where you can manage your service list.

  ![Manage Service Items](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772111552/Maxima/Inflows/Job%20Order/Version%201.2/manage-product.drawio_mkyd8j.png)

  For a complete guide on managing your service catalog, please refer to the **[Service Items Documentation](/{{route}}/{{version}}/masterlists/service-items)**.

#### Options during Entry Creation

- **Save as Draft**: If the order is incomplete or requires further editing later, click on the "Save as Draft" button.
- **Mark as Sent to Client**: If the order is complete and ready to be sent to the client, use the "Mark as Sent to Client" button.

![Option Submit](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709202157/Maxima/Inflows/Sales%20Order/Screenshot_2024-02-29_at_6.22.00_PM_yqtlyb.png)

#### Optional

- **Append Signatories**: For internal approval, you may add signatories by navigating to the "Review & Approval Workflow Section" and clicking on "Edit Review & Approval Workflow".

![Signatories](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1772111951/Maxima/Inflows/Job%20Order/Version%201.2/appendsignatories.drawio_wyvdai.png)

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

  ![Approved Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1753961896/Maxima/Inflows/Job%20Order/Version%201.1/Screenshot_2025-07-31_at_19.37.58_nsd6f8.png)

<a name="create-invoice"></a>
### 3. After Client Approval

- **New Service Invoice**: With the client's approval, you can create a service invoice by clicking the **"New Service Invoice"** button, which will lead to the service invoice creation page.

  For detailed instructions on creating and managing service invoices, please refer to the **[Service Invoices Documentation](/{{route}}/{{version}}/inflows/service-invoices)**.

![create service invoice](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709209008/Maxima/Inflows/Job%20Order/Screenshot_2024-02-29_at_8.15.51_PM_jkks4h.png)

- **Finalize Order**: After creating the service invoice, a **"Mark as Served"** button will appear. Clicking this indicates that the job order has been completed and the service has been rendered.

![Job Order Served](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709209312/Maxima/Inflows/Job%20Order/Screenshot_2024-02-29_at_8.21.03_PM_g0l15v.png)

### 4. Completion

- **Served Orders**: Once an order is marked as **"Served"**, no further actions are necessary within the Job Order process. The job is considered complete and closed.

<a name="notes"></a>
## Notes

- Once a job order is set to **"Served"**, the process is considered complete, and the order is officially closed.
- Throughout the process, ensure that all data entered is accurate to avoid any discrepancies in the job order and invoicing.
- If there are supporting documents needed to be associated with the entry, there's a button for multiple uploads. Clicking it will lead to multiple files uploader.
- A document activity portion is also available to track document progress and status changes.

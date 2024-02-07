# Sales Order Module Documentation

- [Overview](#overview)
- [Process](#process)
- [Notes](#notes)

<a name="overview"></a>
## Overview
--------

The Sales Order module is designed to streamline the process of creating, managing, and finalizing sales orders. This document will guide you through the steps required to use the Sales Order module efficiently.

<a name="process"></a>
## Process Flow
------------
![image](https://media.discordapp.net/attachments/1199052345431035974/1204827321262145566/sales-orders.png?ex=65d625e1&is=65c3b0e1&hm=7ed7d26fd58032196080822879e4be6a09601f013ae1e55e8208a95590b6f8ab&=&format=webp&quality=lossless&width=1894&height=1068)

### 1\. Creating a Sales Order: Form Fill-Up

-   **Select Project**: Choose the relevant project from the dropdown menu. If the project is not listed, you can create a new one by clicking "Click Here to create."
    > {info} A customer associated to a project is auto-selected when the project is selected.

-   **Select Customer**: Choose the customer from the dropdown menu. If the customer is not listed, you can add a new one by clicking "Click Here to create."

-   **Select Date**: Pick the date of the sales order creation.

-   **Fill Order Items**:

    -   Enter the **Item** name or identifier.

    -   Provide a **Description** for the item.

    -   Specify the **Quantity** being ordered.

    -   Input the **Unit Cost** of the item.

-   **Add New Order Items**: If more items need to be added, click on "+New Order Item" and repeat the process.

#### Options during Entry Creation:

-   **Save as Draft**: If the order is incomplete or requires further editing later, click on the "Save as Draft" button.

-   **Mark as Sent to Client**: If the order is complete and ready to be sent to the client, use the "Mark as Sent to Client" button.

#### Optional:

-   **Append Signatories**: For internal approval, you may add signatories by navigating to the "Admin Section" and clicking on "Edit Signatories".

### 2\. Post-Creation Actions

-   **Draft Orders**: A draft order can be marked as sent to the client and then printed if needed.

-   **Sent Orders**: An order marked as sent can be printed for offline approval. An upload form will be available to upload the signed and printed form. Once the file is uploaded, the "Mark as Approved by Client" button will become active.

### 3\. After Client Approval

-   **Create Sales Invoice**: With the client's approval, you can create a sales invoice by clicking the "Create Sales Invoice" button, which will lead to the sales invoice creation page.

-   **Finalize Order**: After creating the sales invoice, a "Mark as Fulfilled" button will appear. Clicking this indicates that the sales order process has been fulfilled, process-wise and is deemed complete.

### 4\. Completion

-   **Fulfilled Orders**: Once an order is marked as fulfilled, no further actions are necessary within the Sales Order process.

<a name="notes"></a>
## Notes
-----

-   Once a sales order is set to "Fulfilled," the process is considered complete, and the order is officially closed.

-   Throughout the process, ensure that all data entered is accurate to avoid any discrepancies in the sales order and invoicing.

-   If there are supporting documents needed to be associated with the entry, there's a button for multiple uploads. Clicking it will lead to multiple files uploader.

-   A document activity portion is also available to track document progress and status changes.

# Other Inflow

- [Overview](#overview)
- [Pre-requisite Setting](#pre-requisite-setting)
- [Workflow](#workflow)
- [Creation](#creation)
- [Period and Item](#period)
- [Completion](#completion)
- [Notes](#notes)

<a name="overview"></a>
## Overview
---

The Other Inflows module within Maxima is designed to record and manage all incoming funds that do not fall under the standard invoicing system. This can include various types of transactions such as one-time payments, installments, and recurring revenues from sources other than sales or services.


<a name="pre-requisiste-setting"></a>
## Pre-requisite Setting
--------

Before creating a **Other Inflow**, certain prerequisites must be fulfilled to ensure the request can be properly linked and processed within the system.

### Required Setup
- **Customer**: A customer must first be created in the system. This ensures that every other inflow is tied to a recognized entity.  
- **Project**: A project must also be created and available for selection. Each other inflow should be associated with a project for proper tracking and reporting.  

Without these, the fields for **Customer** and **Project** will not appear in the other inflow form.  

- **[Click Here](/{{route}}/{{version}}/masterlists/customers)** to view the full manual for **Customer** creation.  
- **[Click Here](/{{route}}/{{version}}/masterlists/projects)** to view the full manual for **Project** creation.  

---


### Example of a Completed Other Inflow

The image below shows an example of a **Completed Other Inflow** entry. Once an inflow is fully recorded, its associated period will only be marked as **Completed** when **all items under that period** have been completed.  

This ensures accurate tracking of inflows and provides a clear financial record for the organization.  

![Example Other Inflow Output](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1758536460/Maxima/Inflows/Other%20Inflows/Version%201.1/FireShot_Capture_080_-_Other_Inflow_Details_-_Maxima_-_maxima.test_ga13jw.png)

<a name="workflow"></a>
## Workflow of Other Inflow
---

![Other Inflow Workflow](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709194761/Maxima/Workflows/OtherInflow_idcfh7.png)

<a name="creation"></a>
### **Creating an Other Inflow Entry:**

-   **Access the Module:**

    -   Navigate to the "Other Inflows" section from the dashboard.

    -   You will see a summary of all entries categorized by their status (Draft, Ongoing, Completed).

    ![Other Inflow Docs](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709200153/Maxima/Inflows/Other%20Inflows/07c2721d-330e-45ac-837b-3d41c637c258.png)

-   **Add a New Entry:**

    -   Click on the "+ New" button to record a new inflow. A dropdown will appear Onetime,Daily,Weekly,Monthly,Quarterly and yearly choose according how repetitive the entry will be.

        -   **One-time**: Select this option if the entry is not intended to repeat and is a one-time occurrence.
        -   **Daily**: Choose this option if the entry should occur every day.
        -   **Weekly**: Select this option if the entry should occur once a week, on the same day each week.
        -   **Monthly**: Choose this option if the entry should occur once a month, on the same date each month.
        -   **Quarterly**: Select this option if the entry should occur once every three months, at the end of each quarter.
        -   **Yearly**: Choose this option if the entry should occur once a year, on the same date each year.

    -   You will be directed to the "New Other Inflow" form where you can input details of the transaction.

-   **Input Transaction Details:**

    -   **Project/Client Name:** Select the project or client associated with the inflow. If it's not listed, you can add a new project/client by clicking "Click Here to create."

    -   **Customer Name:** Choose the customer from whom the funds are received. If the customer isn't listed, you can add a new one using the provided link.

    -   **Description:** Provide a detailed description of the inflow.

    -   **Expected Date:** Set the date when you expect to receive the funds.

    -   **Applicable Period:** Specify the period that the inflow covers (e.g., Q1 of the fiscal year).

    -   **Inflow Breakdown:** If applicable, add the items that make up the inflow, specifying the amount for each.

    -   **Notes:** Add any additional information, such as bank details or conditions related to the inflow.

    ![Other Inflow Create](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1709203416/Maxima/Inflows/Other%20Inflows/b26d2798-80e6-4587-8d1a-695646721916.png)

-   **Save the Entry:**

    -   Once all details are filled in, you can save the entry as a draft, or if complete, save it to reflect in the inflow records.

<a name="period"></a>
### 📆 Period and Item Overview

When creating a new **Other Inflows** record, the system will automatically redirect you to the **Period Detail Page**. A **Period** serves as a **grouping container** for all related inflow entries created during the session.

Each Period can contain **multiple entries**, representing the individual inflows that belong to that batch.

---

#### 🧾 Viewing Period Table

After creation, you will see the newly created period listed in the table.

![Period Table](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754031196/Maxima/Inflows/Other%20Inflows/Version%201.1/Screenshot_2025-08-01_at_14.51.01_dei4ho.png)

- Each row represents a Period.
- To see the entries grouped under a Period, click the **Breakdown** button (highlighted).

---

#### 📂 Breakdown of Entries

Clicking the **Breakdown** icon will expand and show the list of **individual entries** created under that specific period.

![Breakdown Table](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754031794/Maxima/Inflows/Other%20Inflows/Version%201.1/Screenshot_2025-08-01_at_15.02.28_qpuf7c.png)

- This view helps users confirm which items have been included.
- Each entry contains its own details, such as payor, amount, and document info.

---

#### 📋 Period Document Sample

Here's an example of a completed **Period Document**. The highlighted section shows the breakdown of **entries grouped under this period**.

![Period Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754032288/Maxima/Inflows/Other%20Inflows/Version%201.1/Screenshot_2025-08-01_at_15.10.30_gbuofv.png)

- This form acts as a summary view for the grouped entries.
- You can review or print this document for records or internal validation.

---

> ✅ **Tip:** Use the breakdown feature to quickly audit all entries under a period without navigating away from the table view.

<a name="completion"></a>

### ✅ Completion

The **completion** process in the *Other Inflows* module ensures that all entries under a **Period** are finalized and properly documented before the entire period is marked as **Completed**.

---

#### 📌 How Completion Works

- A **Period** is marked as **Completed automatically** once **all entries under it are completed**.
- If even **one entry remains incomplete**, the period will remain in **Ongoing** status.

---

#### 📥 Completing an Entry

To complete an **individual entry**, the user must upload or provide a **scanned proof of payment**, either by:

- Uploading a **PDF file**, or  
- Pasting a **document link (URL)**  

These options are available on each entry form as shown below:

![Upload Document Screenshot](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754033474/Maxima/Inflows/Other%20Inflows/Version%201.1/Screenshot_2025-08-01_at_15.26.07_qi8nj9.png)

> 🔒 Once a file or URL is submitted, the entry is considered **complete**.

---

#### 🎯 Completed Entry Output

After completing the upload or link, the entry status will change to **Completed**, as shown in the UI:

![Completed Entry](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754035273/Maxima/Inflows/Other%20Inflows/Version%201.1/Screenshot_2025-08-01_at_16.00.53_v9wcbn.png)

---

#### 🚧 Incomplete Period (Example)

If only **some entries** under the period are completed, the **Period** remains in an **Ongoing** state:

![Ongoing Period](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754033481/Maxima/Inflows/Other%20Inflows/Version%201.1/FireShot_Capture_043_-_Other_Inflow_Period_Details_-_Maxima_-_maxima.test_gceyqh.png)

---

#### ✅ Fully Completed Period (Example)

Once **all entries** are completed, the system will **automatically mark** the Period as **Completed**, as seen below:

![Completed Period](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1754034471/Maxima/Inflows/Other%20Inflows/Version%201.1/FireShot_Capture_044_-_Other_Inflow_Period_Details_-_Maxima_-_maxima.test_1_zlgwzb.png)

---

> 💡 **Reminder:** Make sure to upload or link the necessary document for every entry in a Period to complete the process efficiently.

<a name="notes"></a>

## 🗒️ Notes
---

- The **Other Inflows** module is designed for flexibility. It captures non-standard incoming funds, allowing detailed breakdowns and flexible recurrence options.
- A **Period** groups multiple inflow entries for easier tracking, reporting, and document management.
- **Entry completion** requires the uploading or linking of scanned documents as proof of payment.
- Once **all entries in a period are completed**, the system will automatically update the period’s status to **Completed**.
- If even one entry is left incomplete, the entire period will remain **Ongoing**.
- Users can use the **Breakdown** feature to quickly review what entries are included in a given period without navigating to individual forms.
- Entries and periods are clearly marked with status badges (e.g., Draft, Completed), giving a quick visual overview of what actions are pending.
- Document uploads support **PDF format only**, with a maximum file size (usually 5MB). Alternatively, links to cloud storage can be used.

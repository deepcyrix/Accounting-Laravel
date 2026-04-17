# Categories

- [Categories](#categories)
  - [Overview](#overview)
  - [Add a Category](#add-a-category)
  - [Edit a Category](#edit-a-category)
  - [Import Categories](#import-categories)
  - [Export Categories](#export-categories)
  - [Sample Import File Format](#sample-import-file-format)
  - [Where It Is Used](#where-it-is-used)
  - [Notes](#notes)

---

<a name="overview"></a>
## Overview

The Categories masterlist allows you to define category structures that are utilized across various modules in Maxima. Categories help organize and classify records for better management, reporting, and data consistency. These categories are used in transactions, reports, forms, and filtering throughout the system.

---

<a name="add-a-category"></a>
## Add a Category

To add a new category to your masterlist:

1. Navigate to **Settings → Manage Masterlist Header**.
2. Click the **"+ New"** button at the top of the Categories list.
3. The **Add Category modal** will appear. Fill in the following fields:

   - **Name:** The official name of the category (required).
   - **Description:** A brief explanation of the category and its purpose.
   - **Has Parent Category:** Check this box if this category belongs under a parent category (for hierarchy).
   - **Parent Category:** Select the parent category from the dropdown (appears if "Has Parent Category" is checked).
   - **Color:** Choose a preset color for visual identification in forms and reports.

4. Click **"Save"** once done.

The image below shows the **Add Category** form with a sample category being created.

![Add Category Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774429866/Maxima/Masterlist/Categories/core-Page-2.drawio_mfwpd1.png)

---

<a name="edit-a-category"></a>
## Edit a Category

To edit a category in the masterlist:

1. Navigate to the **Categories table** under Settings → Manage Masterlist Header.
2. Locate the category you wish to edit.
3. Click on the **3 dots icon** next to the category, then select **Edit**.
4. Update the category details as needed.
5. Click **'Save'** to save your changes.

The image below shows the **Update Category** form where you can modify an existing category's details.

![Update Category Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774430142/Maxima/Masterlist/Categories/core-Page-4.drawio_t5qnc7.png)

---

<a name="import-categories"></a>
## Import Categories

To bulk upload multiple categories at once:

1. Click the **Import** button.
2. Download the template file to see the required format.
3. Fill in category data following the format.
4. Upload the completed file.
5. Validate and confirm the import.

**Step 1: Download the Template**

The image below shows the **Import Categories** modal where you can download the template file. Click **Download Template** to get the sample file that shows the correct format for your import data.

![Import Template Download](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774430925/Maxima/Masterlist/Categories/core-Page-6.drawio_njquka.png)

**Step 2: Upload Your File**

After filling in the template with your category data, click **Choose File** to select your prepared import file. Supported formats are XLS and XLSX (up to 30MB).

![Import Upload](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774430925/Maxima/Masterlist/Categories/core-Page-8.drawio_dl0whw.png)

> {warning} Ensure that your import file follows the correct format. Parent categories must be defined before their children in the file.

---

<a name="export-categories"></a>
## Export Categories

To download the current category list for backup or bulk editing:

1. Click the **Export** button.
2. The system will download the category list (usually as an Excel file).
3. Use the exported file for backup, bulk editing, or reporting.

The image below shows the **Export** button located at the top of the Categories page, next to the Import and Bulk Actions buttons.

![Export Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774430925/Maxima/Masterlist/Categories/core-Page-9.drawio_s6cg6x.png)

> {info} Exported category files can be modified and re-imported for bulk updates.

---

<a name="sample-import-file-format"></a>
## Sample Import File Format

The table below shows a sample of how categories should be formatted in your import file. This example demonstrates category hierarchies for Geography and Market segments:

| Category Name | Description | Color | Path Level Guide | Group Level 1 | Group Level 2 | Group Level 3 |
|---------------|-------------|-------|------------------|---------------|---------------|---------------|
| Geography | Segments the market based on location. | #206bc4 | | | | |
| Philippines | | #4299e1 | Geography | Geography | | |
| Province | | #4263eb | Geography > Philippines | Geography | Philippines | Province |
| Cebu | | #4299e1 | Geography > Philippines > Province | Geography | Philippines | Province |
| Pampanga | | #206bc4 | Geography > Philippines > Province | Geography | Philippines | Province |
| NCR | | #4263eb | Geography > Philippines | Geography | Philippines | Province |
| Makati | | #4299e1 | Geography > Philippines > NCR | Geography | Philippines | NCR |
| Quezon City | | #4299e1 | Geography > Philippines > NCR | Geography | Philippines | NCR |
| Bulacan | | #4299e1 | Geography > Philippines > NCR | Geography | Philippines | NCR |
| Taiwan | | #4299e1 | Geography | Geography | | |
| Taipei | | #4263eb | Geography > Taiwan | Geography | Taiwan | |
| Changhua | | #4263eb | Geography > Taiwan | Geography | Taiwan | |
| Market | Business to Consumer | #d6336c | | | | |
| B2C | | #d6336c | Market | Market | | |
| Retail Stores | | #f76605 | Market > B2C | Market | B2C | |
| Restaurants | | #f76605 | Market > B2C | Market | | |
| B2B | Business to Business | #d633a3 | Market | Market | | |
| Office supply vendors | | #f76605 | Market > B2B | Market | B2B | |
| Software companies | | #f76605 | Market > B2B | Market | | |

**How to Read the Import Format**

| Column | Purpose |
|--------|---------|
| **Category Name** | The name of the category as it will appear in the system |
| **Description** | Optional description for the category |
| **Color** | Hex color code for visual identification (e.g., #206bc4 for blue) |
| **Path Level Guide** | Shows the full hierarchy path (e.g., "Geography > Philippines > Province") |
| **Group Level 1** | The top-level parent category |
| **Group Level 2** | The second-level parent category |
| **Group Level 3** | The third-level parent category |

> {warning} Ensure that parent categories are defined before their children in the import file. For example, "Geography" must appear before "Philippines", which must appear before "Cebu".

---

<a name="where-it-is-used"></a>
## Where It Is Used

Categories are used throughout Maxima to organize and classify data:

| Module | Usage |
|--------|-------|
| **Transactions** | Classify sales, service, and payment transactions by category |
| **Reports** | Group and filter reports by category for better analysis |
| **Forms** | Provide dropdown selections for category selection |
| **Filtering** | Filter records by category to view specific data sets |
| **Data Grouping** | Group records by category for summary views |

---

<a name="notes"></a>
## Notes

- Before managing categories, make sure you are working under the correct organization using the **Organization Switcher**.
- Categories can be organized in a **hierarchy** using the **Parent Category** option. This allows you to create parent-child relationships (e.g., Geography → Philippines → Province → Cebu).
- The **Color** field helps visually identify categories in forms and reports.
- Categories defined here are **reusable across multiple modules** – changes will reflect wherever the category is used.
- When importing, ensure that parent categories already exist or are included in the same import file.
- Exported category files can be modified and re-imported for bulk updates.
- Use category hierarchies to create logical groupings for better organization and reporting.

> {info} **Example Category Hierarchies**
> - **Geography:** Geography → Philippines → Province → Cebu
> - **Geography:** Geography → Philippines → NCR → Makati
> - **Market:** Market → B2C → Retail Stores
> - **Market:** Market → B2B → Software companies

---

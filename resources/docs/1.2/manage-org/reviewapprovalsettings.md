# Review & Approval Settings

- [Review \& Approval Settings](#review--approval-settings)
  - [Overview](#overview)
  - [Accessing Review \& Approval Settings](#accessing-review--approval-settings)
  - [Available Modules](#available-modules)
  - [Configuring Review \& Approval Settings](#configuring-review--approval-settings)
  - [User Roles and Permissions](#user-roles-and-permissions)
  - [Activity Logs](#activity-logs)
  - [User Management](#user-management)
  - [Notes](#notes)

---

<a name="overview"></a>
## Overview

The **Review & Approval Settings** module allows organization administrators to configure default reviewers, approvers, and approval rules for each transactional module. This ensures that documents follow a structured workflow before being finalized.

Users who can be assigned as reviewers or approvers are those who have been granted specific **roles and permissions** by the system administrator. These roles include:

- **Reviewer** – Can review documents and provide feedback
- **Approver** – Can approve documents after review
- **Admin** – Has full access to manage settings and users

---

<a name="accessing-review--approval-settings"></a>
## Accessing Review & Approval Settings

To access the Review & Approval Settings:

1. Navigate to **Settings → Manage Organization**.
2. Click on **Review & Approval Settings**.
3. Select the organization you want to configure (e.g., Alpha Corporation).

![Review & Approval Settings](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774437041/Maxima/Manage%20Organization/Review%20and%20Approval%20Settings/core-Page-12.drawio_ny7sbl.png)

---

<a name="available-modules"></a>
## Available Modules

The following modules can be configured with review and approval rules:

| Module | Description |
|--------|-------------|
| Sales Invoice | Sales transactions |
| Service Invoice | Service-based transactions |
| Progress Billing Invoice | Progress billing for projects |
| Payment Request | Requests for payment disbursement |
| Cash Advance | Employee cash advance requests |
| Project Cash Advance | Project-specific cash advances |
| Cash Voucher | Cash disbursement vouchers |
| Check Voucher | Check disbursement vouchers |
| Petty Cash Voucher | Small expense vouchers |
| Budget Allocation | Budget planning and allocation |
| Telex Voucher | Telex/telecom expense vouchers |
| Disbursement Voucher | General disbursement vouchers |

---

<a name="configuring-review--approval-settings"></a>
## Configuring Review & Approval Settings

For each module, you can configure the following settings:

**Enable Review & Approval Process**

Toggle this switch to enable or disable the review and approval workflow:

- **Enabled:** Documents go through both review and approval stages
- **Disabled:** Bypass the review stage and require only a single approval

**Default Reviewers**

Automatically assigned reviewers when a document is created. These users receive notifications when they are assigned to review a document.

![Assigned Reviewers](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1774437041/Maxima/Manage%20Organization/Review%20and%20Approval%20Settings/core-Page-12.drawio_ny7sbl.png)

**Reviewer Approval Policy**

Configure the number of reviewers required for a document:

| Setting | Description |
|---------|-------------|
| **Minimum Assignable** | The minimum number of reviewers that must be assigned (e.g., at least 1 reviewer) |
| **Maximum Assignable** | The maximum number of reviewers that can be assigned (e.g., up to 3 reviewers) |

**Default Approvers**

Automatically assigned approvers when the review stage is completed. These users receive notifications when a document is ready for their approval.

**Approver Approval Policy**

Configure the number of approvers required for a document:

| Setting | Description |
|---------|-------------|
| **Minimum Assignable** | The minimum number of approvers that must approve the document |
| **Maximum Assignable** | The maximum number of approvers that can be assigned |

---

<a name="user-roles-and-permissions"></a>
## User Roles and Permissions

Users who can be assigned as reviewers or approvers are those who have been granted specific roles by the system administrator.

| Role | Permissions |
|------|-------------|
| **Reviewer** | Can review documents, provide comments, and request changes |
| **Approver** | Can approve documents after review is complete |
| **Admin** | Full access to manage all settings, users, and roles |

To manage users and their roles, navigate to:

- **Users** – View and manage all organization users
- **Roles** – Define and assign roles to users

---

<a name="activity-logs"></a>
## Activity Logs

The **Activity Log** section allows you to track all changes made to the approval settings:

- Who made the change
- When the change was made
- What was changed (previous vs new values)

**Audit Trail**

The system maintains an audit trail of all review and approval actions:

| Log Type | Description |
|----------|-------------|
| **Approved Entries** | List of all documents that have been approved |
| **Reviewed Entries** | List of all documents that have been reviewed |

---

<a name="user-management"></a>
## User Management

Related user management features:

| Section | Description |
|---------|-------------|
| **Users** | Manage all organization users – add, edit, deactivate users |
| **Roles** | Manage all organization roles – define permissions for each role |

---

<a name="notes"></a>
## Notes

- Only users with **Admin** role can modify Review & Approval Settings.
- Reviewers and approvers must have the appropriate permissions assigned by the administrator.
- Changes to settings apply to **new documents only**. Existing documents retain their original workflow settings.
- The **Enable Review & Approval Process** toggle applies to the selected module only.
- Minimum and maximum assignable values help enforce workflow consistency.
- Activity logs provide a complete audit trail for compliance and accountability.

> {info} **Configure approval policies based on the complexity of each document type. For example:**
> - Simple transactions: Minimum 1 reviewer, 1 approver
> - High-value transactions: Minimum 2 reviewers, 2 approvers
> - Project-specific documents: Assign reviewers/approvers from the project team

---

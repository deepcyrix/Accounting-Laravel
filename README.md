
![Logo](https://res.cloudinary.com/dtrlg0rzc/image/upload/c_pad,b_auto:predominant,fl_preserve_transparency/v1710147508/Maxima/Branding/Final_Logo-1_aeugyt.jpg?_s=public-apps)


# Maxima

Maxima is DeepOffice Inc. cash flow management system.
The Cash Flow Management System is designed to efficiently manage and monitor cash inflows and outflows within an organization. The system comprises various modules to handle different aspects of financial transactions and reporting.

## Overview
- **Inflows**: Sales orders, Job Orders, Invoices, Acknowledgement Receipts, Other Inflows
- **Outflows**: Budget Allocations, Cash and Project Cash Advances, Payment Requests, Vouchers
- **Banking**: Bank Accounts, Balances, Transactions
- **Fund Management**: Custodians, Fund Accounts, Fund Transactions
- **Reports**: Cash Position, Rolling Cash Forecast, Aging Report, ARC Report, Overpayments
- **Organization**: Profile, Settings, User management
- **Masterlist**: Customers, Projects, Service Items, Vendors

## Featured Modules
- **Inflows**: This module tracks all incoming cash, including sales orders, job orders, invoices, acknowledgment receipts, and other forms of income. It ensures that all revenue streams are accurately recorded and managed.
- **Outflows**: It manages all cash expenditures such as budget allocations, cash advances for projects, payment requests, and vouchers, providing a detailed overview of where the organization's money is being spent.
- **Banking**: This component is responsible for managing bank accounts, including the monitoring of balances and all bank-related transactions, ensuring that all banking activities are accurately tracked.
- **Fund Management**: Focuses on the oversight of custodians and fund accounts, tracking all fund-related transactions to ensure proper management of allocated funds.
- **Reports**: Offers comprehensive reporting tools that include cash position reports, rolling cash forecasts, aging reports, ARC reports, and overpayment tracking, providing valuable insights into the financial health and cash flow trends of the organization.
- **Organization**: Allows for the customization of the organization's profile and settings, and includes user management features to control access and permissions within the system.
- **Masterlist**: Maintains a central repository of all customers, projects, service items, and vendors, facilitating efficient data management and retrieval.

## Running the APP
- composer install
- php artisan key:generate
- php artisan storage:link
- php artisan migrate:fresh --seed

  **Notes**: Make sure to add values to env settings for SFTP Server, PrimeCC, Email Credentials, DB Credentials

## Running Module Seeder
**Notes**: Run this seeders seperately as they may take time to seed.

Add SEEDER_ORGANIZATION in the .env file this serve as the argument for the `InflowSeeder` and `OutflowSeeder` class
In Terminal.

```bash
SEEDER_ORGANIZATION=<id of Organization> php artisan db:seed --class=InflowSeeder
```

## Running Tests

To run tests, run the following command
If using NPM
```bash
  npx cypress run
```
Or if using yarn:
```bash
  yarn cypress run
```

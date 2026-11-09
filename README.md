![Maxima logo](https://res.cloudinary.com/dtrlg0rzc/image/upload/c_pad,b_auto:predominant,fl_preserve_transparency/v1710147508/Maxima/Branding/Final_Logo-1_aeugyt.jpg?_s=public-apps)

# Maxima

Maxima is DeepOffice Inc.'s cash-flow and financial operations platform. It brings transaction workflows, accounting, banking, fund management, and financial reporting together in one application.

## What Maxima includes

- **Cash inflows:** Sales and job orders, sales/service/progress billing invoices, acknowledgment receipts, and other inflows.
- **Cash outflows:** Budget allocations, payment requests, cash and project advances, and payment vouchers.
- **Accounting:** Chart of accounts, journal entries and journals, general ledger summaries, and trial balances.
- **Banking and funds:** Bank accounts and transactions, custodians, fund accounts, and fund transactions.
- **Reports:** Cash position, rolling cash forecast, aging, ARC, overpayments, scenario analysis, sales, expense, collections, and payment reports.
- **Organization and master data:** Organization settings, users and permissions, projects, customers, vendors, and service/product items.

The application also supports approval and audit workflows across financial operations.

## Technology

- PHP 8.2+
- Laravel 11
- MySQL (primary application database)
- Redis for cache, sessions, and queues in the example configuration
- Node.js and npm for frontend assets
- Pest/PHPUnit and Cypress for tests

## Local development

### Prerequisites

Install PHP 8.2 or newer, Composer, Node.js/npm, and MySQL. The example environment also configures Redis. If you do not have Redis locally, configure the cache, session, and queue drivers in `.env` to use services available in your environment.

#### PrimeCC is required

Maxima depends on [PrimeCC](https://github.com/syvtec/primecc) as its central user and organization system; it is not an optional integration. Maxima authenticates against PrimeCC users and reads PrimeCC invitations, organizations, organization memberships, and roles/permissions. Before using Maxima, make sure:

- A PrimeCC instance is installed, migrated, and reachable from the Maxima environment.
- Maxima is configured as an application in PrimeCC and enabled for each organization that will use it.
- The target organizations and their users exist in PrimeCC, and each user is associated with the appropriate organization and has the required access.
- The PrimeCC database credentials provided to Maxima have access to the PrimeCC schema.

Configure both the PrimeCC web URL and its database connection in Maxima's `.env`. The example variable names are:

```dotenv
PRIMECC_URL=https://primecc.example.com

DB_CONNECTION_2=mysql2
DB_HOST_2=127.0.0.1
DB_PORT_2=3306
DB_DATABASE_2=primecc
DB_USERNAME_2=your_primecc_database_user
DB_PASSWORD_2=your_primecc_database_password
```

`PRIMECC_URL` must point to the PrimeCC instance for the same environment as Maxima. `DB_HOST_2` and the other `DB_*_2` settings must connect to that instance's PrimeCC database, not Maxima's own database. For local development, use a local PrimeCC instance or a development database and URL provided by your team. For staging or production, use the matching shared PrimeCC environment and its authorized credentials. Do not point a local or test Maxima instance at a production PrimeCC database.

PrimeCC owns its own installation, migrations, seeders, application registration, organizations, users, roles, and permissions. Complete those steps in PrimeCC itself; Maxima's migrations and seeders do not initialize PrimeCC. For PrimeCC installation instructions, follow the [PrimeCC repository README](https://github.com/syvtec/primecc#readme).

The separate `DB_CONNECTION_3` settings in `.env.example` are for optional database-backed monitoring (queue monitor/Telescope); they do not replace the required PrimeCC `mysql2` connection.

### Setup

From the project directory:

```bash
cp .env.example .env
composer install
```

Update `.env` with your local application URL and primary Maxima database credentials, then configure the required PrimeCC URL and `DB_*_2` connection as described above. Configure Redis and any required mail, SFTP, or file-storage credentials for the features you need. Do not commit credentials.

Then initialize the application:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm ci
```

The default local environment seeds the application modules, roles, permissions, and sample data. Review your database connection before running migrations or seeders; do not run destructive commands such as `migrate:fresh` against a database containing data you need.

Start the Laravel application and frontend asset watcher in separate terminals:

```bash
php artisan serve
```

```bash
npm run dev
```

The application is available at the URL printed by `php artisan serve`. To build frontend assets for production instead, run:

```bash
npm run build
```

## Tests

Run the PHP unit and feature test suites with:

```bash
php artisan test
```

Run the Cypress end-to-end tests with:

```bash
npx cypress run
```

Tests use the testing environment and database settings in `phpunit.xml` and `.env.testing`. Use a dedicated test database, never a production database.

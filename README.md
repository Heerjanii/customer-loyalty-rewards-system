# Customer Loyalty Rewards System (LOYALBOX)

A PHP/MySQL customer loyalty web application. Customers can register, sign in, verify one-time product codes, earn points, browse rewards and request redemptions. Administrators can manage rewards, generate product codes, review customers and process redemptions.

## Technology stack
- PHP 7.0 or later (compatible syntax for older WAMP installations)
- MySQL or MariaDB with InnoDB
- PDO with prepared statements
- HTML, CSS and vanilla JavaScript

## Run locally with WAMP (Windows)

1. Install and start **WampServer**. Wait until its tray icon is green.
2. Extract this ZIP. Copy the `Customer_Loyalty_Rewards_System` folder into WAMP's `www` directory. The expected application path is:
   `C:\wamp64\www\Customer_Loyalty_Rewards_System\LOYALBOX`
   (If WAMP is installed in another location, use its `www` folder.)
3. In the application folder, copy `.env.example` and name the copy `.env`. For a typical local WAMP setup, use:
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_NAME=loyalbox`
   - `DB_USER=root`
   - `DB_PASS=` (leave blank only if your local MySQL root account has no password)
4. Open `http://localhost/phpmyadmin/`.
5. Select **Import**, choose `database/schema.sql` from the application folder, and click **Import/Go**. The SQL file creates the `loyalbox` database and tables.
6. Open the app at `http://localhost/Customer_Loyalty_Rewards_System/LOYALBOX/`.
   The application detects its subfolder URL automatically; no manual `BASE_URL` edit is needed.

### Create the first local administrator

1. While WAMP is running and the database has been imported, visit:
   `http://localhost/Customer_Loyalty_Rewards_System/LOYALBOX/database/create_admin.php`
2. Temporary local credentials:
   - Email: `admin@loyalbox.local`
   - Password: `ChangeMe123!`
3. Sign in and use the admin pages to generate codes and manage rewards.
4. **Immediately delete `database/create_admin.php` after the admin account has been created.** It is a local bootstrap helper and must never remain accessible on a public server.

The current academic-demo build does not include a password-change screen. Do not deploy the sample administrator credentials to a public server. Add a secure password-change/reset flow and change the bootstrap approach before public deployment.

## Customer demo

1. Open **Create account** and register a customer.
2. Sign in and open the dashboard.
3. Sign in as administrator in a separate browser session, open **Product codes**, and generate one or more codes.
4. Copy a generated code immediately (the application stores only its SHA-256 hash).
5. Sign in as the customer, enter the code on the dashboard and verify that points are credited once.
6. Open **Rewards** and request a reward when the customer has enough points.
7. As administrator, open **Redemptions** to fulfil or cancel the request. Cancellation refunds the points.

## Important files
- `database/schema.sql` — database and sample rewards
- `config/config.php` — application configuration, database connection and shared helpers
- `.env.example` — placeholder configuration template; copy it to `.env` locally
- `tests/MANUAL_TEST_PLAN.md` — manual verification checklist
- `ASSUMPTIONS.md` — decisions made where requirements were unspecified
- `ARCHITECTURE.md` — architecture, data model and diagram
- `AI_LOG.md` — AI assistance log (complete with actual interaction/error examples from your development process)

## Tests
A manual test plan is included in `tests/MANUAL_TEST_PLAN.md`. The checklist is not a claim that tests have already passed. Execute each test on your WAMP setup and record the actual result and any issue found before submission.

## Security and production limitations
- Never commit `.env`, database passwords or real customer data. Commit `.env.example` only.
- The bootstrap admin helper must be deleted immediately after local setup.
- The sample admin password is for local demonstration only.
- Before public deployment, add password change/reset, rate limiting, email verification, HTTPS, secure cookie settings, security headers, production error logging and operational backups.
- Test with your actual WAMP PHP/MySQL versions before the live demo.

## Deployment
No public deployment URL is included in this package. Add one here only after deploying and verifying the application on a public host.

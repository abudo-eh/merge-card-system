# HSN Philippines Buyer Card System

A PHP/MySQL application for HSN Philippines to manage buyer accounts and purchase records. Buyers sign in with their buyer ID and password to review the information associated with their account.

## Requirements

- XAMPP with PHP 8.1+ and PDO MySQL enabled
- MySQL/MariaDB

## Run locally with XAMPP

1. Copy this folder into `C:\xampp\htdocs\cards_system` if it is not already there.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, select **Import**, choose this project's `database.sql`, and run the import. The script creates the `cards_system` database and its tables.
4. Open `http://localhost/cards_system/`.

For an existing installation, run `migrations/005_buyer_email.sql`, `migrations/006_buyer_name_parts.sql`, `migrations/007_audit_log.sql`, `migrations/008_remove_audit_ip.sql`, and `migrations/009_audit_log_environment.sql` in phpMyAdmin before using the updated app. The name migration adds separate first-, middle-, and last-name fields. Existing full names remain intact; editing and saving a buyer populates those separate fields.

The app defaults to MySQL at `127.0.0.1`, database `cards_system`, user `root`, and an empty password, which matches a typical local XAMPP installation. For another setup, define `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` in the PHP/Apache environment. Set `APP_ENV` to a label such as `Development`, `Staging`, or `Production` to record the environment on each audit event; unset values appear as “Not configured.”

## Use

- **Seller:** Register a buyer and purchase together using the buyer's required first and last names, optional middle name, required email address and mobile number, customer type, temporary password, device type, model, and serial number. The generated buyer ID is shown on the form to share with the buyer. The buyer account and card are saved as one transaction.
- **Buyer self-registration:** Choose **Create a buyer account** on the sign-in page, select the store, provide required first and last names, optional middle name, required email address and mobile number, and password. The generated buyer ID is shown on the form and dashboard. Self-registered accounts start as regular customers. The seller can record a purchase from the buyer's detail page.
- **Buyer:** Sign in with the buyer ID and password created during self-registration or supplied by the seller. The dashboard displays the buyer's details and purchases. The Card Verification tab shows membership status and expiration, registered devices, and a serial-number check that confirms purchase details linked to the buyer's account.
- **Seller dashboard:** Use the Overview, Buyers, and Audit log navigation. The overview includes purchase totals, a six-month purchase trend, customer-level distribution, and side-by-side top-five buyer and device-type rankings. The buyer list provides separate view, edit, and confirmed delete actions. The audit log records sign-ins, sign-outs, buyer registrations and verifications, and seller changes to buyer accounts and device cards.
- **Purchases:** Registering a buyer from the seller form automatically creates their first buyer card. From a buyer's detail page, the seller can record another purchase. Each purchase records its device type, model, and serial number; existing cards can be viewed, edited, or deleted from that buyer's page.
- **Code layout:** Database, authentication, buyer/card operations, role pages, templates, and styles live in separate `includes`, role-specific PHP pages, `views`, and `assets` files. `index.php` is only the entry point.

Buyer IDs are generated automatically as six-character alphanumeric codes. Buyer email addresses are required and must be valid; buyer passwords must contain at least 10 characters. Enter mobile numbers as exactly 11 digits in `09XXXXXXXXX` format; they are stored in `+63` format. Mobile numbers can be updated by sellers but are not shown on buyer-facing screens or buyer details. Regular memberships do not expire; VIP memberships last two years and Premium VIP memberships last five years from assignment. Serial numbers must be unique.

# Hospital Management System

A PHP, MySQL, and Bootstrap application with patient, doctor, and administrator workspaces. This is a legacy learning project being improved incrementally.

## Features

- Patient registration, sign-in, appointment booking, and appointment history
- Doctor sign-in and appointment workspace
- Administrator workspace for managing doctors and reviewing patients, appointments, and contact messages
- MySQL/MariaDB persistence and PDF support through TCPDF

## Local setup

1. Install XAMPP (Apache, PHP, and MySQL/MariaDB) or an equivalent local PHP environment.
2. Clone this repository and place it under the web server document root, such as `htdocs`.
3. Create a local database named `myhmsdb` and import [`myhmsdb.sql`](myhmsdb.sql).
4. Open the project through the local web server, for example `http://localhost/Hospital_management_system/`.

The legacy application currently connects to a local MySQL database using the XAMPP-style `root` account. Keep it on an isolated development machine, and replace that configuration with a restricted database account before any network exposure.

## Existing database upgrade

For an existing `myhmsdb`, back it up first. Check for duplicate patient email addresses:

```sql
SELECT LOWER(email), COUNT(*)
FROM patreg
GROUP BY LOWER(email)
HAVING COUNT(*) > 1;
```

Resolve duplicates intentionally, then run [`migrations/001_password_hashes.sql`](migrations/001_password_hashes.sql) once before using the updated PHP files. The migration widens password columns, removes the redundant patient password-confirmation column, and adds a unique email index. Do not run it against a fresh import; `myhmsdb.sql` already has the updated schema.

## Security improvements

- Authentication lookups use prepared statements.
- New passwords are stored with PHP password hashing. Existing demo passwords are upgraded after a successful login.
- Password fields are not rendered in administrator lists or search results.
- Patient, doctor, and administrator workspaces check the session role; selected search and prescription routes are role restricted.
- Doctor account creation is limited to the administrator workspace.
- Appointment booking uses server-side doctor fees and prepared statements; a request must be accepted by its assigned doctor before it is treated as confirmed.
- Patient cancellations and doctor decisions use CSRF-protected POST requests with patient ownership or assigned-doctor checks.

This is a partial hardening pass, not a complete security review. Several legacy workflows still need authorization, input handling, and regression testing before this app should be used beyond an isolated demo environment.

## Demo data and privacy

`myhmsdb.sql` contains sample records and legacy demo credentials for local development. Treat them as public examples, change all passwords before exposing an instance, and never use real patient information in this project.

## Known follow-up work

- Add pagination to long lists
- Correct duplicate bill-receipt rows
- Expand prescription and payment details
- Add a safe administrator export feature

## Main files

- `index.php` — registration and sign-in page
- `admin-panel.php` — patient workspace
- `doctor-panel.php` — doctor workspace
- `admin-panel1.php` — administrator workspace
- `myhmsdb.sql` — local sample schema and data
- `migrations/` — database upgrades for existing installations

## Appointment workflow upgrade

For an existing database, back it up and run [`migrations/002_appointment_workflow.sql`](migrations/002_appointment_workflow.sql) once before deploying the updated appointment pages. Existing rows are mapped from their legacy status flags; new bookings begin in `REQUESTED`, and the assigned doctor can accept or decline them. The PHP code does not run migrations automatically.

Use only synthetic records in development. This project is not intended for clinical or production use.


# Neighbour Donation System

Neighbour Donation System is a PHP and MySQL based BCA project for managing useful item donations between donors and receivers. Donors can add items, receivers can request approved items, and admins can review donations and requests.

## Main Features

- Public homepage with responsive navigation, hero section, information sections, FAQ, legal links, help support, and footer.
- Donor registration and login.
- Receiver registration and login.
- Admin login from the `admin` database table.
- Donor dashboard with donation stats, add donation, view donation, and profile access.
- Receiver dashboard with approved item search, category filter, request flow, and request history.
- Admin dashboard with overall system stats.
- Admin donation management with approve/reject actions and rejection reason.
- Admin request management where approved receiver requests mark a donation as booked.
- Donor, receiver, and admin profile pages with optional password change.
- Receiver contact visibility after admin approves a request.
- Donation image upload support.
- Logout flow for all user types.

## Technology Stack

- PHP
- MySQL
- XAMPP
- HTML
- CSS
- JavaScript

## Local Setup

1. Start Apache from XAMPP Control Panel.
2. Start MySQL from XAMPP Control Panel.
3. If MySQL does not stay running, use:

   ```text
   C:\xampp\mysql_start.bat
   ```

   Keep the MySQL console window open while testing.

4. Open the project in browser:

   ```text
   http://localhost/NDS/
   ```

5. Open phpMyAdmin:

   ```text
   http://localhost/phpmyadmin/
   ```

## Database

Database name:

```text
nds_db
```

Current required tables:

- `admin`
- `donor`
- `receiver`
- `donation`
- `request`

Default admin account:

```text
Email: demo.admin@nds.local
Password: admin123
```
Final database export file:

```text
database/nds_db_final.sql
```

Use this SQL file to restore the project database in phpMyAdmin when needed.

## Important URLs

```text
Homepage:        http://localhost/NDS/index.php
User Login:      http://localhost/NDS/login.php
User Register:   http://localhost/NDS/register.php
Admin Login:     http://localhost/NDS/admin/admin_login.php
Terms:           http://localhost/NDS/terms.php
Privacy Policy:  http://localhost/NDS/privacy.php
Help Support:    http://localhost/NDS/help-support.php
```

## Notes

- The receiver dashboard file is currently named `reciever_dashboard.php`. Keep this filename unless all links and redirects are updated together.
- Uploaded donation images are stored in `assets/uploads/donations/`.
- Page styling is organized in `assets/css/`.
- Page JavaScript is organized in `assets/js/`.
- Shared public header/footer files are stored in `includes/`.
- The project uses the `Lato` font for a clean and readable UI.



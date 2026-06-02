# Project Structure

This file explains the purpose of each active folder and file in the Neighbour Donation System project.

## Root Files

| File | Purpose |
| --- | --- |
| `index.php` | Public homepage with responsive header, hero, sections, FAQ, and footer. |
| `login.php` | Login page for donor and receiver accounts. |
| `register.php` | Registration page for donor and receiver accounts. |
| `terms.php` | Terms and conditions page. |
| `privacy.php` | Privacy policy page. |
| `help-support.php` | Help and support page with contact and social details. |
| `README.md` | Setup notes, project features, and important URLs. |
| `PROJECT_STRUCTURE.md` | Developer-style map of the project files. |

## `admin/`

| File | Purpose |
| --- | --- |
| `admin_login.php` | Admin login page using the `admin` table. |
| `dashboard.php` | Admin dashboard with system statistics and quick links. |
| `manage_donation.php` | Admin page for reviewing, approving, rejecting, and viewing donation status. |
| `manage_requests.php` | Admin page for receiver requests. Approving a request books the donation. |
| `manage_users.php` | Admin page for donor and receiver account management. |
| `profile.php` | Admin profile page with optional password update. |

## `assets/`

| Path | Purpose |
| --- | --- |
| `assets/css/` | External CSS files for homepage, auth pages, dashboards, admin pages, legal pages, and profile pages. |
| `assets/images/` | Static project images such as logo and homepage hero image. |
| `assets/js/` | External JavaScript files for header menu, homepage FAQ, and donation interactions. |
| `assets/uploads/donations/` | Uploaded donation item images. |

## `auth/`

| File | Purpose |
| --- | --- |
| `logout.php` | Destroys the current session and redirects to homepage. |

## `config/`

| File | Purpose |
| --- | --- |
| `db.php` | MySQL database connection file. |

## `includes/`

| File | Purpose |
| --- | --- |
| `header.php` | Shared public header/navigation include. |
| `footer.php` | Shared footer include with quick links, legal links, admin login, and social links. |

## `modules/donations/`

| File | Purpose |
| --- | --- |
| `add_donation.php` | Donor page for adding a donation with image upload. |
| `delete_donation.php` | Deletes donor-owned donation records when allowed. |
| `view_donation.php` | Donor page for viewing submitted donations and statuses. |

## `modules/request/`

| File | Purpose |
| --- | --- |
| `send_request.php` | Receiver action file for sending donation requests. |

## `pages/`

| File | Purpose |
| --- | --- |
| `donor_dashboard.php` | Donor dashboard with donation stats and shortcuts. |
| `profile.php` | Shared donor/receiver profile page with role protection. |
| `reciever_dashboard.php` | Receiver dashboard with approved donations, search, filters, and request history. |

## Final Cleanup

Development-only files and temporary QA records have been removed. The active project files above are the files needed for running and submitting the project.
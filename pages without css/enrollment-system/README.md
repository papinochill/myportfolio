# Enrollment Information System

A basic create / list / view / edit / delete system for the **Web Systems and Technologies** midterm
use-case examination (Cotabato State University, AY 2026-2027, First Semester).

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.
(Tested layout: XAMPP / phpMyAdmin with PHP 7.4 or newer.)

## Technology
- **PHP** (PDO, prepared statements) for all pages: `config.php`, `index.php`, `create.php`, `view.php`, `edit.php`, `delete.php`
- **HTML** (plain, no CSS or JavaScript required) inside the PHP pages
- **MySQL** schema and sample data in `database.sql`

## Database
Database name: `enrollment_db`
Main table: `enrollments`

## Setup
1. Place the project folder (`enrollment-system`) in the local web server's document root (for XAMPP: `C:\xampp\htdocs\`).
2. Import `database.sql` (phpMyAdmin > Import tab, or `mysql -u root < database.sql`). The file creates `enrollment_db`, the `enrollments` table, and three fictional sample records. Re-importing resets the table to those three records.
3. Set local credentials and the database name in `config.php`. The file is preconfigured with the XAMPP defaults (`root` and an empty password); replace them with the credentials supplied by your instructor if they differ. `$dbName` is already `'enrollment_db'`.
4. Open the local URL below.

## Local URL
http://localhost/enrollment-system/index.php

## Features
Create, list, view, edit, delete (with a POST confirmation page), and the case-specific validation below.

## Case Rules (enforced in PHP on both create and edit)
- All five fields are required (blank or spaces-only values are rejected).
- `status` is chosen from a dropdown and PHP also checks it against the only two allowed values: `Enrolled` and `Dropped`.
- Dropping an enrollment only changes the status; the row and its ID are kept.

Other behavior (shared guide): every submitted value uses a prepared statement, saved text is escaped with
`htmlspecialchars`, changes use POST, and a missing, invalid, or nonexistent ID shows **Record not found** with a Back link.
An empty table shows **No records found.**

## Check Your Solution
1. Create the sample enrollment and confirm all fields appear on its detail page.
2. Change the status to Dropped. Confirm the row remains in the list with the new status.
3. Submit an empty course name or a status other than the two allowed values. Confirm PHP rejects it.
4. Delete a mistaken enrollment after confirmation. Confirm other enrollments remain.

> Tip: the forms also use HTML attributes (`required`, `min`, `step`, dropdowns) to help users. To prove that
> PHP itself rejects bad data, open the browser developer tools and remove those attributes (or add `novalidate`
> to the `<form>`) before submitting an invalid value.

## Files
| File | Language | Purpose |
| --- | --- | --- |
| `config.php` | PHP | Database settings and the PDO connection `$pdo` |
| `index.php` | PHP + HTML | List records with Add New / View / Edit / Delete links |
| `create.php` | PHP + HTML | Empty form on GET; validate and INSERT on POST |
| `view.php` | PHP + HTML | Show all fields of one record |
| `edit.php` | PHP + HTML | Filled form on GET; validate and UPDATE on POST |
| `delete.php` | PHP + HTML | Confirmation on GET; DELETE only after POST |
| `database.sql` | SQL (MySQL) | Create database/table and insert sample records |
| `README.md` | Markdown | Setup instructions |

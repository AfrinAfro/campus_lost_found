# Campus Lost & Found System

Simple DBMS Lab mini-project using HTML, CSS, PHP, MySQL, and XAMPP.

## Modules
1. Lost Item Management: add, view, edit, delete.
2. Found Item Management: add, view, edit, delete, change availability status.
3. Claim Management: submit claims and update claim status.

## Setup
1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the `campus_lost_found` folder into `C:\xampp\htdocs\`.
4. Open `http://localhost/phpmyadmin`.
5. Choose Import and import `database.sql`.
6. Visit `http://localhost/campus_lost_found/`.

Default XAMPP database settings are in `db.php` (`root`, blank password). Change them if your local MySQL setup is different.

## Notes
- This is a basic lab/demo application, not a production-ready public website.
- There is no login or user authentication in this version.
- Claims are linked to found items with a foreign key.
- Only use fictional sample data during testing.

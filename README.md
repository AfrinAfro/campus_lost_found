# Campus Lost & Found System

DBMS Lab mini-project using HTML, CSS, PHP, and MySQL (XAMPP).

## Features
1. Lost item management: add, view, edit, and delete reports, with an optional item photo.
2. Found item management: add, view, edit, and delete found items, upload item photos, and mark items Available or Claimed.
3. Claim management: submit a claim for an available found item, attach an optional supporting/proof photo, and update claim status.
4. Item photos appear in responsive cards. Clicking a claim proof thumbnail opens the full image.

## Photo upload rules
- Supported formats: JPG/JPEG, PNG, and WebP.
- Maximum file size: 5 MB per image.
- Images are stored in the project's `uploads/` folder with generated filenames.
- The `uploads/.htaccess` file disables directory listing and blocks PHP-like files from being served there (Apache).

## Setup in XAMPP
1. Extract the `campus_lost_found` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import the included `database.sql` file. It creates the database and all tables with photo columns.
5. Make sure the `uploads` folder exists and is writable by Apache. It is included in this ZIP; PHP can also create it if missing.
6. Visit `http://localhost/campus_lost_found/`.

Default database settings are in `db.php` (`root`, blank password). Change them if your local MySQL configuration differs.

## If you already imported the older database
Importing the new SQL file does not add columns to existing tables. Run these statements once in phpMyAdmin's SQL tab:

```sql
USE campus_lost_found;
ALTER TABLE lost_items ADD COLUMN image_path VARCHAR(255) NULL;
ALTER TABLE found_items ADD COLUMN image_path VARCHAR(255) NULL;
ALTER TABLE claims ADD COLUMN image_path VARCHAR(255) NULL;
```

Do not run those ALTER statements if the columns already exist.

## Claim workflow
1. Open Found Items and select **Claim this item** on an available item (or open Claims directly).
2. Enter your name, contact, and an explanation of why the item belongs to you. A supporting photo is optional.
3. The claim starts as Pending. Review the claim and its proof photo on the Claims page, then update its status.
4. Approving a claim marks the found item as Claimed and rejects other pending claims for that item.

## Important notes
- This is a basic lab/demo application, not a production-ready public website.
- There is no login, role-based access, CSRF protection, or automatic ownership verification in this version. Anyone who can access the app can currently manage records and claim statuses. Add authentication and authorization before deploying publicly.
- Do not upload sensitive documents or personal information as proof photos. Verify ownership manually before approving claims.

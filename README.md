# Parking Permit Information System

Basic HTML, PHP, MySQL, and PDO CRUD application.

## Setup
1. Copy `parking-permit-system` into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin/`.
4. Use the Import tab to import `database.sql`. It creates `parking_permit_db`, the `permits` table, and three fictional sample records.
5. Set the MySQL username and password in `config.php` to the credentials supplied by your instructor. Defaults are `root` and a blank password.
6. Open `http://localhost/parking-permit-system/index.php`.

## Validation
Dates must be real YYYY-MM-DD calendar dates. The end date must be later than the start date. Both rules are checked in PHP on create and edit.

All changes use POST and prepared statements. Saved values are escaped before display.

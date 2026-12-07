# La' Reginas Place — Hotel Booking & Management System

A PHP + MySQL web application for La' Reginas Place, a beach resort. Guests browse rooms and book online; staff manage rooms, add-ons, walk-in and online bookings, invoices and sales reports from an admin panel.

## Features

### Guest portal (`client/`)
- Sign up and log in
- Browse available rooms and add-on items with prices
- **Online booking** — choose a room, dates and number of guests, then pay by **Full Payment** or **Reservation** (50% down) via GCash and enter the payment reference number
- Booking history, help page, and resort terms & policies

### Admin panel
- **Rooms** — add, edit and retire rooms with photos, category, price and capacity; availability status (`Available` / `Occupied`)
- **Add-ons** — manage extra items (food, drinks, etc.) and add them to a room's bill
- **Walk-in bookings** entered by staff
- **Pending bookings** — review online bookings and confirm them (booking becomes `Confirmed`, room becomes `Occupied`) or remove them
- **Bookings, history and customer records**
- **Statement of account** — printable invoice with room charges, add-ons, payments made and 12% VAT
- **Sales report** — confirmed and checked-out bookings within a date range

## Tech stack

PHP 8 (mysqli), MySQL / MariaDB, Bootstrap, jQuery, SweetAlert2. PHPMailer is bundled through Composer for email notifications but is not enabled in this version.

## Running locally (XAMPP)

1. Clone the repository into `C:\xampp\htdocs\`.
2. In phpMyAdmin, create a database named `regina_db` and import `database/regina_db.sql`.
3. If your MySQL login is not `root` with no password, update `db/config.php` and `client/db/config.php`.
4. Open `http://localhost/lareginas-hotel-management-system/login.php`.

**Demo accounts** (from the sample data — change them before any real use):

| Role | Username | Password |
| --- | --- | --- |
| Admin | `demo_admin` | `DemoAdmin123` |
| Guest | `demo_client` | `DemoClient123` |

Create your own admin account from the project folder:

```bash
php tools/create_admin.php <username>
```

Upgrading a database created from an older version of the dump? Run `database/migrations/001_secure_auth.sql` once. Existing plain-text passwords are converted to hashes automatically the next time each user logs in.

## Project structure

```
client/                  Guest portal (rooms, add-ons, online booking, history)
process/                 AJAX endpoints (cart, prices, room data, access checks)
db/                      Database connection and CRUD helper class
database/regina_db.sql   Schema and sample data
database/migrations/     Upgrade scripts for existing databases
tools/create_admin.php   Command-line admin account creation
uploads/                 Room and add-on images (script execution blocked)
*.php (root)             Admin pages: rooms, add-ons, bookings, reports, invoice
```

## Security

- Every query that uses request or session values is a **prepared statement**, mostly through a small helper class (`db/db.php`); table and column names are checked against a strict pattern.
- Passwords are stored with `password_hash()` and checked with `password_verify()`.
- Admin pages require an account with the `admin` role; there are no hard-coded logins.
- AJAX endpoints check the login and role, and escape the data they return.
- Image uploads accept only real JPEG, PNG, GIF or WebP files (checked by content, max 5 MB), saved under random names.
- The session ID is regenerated on login, and `uploads/` cannot run scripts.

## Author

**Jim Tresballes** — [GitHub](https://github.com/jimtresballes0506)

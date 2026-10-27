# Aurum Motors — Full-stack PHP + MySQL portfolio project

Luxury car showroom concept, built with HTML, CSS, vanilla JavaScript, PHP 8+, PDO, and MySQL/MariaDB.

## Included
- `index.php`, `inventory.php`, `about.php`, `contact.php`
- `car.php` dynamic vehicle details
- `submit-contact.php` validates and stores contact enquiries in MySQL
- `admin/` protected dashboard, inquiry status updates, vehicle add/hide, admin account setup
- `database.sql` creates schema and seeds six fictional cars
- `includes/config.php` and `includes/db.php` for DB configuration
- `includes/site.php` for the showroom name, contact email/phone, address, and EGP price formatting
- Responsive CSS and browser JS

## Run on Windows with XAMPP
1. Install/start XAMPP and start **Apache** and **MySQL**.
2. Copy the whole `aurum-motors-fullstack` folder into `C:\\xampp\\htdocs\\`.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql` using the **Import** tab. This creates the `aurum_motors` database and sample cars.
5. Check `includes/config.php`. Default XAMPP settings are host `127.0.0.1`, database `aurum_motors`, user `root`, empty password. If your MySQL root account has a password, update `DB_PASS`.
6. Visit `http://localhost/aurum-motors-fullstack/index.php`.
7. Create the first admin at `http://localhost/aurum-motors-fullstack/admin/create-admin.php`. Use a unique username and a password with at least 12 characters.
8. After successfully creating the admin, **delete `admin/create-admin.php`** from the folder.
9. Sign in at `http://localhost/aurum-motors-fullstack/admin/login.php`.

## Backend behavior
- The inventory and homepage featured cars read from the database.
- Vehicle detail pages use `car.php?id=...`.
- Contact form submissions are validated server-side and inserted into `inquiries`.
- The dashboard lists inquiries and lets you change their status.
- Inventory admin can add vehicles and hide listings (soft-hide; does not permanently delete them).
- Prepared statements, HTML escaping, password hashing, session ID rotation, and CSRF tokens are used in the admin flow.

## Current portfolio configuration
- Language: English.
- Currency: EGP.
- Purpose: portfolio demonstration; sample vehicle details and prices are illustrative; the EGP values are portfolio placeholders, not market quotes.
- Contact settings: `includes/site.php`. Keep real contact details only if you want them public in the portfolio.

## Before public hosting
- Set a strong database username/password and update `includes/config.php`.
- Replace `APP_SECRET` with a long random secret (reserved for future extensions).
- Use HTTPS and configure secure cookies / PHP production error handling.
- Remove `admin/create-admin.php` after initial admin creation.
- The public contact details are configured in `includes/site.php` (email: samaressamelsayed@gmail.com, phone: +20 1200247293, location: Cairo, Egypt). Sample vehicle prices are fictional EGP portfolio values, not verified market prices. No social-media URLs or WhatsApp number were provided, so no fake social links are displayed. The contact form saves enquiries to MySQL/admin dashboard but does not send email automatically.
- External Unsplash photos and Google Fonts need internet access.
- This package is ready to run locally but has **not** been deployed to a public hosting account. Public deployment requires a PHP/MySQL host and its database credentials.


## Signature visual update
The latest portfolio version includes a cinematic loading curtain, scroll progress indicator, staggered scroll reveals, animated metrics, subtle hero parallax, vehicle-card tilt on pointer devices, and reduced-motion accessibility support. These are front-end effects; PHP/MySQL functionality remains in place. External car photography and Google Fonts require an internet connection.


## Signature edition credits and motion
- Creator credit shown in the footer: **Designed & Developed by Samar Essam Abu El-Khair**.
- Motion details include the animated loading curtain, scroll progress indicator, reveal-on-scroll sections, hero parallax, 3D vehicle-card tilt, hover light sweeps, ambient gold aura, and subtle magnetic CTA movement.
- Motion effects respect the visitor’s reduced-motion accessibility preference.

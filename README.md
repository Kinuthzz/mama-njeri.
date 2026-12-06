# Mama Njeri’s Kitchen

A responsive one-page restaurant website made with HTML, CSS, JavaScript and PHP. Reservation requests are validated in the browser and on the server, then saved to MySQL. The project is arranged for a local XAMPP setup.

## Folders

- `html/` — semantic one-page restaurant site.
- `css/` — responsive styling and reduced-motion support.
- `javascript/` — mobile navigation, gallery, date constraints, form validation and submission.
- `php/` — database configuration/connection and reservation endpoint.
- `database/` — MySQL schema for reservations.
- `images/` — local food and restaurant photos; see [`images/SOURCES.md`](images/SOURCES.md).

The root `index.php` redirects into `html/index.html`, so Apache/XAMPP serves the site from the project directory.

## Run with XAMPP

1. Install XAMPP and copy or clone this repository into `C:\xampp\htdocs\Mama-Njeri-Kitchen` on Windows, or the equivalent `htdocs` folder on your system.
2. In the XAMPP Control Panel, start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin/`, choose **Import**, and import `database/schema.sql`. It creates the `mama_njeri_kitchen` database and `reservations` table.
4. The default local MySQL connection is `127.0.0.1`, database `mama_njeri_kitchen`, username `root`, and a blank password. If your local setup differs, copy `php/config.local.example.php` to `php/config.local.php` and edit the settings. `config.local.php` is ignored by Git.
5. Visit `http://localhost/Mama-Njeri-Kitchen/`.

Reservations are stored with status `pending`. A successful submission means the request was saved, not that the restaurant confirmed a table. The form has CSRF protection and a honeypot field; the endpoint validates every field again and uses a prepared statement. Keep XAMPP and its default database credentials on a trusted development machine only. Do not expose this development setup publicly without appropriate production security and credential changes.

## Customise before publishing

This is a design-ready sample brand because the supplied reference `index.html` was not present in the accessible project files. Update the restaurant name, confirmed address, phone/email, opening hours, menu and prices, offers, image choices and testimonial copy before using it for a real venue. The current testimonial copy is explicitly marked as sample content. The demo contact address uses the reserved `.example` domain and cannot receive mail.

Keep the reservation form field names and the matching database columns in sync if you change the form. Only collect information needed to handle table requests, and update the privacy statement if your data-handling practice changes.

## Local checks

PHP 8.1 or later with PDO MySQL enabled is recommended. Check syntax with:

```bash
php -l index.php
php -l php/config.php
php -l php/database.php
php -l php/reservations.php
```

The site’s static assets can be viewed in any browser, but the reservation request requires Apache/PHP and a running MySQL service. The project does not send email, charge a deposit or automatically confirm reservations.

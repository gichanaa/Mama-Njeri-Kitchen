# Mama Njeri's Kitchen

CPP 4101 restaurant website based on the supplied reference HTML. All restaurant details and testimonials are classroom examples. Reservations are requests, not confirmed bookings.

## Run on Ubuntu with XAMPP

1. Install XAMPP for Linux from https://www.apachefriends.org/download.html if not already installed.
2. Extract this folder. The photographs are already included. If they need to be downloaded again, In a terminal inside it, run `python3 images/download.py`. Check all seven JPEGs; see `images/README.md` if any download fails.
3. From the parent directory of this project, copy it with `sudo cp -r Mama-Njeri-Kitchen /opt/lampp/htdocs/`.
4. Start XAMPP using `sudo /opt/lampp/lampp start`. Check Apache and MySQL are running.
5. Open http://localhost/phpmyadmin/ and import `database/mama_njeri.sql` using the Import tab. The script creates the database and table.
6. Open http://localhost/Mama-Njeri-Kitchen/ in Chrome.
7. If your local database credentials differ, configure `php/connection.php` locally or set the environment variables DB_HOST, DB_PORT, DB_USER and DB_PASSWORD for Apache. Do not commit real credentials or customer data.

## Test before submission

- Verify all sections, navigation, all images and mobile layout at 375px.
- Submit using synthetic data, e.g. Test Guest, guest@example.com, 0712345678, a future date and 2 guests. A success message should include a reservation reference.
- In phpMyAdmin, select `mama_njeri` then `reservations` then Browse. Confirm the matching row exists.
- Try a past date, empty name, invalid email or 31 guests. Invalid requests must not create rows.
- Stop MySQL and attempt a valid request; it must show an error, not success. Restart MySQL afterwards.

## Repository

Create a public repository named `Mama-Njeri-Kitchen` and upload the full project folder contents (not a zip and not a database export containing personal records). GitHub Pages cannot run PHP; use XAMPP for the full application. Submit the repository URL.

## Scope

The original reference layout, menu, colours and sections are retained. CSS and JavaScript are external; PHP uses prepared statements and validates inputs before inserting a row. This is a local classroom project, not a production restaurant booking service. All seven photographs are included. Reservation submission and database persistence were tested successfully using XAMPP 8.2.12 on Ubuntu.

## Local test environment

- Ubuntu 24.04 LTS
- XAMPP 8.2.12
- Apache: http://127.0.0.1:8080/
- MySQL/MariaDB port: 3306
- Database: mama_njeri

Apache was configured to use port 8080 because
another web server occupied port 80.

Successful reservation submission and database
persistence were verified on 1 December 2026.
Mobile layout was tested at a viewport width of 400px.

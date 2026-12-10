# Bahirdar Bus Reservation

A PHP 8.1+ and MySQL application for searching routes, reserving bus seats, confirming bookings, and administering schedules.

## Run locally with XAMPP

1. Copy the project folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin and import `database\bus_reservation.sql`.
4. If needed, set database credentials in `config\database.php` or through `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` environment variables.
5. Visit `http://localhost/bahirdar-bus-reservation/`.
6. Register a user, then promote that account to administrator in phpMyAdmin:
   `UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';`
7. Sign out and sign in again to load the administrator role.

The sample data provides route, bus, and daily schedule records. Schedules repeat on the selected travel date; administrators can add buses, routes, and schedules through the dashboard.

Checkout is a demonstration flow only: it does not connect to a payment provider or collect card details. A confirmed booking can use the demo confirmation option or cash-at-station option. Pending bookings hold their seat until confirmed or cancelled.

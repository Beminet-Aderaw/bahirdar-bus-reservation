<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

$pages = [
    'home' => ['pages/home.php', false],
    'routes' => ['pages/routes.php', false],
    'buses' => ['pages/buses.php', false],
    'booking' => ['pages/booking.php', false],
    'seats' => ['pages/seats.php', false],
    'payment' => ['pages/payment.php', false],
    'confirmation' => ['pages/confirmation.php', false],
    'my_reservations' => ['pages/my_reservations.php', true],
    'admin/dashboard' => ['admin/dashboard.php', true],
    'admin/manage_buses' => ['admin/manage_buses.php', true],
    'admin/manage_routes' => ['admin/manage_routes.php', true],
    'admin/manage_bookings' => ['admin/manage_bookings.php', true],
    'admin/manage_users' => ['admin/manage_users.php', true],
    'admin/reports' => ['admin/reports.php', true],
];

$requestedPage = (string) ($_GET['page'] ?? 'home');
if (!isset($pages[$requestedPage])) {
    http_response_code(404);
    $requestedPage = 'home';
    flash('error', 'The page you requested could not be found.');
}

[$pageFile, $adminOnly] = $pages[$requestedPage];
if ($adminOnly && str_starts_with($requestedPage, 'admin/')) {
    require_admin();
} elseif ($adminOnly) {
    require_login();
}

define('APP_BOOTSTRAPPED', true);
require __DIR__ . '/includes/header.php';
require __DIR__ . '/' . $pageFile;
require __DIR__ . '/includes/footer.php';

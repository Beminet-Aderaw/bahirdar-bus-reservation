<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
verify_csrf();
$code = trim((string) ($_POST['booking_code'] ?? ''));
$cancel = $pdo->prepare(
    'UPDATE reservations SET status = "cancelled"
     WHERE booking_code = ? AND user_id = ? AND status IN ("pending", "confirmed") AND travel_date >= CURRENT_DATE()'
);
$cancel->execute([$code, current_user()['id']]);
if ($cancel->rowCount() === 1) {
    flash('success', 'Your reservation has been cancelled.');
} else {
    flash('error', 'This reservation could not be cancelled.');
}
redirect('index.php?page=my_reservations');

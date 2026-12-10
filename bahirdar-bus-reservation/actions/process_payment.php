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
$method = (string) ($_POST['payment_method'] ?? '');
if (!in_array($method, ['demo', 'cash'], true)) {
    flash('error', 'Choose one of the available payment options.');
    redirect('index.php?page=my_reservations');
}

$pdo->beginTransaction();
$query = $pdo->prepare('SELECT id, status, travel_date FROM reservations WHERE booking_code = ? AND user_id = ? FOR UPDATE');
$query->execute([$code, current_user()['id']]);
$reservation = $query->fetch();
if (!$reservation || $reservation['status'] !== 'pending') {
    $pdo->rollBack();
    flash('error', 'This reservation is no longer available for confirmation.');
    redirect('index.php?page=my_reservations');
}
if ($reservation['travel_date'] < date('Y-m-d')) {
    $expire = $pdo->prepare('UPDATE reservations SET status = "cancelled" WHERE id = ?');
    $expire->execute([$reservation['id']]);
    $pdo->commit();
    flash('error', 'The travel date has passed, so this reservation was cancelled.');
    redirect('index.php?page=my_reservations');
}
$update = $pdo->prepare('UPDATE reservations SET status = "confirmed", payment_method = ?, payment_reference = ? WHERE id = ?');
$update->execute([$method, $method === 'demo' ? 'DEMO-' . strtoupper(bin2hex(random_bytes(4))) : null, $reservation['id']]);
$pdo->commit();
flash('success', 'Your reservation has been confirmed.');
redirect('index.php?page=confirmation&code=' . rawurlencode($code));

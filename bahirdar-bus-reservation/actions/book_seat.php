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

$tripId = filter_var($_POST['trip_id'] ?? null, FILTER_VALIDATE_INT);
$seatNumber = filter_var($_POST['seat_number'] ?? null, FILTER_VALIDATE_INT);
$travelDate = (string) ($_POST['travel_date'] ?? '');
if (!$tripId || !$seatNumber || !valid_date($travelDate) || $travelDate < date('Y-m-d')) {
    flash('error', 'Choose a valid trip, date, and seat.');
    redirect('index.php?page=routes');
}

try {
    $pdo->beginTransaction();
    $tripQuery = $pdo->prepare(
        'SELECT t.id, t.fare, b.capacity
         FROM trips t JOIN buses b ON b.id = t.bus_id
         JOIN routes rt ON rt.id = t.route_id
         WHERE t.id = ? AND t.active = 1 AND b.active = 1 AND rt.active = 1
         FOR UPDATE'
    );
    $tripQuery->execute([$tripId]);
    $trip = $tripQuery->fetch();
    if (!$trip || $seatNumber > (int) $trip['capacity']) {
        throw new RuntimeException('This trip or seat is not available.');
    }

    $occupied = $pdo->prepare(
        'SELECT id FROM reservations
         WHERE trip_id = ? AND travel_date = ? AND seat_number = ?
         AND status IN ("pending", "confirmed") LIMIT 1'
    );
    $occupied->execute([$tripId, $travelDate, $seatNumber]);
    if ($occupied->fetch()) {
        throw new RuntimeException('That seat has just been taken. Please choose another one.');
    }

    $code = 'BD' . strtoupper(bin2hex(random_bytes(5)));
    $insert = $pdo->prepare(
        'INSERT INTO reservations (booking_code, user_id, trip_id, travel_date, seat_number, amount)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $insert->execute([$code, current_user()['id'], $tripId, $travelDate, $seatNumber, $trip['fare']]);
    $pdo->commit();
    redirect('index.php?page=payment&code=' . rawurlencode($code));
} catch (RuntimeException $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', $exception->getMessage());
    redirect('index.php?page=seats&trip_id=' . (int) $tripId . '&travel_date=' . rawurlencode($travelDate));
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $exception;
}

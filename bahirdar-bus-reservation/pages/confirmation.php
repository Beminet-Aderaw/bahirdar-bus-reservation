<?php
if (!defined('APP_BOOTSTRAPPED')) { http_response_code(404); exit; }
require_login();
$pageTitle = 'Booking confirmation';
$code = (string) ($_GET['code'] ?? '');
$query = $pdo->prepare(
    'SELECT r.*, t.departure_time, t.arrival_time, b.name AS bus_name, b.plate_number,
            rt.origin, rt.destination, u.name AS passenger
     FROM reservations r JOIN trips t ON t.id = r.trip_id
     JOIN buses b ON b.id = t.bus_id JOIN routes rt ON rt.id = t.route_id
     JOIN users u ON u.id = r.user_id
     WHERE r.booking_code = ? AND r.user_id = ?'
);
$query->execute([$code, current_user()['id']]);
$reservation = $query->fetch();
?>
<section class="page-heading"><p class="eyebrow">RESERVATION DETAILS</p><h1>Your booking</h1></section>
<?php if (!$reservation): ?>
    <div class="empty-state">Reservation not found. <a href="<?= e(url('index.php?page=my_reservations')) ?>">View my reservations</a>.</div>
<?php else: ?>
    <section class="confirmation-card">
        <span class="confirmation-check">✓</span>
        <p class="eyebrow"><?= $reservation['status'] === 'confirmed' ? 'BOOKING CONFIRMED' : e(strtoupper($reservation['status'])) ?></p>
        <h2><?= e($reservation['booking_code']) ?></h2>
        <p>Keep this booking code for your trip.</p>
        <dl class="details-grid">
            <div><dt>Passenger</dt><dd><?= e($reservation['passenger']) ?></dd></div>
            <div><dt>Route</dt><dd><?= e($reservation['origin'] . ' → ' . $reservation['destination']) ?></dd></div>
            <div><dt>Travel date</dt><dd><?= e(date('D, M j, Y', strtotime($reservation['travel_date']))) ?></dd></div>
            <div><dt>Departure</dt><dd><?= e(date('g:i A', strtotime($reservation['departure_time']))) ?></dd></div>
            <div><dt>Bus / seat</dt><dd><?= e($reservation['bus_name']) ?> · Seat <?= (int) $reservation['seat_number'] ?></dd></div>
            <div><dt>Amount</dt><dd><?= e(format_money($reservation['amount'])) ?></dd></div>
        </dl>
        <a class="button" href="<?= e(url('index.php?page=my_reservations')) ?>">My reservations</a>
    </section>
<?php endif; ?>

<?php
if (!defined('APP_BOOTSTRAPPED')) { http_response_code(404); exit; }
require_login();
$pageTitle = 'Confirm reservation';
$code = (string) ($_GET['code'] ?? '');
$query = $pdo->prepare(
    'SELECT r.*, t.departure_time, b.name AS bus_name, rt.origin, rt.destination
     FROM reservations r JOIN trips t ON t.id = r.trip_id
     JOIN buses b ON b.id = t.bus_id JOIN routes rt ON rt.id = t.route_id
     WHERE r.booking_code = ? AND r.user_id = ?'
);
$query->execute([$code, current_user()['id']]);
$reservation = $query->fetch();
?>
<section class="page-heading"><p class="eyebrow">CHECKOUT</p><h1>Confirm your reservation</h1></section>
<?php if (!$reservation): ?>
    <div class="empty-state">Reservation not found. <a href="<?= e(url('index.php?page=my_reservations')) ?>">View my reservations</a>.</div>
<?php elseif ($reservation['status'] !== 'pending'): ?>
    <div class="notice notice-success">This reservation is <?= e($reservation['status']) ?>. <a href="<?= e(url('index.php?page=confirmation&code=' . rawurlencode($code))) ?>">View details</a>.</div>
<?php else: ?>
    <div class="checkout-layout">
        <section class="booking-summary">
            <p class="eyebrow"><?= e($reservation['booking_code']) ?></p>
            <h2><?= e($reservation['origin']) ?> → <?= e($reservation['destination']) ?></h2>
            <p><?= e(date('l, F j, Y', strtotime($reservation['travel_date']))) ?> · Seat <?= (int) $reservation['seat_number'] ?></p>
            <p><?= e($reservation['bus_name']) ?> · <?= e(date('g:i A', strtotime($reservation['departure_time']))) ?></p>
            <div class="summary-price"><span>Total</span><strong><?= e(format_money($reservation['amount'])) ?></strong></div>
        </section>
        <form class="form-card" action="<?= e(url('actions/process_payment.php')) ?>" method="post">
            <h2>Payment method</h2>
            <p class="muted">Demo checkout only. No card details are collected or charged.</p>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="booking_code" value="<?= e($reservation['booking_code']) ?>">
            <label class="radio-row"><input type="radio" name="payment_method" value="demo" checked> Demo online confirmation</label>
            <label class="radio-row"><input type="radio" name="payment_method" value="cash"> Pay cash at the bus station</label>
            <button class="button button-wide" type="submit">Confirm booking</button>
        </form>
    </div>
<?php endif; ?>

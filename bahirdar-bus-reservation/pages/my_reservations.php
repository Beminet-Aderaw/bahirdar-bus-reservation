<?php
if (!defined('APP_BOOTSTRAPPED')) { http_response_code(404); exit; }
$pageTitle = 'My reservations';
$query = $pdo->prepare(
    'SELECT r.*, t.departure_time, b.name AS bus_name, rt.origin, rt.destination
     FROM reservations r JOIN trips t ON t.id = r.trip_id
     JOIN buses b ON b.id = t.bus_id JOIN routes rt ON rt.id = t.route_id
     WHERE r.user_id = ? ORDER BY r.created_at DESC'
);
$query->execute([current_user()['id']]);
$reservations = $query->fetchAll();
?>
<section class="page-heading"><p class="eyebrow">YOUR TRIPS</p><h1>My reservations</h1><p>View booking details or cancel a reservation.</p></section>
<div class="reservation-list">
    <?php foreach ($reservations as $reservation): ?>
        <article class="reservation-card">
            <div class="reservation-main">
                <div><span class="status status-<?= e($reservation['status']) ?>"><?= e(ucfirst($reservation['status'])) ?></span>
                    <h2><?= e($reservation['origin']) ?> <span class="route-arrow">→</span> <?= e($reservation['destination']) ?></h2>
                    <p><?= e(date('D, M j, Y', strtotime($reservation['travel_date']))) ?> · Seat <?= (int) $reservation['seat_number'] ?> · <?= e($reservation['bus_name']) ?></p>
                    <p class="muted">Booking code: <?= e($reservation['booking_code']) ?></p>
                </div>
                <strong><?= e(format_money($reservation['amount'])) ?></strong>
            </div>
            <div class="reservation-actions">
                <?php if ($reservation['status'] === 'pending'): ?>
                    <a class="button button-small" href="<?= e(url('index.php?page=payment&code=' . rawurlencode($reservation['booking_code']))) ?>">Complete checkout</a>
                <?php endif; ?>
                <a class="button button-small button-outline" href="<?= e(url('index.php?page=confirmation&code=' . rawurlencode($reservation['booking_code']))) ?>">Details</a>
                <?php if (in_array($reservation['status'], ['pending', 'confirmed'], true) && $reservation['travel_date'] >= date('Y-m-d')): ?>
                    <form action="<?= e(url('actions/cancel_booking.php')) ?>" method="post" data-confirm="Cancel this reservation?">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="booking_code" value="<?= e($reservation['booking_code']) ?>">
                        <button class="button button-small button-danger" type="submit">Cancel</button>
                    </form>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (!$reservations): ?><div class="empty-state">You have no reservations yet. <a href="<?= e(url('index.php?page=routes')) ?>">Find a bus</a>.</div><?php endif; ?>
</div>

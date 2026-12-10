<?php
if (!defined('APP_BOOTSTRAPPED')) { http_response_code(404); exit; }
$pageTitle = 'Review your trip';
$tripId = filter_input(INPUT_GET, 'trip_id', FILTER_VALIDATE_INT);
$travelDate = (string) ($_GET['travel_date'] ?? '');
$tripQuery = $pdo->prepare(
    'SELECT t.id, t.departure_time, t.arrival_time, t.fare, b.name AS bus_name, b.capacity,
            r.origin, r.destination
     FROM trips t JOIN buses b ON b.id = t.bus_id JOIN routes r ON r.id = t.route_id
     WHERE t.id = ? AND t.active = 1 AND b.active = 1 AND r.active = 1'
);
$tripQuery->execute([$tripId ?: 0]);
$trip = $tripQuery->fetch();
?>
<section class="page-heading"><p class="eyebrow">YOUR TRIP</p><h1>Review your journey</h1></section>
<?php if (!$trip || !valid_date($travelDate) || $travelDate < date('Y-m-d')): ?>
    <div class="empty-state">This trip or travel date is no longer available. <a href="<?= e(url('index.php?page=routes')) ?>">Browse routes</a>.</div>
<?php else: ?>
    <div class="booking-summary">
        <p class="eyebrow"><?= e($trip['bus_name']) ?></p>
        <h2><?= e($trip['origin']) ?> <span class="route-arrow">→</span> <?= e($trip['destination']) ?></h2>
        <p><?= e(date('l, F j, Y', strtotime($travelDate))) ?> · <?= e(date('g:i A', strtotime($trip['departure_time']))) ?> departure</p>
        <div class="summary-price"><span>Fare per seat</span><strong><?= e(format_money($trip['fare'])) ?></strong></div>
        <a class="button" href="<?= e(url('index.php?page=seats&trip_id=' . (int) $trip['id'] . '&travel_date=' . rawurlencode($travelDate))) ?>">Select a seat</a>
    </div>
<?php endif; ?>

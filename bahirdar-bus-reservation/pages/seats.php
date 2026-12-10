<?php
if (!defined('APP_BOOTSTRAPPED')) { http_response_code(404); exit; }
require_login();
$pageTitle = 'Choose a seat';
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
$occupied = [];
if ($trip && valid_date($travelDate) && $travelDate >= date('Y-m-d')) {
    $taken = $pdo->prepare('SELECT seat_number FROM reservations WHERE trip_id = ? AND travel_date = ? AND status IN ("pending", "confirmed")');
    $taken->execute([$trip['id'], $travelDate]);
    $occupied = array_map('intval', array_column($taken->fetchAll(), 'seat_number'));
}
?>
<section class="page-heading"><p class="eyebrow">SEAT SELECTION</p><h1>Choose your seat</h1></section>
<?php if (!$trip || !valid_date($travelDate) || $travelDate < date('Y-m-d')): ?>
    <div class="empty-state">The trip is unavailable. <a href="<?= e(url('index.php?page=routes')) ?>">Browse routes</a>.</div>
<?php else: ?>
    <div class="seat-layout">
        <div class="seat-info"><p class="eyebrow"><?= e($trip['bus_name']) ?></p><h2><?= e($trip['origin']) ?> → <?= e($trip['destination']) ?></h2>
            <p><?= e(date('D, M j, Y', strtotime($travelDate))) ?> · <?= e(format_money($trip['fare'])) ?> per seat</p>
            <div class="seat-legend"><span><i class="seat-sample"></i> Available</span><span><i class="seat-sample occupied"></i> Taken</span></div>
        </div>
        <form class="seat-card" action="<?= e(url('actions/book_seat.php')) ?>" method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="trip_id" value="<?= (int) $trip['id'] ?>">
            <input type="hidden" name="travel_date" value="<?= e($travelDate) ?>">
            <div class="driver-label">FRONT · DRIVER</div>
            <div class="seat-grid">
                <?php for ($seat = 1; $seat <= (int) $trip['capacity']; $seat++): ?>
                    <?php $isOccupied = in_array($seat, $occupied, true); ?>
                    <label class="seat <?= $isOccupied ? 'seat-occupied' : '' ?>">
                        <input type="radio" name="seat_number" value="<?= $seat ?>" <?= $isOccupied ? 'disabled' : '' ?> required>
                        <span><?= $seat ?></span>
                    </label>
                <?php endfor; ?>
            </div>
            <?php if (count($occupied) < (int) $trip['capacity']): ?>
                <button class="button button-wide" type="submit">Reserve selected seat</button>
            <?php else: ?><p class="notice notice-error">All seats on this trip are taken.</p><?php endif; ?>
        </form>
    </div>
<?php endif; ?>

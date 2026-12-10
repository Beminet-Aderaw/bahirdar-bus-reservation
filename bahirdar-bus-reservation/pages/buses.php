<?php
if (!defined('APP_BOOTSTRAPPED')) { http_response_code(404); exit; }
$pageTitle = 'Available buses';
$routeId = filter_input(INPUT_GET, 'route_id', FILTER_VALIDATE_INT);
$travelDate = (string) ($_GET['travel_date'] ?? date('Y-m-d'));
$routes = $pdo->query('SELECT id, origin, destination FROM routes WHERE active = 1 ORDER BY origin, destination')->fetchAll();
$trips = [];
$selectedRoute = null;
$error = null;

if (!$routeId || !valid_date($travelDate) || $travelDate < date('Y-m-d')) {
    $error = 'Choose a route and a valid travel date (today or later).';
} else {
    $routeQuery = $pdo->prepare('SELECT id, origin, destination FROM routes WHERE id = ? AND active = 1');
    $routeQuery->execute([$routeId]);
    $selectedRoute = $routeQuery->fetch();
    if (!$selectedRoute) {
        $error = 'That route is unavailable.';
    } else {
        $query = $pdo->prepare(
            'SELECT t.id, t.departure_time, t.arrival_time, t.fare, b.name AS bus_name,
                    b.company, b.capacity,
                    b.capacity - (SELECT COUNT(*) FROM reservations r
                                  WHERE r.trip_id = t.id AND r.travel_date = ?
                                  AND r.status IN ("pending", "confirmed")) AS seats_left
             FROM trips t JOIN buses b ON b.id = t.bus_id
             WHERE t.route_id = ? AND t.active = 1 AND b.active = 1
             ORDER BY t.departure_time'
        );
        $query->execute([$travelDate, $routeId]);
        $trips = $query->fetchAll();
    }
}
?>
<section class="page-heading"><p class="eyebrow">SCHEDULE</p><h1>Available buses</h1>
    <?php if ($selectedRoute): ?><p><?= e($selectedRoute['origin'] . ' → ' . $selectedRoute['destination']) ?> · <?= e(date('D, M j, Y', strtotime($travelDate))) ?></p><?php endif; ?>
</section>
<form class="filter-form" action="<?= e(url('index.php')) ?>" method="get">
    <input type="hidden" name="page" value="buses">
    <label>Route <select name="route_id" required>
        <?php foreach ($routes as $route): ?>
            <option value="<?= (int) $route['id'] ?>" <?= (int) $route['id'] === (int) $routeId ? 'selected' : '' ?>><?= e($route['origin'] . ' → ' . $route['destination']) ?></option>
        <?php endforeach; ?>
    </select></label>
    <label>Date <input type="date" name="travel_date" min="<?= e(date('Y-m-d')) ?>" value="<?= e($travelDate) ?>" required></label>
    <button class="button" type="submit">Update search</button>
</form>
<?php if ($error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endif; ?>
<div class="trip-list">
    <?php foreach ($trips as $trip): ?>
        <article class="trip-card">
            <div><p class="eyebrow"><?= e($trip['company']) ?></p><h2><?= e($trip['bus_name']) ?></h2><p><?= (int) $trip['seats_left'] ?> of <?= (int) $trip['capacity'] ?> seats available</p></div>
            <div><strong><?= e(date('g:i A', strtotime($trip['departure_time']))) ?></strong><span class="muted">Departure</span></div>
            <div><strong><?= e(date('g:i A', strtotime($trip['arrival_time']))) ?></strong><span class="muted">Arrival</span></div>
            <div class="trip-action"><strong><?= e(format_money($trip['fare'])) ?></strong>
                <?php if ((int) $trip['seats_left'] > 0): ?>
                    <a class="button button-small" href="<?= e(url('index.php?page=booking&trip_id=' . (int) $trip['id'] . '&travel_date=' . rawurlencode($travelDate))) ?>">Choose seats</a>
                <?php else: ?><span class="muted">Full</span><?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (!$error && !$trips): ?><div class="empty-state">No buses are scheduled for this route and date.</div><?php endif; ?>
</div>

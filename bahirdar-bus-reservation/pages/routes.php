<?php
if (!defined('APP_BOOTSTRAPPED')) { http_response_code(404); exit; }
$pageTitle = 'Available routes';
$statement = $pdo->query(
    'SELECT r.id, r.origin, r.destination, r.duration, COUNT(t.id) AS trip_count, MIN(t.fare) AS from_fare
     FROM routes r LEFT JOIN trips t ON t.route_id = r.id AND t.active = 1
     WHERE r.active = 1 GROUP BY r.id ORDER BY r.origin, r.destination'
);
$routes = $statement->fetchAll();
?>
<section class="page-heading"><p class="eyebrow">DESTINATIONS</p><h1>Explore routes</h1><p>Choose a route to see upcoming bus options.</p></section>
<div class="card-grid">
    <?php foreach ($routes as $route): ?>
        <article class="route-card">
            <div class="route-line"><span><?= e($route['origin']) ?></span><span class="route-arrow">→</span><span><?= e($route['destination']) ?></span></div>
            <p><?= e($route['duration'] ?: 'Duration varies') ?> · <?= (int) $route['trip_count'] ?> scheduled service(s)</p>
            <div class="card-bottom">
                <strong><?= $route['from_fare'] !== null ? 'From ' . e(format_money($route['from_fare'])) : 'No trips yet' ?></strong>
                <a class="button button-small" href="<?= e(url('index.php?page=buses&route_id=' . (int) $route['id'] . '&travel_date=' . date('Y-m-d'))) ?>">View buses</a>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (!$routes): ?><p>No routes are available yet.</p><?php endif; ?>
</div>

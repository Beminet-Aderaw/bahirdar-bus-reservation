<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}
$pageTitle = 'Reports';
$summary = $pdo->query(
    'SELECT COUNT(*) AS bookings,
            SUM(status = "confirmed") AS confirmed,
            SUM(status = "pending") AS pending,
            SUM(status = "cancelled") AS cancelled,
            COALESCE(SUM(CASE WHEN status = "confirmed" THEN amount ELSE 0 END), 0) AS confirmed_value
     FROM reservations'
)->fetch();
$byRoute = $pdo->query(
    'SELECT rt.origin, rt.destination, COUNT(r.id) AS bookings,
            COALESCE(SUM(CASE WHEN r.status = "confirmed" THEN r.amount ELSE 0 END), 0) AS revenue
     FROM routes rt LEFT JOIN trips t ON t.route_id = rt.id
     LEFT JOIN reservations r ON r.trip_id = t.id
     GROUP BY rt.id ORDER BY bookings DESC'
)->fetchAll();
?>
<section class="page-heading">
    <p class="eyebrow">ADMINISTRATION</p>
    <h1>Reservation reports</h1>
    <p>Totals across all reservation records.</p>
</section>
<div class="stats-grid">
    <article class="stat-card"><span>All reservations</span><strong><?= (int) $summary['bookings'] ?></strong></article>
    <article class="stat-card"><span>Confirmed</span><strong><?= (int) $summary['confirmed'] ?></strong></article>
    <article class="stat-card"><span>Pending / cancelled</span><strong><?= (int) $summary['pending'] ?> / <?= (int) $summary['cancelled'] ?></strong></article>
    <article class="stat-card"><span>Confirmed booking value</span><strong><?= e(format_money($summary['confirmed_value'])) ?></strong></article>
</div>
<h2 class="table-title">By route</h2>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Route</th>
                <th>Reservations</th>
                <th>Confirmed booking value</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($byRoute as $route): ?><tr>
                    <td><?= e($route['origin'] . ' → ' . $route['destination']) ?></td>
                    <td><?= (int) $route['bookings'] ?></td>
                    <td><?= e(format_money($route['revenue'])) ?></td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div>
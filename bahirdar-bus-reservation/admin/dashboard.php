<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}
$pageTitle = 'Admin dashboard';
$stats = [
    'reservations' => (int) $pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn(),
    'confirmed' => (int) $pdo->query('SELECT COUNT(*) FROM reservations WHERE status = "confirmed"')->fetchColumn(),
    'users' => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'routes' => (int) $pdo->query('SELECT COUNT(*) FROM routes WHERE active = 1')->fetchColumn(),
];
?>
<section class="page-heading">
    <p class="eyebrow">ADMINISTRATION</p>
    <h1>Dashboard</h1>
    <p>Manage routes, buses, users, and reservations.</p>
</section>
<div class="stats-grid">
    <article class="stat-card"><span>Total reservations</span><strong><?= $stats['reservations'] ?></strong></article>
    <article class="stat-card"><span>Confirmed bookings</span><strong><?= $stats['confirmed'] ?></strong></article>
    <article class="stat-card"><span>Registered users</span><strong><?= $stats['users'] ?></strong></article>
    <article class="stat-card"><span>Active routes</span><strong><?= $stats['routes'] ?></strong></article>
</div>
<nav class="admin-links">
    <a class="admin-link" href="<?= e(url('index.php?page=admin/manage_routes')) ?>">Manage routes <span>→</span></a>
    <a class="admin-link" href="<?= e(url('index.php?page=admin/manage_buses')) ?>">Manage buses & schedules <span>→</span></a>
    <a class="admin-link" href="<?= e(url('index.php?page=admin/manage_bookings')) ?>">Manage bookings <span>→</span></a>
    <a class="admin-link" href="<?= e(url('index.php?page=admin/manage_users')) ?>">Manage users <span>→</span></a>
    <a class="admin-link" href="<?= e(url('index.php?page=admin/reports')) ?>">Reports <span>→</span></a>
</nav>
<?php
if (!defined('APP_BOOTSTRAPPED')) { http_response_code(404); exit; }
$pageTitle = 'Book your journey';
$routes = $pdo->query('SELECT id, origin, destination FROM routes WHERE active = 1 ORDER BY origin, destination')->fetchAll();
?>
<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow">YOUR JOURNEY STARTS HERE</p>
        <h1>Travel Ethiopia with confidence.</h1>
        <p>Find a bus, choose your seat, and reserve your next trip from Bahir Dar.</p>
    </div>
    <form class="search-panel" action="<?= e(url('index.php')) ?>" method="get">
        <input type="hidden" name="page" value="buses">
        <label>Route
            <select name="route_id" required>
                <option value="">Choose a route</option>
                <?php foreach ($routes as $route): ?>
                    <option value="<?= (int) $route['id'] ?>"><?= e($route['origin'] . ' → ' . $route['destination']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Travel date
            <input type="date" name="travel_date" min="<?= e(date('Y-m-d')) ?>" value="<?= e(date('Y-m-d')) ?>" required>
        </label>
        <button class="button" type="submit">Search buses</button>
    </form>
</section>

<section class="section">
    <div class="section-heading">
        <div><p class="eyebrow">TRAVEL MADE SIMPLE</p><h2>Book in three easy steps</h2></div>
    </div>
    <div class="feature-grid">
        <article class="feature-card"><span class="feature-icon">01</span><h3>Choose your route</h3><p>Browse available destinations and departure times.</p></article>
        <article class="feature-card"><span class="feature-icon">02</span><h3>Pick your seat</h3><p>See live seat availability before making a reservation.</p></article>
        <article class="feature-card"><span class="feature-icon">03</span><h3>Confirm your trip</h3><p>Keep your booking code handy and manage your reservation online.</p></article>
    </div>
</section>

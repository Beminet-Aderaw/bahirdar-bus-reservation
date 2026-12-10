<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}
$pageTitle = 'Manage buses';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (isset($_POST['toggle_bus'])) {
        $toggle = $pdo->prepare('UPDATE buses SET active = 1 - active WHERE id = ?');
        $toggle->execute([(int) $_POST['toggle_bus']]);
        flash('success', 'Bus status updated.');
        redirect('index.php?page=admin/manage_buses');
    }
    if (isset($_POST['toggle_trip'])) {
        $toggle = $pdo->prepare('UPDATE trips SET active = 1 - active WHERE id = ?');
        $toggle->execute([(int) $_POST['toggle_trip']]);
        flash('success', 'Schedule status updated.');
        redirect('index.php?page=admin/manage_buses');
    }
    $type = (string) ($_POST['form_type'] ?? '');
    if ($type === 'bus') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $plate = strtoupper(trim((string) ($_POST['plate_number'] ?? '')));
        $capacity = filter_var($_POST['capacity'] ?? null, FILTER_VALIDATE_INT);
        $company = trim((string) ($_POST['company'] ?? ''));
        if ($name === '' || $plate === '' || !$capacity || $capacity < 1 || $capacity > 100 || $company === '') $errors[] = 'Provide a name, plate, company, and capacity from 1 to 100.';
        if (!$errors) {
            try {
                $insert = $pdo->prepare('INSERT INTO buses (name, plate_number, capacity, company) VALUES (?, ?, ?, ?)');
                $insert->execute([$name, $plate, $capacity, $company]);
                flash('success', 'Bus added.');
                redirect('index.php?page=admin/manage_buses');
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') $errors[] = 'That plate number is already registered.';
                else throw $exception;
            }
        }
    } elseif ($type === 'trip') {
        $routeId = filter_var($_POST['route_id'] ?? null, FILTER_VALIDATE_INT);
        $busId = filter_var($_POST['bus_id'] ?? null, FILTER_VALIDATE_INT);
        $departure = (string) ($_POST['departure_time'] ?? '');
        $arrival = (string) ($_POST['arrival_time'] ?? '');
        $fare = filter_var($_POST['fare'] ?? null, FILTER_VALIDATE_FLOAT);
        if (!$routeId || !$busId || !preg_match('/^\d{2}:\d{2}$/', $departure) || !preg_match('/^\d{2}:\d{2}$/', $arrival) || $fare === false || $fare <= 0) $errors[] = 'Provide a valid route, bus, times, and positive fare.';
        if (!$errors) {
            $insert = $pdo->prepare('INSERT INTO trips (route_id, bus_id, departure_time, arrival_time, fare) VALUES (?, ?, ?, ?, ?)');
            $insert->execute([$routeId, $busId, $departure, $arrival, $fare]);
            flash('success', 'Trip schedule added.');
            redirect('index.php?page=admin/manage_buses');
        }
    } else {
        $errors[] = 'Unknown form submission.';
    }
}
$routes = $pdo->query('SELECT id, origin, destination FROM routes WHERE active = 1 ORDER BY origin')->fetchAll();
$buses = $pdo->query('SELECT id, name, plate_number, capacity, company, active FROM buses ORDER BY name')->fetchAll();
$activeBuses = array_values(array_filter($buses, static fn(array $bus): bool => (bool) $bus['active']));
$trips = $pdo->query(
    'SELECT t.id, t.departure_time, t.arrival_time, t.fare, t.active, r.origin, r.destination, b.name AS bus_name
     FROM trips t JOIN routes r ON r.id = t.route_id JOIN buses b ON b.id = t.bus_id
     ORDER BY r.origin, t.departure_time'
)->fetchAll();
?>
<section class="page-heading">
    <p class="eyebrow">ADMINISTRATION</p>
    <h1>Manage buses & schedules</h1>
</section>
<?php foreach ($errors as $error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endforeach; ?>
<div class="admin-columns">
    <form class="form-card admin-form" method="post">
        <h2>Add a bus</h2><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="form_type" value="bus">
        <label>Bus name<input name="name" maxlength="100" required></label><label>Plate number<input name="plate_number" maxlength="30" required></label>
        <div class="form-row"><label>Capacity<input type="number" name="capacity" min="1" max="100" required></label><label>Company<input name="company" maxlength="100" required></label></div>
        <button class="button" type="submit">Add bus</button>
    </form>
    <form class="form-card admin-form" method="post">
        <h2>Schedule a trip</h2><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="form_type" value="trip">
        <label>Route<select name="route_id" required><?php foreach ($routes as $route): ?><option value="<?= (int) $route['id'] ?>"><?= e($route['origin'] . ' → ' . $route['destination']) ?></option><?php endforeach; ?></select></label>
        <label>Bus<select name="bus_id" required><?php foreach ($activeBuses as $bus): ?><option value="<?= (int) $bus['id'] ?>"><?= e($bus['name'] . ' (' . $bus['plate_number'] . ')') ?></option><?php endforeach; ?></select></label>
        <div class="form-row"><label>Departure<input type="time" name="departure_time" required></label><label>Arrival<input type="time" name="arrival_time" required></label><label>Fare (ETB)<input type="number" name="fare" min="0.01" step="0.01" required></label></div>
        <button class="button" type="submit" <?= (!$routes || !$activeBuses) ? 'disabled' : '' ?>>Add schedule</button>
    </form>
</div>
<h2 class="table-title">Buses</h2>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Bus</th>
                <th>Plate</th>
                <th>Company</th>
                <th>Seats</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($buses as $bus): ?><tr>
                    <td><?= e($bus['name']) ?></td>
                    <td><?= e($bus['plate_number']) ?></td>
                    <td><?= e($bus['company']) ?></td>
                    <td><?= (int) $bus['capacity'] ?></td>
                    <td><?= $bus['active'] ? 'Active' : 'Inactive' ?></td>
                    <td>
                        <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="toggle_bus" value="<?= (int) $bus['id'] ?>"><button class="button button-small button-outline" type="submit"><?= $bus['active'] ? 'Deactivate' : 'Activate' ?></button></form>
                    </td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div>
<h2 class="table-title">Schedules</h2>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Route</th>
                <th>Bus</th>
                <th>Time</th>
                <th>Fare</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($trips as $trip): ?><tr>
                    <td><?= e($trip['origin'] . ' → ' . $trip['destination']) ?></td>
                    <td><?= e($trip['bus_name']) ?></td>
                    <td><?= e(date('g:i A', strtotime($trip['departure_time'])) . '–' . date('g:i A', strtotime($trip['arrival_time']))) ?></td>
                    <td><?= e(format_money($trip['fare'])) ?></td>
                    <td><?= $trip['active'] ? 'Active' : 'Inactive' ?></td>
                    <td>
                        <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="toggle_trip" value="<?= (int) $trip['id'] ?>"><button class="button button-small button-outline" type="submit"><?= $trip['active'] ? 'Deactivate' : 'Activate' ?></button></form>
                    </td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div>
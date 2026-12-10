<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}
$pageTitle = 'Manage routes';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (isset($_POST['toggle_id'])) {
        $toggle = $pdo->prepare('UPDATE routes SET active = 1 - active WHERE id = ?');
        $toggle->execute([(int) $_POST['toggle_id']]);
        flash('success', 'Route status updated.');
        redirect('index.php?page=admin/manage_routes');
    }
    $origin = trim((string) ($_POST['origin'] ?? ''));
    $destination = trim((string) ($_POST['destination'] ?? ''));
    $duration = trim((string) ($_POST['duration'] ?? ''));
    if ($origin === '' || $destination === '' || strcasecmp($origin, $destination) === 0) $errors[] = 'Enter two different route locations.';
    if (strlen($origin) > 100 || strlen($destination) > 100 || strlen($duration) > 60) $errors[] = 'One or more values are too long.';
    if (!$errors) {
        try {
            $insert = $pdo->prepare('INSERT INTO routes (origin, destination, duration) VALUES (?, ?, ?)');
            $insert->execute([$origin, $destination, $duration]);
            flash('success', 'Route added.');
            redirect('index.php?page=admin/manage_routes');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') $errors[] = 'That route already exists.';
            else throw $exception;
        }
    }
}
$routes = $pdo->query('SELECT id, origin, destination, duration, active FROM routes ORDER BY origin, destination')->fetchAll();
?>
<section class="page-heading">
    <p class="eyebrow">ADMINISTRATION</p>
    <h1>Manage routes</h1>
</section>
<?php foreach ($errors as $error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endforeach; ?>
<form class="form-card admin-form" method="post">
    <h2>Add a route</h2><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row"><label>Origin<input name="origin" maxlength="100" required></label><label>Destination<input name="destination" maxlength="100" required></label><label>Typical duration<input name="duration" maxlength="60" placeholder="4-5 hours"></label></div>
    <button class="button" type="submit">Add route</button>
</form>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Route</th>
                <th>Duration</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($routes as $route): ?><tr>
                    <td><?= e($route['origin'] . ' → ' . $route['destination']) ?></td>
                    <td><?= e($route['duration']) ?></td>
                    <td><?= $route['active'] ? 'Active' : 'Inactive' ?></td>
                    <td>
                        <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="toggle_id" value="<?= (int) $route['id'] ?>"><button class="button button-small button-outline" type="submit"><?= $route['active'] ? 'Deactivate' : 'Activate' ?></button></form>
                    </td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div>
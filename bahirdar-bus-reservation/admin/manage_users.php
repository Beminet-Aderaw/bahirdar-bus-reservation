<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}
$pageTitle = 'Manage users';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $userId = (int) ($_POST['user_id'] ?? 0);
    if ($userId === (int) current_user()['id']) {
        flash('error', 'You cannot change your own administrator role.');
    } else {
        $promote = $pdo->prepare('UPDATE users SET role = IF(role = "admin", "user", "admin") WHERE id = ?');
        $promote->execute([$userId]);
        flash($promote->rowCount() ? 'success' : 'error', $promote->rowCount() ? 'User role updated.' : 'User not found.');
    }
    redirect('index.php?page=admin/manage_users');
}
$users = $pdo->query(
    'SELECT u.id, u.name, u.email, u.phone, u.role, u.created_at, COUNT(r.id) AS reservation_count
     FROM users u LEFT JOIN reservations r ON r.user_id = u.id
     GROUP BY u.id ORDER BY u.created_at DESC'
)->fetchAll();
?>
<section class="page-heading">
    <p class="eyebrow">ADMINISTRATION</p>
    <h1>Manage users</h1>
</section>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email / Phone</th>
                <th>Reservations</th>
                <th>Role</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?><tr>
                    <td><?= e($user['name']) ?></td>
                    <td><?= e($user['email']) ?><br><span class="muted"><?= e($user['phone']) ?></span></td>
                    <td><?= (int) $user['reservation_count'] ?></td>
                    <td><?= e(ucfirst($user['role'])) ?></td>
                    <td><?php if ((int) $user['id'] !== (int) current_user()['id']): ?><form method="post" data-confirm="Change this user's role?"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>"><button class="button button-small button-outline" type="submit"><?= $user['role'] === 'admin' ? 'Make user' : 'Make admin' ?></button></form><?php else: ?><span class="muted">Current account</span><?php endif; ?></td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div>
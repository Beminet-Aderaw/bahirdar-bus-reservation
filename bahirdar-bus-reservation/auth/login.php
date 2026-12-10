<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

if (current_user()) redirect('index.php');
$error = null;
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    if (authenticate_user($pdo, $email, $password)) {
        flash('success', 'Welcome back, ' . current_user()['name'] . '.');
        redirect('index.php');
    }
    $error = 'Email or password is incorrect.';
}
$pageTitle = 'Sign in';
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-wrap">
    <form class="form-card" method="post">
        <p class="eyebrow">GOOD TO SEE YOU</p>
        <h1>Sign in</h1>
        <?php if ($message = flash('error')): ?><div class="notice notice-error"><?= e($message) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Email address<input type="email" name="email" autocomplete="email" value="<?= e($email) ?>" required></label>
        <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
        <button class="button button-wide" type="submit">Sign in</button>
        <p class="form-footnote">New to Bahirdar Bus? <a href="<?= e(url('auth/register.php')) ?>">Create an account</a>.</p>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
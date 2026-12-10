<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

if (current_user()) {
    redirect('index.php');
}

$errors = [];
$name = '';
$email = '';
$phone = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($name === '' || strlen($name) > 120) $errors[] = 'Enter your name (up to 120 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Enter a valid email address.';
    if ($phone === '' || strlen($phone) > 30) $errors[] = 'Enter a valid phone number.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';

    if (!$errors) {
        try {
            $insert = $pdo->prepare('INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)');
            $insert->execute([$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT)]);
            authenticate_user($pdo, $email, $password);
            flash('success', 'Your account is ready. Find a bus to get started.');
            redirect('index.php');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $errors[] = 'An account with that email address already exists.';
            } else {
                throw $exception;
            }
        }
    }
}
$pageTitle = 'Create account';
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-wrap">
    <form class="form-card" method="post">
        <p class="eyebrow">WELCOME ABOARD</p>
        <h1>Create your account</h1>
        <?php foreach ($errors as $error): ?><div class="notice notice-error"><?= e($error) ?></div><?php endforeach; ?>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Full name<input name="name" autocomplete="name" maxlength="120" value="<?= e($name) ?>" required></label>
        <label>Email address<input type="email" name="email" autocomplete="email" maxlength="190" value="<?= e($email) ?>" required></label>
        <label>Phone number<input name="phone" autocomplete="tel" maxlength="30" value="<?= e($phone) ?>" required></label>
        <label>Password<input type="password" name="password" autocomplete="new-password" minlength="8" required></label>
        <button class="button button-wide" type="submit">Create account</button>
        <p class="form-footnote">Already registered? <a href="<?= e(url('auth/login.php')) ?>">Sign in</a>.</p>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
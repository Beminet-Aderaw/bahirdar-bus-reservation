<header class="site-header">
    <nav class="navbar container" aria-label="Main navigation">
        <a class="brand" href="<?= e(url('index.php')) ?>">
            <img src="<?= e(url('assets/images/logo.svg')) ?>" alt="" width="34" height="34">
            <span>Bahirdar <strong>Bus</strong></span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button>
        <div class="nav-links">
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <a href="<?= e(url('index.php?page=routes')) ?>">Routes</a>
            <?php if ($user = current_user()): ?>
                <a href="<?= e(url('index.php?page=my_reservations')) ?>">My reservations</a>
                <?php if (($user['role'] ?? '') === 'admin'): ?>
                    <a href="<?= e(url('index.php?page=admin/dashboard')) ?>">Admin</a>
                <?php endif; ?>
                <span class="nav-user"><?= e($user['name']) ?></span>
                <form action="<?= e(url('auth/logout.php')) ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button class="button button-small button-outline" type="submit">Sign out</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('auth/login.php')) ?>">Sign in</a>
                <a class="button button-small" href="<?= e(url('auth/register.php')) ?>">Create account</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

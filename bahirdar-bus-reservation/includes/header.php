<?php
$pageTitle = $pageTitle ?? 'Bahirdar Bus Reservation';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Bahirdar Bus Reservation</title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/auth.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/booking.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/seats.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/dashboard.css')) ?>">
</head>
<body>
<?php require __DIR__ . '/navbar.php'; ?>
<main class="container">
    <?php if ($message = flash('success')): ?>
        <div class="notice notice-success"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($message = flash('error')): ?>
        <div class="notice notice-error"><?= e($message) ?></div>
    <?php endif; ?>

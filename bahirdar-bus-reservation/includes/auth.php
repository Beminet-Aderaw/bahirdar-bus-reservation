<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function authenticate_user(PDO $pdo, string $email, string $password): bool
{
    $statement = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
    $statement->execute([$email]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    session_regenerate_id(true);
    unset($user['password']);
    $_SESSION['user'] = $user;
    return true;
}

<?php
if (!function_exists('e')) {
    http_response_code(403);
    exit('Доступ запрещён.');
}

$pageTitle = $pageTitle ?? 'Авторизация на PHP';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <a class="logo" href="index.php">PHP · Авторизация</a>

    <nav class="menu">
        <a href="index.php">Главная</a>

        <?php if (is_auth()): ?>
            <a href="1.php">Страница 1</a>
            <a href="2.php">Страница 2</a>
            <a href="3.php">Страница 3</a>
            <span class="user">Вы вошли как <strong><?= e(current_login()) ?></strong></span>
            <a class="btn btn-small" href="logout.php">Выйти</a>
        <?php else: ?>
            <a href="register.php">Регистрация</a>
            <a class="btn btn-small" href="login.php">Войти</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
    <?php foreach (['success' => 'success', 'error' => 'error', 'info' => 'info'] as $type => $class): ?>
        <?php if ($message = get_flash($type)): ?>
            <div class="alert alert-<?= e($class) ?>"><?= e($message) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>

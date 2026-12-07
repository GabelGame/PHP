<?php
require __DIR__ . '/config.php';
require_auth();

$pageTitle = 'Страница 1';
require __DIR__ . '/partials/header.php';
?>
<section class="card">
    <span class="badge">Закрытая страница</span>
    <h1>Страница 1</h1>
    <p>Эта страница доступна только авторизованным пользователям.</p>
    <p>Вы вошли как <strong><?= e(current_login()) ?></strong>.</p>
    <p class="actions">
        <a class="btn btn-ghost" href="index.php">На главную</a>
        <a class="btn" href="2.php">Страница 2</a>
    </p>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>

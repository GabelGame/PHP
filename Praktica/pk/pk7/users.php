<?php
require __DIR__ . '/config.php';

$result = db()->query(
    'SELECT id, login, last_name, first_name, patronymic
     FROM users
     ORDER BY last_name, first_name, login'
);
$users = $result->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Пользователи';
require __DIR__ . '/partials/header.php';
?>
<section class="card">
    <span class="badge">Справочник</span>
    <h1>Пользователи сайта</h1>
    <p class="muted">Всего зарегистрировано: <strong><?= count($users) ?></strong>.</p>

    <?php if ($users === []): ?>
        <div class="alert alert-info">Пока нет ни одного зарегистрированного пользователя.</div>
    <?php else: ?>
        <ul class="user-list">
            <?php foreach ($users as $user): ?>
                <?php
                $fullName = trim(
                    $user['last_name'] . ' ' . $user['first_name'] . ' ' . $user['patronymic']
                );
                ?>
                <li>
                    <a href="profile.php?id=<?= (int) $user['id'] ?>">
                        <span class="user-list-name"><?= e($fullName) ?></span>
                        <span class="user-list-login">@<?= e($user['login']) ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>

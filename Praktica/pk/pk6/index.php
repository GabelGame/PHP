<?php
require __DIR__ . '/config.php';

$pageTitle = 'Главная';
require __DIR__ . '/partials/header.php';
?>
<section class="card hero">
    <span class="badge">Главная страница</span>
    <h1>Добро пожаловать на сайт!</h1>
    <p class="lead">
        Этот блок доступен всем посетителям сайта — независимо от того,
        авторизованы вы или нет.
    </p>

    <?php if (is_auth()): ?>
        <div class="private-box">
            <h2>Закрытая часть страницы</h2>
            <p>
                Вы успешно авторизованы как <strong><?= e(current_login()) ?></strong>.
                Ваш идентификатор в базе данных: <strong>#<?= (int) ($_SESSION['id'] ?? 0) ?></strong>.
            </p>
            <p>Теперь вам доступны закрытые страницы:</p>
            <p class="actions">
                <a class="btn" href="1.php">Страница 1</a>
                <a class="btn" href="2.php">Страница 2</a>
                <a class="btn" href="3.php">Страница 3</a>
            </p>
        </div>
    <?php else: ?>
        <div class="private-box private-box-locked">
            <h2>Закрытая часть страницы</h2>
            <p>
                Этот блок видят только авторизованные пользователи.
                Чтобы получить к нему доступ, войдите в аккаунт или зарегистрируйтесь.
            </p>
            <p class="actions">
                <a class="btn" href="login.php">Войти</a>
                <a class="btn btn-ghost" href="register.php">Зарегистрироваться</a>
            </p>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>

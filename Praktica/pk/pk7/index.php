<?php
require __DIR__ . '/config.php';

$pageTitle = 'Главная';
require __DIR__ . '/partials/header.php';
?>
<section class="card hero">
    <span class="badge">Главная страница</span>
    <h1>Профили пользователей</h1>
    <p class="lead">
        Учебный сайт с безопасным хранением паролей, публичными профилями
        и личным кабинетом для редактирования своих данных.
    </p>

    <div class="feature-grid">
        <div class="feature">
            <h2>Пароли в виде хеша</h2>
            <p>В базе данных хранится не пароль, а результат <code>password_hash()</code>.</p>
        </div>
        <div class="feature">
            <h2>Публичные профили</h2>
            <p>Любой посетитель может открыть список пользователей и посмотреть профиль.</p>
        </div>
        <div class="feature">
            <h2>Личный кабинет</h2>
            <p>Авторизованный пользователь редактирует только свои данные.</p>
        </div>
    </div>

    <?php if (is_auth()): ?>
        <div class="private-box">
            <h2>Вы авторизованы</h2>
            <p>
                Текущий пользователь: <strong><?= e(current_login()) ?></strong>.
                Можно открыть свой профиль или перейти в личный кабинет.
            </p>
            <p class="actions">
                <a class="btn" href="profile.php?id=<?= (int) ($_SESSION['id'] ?? 0) ?>">Мой профиль</a>
                <a class="btn btn-ghost" href="account.php">Личный кабинет</a>
            </p>
        </div>
    <?php else: ?>
        <div class="private-box private-box-locked">
            <h2>Хотите профиль?</h2>
            <p>
                Зарегистрируйтесь — пароль будет сохранён в виде хеша,
                а после регистрации вы сразу окажетесь в аккаунте.
            </p>
            <p class="actions">
                <a class="btn" href="register.php">Зарегистрироваться</a>
                <a class="btn btn-ghost" href="login.php">Войти</a>
            </p>
        </div>
    <?php endif; ?>

    <p class="muted">Посмотреть всех пользователей: <a href="users.php">список профилей</a>.</p>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>

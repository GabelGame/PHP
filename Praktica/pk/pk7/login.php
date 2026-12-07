<?php
require __DIR__ . '/config.php';

if (is_auth()) {
    $pageTitle = 'Вы уже авторизованы';
    require __DIR__ . '/partials/header.php';
    ?>
    <section class="card card-narrow">
        <h1>Вы уже авторизованы</h1>
        <p>Текущий пользователь: <strong><?= e(current_login()) ?></strong>.</p>
        <p class="actions">
            <a class="btn" href="profile.php?id=<?= (int) ($_SESSION['id'] ?? 0) ?>">Мой профиль</a>
            <a class="btn btn-ghost" href="account.php">Личный кабинет</a>
        </p>
    </section>
    <?php
    require __DIR__ . '/partials/footer.php';
    exit;
}

$error = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($login === '' || $password === '') {
        $error = 'Введите логин и пароль.';
    } else {
        $user = find_user_by_login($login);

        if ($user !== null && password_verify($password, (string) $user['password'])) {
            login_user($user);
            set_flash('success', 'Вы успешно авторизованы!');
            redirect('index.php');
        }

        $error = 'Неверный логин или пароль.';
    }
}

$pageTitle = 'Авторизация';
require __DIR__ . '/partials/header.php';
?>
<section class="card card-narrow">
    <h1>Авторизация</h1>
    <p class="muted">Войдите, чтобы открыть личный кабинет и редактировать профиль.</p>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="" class="form" novalidate>
        <label class="field">
            <span class="field-label">Логин</span>
            <input type="text" name="login" value="<?= e($login) ?>" autocomplete="username">
        </label>

        <label class="field">
            <span class="field-label">Пароль</span>
            <input type="password" name="password" autocomplete="current-password">
        </label>

        <button class="btn" type="submit">Войти</button>
    </form>

    <p class="muted">Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>

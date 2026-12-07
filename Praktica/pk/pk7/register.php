<?php
require __DIR__ . '/config.php';

if (is_auth()) {
    set_flash('info', 'Вы уже авторизованы.');
    redirect('index.php');
}

$errors = [];
$values = [
    'login' => '',
    'last_name' => '',
    'first_name' => '',
    'patronymic' => '',
    'birth_date' => '',
    'email' => '',
    'country' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$personErrors, $personData, $birthDateForDb] = validate_person_data($_POST);
    $errors = $personErrors;

    $values['login'] = trim((string) ($_POST['login'] ?? ''));
    $values = array_merge($values, $personData);

    $login = $values['login'];
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');

    if ($login === '') {
        $errors['login'] = 'Введите логин.';
    } elseif (!preg_match('/^[A-Za-z0-9]+$/', $login)) {
        $errors['login'] = 'Логин может содержать только латинские буквы и цифры.';
    } elseif (mb_strlen($login) < 4 || mb_strlen($login) > 10) {
        $errors['login'] = 'Логин должен быть длиной от 4 до 10 символов.';
    } elseif (find_user_by_login($login) !== null) {
        $errors['login'] = 'Этот логин уже занят. Введите другой логин.';
    }

    if ($password === '') {
        $errors['password'] = 'Введите пароль.';
    } elseif (mb_strlen($password) < 6 || mb_strlen($password) > 12) {
        $errors['password'] = 'Пароль должен быть длиной от 6 до 12 символов.';
    }

    if ($confirm === '') {
        $errors['confirm'] = 'Повторите пароль.';
    } elseif ($password !== $confirm) {
        $errors['confirm'] = 'Пароль и его подтверждение не совпадают.';
    }

    if ($errors === []) {
        $link = db();
        $stmt = $link->prepare(
            'INSERT INTO users
                (login, password, last_name, first_name, patronymic, birth_date, email, country)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bind_param(
            'ssssssss',
            $login,
            $passwordHash,
            $personData['last_name'],
            $personData['first_name'],
            $personData['patronymic'],
            $birthDateForDb,
            $personData['email'],
            $personData['country']
        );

        try {
            $stmt->execute();
            $id = (int) $link->insert_id;
        } catch (Throwable $e) {
            if ((int) $e->getCode() === 1062) {
                $errors['login'] = 'Этот логин уже занят. Введите другой логин.';
            } else {
                throw $e;
            }
        } finally {
            $stmt->close();
        }

        if ($errors === []) {
            login_user(['id' => $id, 'login' => $login]);
            set_flash('success', 'Регистрация прошла успешно! Вы авторизованы как ' . $login . '.');
            redirect('index.php');
        }
    }
}

$pageTitle = 'Регистрация';
require __DIR__ . '/partials/header.php';
?>
<section class="card card-narrow">
    <h1>Регистрация</h1>
    <p class="muted">
        Заполните данные профиля. Пароль сохраняется в базе только в виде хеша.
    </p>

    <form method="post" action="" class="form" novalidate>
        <label class="field">
            <span class="field-label">Логин</span>
            <?php if (isset($errors['login'])): ?>
                <span class="field-error"><?= e($errors['login']) ?></span>
            <?php endif; ?>
            <input
                type="text"
                name="login"
                value="<?= e($values['login']) ?>"
                autocomplete="username"
                placeholder="От 4 до 10 латинских букв или цифр"
            >
        </label>

        <label class="field">
            <span class="field-label">Пароль</span>
            <?php if (isset($errors['password'])): ?>
                <span class="field-error"><?= e($errors['password']) ?></span>
            <?php endif; ?>
            <input
                type="password"
                name="password"
                autocomplete="new-password"
                placeholder="От 6 до 12 символов"
            >
        </label>

        <label class="field">
            <span class="field-label">Подтверждение пароля</span>
            <?php if (isset($errors['confirm'])): ?>
                <span class="field-error"><?= e($errors['confirm']) ?></span>
            <?php endif; ?>
            <input type="password" name="confirm" autocomplete="new-password">
        </label>

        <label class="field">
            <span class="field-label">Фамилия</span>
            <?php if (isset($errors['last_name'])): ?>
                <span class="field-error"><?= e($errors['last_name']) ?></span>
            <?php endif; ?>
            <input type="text" name="last_name" value="<?= e($values['last_name']) ?>">
        </label>

        <label class="field">
            <span class="field-label">Имя</span>
            <?php if (isset($errors['first_name'])): ?>
                <span class="field-error"><?= e($errors['first_name']) ?></span>
            <?php endif; ?>
            <input type="text" name="first_name" value="<?= e($values['first_name']) ?>">
        </label>

        <label class="field">
            <span class="field-label">Отчество</span>
            <?php if (isset($errors['patronymic'])): ?>
                <span class="field-error"><?= e($errors['patronymic']) ?></span>
            <?php endif; ?>
            <input type="text" name="patronymic" value="<?= e($values['patronymic']) ?>">
        </label>

        <label class="field">
            <span class="field-label">Дата рождения</span>
            <?php if (isset($errors['birth_date'])): ?>
                <span class="field-error"><?= e($errors['birth_date']) ?></span>
            <?php endif; ?>
            <input
                type="text"
                name="birth_date"
                value="<?= e($values['birth_date']) ?>"
                placeholder="31.12.1990"
            >
        </label>

        <label class="field">
            <span class="field-label">Email</span>
            <?php if (isset($errors['email'])): ?>
                <span class="field-error"><?= e($errors['email']) ?></span>
            <?php endif; ?>
            <input
                type="email"
                name="email"
                value="<?= e($values['email']) ?>"
                autocomplete="email"
                placeholder="name@example.com"
            >
        </label>

        <label class="field">
            <span class="field-label">Страна проживания</span>
            <?php if (isset($errors['country'])): ?>
                <span class="field-error"><?= e($errors['country']) ?></span>
            <?php endif; ?>
            <select name="country">
                <option value="">— выберите страну —</option>
                <?php foreach (COUNTRIES as $code => $name): ?>
                    <option value="<?= e($code) ?>"<?= $values['country'] === $code ? ' selected' : '' ?>>
                        <?= e($name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <button class="btn" type="submit">Зарегистрироваться</button>
    </form>

    <p class="muted">Уже есть аккаунт? <a href="login.php">Войти</a></p>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>

<?php
require __DIR__ . '/config.php';
require_auth();

$id = (int) ($_SESSION['id'] ?? 0);
$user = find_user_by_id($id);

if ($user === null) {
    unset($_SESSION['auth'], $_SESSION['login'], $_SESSION['id']);
    set_flash('error', 'Пользователь не найден. Войдите в аккаунт заново.');
    redirect('login.php');
}

$errors = [];
$values = [
    'last_name' => (string) $user['last_name'],
    'first_name' => (string) $user['first_name'],
    'patronymic' => (string) $user['patronymic'],
    'birth_date' => format_birth_date((string) $user['birth_date']),
    'email' => (string) $user['email'],
    'country' => (string) $user['country'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $personData, $birthDateForDb] = validate_person_data($_POST);
    $values = array_merge($values, $personData);

    if ($errors === []) {
        $lastName = $personData['last_name'];
        $firstName = $personData['first_name'];
        $patronymic = $personData['patronymic'];
        $email = $personData['email'];
        $country = $personData['country'];

        $stmt = db()->prepare(
            'UPDATE users
             SET last_name = ?, first_name = ?, patronymic = ?,
                 birth_date = ?, email = ?, country = ?
             WHERE id = ?'
        );
        $stmt->bind_param(
            'ssssssi',
            $lastName,
            $firstName,
            $patronymic,
            $birthDateForDb,
            $email,
            $country,
            $id
        );
        $stmt->execute();
        $stmt->close();

        set_flash('success', 'Данные профиля обновлены.');
        redirect('account.php');
    }
}

$pageTitle = 'Личный кабинет';
require __DIR__ . '/partials/header.php';
?>
<section class="card card-narrow">
    <span class="badge">Личный кабинет</span>
    <h1>Редактирование профиля</h1>
    <p class="muted">
        Вы редактируете только свой профиль. Логин и пароль на этой странице не изменяются.
    </p>

    <div class="account-note">
        <span>Логин:</span>
        <strong><?= e($user['login']) ?></strong>
        <a href="profile.php?id=<?= (int) $user['id'] ?>">Открыть публичный профиль</a>
    </div>

    <form method="post" action="" class="form" novalidate>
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

        <button class="btn" type="submit">Сохранить изменения</button>
    </form>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>

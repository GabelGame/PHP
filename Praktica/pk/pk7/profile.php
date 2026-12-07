<?php
require __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$user = $id !== null && $id !== false && $id > 0 ? find_user_by_id((int) $id) : null;

if ($user === null) {
    http_response_code(404);
    $pageTitle = 'Профиль не найден';
    require __DIR__ . '/partials/header.php';
    ?>
    <section class="card card-narrow">
        <h1>Профиль не найден</h1>
        <p>Пользователь с таким идентификатором не зарегистрирован.</p>
        <p><a class="btn" href="users.php">К списку пользователей</a></p>
    </section>
    <?php
    require __DIR__ . '/partials/footer.php';
    exit;
}

$fullName = trim($user['last_name'] . ' ' . $user['first_name'] . ' ' . $user['patronymic']);
$pageTitle = 'Профиль: ' . $fullName;
$age = calculate_age((string) $user['birth_date']);

$registeredAt = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', (string) $user['reg_date']);
$registeredLabel = $registeredAt !== false ? $registeredAt->format('d.m.Y') : '—';

$isOwnProfile = is_auth() && (int) ($_SESSION['id'] ?? 0) === (int) $user['id'];
$initials = mb_strtoupper(
    mb_substr((string) $user['last_name'], 0, 1) . mb_substr((string) $user['first_name'], 0, 1)
);

require __DIR__ . '/partials/header.php';
?>
<section class="card profile-card">
    <div class="profile-head">
        <div class="avatar" aria-hidden="true"><?= e($initials) ?></div>
        <div>
            <span class="badge">Профиль пользователя</span>
            <h1><?= e($fullName) ?></h1>
            <p class="muted">Логин: <strong><?= e($user['login']) ?></strong></p>
        </div>
    </div>

    <dl class="profile-data">
        <div>
            <dt>Фамилия</dt>
            <dd><?= e($user['last_name']) ?></dd>
        </div>
        <div>
            <dt>Имя</dt>
            <dd><?= e($user['first_name']) ?></dd>
        </div>
        <div>
            <dt>Отчество</dt>
            <dd><?= e($user['patronymic']) ?></dd>
        </div>
        <div>
            <dt>Возраст</dt>
            <dd><?= $age !== null ? e(age_label($age)) : '—' ?></dd>
        </div>
        <div>
            <dt>Страна</dt>
            <dd><?= e($user['country']) ?></dd>
        </div>
        <div>
            <dt>На сайте с</dt>
            <dd><?= e($registeredLabel) ?></dd>
        </div>
    </dl>

    <p class="actions">
        <a class="btn btn-ghost" href="users.php">К списку пользователей</a>
        <?php if ($isOwnProfile): ?>
            <a class="btn" href="account.php">Редактировать профиль</a>
        <?php endif; ?>
    </p>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>

<?php
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'practice7';

const COUNTRIES = [
    'Россия' => 'Россия',
    'Беларусь' => 'Беларусь',
    'Казахстан' => 'Казахстан',
    'Армения' => 'Армения',
    'Грузия' => 'Грузия',
    'Азербайджан' => 'Азербайджан',
    'Узбекистан' => 'Узбекистан',
    'Кыргызстан' => 'Кыргызстан',
    'Таджикистан' => 'Таджикистан',
    'Молдова' => 'Молдова',
    'Украина' => 'Украина',
    'Другая' => 'Другая',
];

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function db(): mysqli
{
    static $link = null;

    if ($link instanceof mysqli) {
        return $link;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        $link = new mysqli(DB_HOST, DB_USER, DB_PASS);
        $link->set_charset('utf8mb4');

        try {
            $link->select_db(DB_NAME);
        } catch (mysqli_sql_exception $e) {
            if ((int) $e->getCode() !== 1049) {
                throw $e;
            }

            $link->query(
                'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '`
                 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
            );
            $link->select_db(DB_NAME);
        }
    } catch (Throwable $e) {
        http_response_code(500);
        exit(
            'Не удалось подключиться к базе данных. '
            . 'Запустите MySQL и проверьте параметры подключения в config.php. '
            . 'Подробности: ' . e($e->getMessage())
        );
    }

    $tableExists = $link->query("SHOW TABLES LIKE 'users'")->num_rows > 0;

    if (!$tableExists) {
        $link->query(
            'CREATE TABLE users (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                login VARCHAR(10) NOT NULL,
                password VARCHAR(255) NOT NULL,
                last_name VARCHAR(100) NOT NULL,
                first_name VARCHAR(100) NOT NULL,
                patronymic VARCHAR(100) NOT NULL,
                birth_date DATE NOT NULL,
                email VARCHAR(255) NOT NULL,
                country VARCHAR(50) NOT NULL,
                reg_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                UNIQUE KEY users_login_unique (login)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    $count = (int) $link->query('SELECT COUNT(*) AS total FROM users')->fetch_assoc()['total'];

    if ($count === 0) {
        $seed = [
            ['user', '12345', 'Иванов', 'Иван', 'Иванович', '1990-01-01', 'user@example.com', 'Россия'],
            ['admin', '123', 'Петров', 'Пётр', 'Петрович', '1985-05-05', 'admin@example.com', 'Россия'],
        ];

        $stmt = $link->prepare(
            'INSERT INTO users
                (login, password, last_name, first_name, patronymic, birth_date, email, country)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        foreach ($seed as $row) {
            [$login, $plainPassword, $lastName, $firstName, $patronymic, $birthDate, $email, $country] = $row;
            $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
            $stmt->bind_param(
                'ssssssss',
                $login,
                $passwordHash,
                $lastName,
                $firstName,
                $patronymic,
                $birthDate,
                $email,
                $country
            );
            $stmt->execute();
        }

        $stmt->close();
    }

    return $link;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_auth(): bool
{
    return !empty($_SESSION['auth']);
}

function current_login(): string
{
    return (string) ($_SESSION['login'] ?? '');
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

function get_flash(string $type): ?string
{
    if (empty($_SESSION['flash'][$type])) {
        return null;
    }

    $message = (string) $_SESSION['flash'][$type];
    unset($_SESSION['flash'][$type]);

    return $message;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function require_auth(): void
{
    if (!is_auth()) {
        set_flash('error', 'Для доступа к этой странице нужно авторизоваться.');
        redirect('login.php');
    }
}

function find_user_by_login(string $login): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE login = ? LIMIT 1');
    $stmt->bind_param('s', $login);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $user ?: null;
}

function find_user_by_id(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $user ?: null;
}

function login_user(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['auth'] = true;
    $_SESSION['login'] = (string) $user['login'];
    $_SESSION['id'] = (int) $user['id'];
}

function parse_birth_date(string $value): ?string
{
    $date = DateTimeImmutable::createFromFormat('!d.m.Y', $value);

    if ($date === false || $date->format('d.m.Y') !== $value) {
        return null;
    }

    return $date->format('Y-m-d');
}

function format_birth_date(string $dbDate): string
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dbDate);

    return $date !== false ? $date->format('d.m.Y') : '';
}

function validate_person_data(array $input): array
{
    $data = [
        'last_name' => trim((string) ($input['last_name'] ?? '')),
        'first_name' => trim((string) ($input['first_name'] ?? '')),
        'patronymic' => trim((string) ($input['patronymic'] ?? '')),
        'birth_date' => trim((string) ($input['birth_date'] ?? '')),
        'email' => trim((string) ($input['email'] ?? '')),
        'country' => (string) ($input['country'] ?? ''),
    ];

    $errors = [];
    $birthDateForDb = null;

    $nameErrors = [
        'last_name' => 'Введите фамилию.',
        'first_name' => 'Введите имя.',
        'patronymic' => 'Введите отчество.',
    ];

    foreach ($nameErrors as $field => $message) {
        if ($data[$field] === '') {
            $errors[$field] = $message;
        } elseif (mb_strlen($data[$field]) > 100) {
            $errors[$field] = 'Значение не должно быть длиннее 100 символов.';
        }
    }

    if ($data['birth_date'] === '') {
        $errors['birth_date'] = 'Введите дату рождения.';
    } else {
        $birthDateForDb = parse_birth_date($data['birth_date']);

        if ($birthDateForDb === null) {
            $errors['birth_date'] = 'Введите дату в формате день.месяц.год (например, 31.12.1990).';
        } elseif ($birthDateForDb > date('Y-m-d')) {
            $errors['birth_date'] = 'Дата рождения не может быть в будущем.';
        }
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Введите email.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email.';
    } elseif (mb_strlen($data['email']) > 255) {
        $errors['email'] = 'Email не должен быть длиннее 255 символов.';
    }

    if ($data['country'] === '' || !isset(COUNTRIES[$data['country']])) {
        $errors['country'] = 'Выберите страну из списка.';
    }

    return [$errors, $data, $birthDateForDb];
}

function calculate_age(string $birthDate): ?int
{
    $birth = DateTimeImmutable::createFromFormat('!Y-m-d', $birthDate);

    if ($birth === false) {
        return null;
    }

    $today = new DateTimeImmutable('today');

    if ($birth > $today) {
        return null;
    }

    return $birth->diff($today)->y;
}

function age_label(int $age): string
{
    $lastTwo = $age % 100;
    $lastOne = $age % 10;

    if ($lastTwo >= 11 && $lastTwo <= 19) {
        return $age . ' лет';
    }

    if ($lastOne === 1) {
        return $age . ' год';
    }

    if ($lastOne >= 2 && $lastOne <= 4) {
        return $age . ' года';
    }

    return $age . ' лет';
}

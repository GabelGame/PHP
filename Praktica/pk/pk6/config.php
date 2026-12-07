<?php
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'test';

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
        $link = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $link->set_charset('utf8mb4');
    } catch (Throwable $e) {
        http_response_code(500);
        exit(
            'Не удалось подключиться к базе данных. '
            . 'Запустите MySQL, создайте базу данных «' . DB_NAME . '» '
            . 'и импортируйте файл schema.sql. '
            . 'Подробности: ' . e($e->getMessage())
        );
    }

    $link->query(
        'CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            login VARCHAR(10) NOT NULL,
            password VARCHAR(12) NOT NULL,
            email VARCHAR(255) NOT NULL,
            birth_date DATE NOT NULL,
            country VARCHAR(50) NOT NULL,
            reg_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY users_login_unique (login)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $count = (int) $link->query('SELECT COUNT(*) AS total FROM users')->fetch_assoc()['total'];

    if ($count === 0) {
        $seed = [
            ['user', '12345', 'user@example.com', '1990-01-01', 'Россия'],
            ['admin', '123', 'admin@example.com', '1985-05-05', 'Россия'],
        ];

        $stmt = $link->prepare(
            'INSERT INTO users (login, password, email, birth_date, country) VALUES (?, ?, ?, ?, ?)'
        );

        foreach ($seed as $row) {
            [$login, $password, $email, $birthDate, $country] = $row;
            $stmt->bind_param('sssss', $login, $password, $email, $birthDate, $country);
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

function login_user(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['auth'] = true;
    $_SESSION['login'] = (string) $user['login'];
    $_SESSION['id'] = (int) $user['id'];
}

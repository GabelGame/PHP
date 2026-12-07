<?php
// Практика 3. БД SQL в PHP
// База данных: mydb, таблица: users

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root';
$pass = '';
$name = 'mydb';

try {
    $link = new mysqli($host, $user, $pass);
    $link->set_charset('utf8mb4');
    $link->query(
        'CREATE DATABASE IF NOT EXISTS mydb
         CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );
    $link->select_db('mydb');
    $link->query(
        'CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(50) NOT NULL,
            age INT NOT NULL DEFAULT 0,
            salary INT NOT NULL DEFAULT 0,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );
} catch (Throwable $e) {
    exit('Ошибка подключения к базе данных: ' . htmlspecialchars($e->getMessage()));
}

function reset_users(mysqli $link): void
{
    $link->query('TRUNCATE TABLE users');
    $link->query(
        "INSERT INTO users (id, name, age, salary) VALUES
            (1, 'user1', 23, 400),
            (2, 'user2', 25, 500),
            (3, 'user3', 23, 500),
            (4, 'user4', 30, 900),
            (5, 'user5', 27, 500),
            (6, 'user6', 28, 900)"
    );
}

function show_result(mysqli_result $result): void
{
    $rows = $result->fetch_all(MYSQLI_ASSOC);

    if ($rows === []) {
        echo '<p>Нет записей.</p>';
        return;
    }

    echo '<table border="1" cellpadding="4" cellspacing="0">';
    echo '<tr>';
    foreach (array_keys($rows[0]) as $column) {
        echo '<th>' . htmlspecialchars((string) $column) . '</th>';
    }
    echo '</tr>';

    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $value) {
            echo '<td>' . htmlspecialchars((string) $value) . '</td>';
        }
        echo '</tr>';
    }

    echo '</table>';
}

function select_and_show(mysqli $link, string $sql): void
{
    echo '<p><code>' . htmlspecialchars($sql) . '</code></p>';
    show_result($link->query($sql));
}

reset_users($link);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Практика 3. БД SQL в PHP</title>
</head>
<body>

<h1>Практика 3. БД SQL в PHP</h1>
<p>База данных <code>mydb</code>, таблица <code>users</code>.</p>

<h2>Задание 1. Создание базы и таблицы</h2>
<p>База <code>mydb</code> и таблица <code>users</code> созданы, добавлены 6 работников.</p>
<?php show_result($link->query('SELECT * FROM users')); ?>

<h2>Задание 2. Дамп таблицы</h2>
<p>Дамп находится в файле <code>schema.sql</code>.</p>

<h2>Задание 3. Тестовый код</h2>
<?php
$query = 'SELECT * FROM users';
$res = $link->query($query);
echo '<pre>';
var_dump($res);
echo '</pre>';
?>

<h2>Задание 4. Получение строк по одной</h2>
<?php
$res = $link->query('SELECT * FROM users');
for ($i = 1; $i <= 7; $i++) {
    $row = mysqli_fetch_assoc($res);
    echo '<pre>';
    echo 'row' . $i . ' = ';
    var_dump($row);
    echo '</pre>';
}
?>

<h2>Задание 5. Запись строк в массив</h2>
<?php
$res = $link->query('SELECT * FROM users');
$data = [];
for ($i = 1; $i <= 6; $i++) {
    $row = mysqli_fetch_assoc($res);
    $data[] = $row;
}
echo '<pre>';
var_dump($data);
echo '</pre>';
?>

<h2>Задание 6. Массив через цикл</h2>
<?php
$res = $link->query('SELECT * FROM users');
for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
echo '<pre>';
var_dump($data);
echo '</pre>';
?>

<h2>Задание 7. Имя первого работника</h2>
<?php
echo htmlspecialchars($data[0]['name']);
?>

<h2>Задание 8. Имя и возраст второго работника</h2>
<?php
echo htmlspecialchars($data[1]['name'] . ' ' . $data[1]['age']);
?>

<h2>Задание 9. Имя, возраст и зарплата третьего работника</h2>
<?php
echo htmlspecialchars($data[2]['name'] . ' ' . $data[2]['age'] . ' ' . $data[2]['salary']);
?>

<h2>Задание 10. Юзер с id = 3</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE id = 3'); ?>

<h2>Задание 11. Юзеры с зарплатой 900</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE salary = 900'); ?>

<h2>Задание 12. Юзеры в возрасте 23 года</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE age = 23'); ?>

<h2>Задание 13. Зарплата более 400</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE salary > 400'); ?>

<h2>Задание 14. Зарплата равна или больше 500</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE salary >= 500'); ?>

<h2>Задание 15. Зарплата не равна 500</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE salary != 500'); ?>

<h2>Задание 16. Зарплата равна или меньше 500</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE salary <= 500'); ?>

<h2>Задание 17. Возраст от 25 (не включительно) до 28 (включительно)</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE age > 25 AND age <= 28'); ?>

<h2>Задание 18. Юзер user1</h2>
<?php select_and_show($link, "SELECT * FROM users WHERE name = 'user1'"); ?>

<h2>Задание 19. Юзеры user1 и user2</h2>
<?php select_and_show($link, "SELECT * FROM users WHERE name = 'user1' OR name = 'user2'"); ?>

<h2>Задание 20. Все, кроме user3</h2>
<?php select_and_show($link, "SELECT * FROM users WHERE name != 'user3'"); ?>

<h2>Задание 21. Возраст 27 или зарплата 1000</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE age = 27 OR salary = 1000'); ?>

<h2>Задание 22. Возраст 27 или зарплата не равна 400</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE age = 27 OR salary != 400'); ?>

<h2>Задание 23. Возраст от 23 до 27 (не включая 27) или зарплата 1000</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE (age >= 23 AND age < 27) OR salary = 1000'); ?>

<h2>Задание 24. Возраст от 23 до 27 или зарплата от 400 до 1000</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE (age >= 23 AND age <= 27) OR (salary >= 400 AND salary <= 1000)'); ?>

<h2>Задание 25. Имя, возраст и зарплата</h2>
<?php select_and_show($link, 'SELECT name, age, salary FROM users'); ?>

<h2>Задание 26. Имена всех работников</h2>
<?php select_and_show($link, 'SELECT name FROM users'); ?>

<h2>Задание 27. Новый юзер user7</h2>
<?php
$link->query("INSERT INTO users (name, age, salary) VALUES ('user7', 26, 300)");
echo '<p>Юзер user7 добавлен.</p>';
show_result($link->query('SELECT * FROM users'));
?>

<h2>Задание 28. Новый юзер xxxx без возраста и зарплаты</h2>
<?php
$link->query("INSERT INTO users (name) VALUES ('xxxx')");
echo '<p>Юзер xxxx добавлен.</p>';
show_result($link->query('SELECT * FROM users'));
?>

<h2>Задание 28 (продолжение). Восстановление таблицы из дампа</h2>
<?php
reset_users($link);
echo '<p>Таблица восстановлена в исходное состояние.</p>';
show_result($link->query('SELECT * FROM users'));
?>

<h2>Задание 29. Юзеру с id 4 возраст 35</h2>
<?php
$link->query('UPDATE users SET age = 35 WHERE id = 4');
echo '<p>Возраст обновлён.</p>';
show_result($link->query('SELECT * FROM users'));
?>

<h2>Задание 30. Зарплата 500 заменена на 700</h2>
<?php
$link->query('UPDATE users SET salary = 700 WHERE salary = 500');
echo '<p>Зарплата обновлена.</p>';
show_result($link->query('SELECT * FROM users'));
?>

<h2>Задание 31. Возраст 23 для id больше 2 и меньше или равно 5</h2>
<?php
$link->query('UPDATE users SET age = 23 WHERE id > 2 AND id <= 5');
echo '<p>Возраст обновлён.</p>';
show_result($link->query('SELECT * FROM users'));
?>

<h2>Задание 32. Удаление юзера с id 7</h2>
<?php
$link->query('DELETE FROM users WHERE id = 7');
echo '<p>Юзер с id 7 удалён.</p>';
show_result($link->query('SELECT * FROM users'));
?>

<h2>Задание 33. Удаление всех юзеров с возрастом 23</h2>
<?php
$link->query('DELETE FROM users WHERE age = 23');
echo '<p>Юзеры с возрастом 23 удалены.</p>';
show_result($link->query('SELECT * FROM users'));
?>

<h2>Задание 34. Удаление всех юзеров</h2>
<?php
$link->query('DELETE FROM users');
echo '<p>Все юзеры удалены.</p>';
show_result($link->query('SELECT * FROM users'));

reset_users($link);
echo '<p>Таблица снова восстановлена из дампа для следующих заданий.</p>';
?>

<h2>Задание 35. Сортировка по возрастанию зарплаты</h2>
<?php select_and_show($link, 'SELECT * FROM users ORDER BY salary'); ?>

<h2>Задание 36. Сортировка по убыванию зарплаты</h2>
<?php select_and_show($link, 'SELECT * FROM users ORDER BY salary DESC'); ?>

<h2>Задание 37. Сортировка по имени</h2>
<?php select_and_show($link, 'SELECT * FROM users ORDER BY name'); ?>

<h2>Задание 38. Зарплата 500, сортировка по возрасту</h2>
<?php select_and_show($link, 'SELECT * FROM users WHERE salary = 500 ORDER BY age'); ?>

<h2>Задание 39. Сортировка по имени и зарплате</h2>
<?php select_and_show($link, 'SELECT * FROM users ORDER BY name, salary'); ?>

<h2>Задание 40. Первые 4 юзера</h2>
<?php select_and_show($link, 'SELECT * FROM users LIMIT 4'); ?>

<h2>Задание 41. Со второго юзера 3 штуки</h2>
<?php select_and_show($link, 'SELECT * FROM users LIMIT 1, 3'); ?>

<h2>Задание 42. Сортировка по возрастанию зарплаты, первые 3</h2>
<?php select_and_show($link, 'SELECT * FROM users ORDER BY salary LIMIT 3'); ?>

<h2>Задание 43. Сортировка по убыванию зарплаты, первые 3</h2>
<?php select_and_show($link, 'SELECT * FROM users ORDER BY salary DESC LIMIT 3'); ?>

<h2>Задание 44. Количество юзеров с зарплатой 300</h2>
<?php
$row = $link->query('SELECT COUNT(*) AS count FROM users WHERE salary = 300')->fetch_assoc();
echo '<p>Количество: ' . htmlspecialchars((string) $row['count']) . '</p>';
?>

<h2>Задание 45. Количество юзеров с зарплатой 300 или возрастом 23</h2>
<?php
$row = $link->query('SELECT COUNT(*) AS count FROM users WHERE salary = 300 OR age = 23')->fetch_assoc();
echo '<p>Количество: ' . htmlspecialchars((string) $row['count']) . '</p>';
?>

</body>
</html>
<?php
$link->close();
?>

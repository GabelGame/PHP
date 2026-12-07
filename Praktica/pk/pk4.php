<?php
// Практика 4. Связывание таблиц
// База данных: mydb4

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root';
$pass = '';
$name = 'mydb4';

try {
    $link = new mysqli($host, $user, $pass);
    $link->set_charset('utf8mb4');
    $link->query(
        'CREATE DATABASE IF NOT EXISTS mydb4
         CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );
    $link->select_db('mydb4');
} catch (Throwable $e) {
    exit('Ошибка подключения к базе данных: ' . htmlspecialchars($e->getMessage()));
}

function create_tables(mysqli $link): void
{
    $link->query(
        'CREATE TABLE IF NOT EXISTS categories (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            parent_id INT UNSIGNED NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $link->query(
        'CREATE TABLE IF NOT EXISTS products (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            price INT NOT NULL DEFAULT 0,
            count INT NOT NULL DEFAULT 0,
            category_id INT UNSIGNED NULL,
            subcategory_id INT UNSIGNED NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $link->query(
        'CREATE TABLE IF NOT EXISTS subcategories (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            category_id INT UNSIGNED NOT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $link->query(
        'CREATE TABLE IF NOT EXISTS product_categories (
            product_id INT UNSIGNED NOT NULL,
            category_id INT UNSIGNED NOT NULL,
            PRIMARY KEY (product_id, category_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $link->query(
        'CREATE TABLE IF NOT EXISTS seas (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $link->query(
        'CREATE TABLE IF NOT EXISTS rivers (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            sea_id INT UNSIGNED NOT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $link->query(
        'CREATE TABLE IF NOT EXISTS countries (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $link->query(
        'CREATE TABLE IF NOT EXISTS cities (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            country_id INT UNSIGNED NOT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );

    $link->query(
        'CREATE TABLE IF NOT EXISTS family_users (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            father_id INT UNSIGNED NULL,
            mother_id INT UNSIGNED NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );
}

function seed_tables(mysqli $link): void
{
    if ((int) $link->query('SELECT COUNT(*) AS c FROM categories')->fetch_assoc()['c'] === 0) {
        $link->query(
            "INSERT INTO categories (id, name, parent_id) VALUES
                (1, 'category1', NULL),
                (2, 'category2', 1),
                (3, 'category3', 2)"
        );
    }

    if ((int) $link->query('SELECT COUNT(*) AS c FROM products')->fetch_assoc()['c'] === 0) {
        $link->query(
            "INSERT INTO products (id, name, price, count, category_id, subcategory_id) VALUES
                (1, 'product1', 100, 5, 1, 1),
                (2, 'product2', 200, 6, 2, 2),
                (3, 'product3', 300, 7, 3, 3)"
        );
    }

    if ((int) $link->query('SELECT COUNT(*) AS c FROM subcategories')->fetch_assoc()['c'] === 0) {
        $link->query(
            "INSERT INTO subcategories (id, name, category_id) VALUES
                (1, 'subcategory1', 1),
                (2, 'subcategory2', 2),
                (3, 'subcategory3', 3)"
        );
    }

    if ((int) $link->query('SELECT COUNT(*) AS c FROM product_categories')->fetch_assoc()['c'] === 0) {
        $link->query(
            'INSERT INTO product_categories (product_id, category_id) VALUES
                (1, 1), (1, 2), (1, 3),
                (2, 1), (2, 3),
                (3, 1)'
        );
    }

    if ((int) $link->query('SELECT COUNT(*) AS c FROM seas')->fetch_assoc()['c'] === 0) {
        $link->query("INSERT INTO seas (id, name) VALUES (1, 'Чёрное море'), (2, 'Азовское море')");
    }

    if ((int) $link->query('SELECT COUNT(*) AS c FROM rivers')->fetch_assoc()['c'] === 0) {
        $link->query(
            "INSERT INTO rivers (id, name, sea_id) VALUES
                (1, 'Дон', 2),
                (2, 'Кубань', 2),
                (3, 'Днепр', 1)"
        );
    }

    if ((int) $link->query('SELECT COUNT(*) AS c FROM countries')->fetch_assoc()['c'] === 0) {
        $link->query("INSERT INTO countries (id, name) VALUES (1, 'Россия'), (2, 'Беларусь')");
    }

    if ((int) $link->query('SELECT COUNT(*) AS c FROM cities')->fetch_assoc()['c'] === 0) {
        $link->query(
            "INSERT INTO cities (id, name, country_id) VALUES
                (1, 'Москва', 1),
                (2, 'Санкт-Петербург', 1),
                (3, 'Минск', 2)"
        );
    }

    if ((int) $link->query('SELECT COUNT(*) AS c FROM family_users')->fetch_assoc()['c'] === 0) {
        $link->query(
            "INSERT INTO family_users (id, name, father_id, mother_id) VALUES
                (1, 'user1', 3, 4),
                (2, 'user2', 3, 4),
                (3, 'user3', NULL, NULL),
                (4, 'user4', NULL, NULL)"
        );
    }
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

create_tables($link);
seed_tables($link);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Практика 4. Связывание таблиц</title>
</head>
<body>

<h1>Практика 4. Связывание таблиц</h1>
<p>База данных <code>mydb4</code>.</p>

<h2>Задание 1. Товары и категории</h2>
<p>Таблицы <code>categories</code> и <code>products</code> созданы.
Товар хранит <code>category_id</code> — ссылку на категорию.</p>
<?php select_and_show($link, 'SELECT * FROM categories'); ?>
<?php select_and_show($link, 'SELECT * FROM products'); ?>

<h2>Задание 2. Реки и моря</h2>
<p>Таблицы <code>seas</code> и <code>rivers</code> созданы.
Река хранит <code>sea_id</code> — ссылку на море.</p>
<?php select_and_show($link, 'SELECT * FROM seas'); ?>
<?php select_and_show($link, 'SELECT * FROM rivers'); ?>

<h2>Задание 3. Города и страны</h2>
<p>Таблицы <code>countries</code> и <code>cities</code> созданы.
Город хранит <code>country_id</code> — ссылку на страну.</p>
<?php select_and_show($link, 'SELECT * FROM countries'); ?>
<?php select_and_show($link, 'SELECT * FROM cities'); ?>

<h2>Задание 4. Товары вместе с категориями</h2>
<?php
select_and_show(
    $link,
    'SELECT products.name AS product_name, categories.name AS category_name
     FROM products
     LEFT JOIN categories ON categories.id = products.category_id'
);
?>

<h2>Задание 5. Структура: подкатегории</h2>
<p>Таблица <code>subcategories</code> хранит <code>category_id</code>.
Товар хранит <code>subcategory_id</code>. Получается цепочка:
товар → подкатегория → категория.</p>
<?php select_and_show($link, 'SELECT * FROM subcategories'); ?>

<h2>Задание 6. Товары с подкатегориями и категориями</h2>
<?php
select_and_show(
    $link,
    'SELECT products.name AS product_name,
            subcategories.name AS subcategory_name,
            categories.name AS category_name
     FROM products
     LEFT JOIN subcategories ON subcategories.id = products.subcategory_id
     LEFT JOIN categories ON categories.id = subcategories.category_id'
);
?>

<h2>Задание 7. Подкатегории с категориями</h2>
<?php
select_and_show(
    $link,
    'SELECT subcategories.name AS subcategory_name, categories.name AS category_name
     FROM subcategories
     LEFT JOIN categories ON categories.id = subcategories.category_id'
);
?>

<h2>Задание 8. Товар в нескольких категориях</h2>
<p>Добавлена таблица-связка <code>product_categories</code>
(<code>product_id</code>, <code>category_id</code>).</p>
<?php select_and_show($link, 'SELECT * FROM product_categories'); ?>

<h2>Задание 9. Товары с категориями через связку</h2>
<?php
select_and_show(
    $link,
    'SELECT products.name AS product_name, categories.name AS category_name
     FROM products
     LEFT JOIN product_categories ON product_categories.product_id = products.id
     LEFT JOIN categories ON categories.id = product_categories.category_id'
);
?>

<h2>Задание 10. Список товаров с категориями</h2>
<?php
$rows = $link->query(
    'SELECT products.name AS product_name, categories.name AS category_name
     FROM products
     LEFT JOIN product_categories ON product_categories.product_id = products.id
     LEFT JOIN categories ON categories.id = product_categories.category_id'
)->fetch_all(MYSQLI_ASSOC);

$grouped = [];
foreach ($rows as $row) {
    $grouped[$row['product_name']][] = $row['category_name'];
}

echo '<ul>';
foreach ($grouped as $product => $categories) {
    echo '<li>' . htmlspecialchars($product) . ': '
        . htmlspecialchars(implode(', ', $categories)) . '</li>';
}
echo '</ul>';
?>

<h2>Задание 11. Вложенные категории</h2>
<p>В таблице <code>categories</code> есть поле <code>parent_id</code> —
ссылка на родительскую категорию в этой же таблице.</p>
<?php select_and_show($link, 'SELECT * FROM categories'); ?>

<h2>Задание 12. Категория с родительской категорией</h2>
<?php
select_and_show(
    $link,
    'SELECT categories.name AS category_name, parents.name AS parent_name
     FROM categories
     LEFT JOIN categories AS parents ON parents.id = categories.parent_id'
);
?>

<h2>Задание 13. Категория с родителем и прародителем</h2>
<?php
select_and_show(
    $link,
    'SELECT categories.name AS category_name,
            parents.name AS parent_name,
            grandparents.name AS grandparent_name
     FROM categories
     LEFT JOIN categories AS parents ON parents.id = categories.parent_id
     LEFT JOIN categories AS grandparents ON grandparents.id = parents.parent_id'
);
?>

<h2>Задание 14. Юзеры, у которых есть отец и мать</h2>
<p>Таблица <code>family_users</code> содержит поля
<code>father_id</code> и <code>mother_id</code> — ссылки на эту же таблицу.</p>
<?php select_and_show($link, 'SELECT * FROM family_users'); ?>

<h2>Задание 15. Юзер с отцом и матерью</h2>
<?php
select_and_show(
    $link,
    'SELECT family_users.name AS user_name,
            fathers.name AS father_name,
            mothers.name AS mother_name
     FROM family_users
     LEFT JOIN family_users AS fathers ON fathers.id = family_users.father_id
     LEFT JOIN family_users AS mothers ON mothers.id = family_users.mother_id'
);
?>

<h2>Задание 16. Структура хранения родственных связей</h2>
<p>Используется одна таблица <code>family_users</code>:
<code>id</code>, <code>name</code>, <code>father_id</code>, <code>mother_id</code>.
Поля <code>father_id</code> и <code>mother_id</code> ссылаются на <code>id</code>
этой же таблицы, поэтому один и тот же человек может быть и ребёнком, и родителем.</p>
<?php
show_result($link->query('SHOW CREATE TABLE family_users'));
?>

</body>
</html>
<?php
$link->close();
?>

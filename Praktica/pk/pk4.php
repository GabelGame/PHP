<meta charset="utf-8">
<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$name = 'mydb';

$link = mysqli_connect($host, $user, $pass, $name) or die(mysqli_connect_error());
mysqli_query($link, "SET NAMES 'utf8'");

// задание 1
$query = "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

$query = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price INT NOT NULL,
    count INT NOT NULL,
    category_id INT NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 2
$query = "CREATE TABLE IF NOT EXISTS seas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

$query = "CREATE TABLE IF NOT EXISTS rivers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    sea_id INT NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 3
$query = "CREATE TABLE IF NOT EXISTS countries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

$query = "CREATE TABLE IF NOT EXISTS cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    country_id INT NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 4
$query = "SELECT 
    products.name as product_name, 
    categories.name as category_name 
FROM products 
LEFT JOIN categories ON categories.id = products.category_id";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
var_dump($data);

// задание 5
$query = "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

$query = "CREATE TABLE IF NOT EXISTS subcategories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category_id INT NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

$query = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    subcategory_id INT NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 6
$query = "SELECT 
    products.name as product_name, 
    subcategories.name as subcategory_name, 
    categories.name as category_name 
FROM products 
LEFT JOIN subcategories ON subcategories.id = products.subcategory_id 
LEFT JOIN categories ON categories.id = subcategories.category_id";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
var_dump($data);

// задание 7
$query = "SELECT 
    subcategories.name as subcategory_name, 
    categories.name as category_name 
FROM subcategories 
LEFT JOIN categories ON categories.id = subcategories.category_id";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
var_dump($data);

// задание 8
$query = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

$query = "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

$query = "CREATE TABLE IF NOT EXISTS products_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    category_id INT NOT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 9
$query = "SELECT 
    products.name as product_name, 
    categories.name as category_name 
FROM products 
LEFT JOIN products_categories ON products_categories.product_id = products.id 
LEFT JOIN categories ON products_categories.category_id = categories.id";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
var_dump($data);

// задание 10
$result = [];
foreach ($data as $elem) {
    $result[$elem['product_name']][] = $elem['category_name'];
}

echo '<ul>';
foreach ($result as $product => $cats) {
    echo '<li>' . $product . ': ' . implode(', ', $cats) . '</li>';
}
echo '</ul>';

// задание 11
$query = "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    parent_id INT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 12
$query = "SELECT 
    categories.name as category_name, 
    parents.name as parent_name 
FROM categories 
LEFT JOIN categories as parents ON parents.id = categories.parent_id";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
var_dump($data);

// задание 13
$query = "SELECT 
    categories.name as category_name, 
    parents.name as parent_name, 
    grandparents.name as grandparent_name 
FROM categories 
LEFT JOIN categories as parents ON parents.id = categories.parent_id 
LEFT JOIN categories as grandparents ON grandparents.id = parents.parent_id";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
var_dump($data);

// задание 14
$query = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    father_id INT NULL,
    mother_id INT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 15
$query = "SELECT 
    users.name as user_name, 
    fathers.name as father_name, 
    mothers.name as mother_name 
FROM users 
LEFT JOIN users as fathers ON fathers.id = users.father_id 
LEFT JOIN users as mothers ON mothers.id = users.mother_id";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
var_dump($data);

// задание 16
$query = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    father_id INT NULL,
    mother_id INT NULL
)";
mysqli_query($link, $query) or die(mysqli_error($link));
?>

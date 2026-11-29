<meta charset="utf-8">
<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$name = 'mydb';

$link = mysqli_connect($host, $user, $pass, $name) or die(mysqli_connect_error());
mysqli_query($link, "SET NAMES 'utf8'");

// задание 1
/*
mysqli_query($link, "CREATE DATABASE IF NOT EXISTS mydb") or die(mysqli_error($link));
mysqli_select_db($link, 'mydb');

$query = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    age INT NOT NULL DEFAULT 0,
    salary INT NOT NULL DEFAULT 0
)";
mysqli_query($link, $query) or die(mysqli_error($link));

$query = "INSERT INTO users (name, age, salary) VALUES 
    ('user1', 23, 400),
    ('user2', 25, 500),
    ('user3', 23, 500),
    ('user4', 30, 900),
    ('user5', 27, 500),
    ('user6', 28, 900)";
mysqli_query($link, $query) or die(mysqli_error($link));
*/

// задание 2
/*
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `age` int(11) NOT NULL DEFAULT 0,
  `salary` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `users` (`id`, `name`, `age`, `salary`) VALUES
(1, 'user1', 23, 400),
(2, 'user2', 25, 500),
(3, 'user3', 23, 500),
(4, 'user4', 30, 900),
(5, 'user5', 27, 500),
(6, 'user6', 28, 900);
*/

// задание 3
$query = 'SELECT * FROM users';
$res = mysqli_query($link, $query) or die(mysqli_error($link));
var_dump($res);

// задание 4
$query = 'SELECT * FROM users';
$res = mysqli_query($link, $query) or die(mysqli_error($link));

$row1 = mysqli_fetch_assoc($res);
var_dump($row1);
$row2 = mysqli_fetch_assoc($res);
var_dump($row2);
$row3 = mysqli_fetch_assoc($res);
var_dump($row3);
$row4 = mysqli_fetch_assoc($res);
var_dump($row4);
$row5 = mysqli_fetch_assoc($res);
var_dump($row5);
$row6 = mysqli_fetch_assoc($res);
var_dump($row6);
$row7 = mysqli_fetch_assoc($res);
var_dump($row7);

// задание 5
$query = 'SELECT * FROM users';
$res = mysqli_query($link, $query) or die(mysqli_error($link));
$data = [];

$data[] = mysqli_fetch_assoc($res);
$data[] = mysqli_fetch_assoc($res);
$data[] = mysqli_fetch_assoc($res);
$data[] = mysqli_fetch_assoc($res);
$data[] = mysqli_fetch_assoc($res);
$data[] = mysqli_fetch_assoc($res);

// задание 6
$query = 'SELECT * FROM users';
$res = mysqli_query($link, $query) or die(mysqli_error($link));
for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
var_dump($data);

// задание 7
echo $data['name'] . '<br>';

// задание 8
echo $data['name'] . ' ' . $data['age'] . '<br>';

// задание 9
echo $data['name'] . ' ' . $data['age'] . ' ' . $data['salary'] . '<br>';

// задание 10
$query = "SELECT * FROM users WHERE id = 3";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 11
$query = "SELECT * FROM users WHERE salary = 900";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 12
$query = "SELECT * FROM users WHERE age = 23";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 13
$query = "SELECT * FROM users WHERE salary > 400";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 14
$query = "SELECT * FROM users WHERE salary >= 500";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 15
$query = "SELECT * FROM users WHERE salary != 500";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 16
$query = "SELECT * FROM users WHERE salary <= 500";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 17
$query = "SELECT * FROM users WHERE age > 25 AND age <= 28";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 18
$query = "SELECT * FROM users WHERE name = 'user1'";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 19
$query = "SELECT * FROM users WHERE name = 'user1' OR name = 'user2'";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 20
$query = "SELECT * FROM users WHERE name != 'user3'";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 21
$query = "SELECT * FROM users WHERE age = 27 OR salary = 1000";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 22
$query = "SELECT * FROM users WHERE age = 27 OR salary != 400";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 23
$query = "SELECT * FROM users WHERE (age >= 23 AND age < 27) OR salary = 1000";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 24
$query = "SELECT * FROM users WHERE (age >= 23 AND age <= 27) OR (salary >= 400 AND salary <= 1000)";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 25
$query = "SELECT name, age, salary FROM users";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 26
$query = "SELECT name FROM users";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 27
$query = "INSERT INTO users (name, age, salary) VALUES ('user7', 26, 300)";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 28
$query = "INSERT INTO users (name) VALUES ('xxxx')";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 28
mysqli_query($link, "TRUNCATE TABLE users") or die(mysqli_error($link));
$query = "INSERT INTO users (id, name, age, salary) VALUES 
    (1, 'user1', 23, 400),
    (2, 'user2', 25, 500),
    (3, 'user3', 23, 500),
    (4, 'user4', 30, 900),
    (5, 'user5', 27, 500),
    (6, 'user6', 28, 900)";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 29
$query = "UPDATE users SET age = 35 WHERE id = 4";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 30
$query = "UPDATE users SET salary = 700 WHERE salary = 500";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 31
$query = "UPDATE users SET age = 23 WHERE id > 2 AND id <= 5";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 32
$query = "DELETE FROM users WHERE id = 7";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 33
$query = "DELETE FROM users WHERE age = 23";
mysqli_query($link, $query) or die(mysqli_error($link));

// задание 34

// задание 35
$query = "SELECT * FROM users ORDER BY salary";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 36
$query = "SELECT * FROM users ORDER BY salary DESC";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 37
$query = "SELECT * FROM users ORDER BY name";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 38
$query = "SELECT * FROM users WHERE salary = 500 ORDER BY age";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 39
$query = "SELECT * FROM users ORDER BY name, salary";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 40
$query = "SELECT * FROM users LIMIT 4";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 41
$query = "SELECT * FROM users LIMIT 1, 3";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 42
$query = "SELECT * FROM users ORDER BY salary LIMIT 3";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 43
$query = "SELECT * FROM users ORDER BY salary DESC LIMIT 3";
$res = mysqli_query($link, $query) or die(mysqli_error($link));

// задание 44
$query = "SELECT COUNT(*) as count FROM users WHERE salary = 300";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
$data = mysqli_fetch_assoc($res);
var_dump($data['count']);

// задание 45
$query = "SELECT COUNT(*) as count FROM users WHERE salary = 300 OR age = 23";
$res = mysqli_query($link, $query) or die(mysqli_error($link));
$data = mysqli_fetch_assoc($res);
var_dump($data['count']);
?>

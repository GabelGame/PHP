<?php
//ЗАДАНИЕ 1
//$host = 'localhost';
//$user = 'root';
//$pass = '';

//$link = mysqli_connect($host, $user, $pass);
//if (!$link) {
//    die('Ошибка подключения: ' . mysqli_connect_error());
//}

//$sql_db = "CREATE DATABASE IF NOT EXISTS mydb";
//mysqli_query($link, $sql_db);

//mysqli_select_db($link, 'mydb');

//$sql_table = "CREATE TABLE IF NOT EXISTS users (
//    id INT AUTO_INCREMENT PRIMARY KEY,
//    name VARCHAR(50) NOT NULL,
//    age INT NOT NULL,
//    salary INT NOT NULL
//)";
//mysqli_query($link, $sql_table);
//
//$sql_insert = "INSERT INTO users (id, name, age, salary) VALUES
//    (1, 'user1', 23, 400),
//    (2, 'user2', 25, 500),
//    (3, 'user3', 23, 500),
//    (4, 'user4', 30, 900),
//    (5, 'user5', 27, 500),
//    (6, 'user6', 28, 900)
//    ON DUPLICATE KEY UPDATE id=id";
//mysqli_query($link, $sql_insert);
//ЗАДАНИЕ 2
//$link = mysqli_connect('localhost', 'root', '', 'mydb');
//mysqli_set_charset($link, "utf8");

//$sqlDump = "";
//$res = mysqli_query($link, "SHOW CREATE TABLE `users`");
//$row = mysqli_fetch_row($res);
//$sqlDump .= $row[1] . ";\n\n";

//$resData = mysqli_query($link, "SELECT * FROM `users`");
//while ($rowD = mysqli_fetch_assoc($resData)) {
//    $fields = array_keys($rowD);
//    $values = array_values($rowD);
//    $escapedValues = array_map(function($val) use ($link) {
//        return "'" . mysqli_real_escape_string($link, $val) . "'";
//    }, $values);
//    $sqlDump .= "INSERT INTO `users` (`" . implode("`, `", $fields) . "`) VALUES (" . implode(", ", $escapedValues) . ");\n";
//}

//file_put_contents('users_dump.sql', $sqlDump);
//ЗАДАНИЕ 3
//$host = 'localhost';
//$user = 'root';
//$pass = '';
//$name = 'mydb';

//$link = mysqli_connect($host, $user, $pass, $name);
//mysqli_query($link, "SET NAMES 'utf8'");

//$query = 'SELECT * FROM users';
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//var_dump($res);
//ЗАДАНИЕ 4
//$row1 = mysqli_fetch_assoc($res);
//var_dump($row1);

//$row2 = mysqli_fetch_assoc($res);
//var_dump($row2);

//$row3 = mysqli_fetch_assoc($res);
//var_dump($row3);

//$row4 = mysqli_fetch_assoc($res);
//var_dump($row4);

//$row5 = mysqli_fetch_assoc($res);
//var_dump($row5);

//$row6 = mysqli_fetch_assoc($res);
//var_dump($row6);

//$row7 = mysqli_fetch_assoc($res);
//var_dump($row7);
//ЗАДАНИЕ 5
//$row1 = mysqli_fetch_assoc($res);
//$data[] = $row1;

//$row2 = mysqli_fetch_assoc($res);
//$data[] = $row2;

//$row3 = mysqli_fetch_assoc($res);
//$data[] = $row3;

//$row4 = mysqli_fetch_assoc($res);
//$data[] = $row4;

//$row5 = mysqli_fetch_assoc($res);
//$data[] = $row5;

//$row6 = mysqli_fetch_assoc($res);
//$data[] = $row6;
//ЗАДАНИЕ 6
//for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
//var_dump($data);
//ЗАДАНИЕ 7
//echo $data[0]['name'];
//ЗАДАНИЕ 8
//echo $data[1]['name'] . ' - ' . $data[1]['age'];
//ЗАДАНИЕ 9
//echo $data[2]['name'] . ' - ' . $data[2]['age'] . ' - ' . $data[2]['salary'];
//ЗАДАНИЕ 10
//$query = "SELECT * FROM users WHERE id=3";
//ЗАДАНИЕ 11
//$query = "SELECT * FROM users WHERE salary=900";
//ЗАДАНИЕ 12
//$query = "SELECT * FROM users WHERE age=23";
//ЗАДАНИЕ 13
//$query = "SELECT * FROM users WHERE salary>400";
//ЗАДАНИЕ 14
//$query = "SELECT * FROM users WHERE salary>=500";
//ЗАДАНИЕ 15
//$query = "SELECT * FROM users WHERE salary!=500";
//ЗАДАНИЕ 16
//$query = "SELECT * FROM users WHERE salary<=500";
//ЗАДАНИЕ 17
//$query = "SELECT * FROM users WHERE age>25 AND age<=28";
//ЗАДАНИЕ 18
//$query = "SELECT * FROM users WHERE name='user1'";
//ЗАДАНИЕ 19
//$query = "SELECT * FROM users WHERE name='user1' OR name='user2'";
//ЗАДАНИЕ 20
//$query = "SELECT * FROM users WHERE name<>'user3'";
//ЗАДАНИЕ 21
//$query = "SELECT * FROM users WHERE age=27 OR salary=1000";
//ЗАДАНИЕ 22
//$query = "SELECT * FROM users WHERE age=27 OR salary<>400";
//ЗАДАНИЕ 23
//$query = "SELECT * FROM users WHERE (age>=23 AND age<27) OR salary=1000";
//ЗАДАНИЕ 24
//$query = "SELECT * FROM users WHERE (age>=23 AND age<=27) OR (salary>=400 AND salary<=1000)";
//ЗАДАНИЕ 25
//$query = "SELECT name, age, salary FROM users";
//ЗАДАНИЕ 26
//$query = "SELECT name FROM users";
//ЗАДАНИЕ 27
//$query = "INSERT INTO users (name, age, salary) VALUES ('user7', 26, 300)";
//ЗАДАНИЕ 28
//$query = "INSERT INTO users (name) VALUES ('xxxx')";
//ЗАДАНИЕ 29
//$sqlDump = file_get_contents('users_dump.sql');
//mysqli_multi_query($link, $sqlDump);
//ЗАДАНИЕ 30
//$query = "UPDATE users SET age=35 WHERE id=4";
//ЗАДАНИЕ 31
//$query = "UPDATE users SET age=23 WHERE id>2 AND id<=5";
//ЗАДАНИЕ 32
//$query = "DELETE FROM users WHERE id=7";
//ЗАДАНИЕ 33
//$query = "DELETE FROM users WHERE age=23";
//ЗАДАНИЕ 34
//$query = "DELETE FROM users";
//ЗАДАНИЕ 35
//$query = "SELECT * FROM users ORDER BY salary";
//ЗАДАНИЕ 36
//$query = "SELECT * FROM users ORDER BY salary DESC";
//ЗАДАНИЕ 37
//$query = "SELECT * FROM users ORDER BY name";
//ЗАДАНИЕ 38
//$query = "SELECT * FROM users WHERE salary=500 ORDER BY age";
//ЗАДАНИЕ 39
//$query = "SELECT * FROM users ORDER BY name, salary";
// ЗАДАНИЕ 40
//$query = "SELECT * FROM users LIMIT 4";
//ЗАДАНИЕ 41
//$query = "SELECT * FROM users LIMIT 1, 3";
//ЗАДАНИЕ 42
//$query = "SELECT * FROM users ORDER BY salary LIMIT 3";
//ЗАДАНИЕ 43
//$query = "SELECT * FROM users ORDER BY salary DESC LIMIT 3";
//ЗАДАНИЕ 44
//$query = "SELECT COUNT(*) as count FROM users WHERE salary=300";
//ЗАДАНИЕ 45
//$query = "SELECT COUNT(*) as count FROM users WHERE salary=300 OR age=23";
?>
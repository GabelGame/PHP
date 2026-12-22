<?php
//ЗАДАНИЕ 1
//$link = mysqli_connect('localhost', 'root', '');
//mysqli_query($link, "CREATE DATABASE IF NOT EXISTS test");
//mysqli_select_db($link, 'test');

//$sql_table = "CREATE TABLE IF NOT EXISTS users (
//    id INT AUTO_INCREMENT PRIMARY KEY,
//    name VARCHAR(50) NOT NULL,
//    age INT NOT NULL,
//    salary INT NOT NULL
//)";
//mysqli_query($link, $sql_table);

//$sql_insert = "INSERT INTO users (id, name, age, salary) VALUES
//    (1, 'name1', 21, 500),
//    (2, 'name2', 22, 600),
//    (3, 'name3', 23, 700),
//    (4, 'name4', 24, 800),
//    (5, 'name5', 25, 900)
//    ON DUPLICATE KEY UPDATE id=id";
//mysqli_query($link, $sql_insert);
//ЗАДАНИЕ 2
//$host = 'localhost';
//$db = 'test';
//$user = 'root'; // имя для входа в БД
//$pass = ''; // пароль для входа в БД
//$charset = 'utf8';

//$dsn = "mysql:host=$host; dbname=$db; charset=$charset";

//$opt = [
//    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//    PDO::ATTR_EMULATE_PREPARES => false,
//];

//try {
//    $pdo = new PDO($dsn, $user, $pass, $opt);
//    echo 'DB is connected';
//} catch (PDOException $e) {
//    echo "Connection failed: " . $e->getMessage();
//}
//ЗАДАНИЕ 3
//$res = $pdo->query('SELECT salary FROM users');

//while ($row = $res->fetch()) {
//    echo '<p>' . $row['salary'] . '</p>';
//}
//ЗАДАНИЕ 4
//$res = $pdo->query('SELECT name, age FROM users');

//while ($row = $res->fetch()) {
//    echo '<p>' . $row['name'] . ': ' . $row['age'] . '</p>';
//}
//ЗАДАНИЕ 5
//$id = '1 OR 1=1';

//$sql = "SELECT * FROM users WHERE id=$id";
//$res = $pdo->query($sql);

//while ($row = $res->fetch()) {
//    var_dump($row);
//}
//ЗАДАНИЕ 6
//$age = 30;
//$salary = 1000;

//$sql = 'SELECT * FROM users WHERE age=? or salary=?';
//$res = $pdo->prepare($sql);

//$res->execute([$age, $salary]);

//while ($row = $res->fetch()) {
//    var_dump($row);
//}
//ЗАДАНИЕ 7
//$age = '1 OR 1=1';
//$salary = 1000;

//$sql = 'SELECT * FROM users WHERE age=? or salary=?';
//$res = $pdo->prepare($sql);

//$res->execute([$age, $salary]);

//while ($row = $res->fetch()) {
//    var_dump($row);
//}
//ЗАДАНИЕ 8
//$name1 = 'name1';
//$name2 = 'name2';

//$sql = 'SELECT * FROM users WHERE name=? or name=?';
//$res = $pdo->prepare($sql);

//$res->bindValue(1, $name1, PDO::PARAM_STR);
//$res->bindValue(2, $name2, PDO::PARAM_STR);

//$res->execute();

//while ($row = $res->fetch()) {
//    var_dump($row);
//}
//ЗАДАНИЕ 9
//$age1 = 21;
//$age2 = 22;

//$sql = 'SELECT * FROM users WHERE age=? or age=?';
//$res = $pdo->prepare($sql);

//$res->bindValue(1, $age1, PDO::PARAM_INT);
//$res->bindValue(2, $age2, PDO::PARAM_INT);

//$res->execute();

//while ($row = $res->fetch()) {
//    var_dump($row);
//}
//ЗАДАНИЕ 10
//$name1 = 'name1';
//$name2 = 'name2';

//$sql = 'SELECT * FROM users WHERE name=:name1 or name=:name2';
//$res = $pdo->prepare($sql);

//$res->bindValue('name1', $name1, PDO::PARAM_STR);
//$res->bindValue('name2', $name2, PDO::PARAM_STR);

//$res->execute();

//while ($row = $res->fetch()) {
//    var_dump($row);
//}
//ЗАДАНИЕ 11
//$age1 = 21;
//$age2 = 22;

//$sql = 'SELECT * FROM users WHERE age=:age1 or age=:age2';
//$res = $pdo->prepare($sql);

//$res->bindValue('age1', $age1, PDO::PARAM_INT);
//$res->bindValue('age2', $age2, PDO::PARAM_INT);

//$res->execute();

//while ($row = $res->fetch()) {
//    var_dump($row);
//}
//ЗАДАНИЕ 12
//$res = $pdo->prepare('SELECT age FROM users');
//$res->execute();

//while ($col = $res->fetchColumn()) {
//    var_dump($col);
//}
//ЗАДАНИЕ 13
//$res = $pdo->query('SELECT * FROM users');

//$row = $res->fetchAll();
//var_dump($row);
//ЗАДАНИЕ 14
//$res = $pdo->query('SELECT * FROM users');

//$row = $res->fetch();
//var_dump($row);
//ЗАДАНИЕ 15
//$res = $pdo->query('SELECT name, age FROM users');

//$row = $res->fetchAll(PDO::FETCH_KEY_PAIR);
//var_dump($row);
//ЗАДАНИЕ 16
//$ages = [
//    1 => 20,
//    3 => 30,
//    5 => 40,
//];

//$res = $pdo->prepare('UPDATE users SET age=? WHERE id=?');

//foreach ($ages as $id => $age) {
//    $res->execute([$age, $id]);
//}
//ЗАДАНИЕ 17
//$salary = 500;

//$res = $pdo->prepare('SELECT * FROM users WHERE salary=?');
//$res->execute([$salary]);
//$row = $res->fetchAll();
//var_dump($row);
//ЗАДАНИЕ 18
//$salary = 900;
//$age = 35;

//$res = $pdo->prepare('SELECT * FROM users WHERE salary>=? and age<?');
//$res->execute([$salary, $age]);
//$row = $res->fetchAll();
//var_dump($row);
//ЗАДАНИЕ 19
//$start = 2;
//$count = 2;

//$res = $pdo->prepare('SELECT * FROM users LIMIT ?, ?');
//$res->bindValue(1, $start, PDO::PARAM_INT);
//$res->bindValue(2, $count, PDO::PARAM_INT);

//$res->execute();
//$row = $res->fetchAll();
//var_dump($row);
?>

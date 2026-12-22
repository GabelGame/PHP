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

//$sql_insert = "INSERT INTO users (id, name, age, salary) VALUES
//    (1, 'user1', 23, 400),
//    (2, 'user2', 24, 500),
//    (3, 'user3', 25, 600)
//    ON DUPLICATE KEY UPDATE id=id";
//mysqli_query($link, $sql_insert);

// ЗАДАНИЕ 2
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

//ЗАДАНИЕ 1
//$query = "SELECT * FROM users";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//$result = '';
//foreach ($data as $elem) {
//    $result .= '<div>';
//    $result .= '<h2>' . $elem['name'] . '</h2>';
//    $result .= '<p>' . $elem['age'] . ' years, <b>' . $elem['salary'] . '$</b></p>';
//    $result .= '</div>';
//}
//echo $result;

//ЗАДАНИЕ 2
//$query = "SELECT * FROM users";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//$result = '<table>';
//$result .= '<tr><th>id</th><th>name</th><th>age</th><th>salary</th></tr>';
//foreach ($data as $elem) {
//    $result .= '<tr>';
//    $result .= '<td>' . $elem['id'] . '</td>';
//    $result .= '<td>' . $elem['name'] . '</td>';
//    $result .= '<td>' . $elem['age'] . '</td>';
//    $result .= '<td>' . $elem['salary'] . '</td>';
//    $result .= '</tr>';
//}
//$result .= '</table>';
//echo $result;

//ЗАДАНИЕ 3
//$query = "SELECT * FROM users";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//$result = '<ul>';
//foreach ($data as $elem) {
//    $result .= '<li>' . $elem['name'] . ': ' . $elem['age'] . ' years, <b>' . $elem['salary'] . '$</b></li>';
//}
//$result .= '</ul>';
//echo $result;

//ЗАДАНИЕ 4 
//if (isset($_GET['del'])) {
//    $del = $_GET['del'];
//    $query = "DELETE FROM users WHERE id=$del";
//    mysqli_query($link, $query) or die(mysqli_error($link));
//}

//ЗАДАНИЕ 5
//if (isset($_GET['del'])) {
//    $del = $_GET['del'];
//    $query = "DELETE FROM users WHERE id=$del";
//    mysqli_query($link, $query) or die(mysqli_error($link));
//}

//$query = "SELECT * FROM users";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//$result = '';
//foreach ($data as $elem) {
//    $result .= '<a href="?del=' . $elem['id'] . '">' . $elem['name'] . '</a><br>';
//}
//echo $result;

//ЗАДАНИЕ 6
//if (isset($_GET['del'])) {
//    $del = $_GET['del'];
//    $query = "DELETE FROM users WHERE id=$del";
//    mysqli_query($link, $query) or die(mysqli_error($link));
//}

//$query = "SELECT * FROM users";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//$result = '<ul>';
//foreach ($data as $elem) {
//    $result .= '<li>' . $elem['name'] . ' <a href="?del=' . $elem['id'] . '">удалить</a></li>';
//}
//$result .= '</ul>';
//echo $result;

// ЗАДАНИЕ 7
//if (isset($_GET['del'])) {
//    $del = $_GET['del'];
//    $query = "DELETE FROM users WHERE id=$del";
//    mysqli_query($link, $query) or die(mysqli_error($link));
//}

//$query = "SELECT * FROM users";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//$result = '<table>';
//$result .= '<tr><th>id</th><th>name</th><th>age</th><th>salary</th><th>delete</th></tr>';
//foreach ($data as $elem) {
//    $result .= '<tr>';
//    $result .= '<td>' . $elem['id'] . '</td>';
//    $result .= '<td>' . $elem['name'] . '</td>';
//    $result .= '<td>' . $elem['age'] . '</td>';
//    $result .= '<td>' . $elem['salary'] . '</td>';
//    $result .= '<td><a href="?del=' . $elem['id'] . '">удалить</a></td>';
//    $result .= '</tr>';
//}
//$result .= '</table>';
//echo $result;

// ЗАДАНИЕ 8 
//$id = $_GET['id'];
//$query = "SELECT * FROM users WHERE id=$id";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//$user = mysqli_fetch_assoc($res);

//echo '<div>';
//echo '<p>имя: <span class="name">' . $user['name'] . '</span></p>';
//echo '<p>возраст: <span class="age">' . $user['age'] . '</span>, зарплата: <span class="salary">' . $user['salary'] . '$</span></p>';
//echo '</div>';

//ЗАДАНИЕ 9
//$query = "SELECT * FROM users";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//$result = '';
//foreach ($data as $elem) {
//    $result .= '<a href="?id=' . $elem['id'] . '">' . $elem['name'] . '</a><br>';
//}
//echo $result;

// ЗАДАНИЕ 10
//if (!empty($_POST)) {
//    $name = $_POST['name'];
//    $age = $_POST['age'];
//    $salary = $_POST['salary'];

//    $query = "INSERT INTO users SET name='$name', age='$age', salary='$salary'";
//    mysqli_query($link, $query) or die(mysqli_error($link));
//}

//echo '<form action="" method="POST">';
//echo '<input name="name">';
//echo '<input name="age">';
//echo '<input name="salary">';
//echo '<input type="submit">';
//echo '</form>';

// ЗАДАНИЕ 11
//$name = '';
//$age = '';
//$salary = '';

//if (!empty($_POST)) {
//    $name = $_POST['name'];
//    $age = $_POST['age'];
//    $salary = $_POST['salary'];

//    $query = "INSERT INTO users SET name='$name', age='$age', salary='$salary'";
//    mysqli_query($link, $query) or die(mysqli_error($link));
//}

//echo '<form action="" method="POST">';
//echo '<input name="name" value="' . $name . '">';
//echo '<input name="age" value="' . $age . '">';
//echo '<input name="salary" value="' . $salary . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 12 
//$id = $_GET['edit'];
//$query = "SELECT * FROM users WHERE id=$id";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//$user = mysqli_fetch_assoc($res);

//echo '<form action="?save=' . $id . '" method="POST">';
//echo '<input name="name" value="' . $user['name'] . '">';
//echo '<input name="age" value="' . $user['age'] . '">';
//echo '<input name="salary" value="' . $user['salary'] . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 13
//$id = $_GET['save'];
//$name = $_POST['name'];
//$age = $_POST['age'];
//$salary = $_POST['salary'];

//$query = "UPDATE users SET name='$name', age='$age', salary='$salary' WHERE id=$id";
//mysqli_query($link, $query) or die(mysqli_error($link));

//echo 'юзер успешно изменен!';

//ЗАДАНИЕ 14
//$query = "SELECT * FROM users";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//$result = '<ul>';
//foreach ($data as $elem) {
//    $result .= '<li>' . $elem['name'] . ' <a href="?edit=' . $elem['id'] . '">edit</a></li>';
//}
//$result .= '</ul>';
//echo $result;

// ЗАДАНИЕ 15
//$id = $_GET['edit'];

//if (!empty($_POST)) {
//    $name = $_POST['name'];
//    $age = $_POST['age'];
//    $salary = $_POST['salary'];

//    $query = "UPDATE users SET name='$name', age='$age', salary='$salary' WHERE id=$id";
//    mysqli_query($link, $query) or die(mysqli_error($link));
//    echo 'юзер успешно изменен!';
//}

//$query = "SELECT * FROM users WHERE id=$id";
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//$user = mysqli_fetch_assoc($res);

//echo '<form action="" method="POST">';
//echo '<input name="name" value="' . $user['name'] . '">';
//echo '<input name="age" value="' . $user['age'] . '">';
//echo '<input name="salary" value="' . $user['salary'] . '">';
//echo '<input type="submit">';
//echo '</form>';
?>

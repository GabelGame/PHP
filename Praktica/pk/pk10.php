<?php
//ПОДКЛЮЧЕНИЕ (для заданий 2-19, раскомментируйте или используйте своё)
//$link = mysqli_connect('localhost', 'root', '', 'mydb10');
//mysqli_set_charset($link, "utf8");
//ЗАДАНИЕ 1
//$link = mysqli_connect('localhost', 'root', '');
//mysqli_query($link, "CREATE DATABASE IF NOT EXISTS mydb10");
//mysqli_select_db($link, 'mydb10');

//mysqli_query($link, "CREATE TABLE IF NOT EXISTS users (
//    id INT AUTO_INCREMENT PRIMARY KEY,
//    login VARCHAR(50) NOT NULL,
//    password VARCHAR(50) NOT NULL,
//    role INT NOT NULL
//)");
//mysqli_query($link, "INSERT INTO users (id, login, password, role) VALUES
//    (1, 'admin', 'abcde', 1),
//    (2, 'user', '12345', 2)
//    ON DUPLICATE KEY UPDATE id=id");

//mysqli_query($link, "CREATE TABLE IF NOT EXISTS prods (
//    id INT AUTO_INCREMENT PRIMARY KEY,
//    name VARCHAR(50) NOT NULL,
//    cost INT NOT NULL
//)");
//mysqli_query($link, "INSERT INTO prods (id, name, cost) VALUES
//    (1, 'prod1', 500),
//    (2, 'prod2', 600),
//    (3, 'prod3', 700)
//    ON DUPLICATE KEY UPDATE id=id");

//mysqli_query($link, "CREATE TABLE IF NOT EXISTS notes (
//    id INT AUTO_INCREMENT PRIMARY KEY,
//    text VARCHAR(255) NOT NULL,
//    user_id INT NOT NULL
//)");
//mysqli_query($link, "INSERT INTO notes (id, text, user_id) VALUES
//    (1, '111 111 111', 1),
//    (2, '222 222 222', 1),
//    (3, '333 333 333', 2),
//    (4, '444 444 444', 2)
//    ON DUPLICATE KEY UPDATE id=id");
//ЗАДАНИЕ 2
//$query = 'SELECT * FROM users -- комментарий';
//$res = mysqli_query($link, $query) or die(mysqli_error($link));

//$query = 'SELECT * FROM users /*
//    комментарий
//*/';
//$res = mysqli_query($link, $query) or die(mysqli_error($link));
//ЗАДАНИЕ 3
//mysqli_query($link, "CREATE TABLE IF NOT EXISTS articles (
//    id INT AUTO_INCREMENT PRIMARY KEY,
//    title VARCHAR(255) NOT NULL,
//    text TEXT NOT NULL
//)");

//echo '<form action="" method="POST">';
//echo '<input name="title">';
//echo '<textarea name="text"></textarea>';
//echo '<input type="submit">';
//echo '</form>';

//if (!empty($_POST['title']) and !empty($_POST['text'])) {
//    //без mysqli_real_escape_string кавычка в тексте даёт ошибку SQL
//    $title = mysqli_real_escape_string($link, $_POST['title']);
//    $text = mysqli_real_escape_string($link, $_POST['text']);

//    $query = "INSERT INTO articles SET title='$title', text='$text'";
//    mysqli_query($link, $query) or die(mysqli_error($link));
//}
//ЗАДАНИЕ 4
////в поле логина пробуем (после -- ставим пробел):
////admin' --
////' or role=1 --
////' or id=1 --

//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = mysqli_real_escape_string($link, $_POST['login']);
//    $password = mysqli_real_escape_string($link, $_POST['password']);

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        echo 'прошел авторизацию';
//    } else {
//        echo 'неверно ввел логин или пароль';
//    }
//}
//ЗАДАНИЕ 5
//$login = mysqli_real_escape_string($link, $_GET['login']);

//$query = "SELECT * FROM users WHERE login='$login'";
//$res = mysqli_query($link, $query);
//$user = mysqli_fetch_assoc($res);

//var_dump($user);
//ЗАДАНИЕ 6
////в адресную строку пробуем:
////?id=-1 or cost=1000
////?id=-1 UNION SELECT login, password FROM users WHERE role=1

//$id = (int) $_GET['id'];

//$query = "SELECT name, cost FROM prods WHERE id=$id";
//$res = mysqli_query($link, $query);
//$row = mysqli_fetch_assoc($res);

//var_dump($row);
//ЗАДАНИЕ 7
//$from = (int) $_GET['from'];

//$query = "SELECT * FROM prods LIMIT $from";
//$res = mysqli_query($link, $query);

//for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
//var_dump($data);
//ЗАДАНИЕ 8
//$query = 'SELECT name1 FROM users';
//$res = mysqli_query($link, $query) or die(mysqli_error($link)); //в ошибке видно часть запроса и имя поля
//ЗАДАНИЕ 9
//error_reporting(0);
//ini_set('display_errors', 'off');

//define('MODE', 'dev'); // dev или prod

//function query($link, $query)
//{
//    $res = mysqli_query($link, $query);

//    if (!$res and MODE === 'dev') {
//        die(mysqli_error($link));
//    }

//    return $res;
//}

//query($link, 'SELECT * FROM users');
//query($link, 'SELECT name1 FROM users'); //с ошибкой: в dev покажет, в prod нет
//ЗАДАНИЕ 10
////раньше роль передавалась скрытым инпутом (role=2) и её можно было поменять на 1
////теперь роль задана в коде

//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "INSERT INTO users SET
//        login='$login',
//        password='$password',
//        role=2
//    ";

//    mysqli_query($link, $query);
//}
//ЗАДАНИЕ 11
////в логин вводим: a', role='1
////получим ошибку (поле role указано дважды), значит инъекция проходит

//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = mysqli_real_escape_string($link, $_POST['login']);
//    $password = mysqli_real_escape_string($link, $_POST['password']);

//    $query = "INSERT INTO users SET
//        login='$login',
//        password='$password',
//        role=2
//    ";

//    mysqli_query($link, $query) or die(mysqli_error($link));
//}
//ЗАДАНИЕ 12
//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<select name="role">';
//echo '<option value="2">ученик</option>';
//echo '<option value="3">учитель</option>';
//echo '</select>';
//echo '<input type="submit">';
//echo '</form>';

//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $role = $_POST['role'];
//    $list = [2, 3]; // белый список

//    if (in_array($role, $list)) {
//        $query = "INSERT INTO users SET
//            login='$login',
//            password='$password',
//            role=$role
//        ";

//        mysqli_query($link, $query);
//    } else {
//        echo 'попытка взлома';
//    }
//}
//ЗАДАНИЕ 13
//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<select name="role">';
//echo '<option value="2">ученик</option>';
//echo '<option value="3">учитель</option>';
//echo '</select>';
//echo '<input type="submit">';
//echo '</form>';

//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = mysqli_real_escape_string($link, $_POST['login']);
//    $password = mysqli_real_escape_string($link, $_POST['password']);
//    $role = $_POST['role'];
//    $list = [2, 3]; // белый список

//    if (in_array($role, $list)) {
//        $query = "INSERT INTO users SET
//            login='$login',
//            password='$password',
//            role=$role
//        ";

//        mysqli_query($link, $query) or die(mysqli_error($link));
//    } else {
//        echo 'попытка взлома';
//    }
//}
//ЗАДАНИЕ 14
////пробуем ?fields=id,login и ?fields=id,login,password

//$list = ['id', 'login']; // белый список полей

//$fields = explode(',', $_GET['fields']);
//$fields = array_intersect($fields, $list);
//$fields = implode(',', $fields);

//if (!empty($fields)) {
//    $query = "SELECT $fields FROM users";
//    $res = mysqli_query($link, $query);

//    for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);
//    var_dump($data);
//}
//ЗАДАНИЕ 15
////проверка кода из задания 14:
////?fields=id,login          выведет id и login
////?fields=id,login,password поле password не выведется
////?fields=password          ничего не выведется
//ЗАДАНИЕ 16
//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//if (!empty($_POST)) {
//    $list = ['login', 'password']; // белый список разрешенных полей

//    $arr = [];
//    foreach ($_POST as $key => $elem) {
//        if (in_array($key, $list)) {
//            $arr[] = "$key='$elem'";
//        }
//    }

//    $set = implode(', ', $arr);
//    $query = "UPDATE users SET $set WHERE id=1";
//    mysqli_query($link, $query) or die(mysqli_error($link));
//}
//ЗАДАНИЕ 17
//session_start();
//$_SESSION['id'] = 1; //для проверки

////пробуем ?id=3 и ?id=1 or 1=1

//$id = (int) $_GET['id'];
//$user_id = $_SESSION['id'];

//$query = "SELECT * FROM notes WHERE id=$id and user_id=$user_id";
//$res = mysqli_query($link, $query);

//$note = mysqli_fetch_assoc($res);

//if ($note) {
//    var_dump($note);
//} else {
//    echo 'попытка обращения к чужой или несуществующей записи';
//}
//ЗАДАНИЕ 18
//session_start();
//$_SESSION['id'] = 1; //для проверки

//if (isset($_GET['id'])) {
//    //страница note.php
//    $id = (int) $_GET['id'];
//    $user_id = $_SESSION['id'];

//    $query = "SELECT * FROM notes WHERE id=$id and user_id=$user_id";
//    $res = mysqli_query($link, $query);
//    $note = mysqli_fetch_assoc($res);

//    if ($note) {
//        var_dump($note);
//    } else {
//        echo 'попытка обращения к чужой или несуществующей записи';
//    }
//} else {
//    //страница notes.php
//    $user_id = $_SESSION['id'];
//    $query = "SELECT * FROM notes WHERE user_id=$user_id";
//    $res = mysqli_query($link, $query);

//    for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//    foreach ($data as $key => $note) {
//        echo '<a href="?id=' . $note['id'] . '">' . $key . '</a><br>';
//    }
//}
//ЗАДАНИЕ 19
//session_start();
//$_SESSION['id'] = 1; //для проверки

//if (isset($_GET['id'])) {
//    $id = (int) $_GET['id'];
//    $user_id = (int) $_SESSION['id'];

//    $query = "SELECT * FROM notes WHERE id=$id and user_id=$user_id";
//    $res = mysqli_query($link, $query);
//    $note = mysqli_fetch_assoc($res);

//    if ($note) {
//        var_dump($note);
//    } else {
//        echo 'попытка обращения к чужой или несуществующей записи';
//    }
//} else {
//    $user_id = (int) $_SESSION['id'];
//    $query = "SELECT * FROM notes WHERE user_id=$user_id";
//    $res = mysqli_query($link, $query);

//    for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//    foreach ($data as $key => $note) {
//        echo '<a href="?id=' . $note['id'] . '">' . $key . '</a><br>';
//    }
//}
//ЗАДАНИЕ 20
////Если на чужую и на несуществующую запись выводятся разные сообщения,
////злоумышленник перебирает id и по сообщению узнаёт, какие записи есть в базе.
////Поэтому для чужой и несуществующей записи нужно выводить одно и то же сообщение.
?>

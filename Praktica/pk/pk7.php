<?php
//ЗАДАНИЕ 1
//$host = 'localhost';
//$user = 'root';
//$pass = '';

//$link = mysqli_connect($host, $user, $pass);
//if (!$link) {
//    die('Ошибка подключения: ' . mysqli_connect_error());
//}
//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];
//    $password = md5($_POST['password']); //преобразуем пароль в его хеш

//    $query = "INSERT INTO users SET login='$login', password='$password'";
//    mysqli_query($link, $query) or die(mysqli_error($link));

//    echo 'Вы успешно зарегистрированы';
//}


//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 2
//session_start();

//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];
//    $password = md5($_POST['password']); //преобразуем пароль в его хеш

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $_SESSION['auth'] = true;
//        echo 'Вы успешно авторизованы';
//    } else {
//        echo 'Неверный логин или пароль';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 3 
//function generateSalt()
//{
//    $salt = '';
//    $saltLength = 8; //длина соли

//    for ($i = 0; $i < $saltLength; $i++) {
//        $salt .= chr(mt_rand(33, 126)); //символ из ASCII-table
//    }

//    return $salt;
//}

//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];
//    $salt = generateSalt(); //соль
//    $password = md5($salt . $_POST['password']); //солёный пароль

//    $saltDb = mysqli_real_escape_string($link, $salt); //в соли бывают кавычки, поэтому экранируем

//    $query = "INSERT INTO users SET login='$login', password='$password', salt='$saltDb'";
//    mysqli_query($link, $query) or die(mysqli_error($link));

//    echo 'Вы успешно зарегистрированы';
//}


//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 4 
//session_start();

//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];

//    $query = "SELECT * FROM users WHERE login='$login'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $salt = $user['salt']; //соль из БД
//        $hash = $user['password']; //солёный пароль из БД

//        $password = md5($salt . $_POST['password']); //солёный пароль от юзера

//        if ($password == $hash) {
//            $_SESSION['auth'] = true;
//            echo 'Вы успешно авторизованы';
//        } else {
//            echo 'Неверный логин или пароль';
//        }
//    } else {
//        echo 'Неверный логин или пароль';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 5 
//session_start();

//if (isset($_GET['register'])) {
//    if (!empty($_POST['login']) and !empty($_POST['password'])) {
//        $login = $_POST['login'];
//        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); //хеш вместе с солью
//        $name = $_POST['name'];
//        $patronymic = $_POST['patronymic'];
//        $surname = $_POST['surname'];
//        $birthday = $_POST['birthday'];

//        $query = "INSERT INTO users SET login='$login', password='$password', name='$name', patronymic='$patronymic', surname='$surname', birthday=NULLIF('$birthday', '')";
//        mysqli_query($link, $query) or die(mysqli_error($link));

//        echo 'Вы успешно зарегистрированы';
//    }

//    echo '<form action="" method="POST">';
//    echo '<input name="login" placeholder="логин">';
//    echo '<input name="password" type="password" placeholder="пароль">';
//    echo '<input name="name" placeholder="имя">';
//    echo '<input name="patronymic" placeholder="отчество">';
//    echo '<input name="surname" placeholder="фамилия">';
//    echo '<input name="birthday" type="date">';
//    echo '<input type="submit">';
//    echo '</form>';
//    exit;
//}


//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];

//    $query = "SELECT * FROM users WHERE login='$login'"; //получаем юзера по логину
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $hash = $user['password']; //солёный пароль из БД

//        //проверяем соответствие хеша из базы введённому паролю
//        if (password_verify($_POST['password'], $hash)) {
//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = $user['id'];
//            echo 'Вы успешно авторизованы';
//        } else {
//            echo 'Неверный логин или пароль';
//        }
//    } else {
//        echo 'Неверный логин или пароль';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 6 
//session_start();

//if (isset($_GET['register'])) {
//    if (!empty($_POST['login']) and !empty($_POST['password'])) {
//        $login = $_POST['login'];
//        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); //хеш вместе с солью
//        $name = $_POST['name'];
//        $patronymic = $_POST['patronymic'];
//        $surname = $_POST['surname'];
//        $birthday = $_POST['birthday'];

//        $query = "INSERT INTO users SET login='$login', password='$password', name='$name', patronymic='$patronymic', surname='$surname', birthday=NULLIF('$birthday', '')";
//        mysqli_query($link, $query) or die(mysqli_error($link));

//        echo 'Вы успешно зарегистрированы';
//    }

//    echo '<form action="" method="POST">';
//    echo '<input name="login" placeholder="логин">';
//    echo '<input name="password" type="password" placeholder="пароль">';
//    echo '<input name="name" placeholder="имя">';
//    echo '<input name="patronymic" placeholder="отчество">';
//    echo '<input name="surname" placeholder="фамилия">';
//    echo '<input name="birthday" type="date">';
//    echo '<input type="submit">';
//    echo '</form>';
//    exit;
//}

//if (isset($_GET['profile'])) {
//    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
//    $query = "SELECT * FROM users WHERE id=$id";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        echo '<h2>' . $user['login'] . '</h2>';
//        echo '<p>Имя: ' . $user['name'] . '</p>';
//        echo '<p>Отчество: ' . $user['patronymic'] . '</p>';
//        echo '<p>Фамилия: ' . $user['surname'] . '</p>';
//        echo '<p>Дата рождения: ' . $user['birthday'] . '</p>';
//    } else {
//        echo 'Пользователь не найден';
//    }
//    exit;
//}


//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];

//    $query = "SELECT * FROM users WHERE login='$login'"; //получаем юзера по логину
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $hash = $user['password']; //солёный пароль из БД

//        //проверяем соответствие хеша из базы введённому паролю
//        if (password_verify($_POST['password'], $hash)) {
//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = $user['id'];
//            echo 'Вы успешно авторизованы';
//        } else {
//            echo 'Неверный логин или пароль';
//        }
//    } else {
//        echo 'Неверный логин или пароль';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 7 
//session_start();

//if (isset($_GET['register'])) {
//    if (!empty($_POST['login']) and !empty($_POST['password'])) {
//        $login = $_POST['login'];
//        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); //хеш вместе с солью
//        $name = $_POST['name'];
//        $patronymic = $_POST['patronymic'];
//        $surname = $_POST['surname'];
//        $birthday = $_POST['birthday'];

//        $query = "INSERT INTO users SET login='$login', password='$password', name='$name', patronymic='$patronymic', surname='$surname', birthday=NULLIF('$birthday', '')";
//        mysqli_query($link, $query) or die(mysqli_error($link));

//        echo 'Вы успешно зарегистрированы';
//    }

//    echo '<form action="" method="POST">';
//    echo '<input name="login" placeholder="логин">';
//    echo '<input name="password" type="password" placeholder="пароль">';
//    echo '<input name="name" placeholder="имя">';
//    echo '<input name="patronymic" placeholder="отчество">';
//    echo '<input name="surname" placeholder="фамилия">';
//    echo '<input name="birthday" type="date">';
//    echo '<input type="submit">';
//    echo '</form>';
//    exit;
//}

//if (isset($_GET['profile'])) {
//    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
//    $query = "SELECT * FROM users WHERE id=$id";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        echo '<h2>' . $user['login'] . '</h2>';
//        echo '<p>Имя: ' . $user['name'] . '</p>';
//        echo '<p>Отчество: ' . $user['patronymic'] . '</p>';
//        echo '<p>Фамилия: ' . $user['surname'] . '</p>';

//        if (!empty($user['birthday'])) {
//            $age = date_diff(date_create($user['birthday']), date_create('today'))->y; //полных лет
//            echo '<p>Возраст: ' . $age . '</p>';
//        }
//    } else {
//        echo 'Пользователь не найден';
//    }
//    exit;
//}


//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];

//    $query = "SELECT * FROM users WHERE login='$login'"; //получаем юзера по логину
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $hash = $user['password']; //солёный пароль из БД

//        //проверяем соответствие хеша из базы введённому паролю
//        if (password_verify($_POST['password'], $hash)) {
//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = $user['id'];
//            echo 'Вы успешно авторизованы';
//        } else {
//            echo 'Неверный логин или пароль';
//        }
//    } else {
//        echo 'Неверный логин или пароль';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 8 
//session_start();

//if (isset($_GET['register'])) {
//    if (!empty($_POST['login']) and !empty($_POST['password'])) {
//        $login = $_POST['login'];
//        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); //хеш вместе с солью
//        $name = $_POST['name'];
//        $patronymic = $_POST['patronymic'];
//        $surname = $_POST['surname'];
//        $birthday = $_POST['birthday'];

//        $query = "INSERT INTO users SET login='$login', password='$password', name='$name', patronymic='$patronymic', surname='$surname', birthday=NULLIF('$birthday', '')";
//        mysqli_query($link, $query) or die(mysqli_error($link));

//        echo 'Вы успешно зарегистрированы';
//    }

//    echo '<form action="" method="POST">';
//    echo '<input name="login" placeholder="логин">';
//    echo '<input name="password" type="password" placeholder="пароль">';
//    echo '<input name="name" placeholder="имя">';
//    echo '<input name="patronymic" placeholder="отчество">';
//    echo '<input name="surname" placeholder="фамилия">';
//    echo '<input name="birthday" type="date">';
//    echo '<input type="submit">';
//    echo '</form>';
//    exit;
//}

//if (isset($_GET['profile'])) {
//    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
//    $query = "SELECT * FROM users WHERE id=$id";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        echo '<h2>' . $user['login'] . '</h2>';
//        echo '<p>Имя: ' . $user['name'] . '</p>';
//        echo '<p>Отчество: ' . $user['patronymic'] . '</p>';
//        echo '<p>Фамилия: ' . $user['surname'] . '</p>';

//        if (!empty($user['birthday'])) {
//            $age = date_diff(date_create($user['birthday']), date_create('today'))->y; //полных лет
//            echo '<p>Возраст: ' . $age . '</p>';
//        }
//    } else {
//        echo 'Пользователь не найден';
//    }
//    exit;
//}

//if (isset($_GET['users'])) {
//    $query = "SELECT * FROM users";
//    $res = mysqli_query($link, $query) or die(mysqli_error($link));
//    for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//    $result = '';
//    foreach ($data as $elem) {
//        $result .= '<a href="?profile&id=' . $elem['id'] . '">' . $elem['login'] . '</a><br>';
//    }
//    echo $result;
//    exit;
//}


//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];

//    $query = "SELECT * FROM users WHERE login='$login'"; //получаем юзера по логину
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $hash = $user['password']; //солёный пароль из БД

//        //проверяем соответствие хеша из базы введённому паролю
//        if (password_verify($_POST['password'], $hash)) {
//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = $user['id'];
//            echo 'Вы успешно авторизованы';
//        } else {
//            echo 'Неверный логин или пароль';
//        }
//    } else {
//        echo 'Неверный логин или пароль';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 9 
//session_start();

//if (isset($_GET['register'])) {
//    if (!empty($_POST['login']) and !empty($_POST['password'])) {
//        $login = $_POST['login'];
//        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); //хеш вместе с солью
//        $name = $_POST['name'];
//        $patronymic = $_POST['patronymic'];
//        $surname = $_POST['surname'];
//        $birthday = $_POST['birthday'];

//        $query = "INSERT INTO users SET login='$login', password='$password', name='$name', patronymic='$patronymic', surname='$surname', birthday=NULLIF('$birthday', '')";
//        mysqli_query($link, $query) or die(mysqli_error($link));

//        echo 'Вы успешно зарегистрированы';
//    }

//    echo '<form action="" method="POST">';
//    echo '<input name="login" placeholder="логин">';
//    echo '<input name="password" type="password" placeholder="пароль">';
//    echo '<input name="name" placeholder="имя">';
//    echo '<input name="patronymic" placeholder="отчество">';
//    echo '<input name="surname" placeholder="фамилия">';
//    echo '<input name="birthday" type="date">';
//    echo '<input type="submit">';
//    echo '</form>';
//    exit;
//}

//if (isset($_GET['profile'])) {
//    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
//    $query = "SELECT * FROM users WHERE id=$id";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        echo '<h2>' . $user['login'] . '</h2>';
//        echo '<p>Имя: ' . $user['name'] . '</p>';
//        echo '<p>Отчество: ' . $user['patronymic'] . '</p>';
//        echo '<p>Фамилия: ' . $user['surname'] . '</p>';

//        if (!empty($user['birthday'])) {
//            $age = date_diff(date_create($user['birthday']), date_create('today'))->y; //полных лет
//            echo '<p>Возраст: ' . $age . '</p>';
//        }
//    } else {
//        echo 'Пользователь не найден';
//    }
//    exit;
//}

//if (isset($_GET['users'])) {
//    $query = "SELECT * FROM users";
//    $res = mysqli_query($link, $query) or die(mysqli_error($link));
//    for ($data = []; $row = mysqli_fetch_assoc($res); $data[] = $row);

//    $result = '';
//    foreach ($data as $elem) {
//        $result .= '<a href="?profile&id=' . $elem['id'] . '">' . $elem['login'] . '</a><br>';
//    }
//    echo $result;
//    exit;
//}

//if (isset($_GET['account'])) {
//    if (empty($_SESSION['auth'])) {
//        echo 'Пожалуйста, авторизуйтесь';
//        exit;
//    }

//    $id = $_SESSION['id']; //id берём из сессии, а не из GET

//    if (!empty($_POST['submit'])) {
//        $name = $_POST['name'];
//        $patronymic = $_POST['patronymic'];
//        $surname = $_POST['surname'];
//        $birthday = $_POST['birthday'];

//        $query = "UPDATE users SET name='$name', patronymic='$patronymic', surname='$surname', birthday=NULLIF('$birthday', '') WHERE id=$id";
//        mysqli_query($link, $query) or die(mysqli_error($link));

//        echo 'Данные успешно сохранены';
//    }

//    $query = "SELECT * FROM users WHERE id='$id'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    echo '<form action="" method="POST">';
//    echo '<input name="name" value="' . $user['name'] . '">';
//    echo '<input name="patronymic" value="' . $user['patronymic'] . '">';
//    echo '<input name="surname" value="' . $user['surname'] . '">';
//    echo '<input name="birthday" type="date" value="' . $user['birthday'] . '">';
//    echo '<input type="submit" name="submit">';
//    echo '</form>';
//    exit;
//}


//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];

//    $query = "SELECT * FROM users WHERE login='$login'"; //получаем юзера по логину
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $hash = $user['password']; //солёный пароль из БД

//        //проверяем соответствие хеша из базы введённому паролю
//        if (password_verify($_POST['password'], $hash)) {
//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = $user['id'];
//            echo 'Вы успешно авторизованы';
//        } else {
//            echo 'Неверный логин или пароль';
//        }
//    } else {
//        echo 'Неверный логин или пароль';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input type="submit">';
//echo '</form>';
?>

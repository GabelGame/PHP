<?php
//ЗАДАНИЕ 1
//$host = 'localhost';
//$user = 'root';
//$pass = '';

//$link = mysqli_connect($host, $user, $pass);
//if (!$link) {
//    die('Ошибка подключения: ' . mysqli_connect_error());
//}

//if (!empty($_POST['password']) and !empty($_POST['login'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        echo 'Вы успешно авторизованы';
//    } else {
//        echo 'Введенный логин или пароль вбиты неправильно';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 2
//$success = false;

//if (!empty($_POST['password']) and !empty($_POST['login'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        echo 'Вы успешно авторизованы';
//        $success = true;
//    } else {
//        echo 'Введенный логин или пароль вбиты неправильно';
//    }
//}

//if (!$success) {
//    echo '<form action="" method="POST">';
//    echo '<input name="login">';
//    echo '<input name="password" type="password">';
//    echo '<input type="submit">';
//    echo '</form>';
//}

//ЗАДАНИЕ 3
//if (isset($_GET['index'])) {
//    echo '<p>Это страница index.php</p>';
//    exit;
//}

//if (!empty($_POST['password']) and !empty($_POST['login'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        header('Location: ?index');
//        exit;
//    } else {
//        echo 'Введенный логин или пароль вбиты неправильно';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 4
//session_start();

//if (isset($_GET['index'])) {
//    if (!empty($_SESSION['flash'])) {
//        echo '<p>' . $_SESSION['flash'] . '</p>';
//        $_SESSION['flash'] = null;
//    }
//    echo '<p>Это страница index.php</p>';
//    exit;
//}

//if (!empty($_POST['password']) and !empty($_POST['login'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $_SESSION['auth'] = true;
//        $_SESSION['flash'] = 'Вы успешно авторизованы';
//        header('Location: ?index');
//        exit;
//    } else {
//        echo 'Введенный логин или пароль вбиты неправильно';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 5 
//session_start();

//if (isset($_GET['p'])) {
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Страница ' . $_GET['p'] . '.php, видна только авторизованным</p>';
//    } else {
//        echo '<p>Пожалуйста, авторизуйтесь</p>';
//    }
//    exit;
//}

//if (isset($_GET['index'])) {
//    if (!empty($_SESSION['flash'])) {
//        echo '<p>' . $_SESSION['flash'] . '</p>';
//        $_SESSION['flash'] = null;
//    }
//    echo '<p>Это страница index.php</p>';
//    exit;
//}

//if (!empty($_POST['password']) and !empty($_POST['login'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $_SESSION['auth'] = true;
//        $_SESSION['flash'] = 'Вы успешно авторизованы';
//        header('Location: ?index');
//        exit;
//    } else {
//        echo 'Введенный логин или пароль вбиты неправильно';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 6
//session_start();

//if (isset($_GET['p'])) {
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Страница ' . $_GET['p'] . '.php, видна только авторизованным</p>';
//    } else {
//        echo '<p>Пожалуйста, авторизуйтесь</p>';
//    }
//    exit;
//}

//if (isset($_GET['index'])) {
//    if (!empty($_SESSION['flash'])) {
//        echo '<p>' . $_SESSION['flash'] . '</p>';
//        $_SESSION['flash'] = null;
//    }
//    echo '<p>Это страница index.php</p>';

//    echo '<p>Текст для любого пользователя</p>';
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Текст только для авторизованного пользователя</p>';
//    }
//    exit;
//}

//if (!empty($_POST['password']) and !empty($_POST['login'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $_SESSION['auth'] = true;
//        $_SESSION['flash'] = 'Вы успешно авторизованы';
//        header('Location: ?index');
//        exit;
//    } else {
//        echo 'Введенный логин или пароль вбиты неправильно';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 7 
//session_start();

//if (isset($_GET['p'])) {
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Страница ' . $_GET['p'] . '.php, видна только авторизованным</p>';
//    } else {
//        echo '<p>Пожалуйста, авторизуйтесь</p>';
//    }
//    exit;
//}

//if (isset($_GET['index'])) {
//    if (!empty($_SESSION['flash'])) {
//        echo '<p>' . $_SESSION['flash'] . '</p>';
//        $_SESSION['flash'] = null;
//    }
//    echo '<p>Это страница index.php</p>';

//    echo '<p>Текст для любого пользователя</p>';
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Текст только для авторизованного пользователя</p>';
//    }
//    exit;
//}

//if (!empty($_POST['password']) and !empty($_POST['login'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $_SESSION['auth'] = true;
//        $_SESSION['login'] = $login;
//        $_SESSION['flash'] = 'Вы успешно авторизованы';
//        header('Location: ?index');
//        exit;
//    } else {
//        echo 'Введенный логин или пароль вбиты неправильно';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 8 
//ob_start();
//session_start();

//if (!empty($_SESSION['auth'])) {
//    echo '<p>Вы вошли как ' . $_SESSION['login'] . '</p>';
//} else {
//    echo '<p><a href="UP6.php">Авторизация</a></p>';
//}

//if (isset($_GET['p'])) {
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Страница ' . $_GET['p'] . '.php, видна только авторизованным</p>';
//    } else {
//        echo '<p>Пожалуйста, авторизуйтесь</p>';
//    }
//    exit;
//}

//if (isset($_GET['index'])) {
//    if (!empty($_SESSION['flash'])) {
//        echo '<p>' . $_SESSION['flash'] . '</p>';
//        $_SESSION['flash'] = null;
//    }
//    echo '<p>Это страница index.php</p>';

//    echo '<p>Текст для любого пользователя</p>';
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Текст только для авторизованного пользователя</p>';
//    }
//    exit;
//}

//if (!empty($_POST['password']) and !empty($_POST['login'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $_SESSION['auth'] = true;
//        $_SESSION['login'] = $login;
//        $_SESSION['flash'] = 'Вы успешно авторизованы';
//        header('Location: ?index');
//        exit;
//    } else {
//        echo 'Введенный логин или пароль вбиты неправильно';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 9
//ob_start();
//session_start();

//if (!empty($_SESSION['auth'])) {
//    echo '<p>Вы вошли как ' . $_SESSION['login'] . ' <a href="?logout">Выйти</a></p>';
//} else {
//    echo '<p><a href="UP6.php">Авторизация</a></p>';
//}

//if (isset($_GET['logout'])) {
//    $_SESSION['auth'] = null;
//    echo '<p>Вы вышли из аккаунта</p>';
//    exit;
//}

//if (isset($_GET['p'])) {
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Страница ' . $_GET['p'] . '.php, видна только авторизованным</p>';
//    } else {
//        echo '<p>Пожалуйста, авторизуйтесь</p>';
//    }
//    exit;
//}

//if (isset($_GET['index'])) {
//    if (!empty($_SESSION['flash'])) {
//        echo '<p>' . $_SESSION['flash'] . '</p>';
//        $_SESSION['flash'] = null;
//    }
//    echo '<p>Это страница index.php</p>';

//    echo '<p>Текст для любого пользователя</p>';
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Текст только для авторизованного пользователя</p>';
//    }
//    exit;
//}

//if (!empty($_POST['password']) and !empty($_POST['login'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $_SESSION['auth'] = true;
//        $_SESSION['login'] = $login;
//        $_SESSION['flash'] = 'Вы успешно авторизованы';
//        header('Location: ?index');
//        exit;
//    } else {
//        echo 'Введенный логин или пароль вбиты неправильно';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 10
//ob_start();
//session_start();

//if (isset($_GET['logout'])) {
//    $_SESSION['auth'] = null;
//    $_SESSION['flash'] = 'Вы перестали быть авторизованным';
//    header('Location: ?index');
//    exit;
//}

//if (!empty($_SESSION['auth'])) {
//    echo '<p>Вы вошли как ' . $_SESSION['login'] . ' <a href="?logout">Выйти</a></p>';
//} else {
//    echo '<p><a href="UP6.php">Авторизация</a></p>';
//}

//if (isset($_GET['p'])) {
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Страница ' . $_GET['p'] . '.php, видна только авторизованным</p>';
//    } else {
//        echo '<p>Пожалуйста, авторизуйтесь</p>';
//    }
//    exit;
//}

//if (isset($_GET['index'])) {
//    if (!empty($_SESSION['flash'])) {
//        echo '<p>' . $_SESSION['flash'] . '</p>';
//        $_SESSION['flash'] = null;
//    }
//    echo '<p>Это страница index.php</p>';

//    echo '<p>Текст для любого пользователя</p>';
//    if (!empty($_SESSION['auth'])) {
//        echo '<p>Текст только для авторизованного пользователя</p>';
//    }
//    exit;
//}

//if (!empty($_POST['password']) and !empty($_POST['login'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "SELECT * FROM users WHERE login='$login' AND password='$password'";
//    $res = mysqli_query($link, $query);
//    $user = mysqli_fetch_assoc($res);

//    if (!empty($user)) {
//        $_SESSION['auth'] = true;
//        $_SESSION['login'] = $login;
//        $_SESSION['flash'] = 'Вы успешно авторизованы';
//        header('Location: ?index');
//        exit;
//    } else {
//        echo 'Введенный логин или пароль вбиты неправильно';
//    }
//}


//echo '<form action="" method="POST">';
//echo '<input name="login">';
//echo '<input name="password" type="password">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 11 
//if (!empty($_POST['login']) and !empty($_POST['password'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];

//    $query = "INSERT INTO users SET login='$login', password='$password'";
//    mysqli_query($link, $query) or die(mysqli_error($link));

//    echo 'Вы успешно зарегистрированы';
//}

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 12 
//if (!empty($_POST['login']) and !empty($_POST['password']) and !empty($_POST['email']) and !empty($_POST['birthday'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday='$birthday'";
//    mysqli_query($link, $query) or die(mysqli_error($link));

//    echo 'Вы успешно зарегистрированы';
//}

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="email" placeholder="email">';
//echo '<input name="birthday" type="date">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 13 
//if (!empty($_POST['login']) and !empty($_POST['password']) and !empty($_POST['email']) and !empty($_POST['birthday'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday='$birthday', reg_date=NOW()";
//    mysqli_query($link, $query) or die(mysqli_error($link));

//    echo 'Вы успешно зарегистрированы';
//}

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="email" placeholder="email">';
//echo '<input name="birthday" type="date">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 14 
//session_start();

//if (!empty($_POST['login']) and !empty($_POST['password']) and !empty($_POST['email']) and !empty($_POST['birthday'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday='$birthday', reg_date=NOW()";
//    mysqli_query($link, $query) or die(mysqli_error($link));

//    $_SESSION['auth'] = true;

//    echo 'Вы успешно зарегистрированы';
//}

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="email" placeholder="email">';
//echo '<input name="birthday" type="date">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 15 
//session_start();

//if (!empty($_POST['login']) and !empty($_POST['password']) and !empty($_POST['email']) and !empty($_POST['birthday'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday='$birthday', reg_date=NOW()";
//    mysqli_query($link, $query) or die(mysqli_error($link));

//    $_SESSION['auth'] = true;
//    $_SESSION['id'] = mysqli_insert_id($link);

//    echo 'Вы успешно зарегистрированы';
//}

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="email" placeholder="email">';
//echo '<input name="birthday" type="date">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 16 
//session_start();

//$message = '';
//$login = '';
//$email = '';
//$birthday = '';

//if (!empty($_POST['login']) and !empty($_POST['password']) and !empty($_POST['confirm']) and !empty($_POST['email']) and !empty($_POST['birthday'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $confirm = $_POST['confirm'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    if ($password == $confirm) {
//        $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday='$birthday', reg_date=NOW()";
//        mysqli_query($link, $query) or die(mysqli_error($link));

//        $_SESSION['auth'] = true;
//        $_SESSION['id'] = mysqli_insert_id($link);
//        $message = 'Вы успешно зарегистрированы';
//    } else {
//        $message = 'Пароль и подтверждение не совпадают';
//    }
//}

//echo $message;

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин" value="' . $login . '">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="confirm" type="password" placeholder="повторите пароль">';
//echo '<input name="email" placeholder="email" value="' . $email . '">';
//echo '<input name="birthday" type="date" value="' . $birthday . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 17 
//session_start();

//$message = '';
//$login = '';
//$email = '';
//$birthday = '';

//if (!empty($_POST['login']) and !empty($_POST['password']) and !empty($_POST['confirm']) and !empty($_POST['email']) and !empty($_POST['birthday'])) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $confirm = $_POST['confirm'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    if ($password == $confirm) {
//        $query = "SELECT * FROM users WHERE login='$login'";
//        $user = mysqli_fetch_assoc(mysqli_query($link, $query));

//        if (empty($user)) {
//            $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday='$birthday', reg_date=NOW()";
//            mysqli_query($link, $query) or die(mysqli_error($link));

//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = mysqli_insert_id($link);
//            $message = 'Вы успешно зарегистрированы';
//        } else {
//            $message = 'Логин занят, введите другой';
//        }
//    } else {
//        $message = 'Пароль и подтверждение не совпадают';
//    }
//}

//echo $message;

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин" value="' . $login . '">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="confirm" type="password" placeholder="повторите пароль">';
//echo '<input name="email" placeholder="email" value="' . $email . '">';
//echo '<input name="birthday" type="date" value="' . $birthday . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 18 
//session_start();

//$message = '';
//$login = '';
//$email = '';
//$birthday = '';

//if (!empty($_POST)) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $confirm = $_POST['confirm'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    if (empty($login) or empty($password)) {
//        $message = 'Логин и пароль не должны быть пустыми';
//    } elseif ($password != $confirm) {
//        $message = 'Пароль и подтверждение не совпадают';
//    } else {
//        $query = "SELECT * FROM users WHERE login='$login'";
//        $user = mysqli_fetch_assoc(mysqli_query($link, $query));

//        if (empty($user)) {
//            $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday=NULLIF('$birthday', ''), reg_date=NOW()";
//            mysqli_query($link, $query) or die(mysqli_error($link));

//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = mysqli_insert_id($link);
//            $message = 'Вы успешно зарегистрированы';
//        } else {
//            $message = 'Логин занят, введите другой';
//        }
//    }
//}

//echo $message;

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин" value="' . $login . '">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="confirm" type="password" placeholder="повторите пароль">';
//echo '<input name="email" placeholder="email" value="' . $email . '">';
//echo '<input name="birthday" type="date" value="' . $birthday . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 19
//session_start();

//$message = '';
//$login = '';
//$email = '';
//$birthday = '';

//if (!empty($_POST)) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $confirm = $_POST['confirm'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    if (empty($login) or empty($password)) {
//        $message = 'Логин и пароль не должны быть пустыми';
//    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $login)) {
//        $message = 'Логин может содержать только латинские буквы и цифры';
//    } elseif ($password != $confirm) {
//        $message = 'Пароль и подтверждение не совпадают';
//    } else {
//        $query = "SELECT * FROM users WHERE login='$login'";
//        $user = mysqli_fetch_assoc(mysqli_query($link, $query));

//        if (empty($user)) {
//            $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday=NULLIF('$birthday', ''), reg_date=NOW()";
//            mysqli_query($link, $query) or die(mysqli_error($link));

//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = mysqli_insert_id($link);
//            $message = 'Вы успешно зарегистрированы';
//        } else {
//            $message = 'Логин занят, введите другой';
//        }
//    }
//}

//echo $message;

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин" value="' . $login . '">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="confirm" type="password" placeholder="повторите пароль">';
//echo '<input name="email" placeholder="email" value="' . $email . '">';
//echo '<input name="birthday" type="date" value="' . $birthday . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 20
//session_start();

//$message = '';
//$login = '';
//$email = '';
//$birthday = '';

//if (!empty($_POST)) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $confirm = $_POST['confirm'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    if (empty($login) or empty($password)) {
//        $message = 'Логин и пароль не должны быть пустыми';
//    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $login)) {
//        $message = 'Логин может содержать только латинские буквы и цифры';
//    } elseif (strlen($login) < 4 or strlen($login) > 10) {
//        $message = 'Логин должен быть длиной от 4 до 10 символов';
//    } elseif ($password != $confirm) {
//        $message = 'Пароль и подтверждение не совпадают';
//    } else {
//        $query = "SELECT * FROM users WHERE login='$login'";
//        $user = mysqli_fetch_assoc(mysqli_query($link, $query));

//        if (empty($user)) {
//            $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday=NULLIF('$birthday', ''), reg_date=NOW()";
//            mysqli_query($link, $query) or die(mysqli_error($link));

//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = mysqli_insert_id($link);
//            $message = 'Вы успешно зарегистрированы';
//        } else {
//            $message = 'Логин занят, введите другой';
//        }
//    }
//}

//echo $message;

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин" value="' . $login . '">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="confirm" type="password" placeholder="повторите пароль">';
//echo '<input name="email" placeholder="email" value="' . $email . '">';
//echo '<input name="birthday" type="date" value="' . $birthday . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 21 
//session_start();

//$message = '';
//$login = '';
//$email = '';
//$birthday = '';

//if (!empty($_POST)) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $confirm = $_POST['confirm'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    if (empty($login) or empty($password)) {
//        $message = 'Логин и пароль не должны быть пустыми';
//    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $login)) {
//        $message = 'Логин может содержать только латинские буквы и цифры';
//    } elseif (strlen($login) < 4 or strlen($login) > 10) {
//        $message = 'Логин должен быть длиной от 4 до 10 символов';
//    } elseif (strlen($password) < 6 or strlen($password) > 12) {
//        $message = 'Пароль должен быть длиной от 6 до 12 символов';
//    } elseif ($password != $confirm) {
//        $message = 'Пароль и подтверждение не совпадают';
//    } else {
//        $query = "SELECT * FROM users WHERE login='$login'";
//        $user = mysqli_fetch_assoc(mysqli_query($link, $query));

//        if (empty($user)) {
//            $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday=NULLIF('$birthday', ''), reg_date=NOW()";
//            mysqli_query($link, $query) or die(mysqli_error($link));

//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = mysqli_insert_id($link);
//            $message = 'Вы успешно зарегистрированы';
//        } else {
//            $message = 'Логин занят, введите другой';
//        }
//    }
//}

//echo $message;

//echo '<form action="" method="POST">';
//echo '<input name="login" placeholder="логин" value="' . $login . '">';
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="confirm" type="password" placeholder="повторите пароль">';
//echo '<input name="email" placeholder="email" value="' . $email . '">';
//echo '<input name="birthday" type="date" value="' . $birthday . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 22
//session_start();

//$message = '';
//$login = '';
//$email = '';
//$birthday = '';
//$errLogin = '';
//$errPassword = '';

//if (!empty($_POST)) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $confirm = $_POST['confirm'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    if (empty($login)) {
//        $errLogin = 'Логин не должен быть пустым';
//    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $login)) {
//        $errLogin = 'Логин может содержать только латинские буквы и цифры';
//    } elseif (strlen($login) < 4 or strlen($login) > 10) {
//        $errLogin = 'Логин должен быть длиной от 4 до 10 символов';
//    }

//    if (empty($password)) {
//        $errPassword = 'Пароль не должен быть пустым';
//    } elseif (strlen($password) < 6 or strlen($password) > 12) {
//        $errPassword = 'Пароль должен быть длиной от 6 до 12 символов';
//    } elseif ($password != $confirm) {
//        $errPassword = 'Пароль и подтверждение не совпадают';
//    }

//    if ($errLogin == '' and $errPassword == '') {
//        $query = "SELECT * FROM users WHERE login='$login'";
//        $user = mysqli_fetch_assoc(mysqli_query($link, $query));

//        if (empty($user)) {
//            $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday=NULLIF('$birthday', ''), reg_date=NOW()";
//            mysqli_query($link, $query) or die(mysqli_error($link));

//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = mysqli_insert_id($link);
//            $message = 'Вы успешно зарегистрированы';
//        } else {
//            $errLogin = 'Логин занят, введите другой';
//        }
//    }
//}

//echo $message;

//echo '<form action="" method="POST">';
//if (!empty($errLogin)) {
//    echo '<p style="color:red">' . $errLogin . '</p>';
//}
//echo '<input name="login" placeholder="логин" value="' . $login . '">';
//if (!empty($errPassword)) {
//    echo '<p style="color:red">' . $errPassword . '</p>';
//}
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="confirm" type="password" placeholder="повторите пароль">';
//echo '<input name="email" placeholder="email" value="' . $email . '">';
//echo '<input name="birthday" type="date" value="' . $birthday . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 23 
//session_start();

//$message = '';
//$login = '';
//$email = '';
//$birthday = '';
//$errLogin = '';
//$errPassword = '';
//$errEmail = '';

//if (!empty($_POST)) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $confirm = $_POST['confirm'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    if (empty($login)) {
//        $errLogin = 'Логин не должен быть пустым';
//    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $login)) {
//        $errLogin = 'Логин может содержать только латинские буквы и цифры';
//    } elseif (strlen($login) < 4 or strlen($login) > 10) {
//        $errLogin = 'Логин должен быть длиной от 4 до 10 символов';
//    }

//    if (empty($password)) {
//        $errPassword = 'Пароль не должен быть пустым';
//    } elseif (strlen($password) < 6 or strlen($password) > 12) {
//        $errPassword = 'Пароль должен быть длиной от 6 до 12 символов';
//    } elseif ($password != $confirm) {
//        $errPassword = 'Пароль и подтверждение не совпадают';
//    }

//    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
//        $errEmail = 'Введите корректный email';
//    }

//    if ($errLogin == '' and $errPassword == '' and $errEmail == '') {
//        $query = "SELECT * FROM users WHERE login='$login'";
//        $user = mysqli_fetch_assoc(mysqli_query($link, $query));

//        if (empty($user)) {
//            $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday=NULLIF('$birthday', ''), reg_date=NOW()";
//            mysqli_query($link, $query) or die(mysqli_error($link));

//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = mysqli_insert_id($link);
//            $message = 'Вы успешно зарегистрированы';
//        } else {
//            $errLogin = 'Логин занят, введите другой';
//        }
//    }
//}

//echo $message;

//echo '<form action="" method="POST">';
//if (!empty($errLogin)) {
//    echo '<p style="color:red">' . $errLogin . '</p>';
//}
//echo '<input name="login" placeholder="логин" value="' . $login . '">';
//if (!empty($errPassword)) {
//    echo '<p style="color:red">' . $errPassword . '</p>';
//}
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="confirm" type="password" placeholder="повторите пароль">';
//if (!empty($errEmail)) {
//    echo '<p style="color:red">' . $errEmail . '</p>';
//}
//echo '<input name="email" placeholder="email" value="' . $email . '">';
//echo '<input name="birthday" type="date" value="' . $birthday . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 24 
//session_start();

//$message = '';
//$login = '';
//$email = '';
//$birthday = '';
//$errLogin = '';
//$errPassword = '';
//$errEmail = '';
//$errBirthday = '';

//if (!empty($_POST)) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $confirm = $_POST['confirm'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];

//    if (empty($login)) {
//        $errLogin = 'Логин не должен быть пустым';
//    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $login)) {
//        $errLogin = 'Логин может содержать только латинские буквы и цифры';
//    } elseif (strlen($login) < 4 or strlen($login) > 10) {
//        $errLogin = 'Логин должен быть длиной от 4 до 10 символов';
//    }

//    if (empty($password)) {
//        $errPassword = 'Пароль не должен быть пустым';
//    } elseif (strlen($password) < 6 or strlen($password) > 12) {
//        $errPassword = 'Пароль должен быть длиной от 6 до 12 символов';
//    } elseif ($password != $confirm) {
//        $errPassword = 'Пароль и подтверждение не совпадают';
//    }

//    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
//        $errEmail = 'Введите корректный email';
//    }

//    $dateDb = 'NULL';
//    if (!preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $birthday, $m) or !checkdate((int)$m[2], (int)$m[1], (int)$m[3])) {
//        $errBirthday = 'Введите дату в формате день.месяц.год';
//    } else {
//        $dateDb = "'" . $m[3] . '-' . $m[2] . '-' . $m[1] . "'";
//    }

//    if ($errLogin == '' and $errPassword == '' and $errEmail == '' and $errBirthday == '') {
//        $query = "SELECT * FROM users WHERE login='$login'";
//        $user = mysqli_fetch_assoc(mysqli_query($link, $query));

//        if (empty($user)) {
//            $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday=$dateDb, reg_date=NOW()";
//            mysqli_query($link, $query) or die(mysqli_error($link));

//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = mysqli_insert_id($link);
//            $message = 'Вы успешно зарегистрированы';
//        } else {
//            $errLogin = 'Логин занят, введите другой';
//        }
//    }
//}

//echo $message;

//echo '<form action="" method="POST">';
//if (!empty($errLogin)) {
//    echo '<p style="color:red">' . $errLogin . '</p>';
//}
//echo '<input name="login" placeholder="логин" value="' . $login . '">';
//if (!empty($errPassword)) {
//    echo '<p style="color:red">' . $errPassword . '</p>';
//}
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="confirm" type="password" placeholder="повторите пароль">';
//if (!empty($errEmail)) {
//    echo '<p style="color:red">' . $errEmail . '</p>';
//}
//echo '<input name="email" placeholder="email" value="' . $email . '">';
//if (!empty($errBirthday)) {
//    echo '<p style="color:red">' . $errBirthday . '</p>';
//}
//echo '<input name="birthday" placeholder="дд.мм.гггг" value="' . $birthday . '">';
//echo '<input type="submit">';
//echo '</form>';

//ЗАДАНИЕ 25 
//session_start();

//$countries = ['Россия', 'Беларусь', 'Казахстан', 'Украина', 'Германия', 'США'];

//$message = '';
//$login = '';
//$email = '';
//$birthday = '';
//$country = '';
//$errLogin = '';
//$errPassword = '';
//$errEmail = '';
//$errBirthday = '';
//$errCountry = '';

//if (!empty($_POST)) {
//    $login = $_POST['login'];
//    $password = $_POST['password'];
//    $confirm = $_POST['confirm'];
//    $email = $_POST['email'];
//    $birthday = $_POST['birthday'];
//    $country = $_POST['country'];

//    if (empty($login)) {
//        $errLogin = 'Логин не должен быть пустым';
//    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $login)) {
//        $errLogin = 'Логин может содержать только латинские буквы и цифры';
//    } elseif (strlen($login) < 4 or strlen($login) > 10) {
//        $errLogin = 'Логин должен быть длиной от 4 до 10 символов';
//    }

//    if (empty($password)) {
//        $errPassword = 'Пароль не должен быть пустым';
//    } elseif (strlen($password) < 6 or strlen($password) > 12) {
//        $errPassword = 'Пароль должен быть длиной от 6 до 12 символов';
//    } elseif ($password != $confirm) {
//        $errPassword = 'Пароль и подтверждение не совпадают';
//    }

//    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
//        $errEmail = 'Введите корректный email';
//    }

//    $dateDb = 'NULL';
//    if (!preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $birthday, $m) or !checkdate((int)$m[2], (int)$m[1], (int)$m[3])) {
//        $errBirthday = 'Введите дату в формате день.месяц.год';
//    } else {
//        $dateDb = "'" . $m[3] . '-' . $m[2] . '-' . $m[1] . "'";
//    }

//    if (!in_array($country, $countries)) {
//        $errCountry = 'Выберите страну из списка';
//    }

//    if ($errLogin == '' and $errPassword == '' and $errEmail == '' and $errBirthday == '' and $errCountry == '') {
//        $query = "SELECT * FROM users WHERE login='$login'";
//        $user = mysqli_fetch_assoc(mysqli_query($link, $query));

//        if (empty($user)) {
//            $query = "INSERT INTO users SET login='$login', password='$password', email='$email', birthday=$dateDb, reg_date=NOW(), country='$country'";
//            mysqli_query($link, $query) or die(mysqli_error($link));

//            $_SESSION['auth'] = true;
//            $_SESSION['id'] = mysqli_insert_id($link);
//            $message = 'Вы успешно зарегистрированы';
//        } else {
//            $errLogin = 'Логин занят, введите другой';
//        }
//    }
//}

//echo $message;

//echo '<form action="" method="POST">';
//if (!empty($errLogin)) {
//    echo '<p style="color:red">' . $errLogin . '</p>';
//}
//echo '<input name="login" placeholder="логин" value="' . $login . '">';
//if (!empty($errPassword)) {
//    echo '<p style="color:red">' . $errPassword . '</p>';
//}
//echo '<input name="password" type="password" placeholder="пароль">';
//echo '<input name="confirm" type="password" placeholder="повторите пароль">';
//if (!empty($errEmail)) {
//    echo '<p style="color:red">' . $errEmail . '</p>';
//}
//echo '<input name="email" placeholder="email" value="' . $email . '">';
//if (!empty($errBirthday)) {
//    echo '<p style="color:red">' . $errBirthday . '</p>';
//}
//echo '<input name="birthday" placeholder="дд.мм.гггг" value="' . $birthday . '">';
//if (!empty($errCountry)) {
//    echo '<p style="color:red">' . $errCountry . '</p>';
//}
//echo '<select name="country">';
//echo '<option value="">Выберите страну</option>';
//foreach ($countries as $elem) {
//    $selected = ($elem == $country) ? ' selected' : '';
//    echo '<option' . $selected . '>' . $elem . '</option>';
//}
//echo '</select>';
//echo '<input type="submit">';
//echo '</form>';
?>

<?php
require __DIR__ . '/config.php';

unset($_SESSION['auth'], $_SESSION['login'], $_SESSION['id']);
session_regenerate_id(true);
set_flash('info', 'Вы вышли из аккаунта.');
redirect('index.php');

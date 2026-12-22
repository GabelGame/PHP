<?php
//ЗАДАНИЕ 1
//echo time();
//ЗАДАНИЕ 2
//echo mktime(0, 0, 0, 3, 1, 2025);
//ЗАДАНИЕ 3
//echo mktime(0, 0, 0, 12, 31, date('Y'));
//ЗАДАНИЕ 4
//echo time() - mktime(13, 12, 59, 3, 15, 2000);
//ЗАДАНИЕ 5
//echo floor((time() - mktime(7, 23, 48, date('n'), date('j'), date('Y'))) / 3600);
//ЗАДАНИЕ 6
//echo date('Y') . '<br>';
//echo date('m') . '<br>';
//echo date('d') . '<br>';
//echo date('H') . '<br>';
//echo date('i') . '<br>';
//echo date('s');
//ЗАДАНИЕ 7
//echo date('Y-m-d');
//ЗАДАНИЕ 8
//echo date('d.m.Y');
//ЗАДАНИЕ 9
//echo date('d.m.Y H:i:s');
//ЗАДАНИЕ 10
//echo date('d.m.Y', mktime(0, 0, 0, 2, 12, 2025));
//ЗАДАНИЕ 11
//$days = ['воскресенье', 'понедельник', 'вторник', 'среда', 'четверг', 'пятница', 'суббота'];

//echo $days[date('w')];
//ЗАДАНИЕ 12
//$months = [1 => 'январь', 'февраль', 'март', 'апрель', 'май', 'июнь', 'июль', 'август', 'сентябрь', 'октябрь', 'ноябрь', 'декабрь'];

//echo $months[date('n')];
//ЗАДАНИЕ 13
//echo date('t');
//ЗАДАНИЕ 14
//$date = '2025-12-31';

//echo date('d-m-Y', strtotime($date));
//ЗАДАНИЕ 15
//echo date('m.d.Y', strtotime('next monday'));
//ЗАДАНИЕ 16
//echo date('m.d.Y', strtotime('first day of next month'));
//ЗАДАНИЕ 17
//$days = ['воскресенье', 'понедельник', 'вторник', 'среда', 'четверг', 'пятница', 'суббота'];

//$date = '2023-12-25';

//echo $days[date('w', strtotime($date))];
//ЗАДАНИЕ 18
//echo date('H:i:s');
//ЗАДАНИЕ 19
//echo date_default_timezone_get();
//ЗАДАНИЕ 20
//date_default_timezone_set('Europe/Moscow');

//echo date('H:i:s');
//ЗАДАНИЕ 21
//$date = date_create('2025-12-31');
//date_modify($date, '2 days');

//echo date_format($date, 'd.m.Y');
//ЗАДАНИЕ 22
//$date = date_create('2025-12-31');
//date_modify($date, '1 month 3 days');

//echo date_format($date, 'd.m.Y');
//ЗАДАНИЕ 23
//$date = date_create('2025-12-31');
//date_modify($date, '1 year');

//echo date_format($date, 'd.m.Y');
//ЗАДАНИЕ 24
//$date = date_create('2025-12-31');
//date_modify($date, '-3 days');

//echo date_format($date, 'd.m.Y');
//ЗАДАНИЕ 25
//$date = date_create('2025-12-31');
//date_modify($date, '-1 month -3 days');

//echo date_format($date, 'd.m.Y');
//ЗАДАНИЕ 26 (в файле age-calculator.php)

?>

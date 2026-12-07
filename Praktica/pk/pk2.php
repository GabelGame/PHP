<?php
// Практика 2. Строковые функции
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Практика 2. Строковые функции</title>
</head>
<body>

<h1>Практика 2. Строковые функции</h1>

<h2>Задание 1. strlen, mb_strlen</h2>
<?php
$str = 'abcde';
echo strlen($str) . '<br>';

$str = 'привет';
echo mb_strlen($str) . '<br>';

$password = '1234567';
$len = mb_strlen($password);
if ($len > 5 && $len < 10) {
    echo 'Пароль подходит<br>';
} else {
    echo 'Нужно придумать другой пароль<br>';
}
?>

<h2>Задание 2. Регистр</h2>
<?php
$str = 'php';
echo strtoupper($str) . '<br>';

$str = 'PHP';
echo strtolower($str) . '<br>';

$str = 'london';
echo ucfirst($str) . '<br>';

$str = 'London';
echo lcfirst($str) . '<br>';

$str = 'london is the capital of great britain';
echo ucwords($str) . '<br>';

$str = 'LONDON';
echo ucfirst(strtolower($str)) . '<br>';

$str = 'привет';
echo mb_strtoupper($str) . '<br>';

$str = 'ПРИВЕТ';
echo mb_strtolower($str) . '<br>';
?>

<h2>Задание 3. substr, mb_substr</h2>
<?php
$str = 'html css php';
echo substr($str, 0, 4) . '<br>';
echo substr($str, 5, 3) . '<br>';
echo substr($str, 9, 3) . '<br>';

$str = 'abcdefgh';
echo substr($str, -3) . '<br>';

$str = 'http://example.com';
if (substr($str, 0, 7) === 'http://') {
    echo 'Да<br>';
} else {
    echo 'Нет<br>';
}

$str = 'https://example.com';
if (substr($str, 0, 7) === 'http://' || substr($str, 0, 8) === 'https://') {
    echo 'Да<br>';
} else {
    echo 'Нет<br>';
}

$str = 'image.png';
if (substr($str, -4) === '.png') {
    echo 'Да<br>';
} else {
    echo 'Нет<br>';
}

$str = 'photo.jpg';
if (substr($str, -4) === '.png' || substr($str, -4) === '.jpg') {
    echo 'Да<br>';
} else {
    echo 'Нет<br>';
}

$str = 'This is a long string';
if (mb_strlen($str) > 5) {
    echo mb_substr($str, 0, 5) . '...<br>';
} else {
    echo $str . '<br>';
}

$str = 'многобайтовые строки требуют особого подхода';
echo mb_substr($str, -7) . '<br>';

$str = 'пример работы с кириллическими символами';
echo mb_substr($str, 7, 6) . '<br>';
echo mb_substr($str, 16, 14) . '<br>';
?>

<h2>Задание 4. str_starts_with, str_ends_with, str_contains</h2>
<?php
$str = 'document.pdf';
var_dump(str_ends_with($str, '.pdf'));

$str = 'https://example.com';
var_dump(str_starts_with($str, 'https://'));

$str = 'The quick brown fox';
var_dump(str_contains($str, 'fox'));

$str = 'image.png';
var_dump(str_ends_with($str, '.png') || str_ends_with($str, '.jpg'));

$str = 'admin@example.com';
var_dump(str_contains($str, '@') && str_ends_with($str, '.com'));
?>

<h2>Задание 5. strpos, strrpos</h2>
<?php
$str = 'abc abc abc';
echo strpos($str, 'b') . '<br>';

$str = 'abc abc abc';
echo strrpos($str, 'b') . '<br>';

$str = 'abc abc abc';
echo strpos($str, 'b', 3) . '<br>';

$str = 'aaa aaa aaa aaa aaa';
$firstSpace = strpos($str, ' ');
echo strpos($str, ' ', $firstSpace + 1) . '<br>';

$str = 'example..com';
if (strpos($str, '..') !== false) {
    echo 'Есть две точки подряд<br>';
} else {
    echo 'Нет<br>';
}

$str = 'http://example.com';
if (strpos($str, 'http://') === 0) {
    echo 'Да<br>';
} else {
    echo 'Нет<br>';
}
?>

<h2>Задание 6. explode, implode, str_split, mb_split, mb_str_split</h2>
<?php
$str = 'aaa bbb ccc';
$arr = explode(' ', $str);
echo '<pre>';
var_dump($arr);
echo '</pre>';

$arr = ['a', 'b', 'c', 'd', 'e'];
echo implode(',', $arr) . '<br>';

$str = '1234567890';
echo '<pre>';
var_dump(str_split($str, 2));
echo '</pre>';

$str = '1234567890';
echo '<pre>';
var_dump(str_split($str));
echo '</pre>';

$str = '1234567890';
echo implode('-', str_split($str, 2)) . '<br>';

$date = '2026-11-29';
$parts = explode('-', $date);
echo $parts[2] . '.' . $parts[1] . '.' . $parts[0] . '<br>';

$str = 'word※word※word※word';
echo '<pre>';
var_dump(mb_split('※', $str));
echo '</pre>';

$str = 'программирование';
echo '<pre>';
var_dump(mb_str_split($str));
echo '</pre>';

$str = 'кириллица';
echo '<pre>';
var_dump(mb_str_split($str, 2));
echo '</pre>';
?>

<h2>Задание 7. trim, ltrim, rtrim</h2>
<?php
$str = '  hello world  ';
echo trim($str) . '<br>';

$str = '/php/';
echo trim($str, '/') . '<br>';

$str = 'text text text';
echo rtrim($str, '.') . '.' . '<br>';
?>

<h2>Задание 8. printf, sprintf</h2>
<?php
$price = 19.99;
printf('price: %.2f$<br>', $price);

$name = 'John';
$age = 25;
printf('Name: %s, Age: %d years<br>', $name, $age);

$name = 'John';
$score = 95;
printf('student %s scored %d points<br>', $name, $score);

$product = 'Laptop';
$price = 1299.99;
$discount = 15;
printf('Product: %s | Price: $%.2f | Discount: %d%%<br>', $product, $price, $discount);

$x = 10;
$y = 20;
$z = 30;
printf('Sum: %d + %d + %d = %d<br>', $x, $y, $z, $x + $y + $z);

$day = 15;
$month = 'March';
$year = 2023;
printf('%d %s %d<br>', $day, $month, $year);
?>

<h2>Задание 9. number_format</h2>
<?php
$str = '12345678';
echo number_format((float) $str, 0, '', ' ') . '<br>';

$number = 9876543.21;
echo number_format($number, 2, '.', ' ') . '<br>';

$price = 1234.5678;
echo '€' . number_format($price, 2, ',', '.') . '<br>';
?>

<h2>Задание 10. strrev</h2>
<?php
$str = '12345';
echo strrev($str) . '<br>';

$word = 'madam';
if ($word === strrev($word)) {
    echo 'Палиндром<br>';
} else {
    echo 'Не палиндром<br>';
}
?>

<h2>Задание 11. str_repeat</h2>
<?php
for ($i = 1; $i <= 9; $i++) {
    echo str_repeat('x', $i) . '<br>';
}
echo '<br>';

for ($i = 1; $i <= 9; $i++) {
    echo str_repeat((string) $i, $i) . '<br>';
}
?>

<h2>Задание 12. strip_tags, htmlspecialchars</h2>
<?php
$str = 'aaa <b>bbb</b> ccc';
echo strip_tags($str) . '<br>';

$str = '
    <p>aaa</p>
    <b>bbb</b>
    <s>ccc</s>
    <i>ddd</i>
';
echo strip_tags($str, '<b><i>') . '<br>';

$str = 'aaa <b>bbb</b> <i>ccc</i>';
echo htmlspecialchars($str) . '<br>';
?>

<h2>Задание 12 (вариант 2). str_word_count, substr_count, mb_substr_count, count_chars</h2>
<?php
$str = 'aaa bbb ccc';
echo str_word_count($str) . '<br>';

$str = 'hello hello world hello';
echo substr_count($str, 'hello') . '<br>';

$str = '※※※';
echo mb_substr_count($str, '※') . '<br>';

$str = 'abracadabra';
foreach (count_chars($str, 1) as $byte => $count) {
    echo chr($byte) . ' - ' . $count . '<br>';
}
?>

<h2>Задание 13. strchr, strrchr, strstr, mb_strrchr, mb_strrichr, mb_strstr, mb_stristr</h2>
<?php
$str = 'ab-cd-ef';
echo strchr($str, '-') . '<br>';

$str = 'ab-cd-ef';
echo strrchr($str, '-') . '<br>';

$str = 'ab--cd--ef';
echo strstr($str, '--') . '<br>';

$str = 'программирование-на-php';
echo mb_strrchr($str, '-') . '<br>';

$str = 'Привет-Мир-Пока';
echo mb_strrichr($str, '-мир') . '<br>';

$str = 'Функции-для-работы-со-строками';
echo mb_strstr($str, '-работы') . '<br>';

$str = 'ппп ррр ссс ттт ууу';
echo mb_stristr($str, 'РРР') . '<br>';

$str = 'Тестирование-многобайтовых-функций';
echo mb_strrchr($str, '-') . '<br>';

$str = 'Пример-Поиска-Подстроки-В-Тексте';
echo mb_strrichr($str, '-тексте') . '<br>';
?>

</body>
</html>

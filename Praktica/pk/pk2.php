<?php

// задание 1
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


// задание 2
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


// задание 3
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


// задание 4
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


// задание 5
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


// задание 6
$str = 'aaa bbb ccc';
$arr = explode(' ', $str);
var_dump($arr);

$arr = ['a', 'b', 'c', 'd', 'e'];
echo implode(',', $arr) . '<br>';

$str = '1234567890';
var_dump(str_split($str, 2));

$str = '1234567890';
var_dump(str_split($str));

$str = '1234567890';
echo implode('-', str_split($str, 2)) . '<br>';

$date = '2026-11-29';
$parts = explode('-', $date);
echo $parts[2] . '.' . $parts[1] . '.' . $parts[0] . '<br>';

$str = 'word※word※word※word';
var_dump(mb_split('※', $str));

$str = 'программирование';
var_dump(mb_str_split($str));

$str = 'кириллица';
var_dump(mb_str_split($str, 2));


// задание 7
$str = '  hello world  ';
echo trim($str) . '<br>';

$str = '/php/';
echo trim($str, '/') . '<br>';

$str = 'text text text.';
echo rtrim($str, '.') . '.' . '<br>';


// задание 8
$price = 19.99;
printf("price: %.2f$<br>", $price);

$name = "John";
$age = 25;
printf("Name: %s, Age: %d years<br>", $name, $age);

$name = 'John';
$score = 95;
printf("student %s scored %d points<br>", $name, $score);

$product = "Laptop";
$price = 1299.99;
$discount = 15;
printf("Product: %s | Price: $%.2f | Discount: %d%%<br>", $product, $price, $discount);

$x = 10;
$y = 20;
$z = 30;
printf("Sum: %d + %d + %d = %d<br>", $x, $y, $z, $x + $y + $z);

$day = 15;
$month = "March";
$year = 2023;
printf("%d %s %d<br>", $day, $month, $year);


// задание 9
$str = '12345678';
echo number_format($str, 0, '', ' ') . '<br>';

$number = 9876543.21;
echo number_format($number, 2, '.', ' ') . '<br>';

$price = 1234.5678;
echo '€' . number_format($price, 2, ',', '.') . '<br>';


// задание 10
$str = '12345';
echo strrev($str) . '<br>';

$word = 'madam';
if ($word === strrev($word)) {
    echo 'Палиндром<br>';
} else {
    echo 'Не палиндром<br>';
}


// задание 11
for ($i = 1; $i <= 9; $i++) {
    echo str_repeat('x', $i) . '<br>';
}

for ($i = 1; $i <= 9; $i++) {
    echo str_repeat((string)$i, $i) . '<br>';
}


// задание 12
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


// задание 12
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


// задание 13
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

<?php

// задание 1
$arr = [
    ['a', 'b', 'c'],
    ['d', 'e', 'f'],
    ['g', 'h', 'i'],
    ['j', 'k', 'l'],
];
echo $arr[3][2] . ' ' . $arr[1][1] . ' ' . $arr[2][0] . ' ' . $arr[0][0] . '<br>';

$arr = [[1, 2], [3, 4], [5, 6]];
echo ($arr[0][0] + $arr[0][1] + $arr[1][0] + $arr[1][1] + $arr[2][0] + $arr[2][1]) . '<br>';


// задание 2
$arr = [
    [,
 ,
    ],
    [,
 ,
    ],
];
echo ($arr[0][0][0] + $arr[0][0][1] + $arr[0][1][0] + $arr[0][1][1] +
      $arr[1][0][0] + $arr[1][0][1] + $arr[1][1][0] + $arr[1][1][1]) . '<br>';


// задание 3
$arr = [
    'boys'  => [1 => 'John', 2 => 'Jack', 3 => 'Ryan'],
    'girls' => [1 => 'Emma', 2 => 'Lily', 3 => 'Anna'],
];
echo $arr['boys'][1] . ' ' . $arr['girls'][2] . '<br>';

$arr = [
    [
        'name'   => 'user1',
        'age'    => 30,
        'salary' => 1000,
    ],
    [
        'name'   => 'user2',
        'age'    => 31,
        'salary' => 2000,
    ],
    [
        'name'   => 'user3',
        'age'    => 32,
        'salary' => 3000,
    ],
];
echo ($arr[0]['salary'] + $arr[2]['salary']) . '<br>';


// задание 4
$arr = [[1, 2, 3, [4, 5, [6, 7]]], [8, [9, 10]]];
echo ($arr[0][0] + $arr[0][1] + $arr[0][2] + 
      $arr[0][3][0] + $arr[0][3][1] + 
      $arr[0][3][2][0] + $arr[0][3][2][1] + 
      $arr[1][0] + $arr[1][1][0] + $arr[1][1][1]) . '<br>';


// задание 5
$arr = [[1, 2, 3], [4, 5, 6, 7], [8, 9]];
$sum = 0;
foreach ($arr as $sub) {
    foreach ($sub as $elem) {
        $sum += $elem;
    }
}
echo $sum . '<br>';


// задание 6
$arr = [
    [,
 ,
 ,
 ,
    ],
    [,
 ,
    ],
    [,
 ,
 ,
    ],
];
$sum = 0;
foreach ($arr as $sub) {
    foreach ($sub as $subsub) {
        foreach ($subsub as $elem) {
            $sum += $elem;
        }
    }
}
echo $sum . '<br>';


// задание 7
$arr = [
    [
        'name'   => 'user1',
        'age'    => 30,
        'salary' => 1000,
    ],
    [
        'name'   => 'user2',
        'age'    => 31,
        'salary' => 2000,
    ],
    [
        'name'   => 'user3',
        'age'    => 32,
        'salary' => 3000,
    ],
];
foreach ($arr as $user) {
    foreach ($user as $key => $elem) {
        echo $key . '-' . $elem . '<br>';
    }
}

$arr = [
    'group1' => ['user11', 'user12', 'user13', 'user43'],
    'group2' => ['user21', 'user22', 'user23'],
    'group3' => ['user31', 'user32', 'user33'],
    'group4' => ['user41', 'user42', 'user43'],
    'group5' => ['user51', 'user52'],
];
foreach ($arr as $group => $users) {
    foreach ($users as $user) {
        echo $group . ' - ' . $user . '<br>';
    }
}


// задание 8
$arr = [];
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 5; $j++) {
        $arr[$i][$j] = $j + 1;
    }
}
var_dump($arr);


$arr = [];
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 4; $j++) {
        $arr[$i][$j] = 'x';
    }
}
var_dump($arr);

$arr = [];
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 2; $j++) {
        for ($k = 0; $k < 5; $k++) {
            $arr[$i][$j][$k] = $k + 1;
        }
    }
}
var_dump($arr);


// задание 9
$products = [
    [
        'name'   => 'prod1',
        'price'  => 100,
        'amount' => 5,
    ],
    [
        'name'   => 'prod2',
        'price'  => 200,
        'amount' => 6,
    ],
    [
        'name'   => 'prod3',
        'price'  => 300,
        'amount' => 7,
    ],
];
foreach ($products as $product) {
    echo $product['name'] . ': ' . $product['price'] . ' руб. (' . $product['amount'] . ' шт.)<br>';
}

<?php
//ЗАДАНИЕ 1
//class User
//{
//  public $name;
//  public $surn;

//  public function __toString()
//  {
//    return $this->name . ' ' . $this->surn;
//  }
//}

//$user = new User;
//$user->name = 'john';
//$user->surn = 'smit';

//echo $user; // выведет 'john smit'
//ЗАДАНИЕ 2
//class User
//{
//  private $name;
//  private $age;

//  public function __construct($name, $age)
//  {
//    $this->name = $name;
//    $this->age = $age;
//  }

//  public function __get($property)
//  {
//    return $this->$property;
//  }
//}

//$user = new User('john', 25);

//echo $user->name; // выведет 'john'
//echo $user->age;  // выведет 25
//ЗАДАНИЕ 3
//class Date
//{
//  public $year;
//  public $month;
//  public $day;

//  public function __get($property)
//  {
//    if ($property == 'weekDay') {
//      $days = ['воскресенье', 'понедельник', 'вторник', 'среда', 'четверг', 'пятница', 'суббота'];

//      return $days[date('w', mktime(0, 0, 0, $this->month, $this->day, $this->year))];
//    }
//  }
//}

//$date = new Date;
//$date->year = 2025;
//$date->month = 12;
//$date->day = 31;

//echo $date->weekDay; // выведет 'среда'
//ЗАДАНИЕ 4
//class User
//{
//  private $name;
//  private $age;

//  public function __get($property)
//  {
//    return $this->$property;
//  }

//  public function __set($property, $value)
//  {
//    switch ($property) {
//      case 'name':
//        if ($value != '') {
//          $this->name = $value;
//        }
//      break;
//      case 'age':
//        if ($value >= 0 and $value <= 70) { // проверяем возраст
//          $this->age = $value;
//        }
//      break;
//    }
//  }
//}

//$user = new User;
//$user->name = 'john';
//$user->age = 25;

//echo $user->name; // выведет 'john'
//echo $user->age;  // выведет 25

//$user->age = 100; // не запишется, так как больше 70
//echo $user->age;  // выведет 25
?>

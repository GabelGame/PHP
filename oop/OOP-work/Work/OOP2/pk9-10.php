<?php

require_once __DIR__ . '/Employee.php';

$employee = new Employee(
    'Иван',
    new Position('Разработчик'),
    new Department('ИТ-отдел'),
    100000
);

echo 'Имя: ' . $employee->getName() . PHP_EOL;
echo 'Должность: ' . $employee->getPosition()->getName() . PHP_EOL;
echo 'Отдел: ' . $employee->getDepartment()->getName() . PHP_EOL;

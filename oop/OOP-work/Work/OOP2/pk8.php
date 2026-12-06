<?php

require_once __DIR__ . '/Employee.php';

$employee = new Employee(
    'Иван',
    new Position('Разработчик'),
    new Department('ИТ-отдел'),
    100000
);

echo 'Работник создан.' . PHP_EOL;
echo 'Должность — объект класса Position: ' . ($employee->position instanceof Position ? 'да' : 'нет') . PHP_EOL;
echo 'Отдел — объект класса Department: ' . ($employee->department instanceof Department ? 'да' : 'нет') . PHP_EOL;

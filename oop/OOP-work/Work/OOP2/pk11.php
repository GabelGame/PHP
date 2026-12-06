<?php

class Employee
{
    public function __construct(
        public string $name,
        public float $salary
    ) {
    }
}

$employee = new Employee('john', 1000);

echo $employee?->name . PHP_EOL;
echo $employee?->salary . PHP_EOL;

$employee = null;

echo ($employee?->name ?? 'Работник не задан') . PHP_EOL;

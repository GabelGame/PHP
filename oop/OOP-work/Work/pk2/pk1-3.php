<?php

class Employee
{
    private string $name;
    private float $salary;
    private int $age;

    public function __construct(string $name, float $salary, int $age)
    {
        $this->name = $name;
        $this->salary = $salary;
        $this->age = $age;
    }

    public function show(): void
    {
        echo 'Имя: ' . $this->name . PHP_EOL;
        echo 'Зарплата: ' . $this->salary . PHP_EOL;
        echo 'Возраст: ' . $this->age . PHP_EOL;
    }
}

$employee = new Employee('Иван', 50000, 30);
$employee->show();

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

    public function getName(): string
    {
        return $this->name;
    }

    public function getSalary(): float
    {
        return $this->salary;
    }

    public function getAge(): int
    {
        return $this->age;
    }
}

$employee = new Employee('Иван', 50000, 30);

echo 'Имя: ' . $employee->getName() . PHP_EOL;
echo 'Зарплата: ' . $employee->getSalary() . PHP_EOL;
echo 'Возраст: ' . $employee->getAge() . PHP_EOL;

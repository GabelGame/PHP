<?php

class Employee
{
    private string $name;
    private float $salary;
    private int $age = 0;

    public function __construct(string $name, float $salary, int $age)
    {
        $this->name = $name;
        $this->salary = $salary;
        $this->setAge($age);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSalary(): string
    {
        return $this->salary . '$';
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setSalary(float $salary): void
    {
        $this->salary = $salary;
    }

    public function setAge(int $age): void
    {
        if ($age >= 0 && $age <= 120) {
            $this->age = $age;
        } else {
            echo 'Некорректный возраст: ' . $age . PHP_EOL;
        }
    }
}

$employee = new Employee('Иван', 50000, 30);

echo 'Имя: ' . $employee->getName() . PHP_EOL;
echo 'Зарплата: ' . $employee->getSalary() . PHP_EOL;
echo 'Возраст: ' . $employee->getAge() . PHP_EOL;

$employee->setAge(150);
echo 'Возраст после некорректной записи: ' . $employee->getAge() . PHP_EOL;

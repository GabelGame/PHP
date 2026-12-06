<?php

abstract class User
{
    private string $name = '';

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    abstract public function increaseRevenue(float $value): void;
}

class Employee extends User
{
    private float $salary = 0;

    public function getSalary(): float
    {
        return $this->salary;
    }

    public function setSalary(float $salary): void
    {
        $this->salary = $salary;
    }

    public function increaseRevenue(float $value): void
    {
        $this->salary += $value;
    }
}

class Student extends User
{
    private float $scholarship = 0;

    public function getScholarship(): float
    {
        return $this->scholarship;
    }

    public function setScholarship(float $scholarship): void
    {
        $this->scholarship = $scholarship;
    }

    public function increaseRevenue(float $value): void
    {
        $this->scholarship += $value;
    }
}

$employee = new Employee();
$employee->setName('Иван');
$employee->setSalary(1000);
$employee->increaseRevenue(100);

$student = new Student();
$student->setName('Мария');
$student->setScholarship(500);
$student->increaseRevenue(50);

echo $employee->getName() . ': зарплата ' . $employee->getSalary() . PHP_EOL;
echo $student->getName() . ': стипендия ' . $student->getScholarship() . PHP_EOL;

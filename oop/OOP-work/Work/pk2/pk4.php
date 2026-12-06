<?php

class Employee
{
    public function __construct(
        public string $name,
        public float $salary
    ) {
    }

    public function getSalary(): string
    {
        return $this->addSign($this->salary);
    }

    private function addSign(float $num): string
    {
        return $num . '$';
    }
}

$employee = new Employee('Иван', 50000);

echo 'Зарплата: ' . $employee->getSalary() . PHP_EOL;

<?php

require_once __DIR__ . '/Employee.php';

class EmployeesCollection
{
    private array $employees = [];

    public function add(Employee $employee): void
    {
        $this->employees[] = $employee;
    }

    public function show(): void
    {
        foreach ($this->employees as $employee) {
            echo $employee->getName()
                . ' - ' . $employee->getPosition()->getName()
                . ' - ' . $employee->getDepartment()->getName()
                . ' - зарплата: ' . $employee->getSalary()
                . PHP_EOL;
        }
    }

    public function getTotalSalary(): float
    {
        $total = 0;

        foreach ($this->employees as $employee) {
            $total += $employee->getSalary();
        }

        return $total;
    }

    public function getAverageSalary(): float
    {
        $count = count($this->employees);

        if ($count === 0) {
            return 0;
        }

        return round($this->getTotalSalary() / $count, 2);
    }
}

$collection = new EmployeesCollection();

$collection->add(new Employee('Иван', new Position('Разработчик'), new Department('ИТ-отдел'), 100000));
$collection->add(new Employee('Мария', new Position('Менеджер'), new Department('Продажи'), 80000));
$collection->add(new Employee('Пётр', new Position('Тестировщик'), new Department('QA'), 70000));

echo 'Все работники:' . PHP_EOL;
$collection->show();

echo 'Суммарная зарплата: ' . $collection->getTotalSalary() . PHP_EOL;
echo 'Средняя зарплата: ' . $collection->getAverageSalary() . PHP_EOL;

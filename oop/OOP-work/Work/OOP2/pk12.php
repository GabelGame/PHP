<?php

class Position
{
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }
}

class Employee
{
    public function __construct(
        public string $name,
        public ?Position $position
    ) {
    }
}

$position = new Position('developer');
$employee = new Employee('john', $position);

echo $employee?->position?->getName() . PHP_EOL;

$employee = new Employee('john', null);

echo ($employee?->position?->getName() ?? 'Должность не указана') . PHP_EOL;

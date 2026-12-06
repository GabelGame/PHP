<?php

class Position
{
    public function __construct(public string $name)
    {
    }

    public function getName(): string
    {
        return $this->name;
    }
}

class Department
{
    public function __construct(public string $name)
    {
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
        public Position $position,
        public Department $department,
        public float $salary = 0
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPosition(): Position
    {
        return $this->position;
    }

    public function getDepartment(): Department
    {
        return $this->department;
    }

    public function getSalary(): float
    {
        return $this->salary;
    }
}

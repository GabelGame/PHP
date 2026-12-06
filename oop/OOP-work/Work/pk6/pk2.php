<?php

class User
{
    private string $name;
    private int $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function __get(string $property): mixed
    {
        return match ($property) {
            'name' => $this->name,
            'age' => $this->age,
            default => throw new Exception("Свойство {$property} не существует"),
        };
    }
}

$user = new User('Иван', 30);

echo 'Имя: ' . $user->name . PHP_EOL;
echo 'Возраст: ' . $user->age . PHP_EOL;

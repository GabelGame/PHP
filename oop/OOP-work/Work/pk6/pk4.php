<?php

class User
{
    private string $name = '';
    private int $age = 0;

    public function __get(string $property): mixed
    {
        return match ($property) {
            'name' => $this->name,
            'age' => $this->age,
            default => throw new Exception("Свойство {$property} не существует"),
        };
    }

    public function __set(string $property, mixed $value): void
    {
        switch ($property) {
            case 'name':
                if (is_string($value) && $value !== '') {
                    $this->name = $value;
                } else {
                    echo 'Имя не может быть пустым' . PHP_EOL;
                }
                break;

            case 'age':
                if (is_int($value) && $value >= 0 && $value <= 70) {
                    $this->age = $value;
                } else {
                    echo 'Возраст должен быть от 0 до 70' . PHP_EOL;
                }
                break;

            default:
                echo "Свойство {$property} не существует" . PHP_EOL;
        }
    }
}

$user = new User();

$user->name = 'Иван';
$user->age = 30;

echo 'Имя: ' . $user->name . PHP_EOL;
echo 'Возраст: ' . $user->age . PHP_EOL;

$user->name = '';
$user->age = 100;

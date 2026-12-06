<?php

abstract class Vehicle
{
    protected int $speed = 0;

    public function __construct(
        protected string $brand,
        protected int $year
    ) {
    }

    abstract public function startEngine(): void;

    public function accelerate(int $value): void
    {
        $this->speed += $value;
    }

    public function brake(int $value): void
    {
        $this->speed = max(0, $this->speed - $value);
    }

    public function getDetails(): string
    {
        return 'Марка: ' . $this->brand . ', год выпуска: ' . $this->year;
    }

    public function getSpeed(): int
    {
        return $this->speed;
    }
}

class Car extends Vehicle
{
    public function startEngine(): void
    {
        echo 'Двигатель автомобиля запущен со звуком «Врум-врум»!' . PHP_EOL;
    }
}

class Motorcycle extends Vehicle
{
    public function startEngine(): void
    {
        echo 'Мотоцикл заводится с характерным рычанием!' . PHP_EOL;
    }
}

$car = new Car('Toyota', 2020);
$motorcycle = new Motorcycle('Yamaha', 2022);

echo $car->getDetails() . PHP_EOL;
$car->startEngine();
$car->accelerate(60);
$car->accelerate(20);
$car->brake(30);
echo 'Скорость автомобиля: ' . $car->getSpeed() . PHP_EOL;

echo $motorcycle->getDetails() . PHP_EOL;
$motorcycle->startEngine();
$motorcycle->accelerate(40);
$motorcycle->brake(15);
$motorcycle->brake(100);
echo 'Скорость мотоцикла: ' . $motorcycle->getSpeed() . PHP_EOL;

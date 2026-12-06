<?php

trait Helper
{
    private string $name;
    private int $age;

    public function getName(): string
    {
        return $this->name;
    }

    public function getAge(): int
    {
        return $this->age;
    }
}

class City
{
    use Helper;

    private int $population;

    public function __construct(string $name, int $age, int $population)
    {
        $this->name = $name;
        $this->age = $age;
        $this->population = $population;
    }

    public function getPopulation(): int
    {
        return $this->population;
    }
}

$city = new City('Москва', 877, 13100000);

echo 'Название: ' . $city->getName() . PHP_EOL;
echo 'Возраст: ' . $city->getAge() . PHP_EOL;
echo 'Население: ' . $city->getPopulation() . PHP_EOL;

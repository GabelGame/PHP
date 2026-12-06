<?php

class City
{
    public function __construct(
        public string $name,
        public int $population
    ) {
    }
}

$cities = [
    new City('Москва', 13100000),
    new City('Санкт-Петербург', 5600000),
    new City('Новосибирск', 1630000),
    new City('Екатеринбург', 1540000),
    new City('Казань', 1310000),
];

foreach ($cities as $city) {
    echo $city->name . ' население: ' . $city->population . PHP_EOL;
}

<?php

class Date
{
    public function __construct(
        public int $year,
        public int $month,
        public int $day
    ) {
    }

    public function __get(string $property): mixed
    {
        if ($property === 'weekDay') {
            $timestamp = mktime(0, 0, 0, $this->month, $this->day, $this->year);

            return date('l', $timestamp);
        }

        throw new Exception("Свойство {$property} не существует");
    }
}

$date = new Date(2026, 12, 5);

echo 'Дата: ' . $date->day . '.' . $date->month . '.' . $date->year . PHP_EOL;
echo 'День недели: ' . $date->weekDay . PHP_EOL;

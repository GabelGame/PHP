<?php

abstract class Shape
{
    abstract public function getArea(): float;

    abstract public function getPerimeter(): float;
}

class Rectangle extends Shape
{
    public function __construct(
        private float $width,
        private float $height
    ) {
    }

    public function getArea(): float
    {
        return $this->width * $this->height;
    }

    public function getPerimeter(): float
    {
        return 2 * ($this->width + $this->height);
    }
}

class Circle extends Shape
{
    public function __construct(private float $radius)
    {
    }

    public function getArea(): float
    {
        return pi() * $this->radius ** 2;
    }

    public function getPerimeter(): float
    {
        return 2 * pi() * $this->radius;
    }
}

$rectangle = new Rectangle(4, 6);
$circle = new Circle(5);

echo 'Прямоугольник:' . PHP_EOL;
echo '  площадь: ' . $rectangle->getArea() . PHP_EOL;
echo '  периметр: ' . $rectangle->getPerimeter() . PHP_EOL;

echo 'Круг:' . PHP_EOL;
echo '  площадь: ' . $circle->getArea() . PHP_EOL;
echo '  периметр: ' . $circle->getPerimeter() . PHP_EOL;

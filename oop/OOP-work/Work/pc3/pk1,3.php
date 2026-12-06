<?php

abstract class Figure
{
    abstract public function getArea(): float;

    abstract public function getPerimeter(): float;
}

class Circle extends Figure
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

class Rectangle extends Figure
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

class Square extends Figure
{
    public function __construct(private float $side)
    {
    }

    public function getArea(): float
    {
        return $this->side ** 2;
    }

    public function getPerimeter(): float
    {
        return 4 * $this->side;
    }
}

$figures = [
    new Circle(5),
    new Rectangle(4, 6),
    new Square(3),
];

foreach ($figures as $figure) {
    echo get_class($figure) . ':' . PHP_EOL;
    echo '  площадь: ' . $figure->getArea() . PHP_EOL;
    echo '  периметр: ' . $figure->getPerimeter() . PHP_EOL;
}

<?php

class User
{
    public function __construct(
        private string $name,
        private string $surn
    ) {
    }

    public function __toString(): string
    {
        return $this->name . ' ' . $this->surn;
    }
}

$user = new User('Иван', 'Иванов');

echo $user . PHP_EOL;

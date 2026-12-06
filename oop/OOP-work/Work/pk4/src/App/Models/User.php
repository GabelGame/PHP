<?php

namespace App\Models;

class User
{
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function greet(): string
    {
        return "Привет, я {$this->name}!";
    }
}

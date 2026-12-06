<?php

namespace App\Services;
use App\Models\User;

class UserService
{
    public function createAndGreet(string $name): string
    {
        $user = new User($name);
        return $user->greet();
    }
}

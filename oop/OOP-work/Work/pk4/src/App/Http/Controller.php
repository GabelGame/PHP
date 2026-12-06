<?php

namespace App\Http;
use App\Services\UserService;

class Controller
{
    public function home()
    {
        $service = new UserService();
        echo $service->createAndGreet('Алексей');
    }
}

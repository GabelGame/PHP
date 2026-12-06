<?php

class Validator
{
    public function isEmail(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function isDomain(string $value): bool
    {
        return (bool) preg_match(
            '/^(?=.{1,253}$)(?!-)[A-Za-z0-9-]{1,63}(?<!-)(\.(?!-)[A-Za-z0-9-]{1,63}(?<!-))+$/',
            $value
        );
    }

    public function isNumber(string $value): bool
    {
        return ctype_digit($value);
    }
}

$validator = new Validator();

$checks = [
    'isEmail' => ['test@example.com', 'not-an-email'],
    'isDomain' => ['example.com', 'bad_domain'],
    'isNumber' => ['12345', '12a45'],
];

foreach ($checks as $method => $values) {
    foreach ($values as $value) {
        $result = $validator->$method($value) ? 'true' : 'false';
        echo "{$method}('{$value}') = {$result}" . PHP_EOL;
    }
}

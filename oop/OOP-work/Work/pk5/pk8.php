<?php

trait Trait1
{
    public function method1(): int
    {
        return 1;
    }
}

var_dump(trait_exists('Trait1'));
var_dump(trait_exists('Trait2'));

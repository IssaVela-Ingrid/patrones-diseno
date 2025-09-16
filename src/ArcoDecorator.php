<?php

namespace App;

use App\GuerreroDecorator;

class ArcoDecorator extends GuerreroDecorator
{
    public function getDescription(): string
    {
        return $this->guerrero->getDescription() . ", con un arco 🏹";
    }

    public function getAtaque(): int
    {
        return $this->guerrero->getAtaque() + 10;
    }
}
<?php

namespace App;

use App\GuerreroDecorator;

class EspadaDecorator extends GuerreroDecorator
{
    public function getDescription(): string
    {
        return $this->guerrero->getDescription() . ", con una espada ⚔️";
    }

    public function getAtaque(): int
    {
        return $this->guerrero->getAtaque() + 15;
    }
}
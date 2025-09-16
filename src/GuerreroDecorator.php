<?php

namespace App;

use App\Guerrero;

abstract class GuerreroDecorator implements Guerrero
{
    protected Guerrero $guerrero;

    public function __construct(Guerrero $guerrero)
    {
        $this->guerrero = $guerrero;
    }

    public function getDescription(): string
    {
        return $this->guerrero->getDescription();
    }

    public function getAtaque(): int
    {
        return $this->guerrero->getAtaque();
    }
}
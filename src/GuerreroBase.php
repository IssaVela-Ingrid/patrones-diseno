<?php

namespace App;

use App\Guerrero;

class GuerreroBase implements Guerrero
{
    public function getDescription(): string
    {
        return "Un guerrero sin armas.";
    }

    public function getAtaque(): int
    {
        return 10;
    }
}

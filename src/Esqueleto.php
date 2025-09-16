<?php

namespace App;

use App\Personaje;

class Esqueleto implements Personaje
{
    public function ataque(): string
    {
        return "El esqueleto ataca con una espada de hueso 🗡️.";
    }

    public function velocidad(): string
    {
        return "El esqueleto camina lentamente 🐢.";
    }
}

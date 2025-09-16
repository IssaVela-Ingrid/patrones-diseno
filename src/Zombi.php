<?php

namespace App;

use App\Personaje;

class Zombi implements Personaje
{
    public function ataque(): string
    {
        return "El zombi ataca con sus brazos extendidos 🧟.";
    }

    public function velocidad(): string
    {
        return "El zombi se arrastra 🚶.";
    }
}
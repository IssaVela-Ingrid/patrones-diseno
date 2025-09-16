<?php

namespace App;

use App\Esqueleto;
use App\Zombi;
use App\Personaje;

class PersonajeFactory
{
    public static function crearPersonaje(string $nivel): ?Personaje
    {
        switch ($nivel) {
            case 'facil':
                return new Esqueleto();
            case 'dificil':
                return new Zombi();
            default:
                return null;
        }
    }
}
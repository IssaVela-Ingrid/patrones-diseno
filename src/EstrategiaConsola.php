<?php

namespace App;

use App\EstrategiaMensaje;

class EstrategiaConsola implements EstrategiaMensaje
{
    public function mostrarMensaje(string $mensaje): string
    {
        return "Mensaje en Consola: " . $mensaje;
    }
}
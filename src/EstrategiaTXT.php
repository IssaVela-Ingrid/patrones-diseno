<?php

namespace App;

use App\EstrategiaMensaje;

class EstrategiaTXT implements EstrategiaMensaje
{
    public function mostrarMensaje(string $mensaje): string
    {
        return "TXT: {$mensaje}";
    }
}
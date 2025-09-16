<?php

namespace App;

use App\EstrategiaMensaje;

class EstrategiaXML implements EstrategiaMensaje
{
    public function mostrarMensaje(string $mensaje): string
    {
        return "<mensaje tipo='XML'>{$mensaje}</mensaje>";
    }
}
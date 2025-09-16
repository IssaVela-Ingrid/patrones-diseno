<?php

namespace App;

use App\EstrategiaMensaje;

class EstrategiaJSON implements EstrategiaMensaje
{
    public function mostrarMensaje(string $mensaje): string
    {
        return json_encode(['mensaje' => $mensaje, 'tipo' => 'JSON']);
    }
}
<?php

namespace App;

use App\EstrategiaMensaje;

class MostradorDeMensajes
{
    private EstrategiaMensaje $estrategia;

    public function __construct(EstrategiaMensaje $estrategia)
    {
        $this->estrategia = $estrategia;
    }

    public function setEstrategia(EstrategiaMensaje $estrategia): void
    {
        $this->estrategia = $estrategia;
    }

    public function mostrar(string $mensaje): string
    {
        return $this->estrategia->mostrarMensaje($mensaje);
    }
}
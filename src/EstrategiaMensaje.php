<?php

namespace App;

interface EstrategiaMensaje
{
    public function mostrarMensaje(string $mensaje): string;
}
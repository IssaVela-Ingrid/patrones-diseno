<?php

namespace App;

class ArchivoWindows10
{
    private $nombreArchivo;

    public function __construct($nombreArchivo)
    {
        $this->nombreArchivo = $nombreArchivo;
    }

    public function ejecutarArchivo()
    {
        return "Ejecutando archivo '{$this->nombreArchivo}' en Windows 10.";
    }

    public function salvarDatos()
    {
        return "Salvando datos en Windows 10 para '{$this->nombreArchivo}'.";
    }
}
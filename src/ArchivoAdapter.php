<?php

namespace App;

use App\Archivo;
use App\ArchivoWindows10;

class ArchivoAdapter implements Archivo
{
    private $archivoWindows10;

    public function __construct(ArchivoWindows10 $archivoWindows10)
    {
        $this->archivoWindows10 = $archivoWindows10;
    }

    public function abrir()
    {
        return $this->archivoWindows10->ejecutarArchivo();
    }

    public function guardar()
    {
        return $this->archivoWindows10->salvarDatos();
    }
}
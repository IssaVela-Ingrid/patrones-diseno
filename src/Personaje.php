<?php

namespace App;

interface Personaje {
    public function ataque(): string;
    public function velocidad(): string;
}
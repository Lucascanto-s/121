<?php

require_once "Animal.php";

class Cachorro implements Animal
{
    public function emitirSom(): string
    {
        return "Au Au!";
    }
}
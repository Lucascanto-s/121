<?php

require_once "Animal.php";

class Gato implements Animal
{
    public function emitirSom(): string
    {
        return "Miau!";
    }
}
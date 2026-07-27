<?php


require_once "cachorro.php";
require_once "gato.php";

class AnimalFactory
{
    public static function criarAnimal(string $tipo): Animal
    {
        if ($tipo == "cachorro") {
            return new Cachorro();
        }

        if ($tipo == "gato") {
            return new Gato();
        }

        throw new Exception("Tipo inválido.");
    }
}
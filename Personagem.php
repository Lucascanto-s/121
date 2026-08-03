<?php

class Personagem
{
    public $nome;
    public $vida;

    public function __clone()
    {
        // Executado após a clonagem (opcional)
    }
}
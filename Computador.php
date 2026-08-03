<?php

class Computador
{
    public $processador;
    public $memoria;
    public $ssd;

    public function mostrar()
    {
        echo "Processador: $this->processador<br>";
        echo "Memória: $this->memoria<br>";
        echo "SSD: $this->ssd<br>";
    }
}
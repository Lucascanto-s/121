<?php

class ComputadorBuilder
{
    private Computador $computador;

    public function __construct()
    {
        $this->computador = new Computador();
    }

    public function setProcessador($processador)
    {
        $this->computador->processador = $processador;
        return $this;
    }

    public function setMemoria($memoria)
    {
        $this->computador->memoria = $memoria;
        return $this;
    }

    public function setSSD($ssd)
    {
        $this->computador->ssd = $ssd;
        return $this;
    }

    public function build()
    {
        return $this->computador;
    }
}
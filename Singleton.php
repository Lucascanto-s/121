<?php

class Configuracao
{
    private static ?Configuracao $instancia = null;

    private function __construct()
    {
        echo "Objeto criado!<br>";
    }

    public static function getInstancia(): Configuracao
    {
        if (self::$instancia === null) {
            self::$instancia = new Configuracao();
        }

        return self::$instancia;
    }
}
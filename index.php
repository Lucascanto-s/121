<?php

//-----------------------singleton----------------
require_once "Singleton.php";

$config1 = Configuracao::getInstancia();
$config2 = Configuracao::getInstancia();

echo "<h2>Teste do Singleton</h2>";

echo "Configuração 1: ";
var_dump($config1);

echo "<br><br>";

echo "Configuração 2: ";
var_dump($config2);

echo "<br><br>";

if ($config1 === $config2) {
    echo "Mesma instância!";
} else {
    echo "Instâncias diferentes!";
}

//---------------------------------------------------

//-------------------- Factory ----------------------

require_once "Factory/AnimalFactory.php";

$animal1 = AnimalFactory::criarAnimal("cachorro");
$animal2 = AnimalFactory::criarAnimal("gato");

echo $animal1->emitirSom();
echo "<br>";
echo $animal2->emitirSom();

//---------------------------------------------------
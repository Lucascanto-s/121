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

//------------------- ABSTRACT FACTORY ----------------


require_once "AbstractFactory.php";

// Escolha da família de objetos
$factory = new LinuxFactory();

// Criação dos objetos da mesma família
$botao = $factory->criarBotao();
$janela = $factory->criarJanela();

$botao->exibir();
$janela->exibir();

//-----------------------------------------------------


//-------------------- builder ------------------------

require_once "Computador.php";
require_once "ComputadorBuilder.php";



$pc = (new ComputadorBuilder())
    ->setProcessador("Intel i7")
    ->setMemoria("16 GB")
    ->setSSD("512 GB")
    ->build();

$pc->mostrar();

//-----------------------------------------------------

//---------------------- PROTOTYPE --------------------


$guerreiro = new Personagem();
$guerreiro->nome = "Guerreiro";
$guerreiro->vida = 100;

$arqueiro = clone $guerreiro;
$arqueiro->nome = "Arqueiro";

echo $guerreiro->nome . "<br>";
echo $arqueiro->nome . "<br>";

//-----------------------------------------------------
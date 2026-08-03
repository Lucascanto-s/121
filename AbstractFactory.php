<?php

// Produtos abstratos
interface Botao {
    public function exibir();
}

interface Janela {
    public function exibir();
}

// Produtos Windows
class BotaoWindows implements Botao {
    public function exibir() {
        echo "Botão Windows<br>";
    }
}

class JanelaWindows implements Janela {
    public function exibir() {
        echo "Janela Windows<br>";
    }
}

// Produtos Linux
class BotaoLinux implements Botao {
    public function exibir() {
        echo "Botão Linux<br>";
    }
}

class JanelaLinux implements Janela {
    public function exibir() {
        echo "Janela Linux<br>";
    }
}

// Abstract Factory
interface InterfaceGraficaFactory {
    public function criarBotao();
    public function criarJanela();
}

// Fábricas concretas
class WindowsFactory implements InterfaceGraficaFactory {

    public function criarBotao() {
        return new BotaoWindows();
    }

    public function criarJanela() {
        return new JanelaWindows();
    }
}

class LinuxFactory implements InterfaceGraficaFactory {

    public function criarBotao() {
        return new BotaoLinux();
    }

    public function criarJanela() {
        return new JanelaLinux();
    }
}
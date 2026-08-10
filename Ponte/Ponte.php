<?php

// Implementação (lado da ponte)
class CanalEnvio
{
    private string $tipo;

    public function __construct(string $tipo)
    {
        $this->tipo = $tipo;
    }

    public function enviar(string $mensagem): string
    {
        return "{$this->tipo}: {$mensagem}";
    }
}

// Abstração
abstract class Notificacao
{
    protected CanalEnvio $canal;

    public function __construct(CanalEnvio $canal)
    {
        $this->canal = $canal;
    }

    abstract public function enviarMensagem(string $mensagem): string;
}

// Abstração refinada
class NotificacaoSimples extends Notificacao
{
    public function enviarMensagem(string $mensagem): string
    {
        return $this->canal->enviar($mensagem);
    }
}

class NotificacaoUrgente extends Notificacao
{
    public function enviarMensagem(string $mensagem): string
    {
        return $this->canal->enviar("[URGENTE] " . $mensagem);
    }
}


// Canal escolhido
$canal = new CanalEnvio("WhatsApp");

// Tipo de notificação escolhido
$notificacao = new NotificacaoUrgente($canal);

$resultado = $notificacao->enviarMensagem("Servidor fora do ar");

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bridge</title>
</head>
<body>

    <h1>Padrão Bridge</h1>

    <p><?= $resultado ?></p>

</body>
</html>
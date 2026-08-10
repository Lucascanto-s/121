<?php

// Interface esperada pelo sistema
interface Pagamento
{
    public function pagar(float $valor): string;
}

// Biblioteca externa (não podemos alterar)
class PayPalAPI
{
    public function realizarPagamento(float $valor): string
    {
        return "Pagamento realizado via PayPal no valor de R$ {$valor}";
    }
}

// Adapter
class PayPalAdapter implements Pagamento
{
    private PayPalAPI $paypal;

    public function __construct(PayPalAPI $paypal)
    {
        $this->paypal = $paypal;
    }

    public function pagar(float $valor): string
    {
        return $this->paypal->realizarPagamento($valor);
    }
}

// Cliente (index.php)

$paypal = new PayPalAPI();
$pagamento = new PayPalAdapter($paypal);

$resultado = $pagamento->pagar(150.00);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exemplo Adapter</title>
</head>
<body>

    <h1>Padrão Adapter</h1>

    <p><?= $resultado ?></p>

</body>
</html>
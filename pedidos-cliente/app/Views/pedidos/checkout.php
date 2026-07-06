<!-- app/Views/pedidos/checkout.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Checkout</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <h2>Confirmar Pedido</h2>

    <!-- O JavaScript preenche este div com o resumo dos itens -->
    <div id='resumo-checkout'></div>

    <div class='acoes-checkout'>
        <a href='/carrinho' class='btn-cancelar'>Voltar</a>
        <!-- finalizarPedido() envia os dados para o CI4 via POST -->
        <button onclick='finalizarPedido()' class='btn-confirmar'>Finalizar Pedido</button>
    </div>

    <script src='/js/checkout.js'></script>
</body>
</html>

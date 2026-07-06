<!-- app/Views/pedidos/carrinho.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Carrinho</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <h2>Seu Pedido</h2>

    <!-- O JavaScript vai preencher este div com os itens -->
    <div id='lista-carrinho'></div>

    <div class='acoes-carrinho'>
        <!-- Cancelar volta para a tela de produtos -->
        <a href='/produtos' class='btn-cancelar'>Cancelar</a>
        <!-- Confirmar chama a função JavaScript que vai para o checkout -->
        <button onclick='confirmarPedido()' class='btn-confirmar'>Confirmar</button>
    </div>

    <script src='/js/carrinho.js'></script>
</body>
</html>

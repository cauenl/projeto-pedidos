<!-- app/Views/pedidos/inicio.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Pedidos</title>
    <link rel='stylesheet' href='/css/style.css'>
    <script src='/js/config.js'></script>
    <script src='/js/totem.js'></script>
</head>
<body>
    <div class='tela-inicio'>
        <img src='/img/logo.png' alt='Logo da lanchonete'>
        <h1>Bem-vindo!</h1>
        <button class='btn-iniciar' onclick='iniciarPedido()'>Iniciar Pedido</button>
    </div>

    <script>
        function iniciarPedido() {
            // Limpa pedido anterior
            sessionStorage.removeItem('carrinho');
            sessionStorage.removeItem('pedido_id');

            // Salva o totem da sessão atual
            sessionStorage.setItem('totem_id', window.totemId);

            // Redireciona para a rota de produtos
            window.location.href = '/produtos';
        }
    </script>
</body>
</html>
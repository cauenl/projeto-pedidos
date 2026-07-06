<!-- app/Views/painel/index.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Painel</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <h1>Bem-vindo, <?= esc(session()->get('usuario_nome')) ?>!</h1>

    <div class='atalhos-painel'>
        <a href='/painel/consumo' class='card-atalho'>Painel de Consumo</a>
        <a href='/painel/vendas'  class='card-atalho'>Painel de Vendas</a>
        <a href='/meus-dados'     class='card-atalho'>Meus Dados</a>

        <!-- Mostra o atalho de usuários apenas para o Super Admin -->
        <?php if (session()->get('usuario_tipo') === 'admin'): ?>
        <a href='/usuarios' class='card-atalho'>Gerenciar Usuários</a>
        <?php endif; ?>
    </div>

    <a href='/logout' class='btn-cancelar'>Sair</a>
</body>
</html>


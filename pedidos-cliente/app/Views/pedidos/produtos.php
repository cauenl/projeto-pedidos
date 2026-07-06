<!-- app/Views/pedidos/produtos.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Produtos</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <!-- Barra de filtros + total do carrinho -->
    <div class='barra-topo'>
        <div class='filtros'>
            <!-- data-categoria é lido pelo JavaScript para filtrar -->
            <button class='filtro ativo' data-categoria='todos'>Todos</button>
            <button class='filtro' data-categoria='lanches'>Lanches</button>
            <button class='filtro' data-categoria='bebidas'>Bebidas</button>
        </div>
        <span class='total-carrinho' id='total-topo'>R$ 0,00</span>
    </div>

    <!-- Grade de produtos -->
    <div class='produtos-grid' id='lista-produtos'>
        <!-- O PHP percorre cada produto retornado pela API -->
        <?php foreach ($produtos as $produto): ?>
        <?php
            // Se o produto nao tiver foto cadastrada no banco, usa um placeholder
            // generico de acordo com a categoria (ate a foto real ser cadastrada).
            $placeholders = [
                'lanches' => '/img/produtos/placeholder-lanches.png',
                'bebidas' => '/img/produtos/placeholder-bebidas.png',
            ];
            $imagemProduto = !empty($produto['imagem'])
                ? $produto['imagem']
                : ($placeholders[$produto['categoria']] ?? '/img/produtos/placeholder.png');
        ?>
        <div class='card-produto' data-categoria='<?= esc($produto['categoria']) ?>'>
            <img src='<?= esc($imagemProduto) ?>' alt='<?= esc($produto['nome']) ?>'
                 onerror="this.onerror=null;this.src='/img/produtos/placeholder.png';">
            <p class='nome-produto'><?= esc($produto['nome']) ?></p>
            <p class='preco-produto'>
                R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
            </p>
            <!-- data-* armazena dados do produto para o JavaScript ler -->
            <button class='btn-add'
                data-id='<?= $produto['id'] ?>'
                data-nome='<?= esc($produto['nome']) ?>'
                data-preco='<?= $produto['preco'] ?>'>
                Adicionar
            </button>
        </div>
        <?php endforeach; ?>
    </div>

    <div class='barra-inferior'>
        <a href='/carrinho' class='btn-carrinho'>Ver Carrinho</a>
    </div>

    <script src='/js/produtos.js'></script>
</body>
</html>

<!-- app/Views/cozinha/detalhes.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Detalhes do Pedido</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <a href='/' class='btn-voltar'>&larr; Voltar</a>

   <h1>Pedido #<?= str_pad($pedido['id'], 3, '0', STR_PAD_LEFT) ?></h1>
<?php if (!empty($pedido['totem_id'])): ?>         <!-- NOVO -->
    <p class='totem-detalhe'>Terminal: <?= esc($pedido['totem_id']) ?></p>
<?php endif; ?>                                    <!-- NOVO -->
<p class='status-atual'>Status: <strong><?= esc(ucfirst($pedido['status'])) ?></strong></p>


    <div class='itens-pedido'>
        <?php foreach ($pedido['produtos'] as $item): ?>
        <div class='linha-item'>
            <span>
                <?= $item['quantidade'] ?>x <?= esc($item['nome']) ?>
                <?php if (!empty($item['descricao'])): ?>
                    <br><small class="descricao-produto"><?= esc($item['descricao']) ?></small>
                <?php endif; ?>
            </span>
            <span>
                R$ <?= number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.') ?>
            </span>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Botões só aparecem se o pedido ainda estiver em aberto -->
    <?php if ($pedido['status'] === 'novo' || $pedido['status'] === 'em_preparo'): ?>
    <div class='acoes-pedido'>
        <button onclick='cancelarPedido(<?= $pedido['id'] ?>)' class='btn-cancelar'>
            Cancelar
        </button>
        <button onclick='finalizarPedido(<?= $pedido['id'] ?>)' class='btn-confirmar'>
            Finalizar
        </button>
    </div>
    <?php endif; ?>

    <script src='/js/detalhes.js'></script>
</body>
</html>
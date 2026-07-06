<!-- app/Views/cozinha/lista.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Painel da Cozinha</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <h1>Pedidos</h1>

    <!-- Mensagem de sucesso após finalizar/cancelar (vinda do redirect) -->
    <?php if (session()->getFlashdata('mensagem')): ?>
        <p class='mensagem-sucesso'><?= esc(session()->getFlashdata('mensagem')) ?></p>
    <?php endif; ?>

    <div class='filtros'>
        <label for='filtroTotem'>Filtrar por terminal:</label>
        <select id='filtroTotem' onchange="window.location='/?totem='+this.value">
            <option value=''>Todos os terminais</option>
            <?php foreach (($totens ?? []) as $t): ?>
                <option value='<?= esc($t) ?>' <?= ($totemAtivo ?? '') === $t ? 'selected' : '' ?>><?= esc($t) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class='lista-pedidos'>
        <?php foreach ($pedidos as $pedido): ?>
        <a href='/pedido/<?= $pedido['id'] ?>' class='card-pedido status-<?= $pedido['status'] ?>'>
            <span class='numero'>
                Pedido #<?= str_pad($pedido['id'], 3, '0', STR_PAD_LEFT) ?>
                <?php if (!empty($pedido['totem_id'])): ?>
                    <span class='badge-totem'>Terminal: <?= esc($pedido['totem_id']) ?></span>
                <?php endif; ?>
            </span>
            <span class='status'><?= esc(ucfirst($pedido['status'])) ?></span>
        </a>
        <?php endforeach; ?>

        <?php if (empty($pedidos)): ?>
            <p class='vazio'>Nenhum pedido no momento.</p>
        <?php endif; ?>
    </div>
</body>
</html>

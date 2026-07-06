<!-- app/Views/painel/consumo.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Painel de Consumo</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <a href='/painel' class='btn-voltar'>&larr; Voltar</a>
    <h1>Painel de Consumo</h1>

    <!-- Formulário de filtros — GET para manter os filtros na URL -->
    <form method='get' class='filtros-painel'>
        <select name='categoria'>
            <option value='todos'   <?= $categoriaAtual === 'todos'   ? 'selected' : '' ?>>Todos</option>
            <option value='lanches' <?= $categoriaAtual === 'lanches' ? 'selected' : '' ?>>Lanches</option>
            <option value='bebidas' <?= $categoriaAtual === 'bebidas' ? 'selected' : '' ?>>Bebidas</option>
        </select>

        <label>De:</label>
        <input type='date' name='data_inicio' value='<?= esc($dataInicio ?? '') ?>'>

        <label>Até:</label>
        <input type='date' name='data_fim' value='<?= esc($dataFim ?? '') ?>'>

        <button type='submit'>Filtrar</button>
        <a href='/painel/consumo' class='btn-cancelar'>Limpar</a>
    </form>

    <table class='tabela-painel'>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Quantidade Vendida</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $produto): ?>
            <tr>
                <td><?= esc($produto['nome']) ?></td>
                <td><?= esc(ucfirst($produto['categoria'])) ?></td>
                <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                <td><?= $produto['quantidade_vendida'] ?></td>
            </tr>
            <?php endforeach; ?>

            <?php if (empty($produtos)): ?>
            <tr><td colspan='4'>Nenhum produto encontrado para este filtro.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
<div class='grafico-container'>
    <canvas id='grafico-consumo'></canvas>
</div>
    <script src='https://cdn.jsdelivr.net/npm/chart.js'></script>
    <script>
        // Prepara os dados vindos do PHP para o formato que o Chart.js espera
        const nomes      = <?= json_encode(array_column($produtos, 'nome')) ?>;
        const quantidades = <?= json_encode(array_column($produtos, 'quantidade_vendida')) ?>;

        // Cria o gráfico de barras no elemento <canvas id='grafico-consumo'>
        new Chart(document.getElementById('grafico-consumo'), {
            type: 'bar',
            data: {
                labels: nomes,
                datasets: [{
                    label: 'Quantidade vendida',
                    data: quantidades,
                    backgroundColor: '#1F5C99'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>
</html>

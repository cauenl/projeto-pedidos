<!-- app/Views/painel/vendas.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Painel de Vendas</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <a href='/painel' class='btn-voltar'>&larr; Voltar</a>
    <h1>Painel de Vendas</h1>

    <form method='get' class='filtros-painel'>
        <label>De:</label>
        <input type='date' name='data_inicio' value='<?= esc($dataInicio ?? '') ?>'>

        <label>Até:</label>
        <input type='date' name='data_fim' value='<?= esc($dataFim ?? '') ?>'>

        <button type='submit'>Filtrar</button>
        <a href='/painel/vendas' class='btn-cancelar'>Limpar</a>
    </form>

    <div class='painel-duas-colunas'>
        <table class='tabela-painel'>
            <thead>
                <tr><th>Data</th><th>Valor Total</th></tr>
            </thead>
            <tbody>
                <?php foreach ($vendas as $venda): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($venda['data'])) ?></td>
                    <td>R$ <?= number_format($venda['valor_total'], 2, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($vendas)): ?>
                <tr><td colspan='2'>Nenhuma venda encontrada para este período.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class='grafico-container'>
            <canvas id='grafico-vendas'></canvas>
        </div>
    </div>

    <script src='https://cdn.jsdelivr.net/npm/chart.js'></script>
    <script>
        // date('d/m/Y') já formatado no PHP para exibir na tabela,
        // mas para o gráfico usamos a data original (formato ISO) para ordenar corretamente
        const datas  = <?= json_encode(array_column($vendas, 'data')) ?>;
        const valores = <?= json_encode(array_map('floatval', array_column($vendas, 'valor_total'))) ?>;

        // Formata as datas para o padrão brasileiro só na exibição do gráfico
        const datasFormatadas = datas.map(d => {
            const [ano, mes, dia] = d.split('-');
            return `${dia}/${mes}`;
        });

        new Chart(document.getElementById('grafico-vendas'), {
            type: 'line',
            data: {
                labels: datasFormatadas,
                datasets: [{
                    label: 'Vendas (R$)',
                    data: valores,
                    borderColor: '#1E7145',
                    backgroundColor: 'rgba(30, 113, 69, 0.15)',
                    fill: true,
                    tension: 0.3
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

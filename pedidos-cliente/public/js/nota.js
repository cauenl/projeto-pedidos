// public/js/nota.js

const pedido = JSON.parse(sessionStorage.getItem('ultimo_pedido') || 'null');
const container = document.getElementById('nota-pedido');

if (!pedido) {
    container.innerHTML = '<p>Nenhum pedido encontrado.</p><a href="/" class="btn-iniciar">Início</a>';
} else {
    let html = `<h1 class="numero-pedido">${String(pedido.id_pedido).padStart(3, '0')}</h1>`;

    // Exibe o terminal se disponível
    const totemId = pedido.totem_id || window.totemId || '';
    if (totemId) {
        html += `<p id="totem-nota" class="totem-nota">Terminal: ${totemId}</p>`;
    }

    html += `<hr>`;

    pedido.produtos.forEach(item => {
        const subtotal = item.preco_unitario * item.quantidade;
        html += `
            <div class="linha-item">
                <span>${item.quantidade}x ${item.nome}</span>
                <span>R$ ${subtotal.toFixed(2).replace('.', ',')}</span>
            </div>`;
    });

    html += `<hr><div class="linha-total">
                <strong>Total:</strong>
                <strong>R$ ${pedido.total.toFixed(2).replace('.', ',')}</strong>
              </div>
              <a href="/" class="btn-iniciar">Novo Pedido</a>`;

    container.innerHTML = html;
}
// public/js/detalhes.js

// Envia uma requisição POST para finalizar o pedido
async function finalizarPedido(id) {
    if (!confirm('Confirmar finalização deste pedido?')) return;

    const resp = await fetch(`/pedido/${id}/finalizar`, { method: 'POST' });

    if (resp.redirected) {
        // Segue o redirecionamento feito pelo Controller
        window.location.href = resp.url;
    }
}

// Envia uma requisição POST para cancelar o pedido
async function cancelarPedido(id) {
    if (!confirm('Tem certeza que deseja cancelar este pedido?')) return;

    const resp = await fetch(`/pedido/${id}/cancelar`, { method: 'POST' });

    if (resp.redirected) {
        window.location.href = resp.url;
    }
}

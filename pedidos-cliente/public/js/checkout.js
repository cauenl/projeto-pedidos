// public/js/checkout.js

// Le o carrinho do sessionStorage
const carrinho = JSON.parse(sessionStorage.getItem('carrinho') || '[]');
const resumo   = document.getElementById('resumo-checkout');
let total      = 0;

// Monta o resumo visual dos itens
carrinho.forEach(item => {
    const subtotal = item.preco_unitario * item.quantidade;
    total += subtotal;
    resumo.innerHTML +=
        `<p>${item.quantidade}x ${item.nome} — R$ ${subtotal.toFixed(2).replace('.', ',')}</p>`;
});

resumo.innerHTML += `<strong>Total: R$ ${total.toFixed(2).replace('.', ',')}</strong>`;

// Envia o pedido para o CI4 via POST
async function finalizarPedido() {

    // Recupera o totem_id salvo pelo botao "Iniciar Pedido" na tela inicial
    // Fallback para window.totemId caso o sessionStorage nao tenha o valor
    const totemId = sessionStorage.getItem('totem_id') || window.totemId || 'T01';

    // Monta o objeto que sera enviado como JSON
    const payload = {
        status:   'novo',
        totem_id: totemId,   // <- campo adicionado
        produtos: carrinho.map(i => ({
            id_produto:     i.id_produto,
            quantidade:     i.quantidade,
            preco_unitario: i.preco_unitario
        }))
    };

    // Envia para a rota /finalizar do CI4
    const resp = await fetch('/finalizar', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify(payload)
    });

    const resultado = await resp.json();

    if (resultado.status) {
        // Salva os dados do pedido para exibir na nota
        sessionStorage.setItem('ultimo_pedido', JSON.stringify({
            id_pedido: resultado.id_pedido,
            produtos:  carrinho,
            total:     total,
            totem_id:  totemId   // <- salva tambem para a nota exibir
        }));

        sessionStorage.removeItem('carrinho');
        window.location.href = '/nota';
    } else {
        alert('Erro ao finalizar pedido. Tente novamente.');
    }
}

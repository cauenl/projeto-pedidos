// public/js/carrinho.js

// Função principal: lê o sessionStorage e desenha os itens na tela
function renderizarCarrinho() {
    const carrinho = JSON.parse(sessionStorage.getItem('carrinho') || '[]');
    const lista    = document.getElementById('lista-carrinho');
    let total      = 0;
    lista.innerHTML = ''; // Limpa o conteúdo anterior

    if (carrinho.length === 0) {
        lista.innerHTML = '<p>Seu carrinho está vazio.</p>';
        return;
    }

    // Para cada item, cria uma linha com os botões de controle
    carrinho.forEach((item, index) => {
        const subtotal = item.preco_unitario * item.quantidade;
        total += subtotal;

        lista.innerHTML += `
            <div class='item-carrinho'>
                <span class='item-nome'>${item.nome}</span>
                <div class='item-controles'>
                    <button onclick='alterarQtd(${index}, -1)'>-</button>
                    <span>${item.quantidade}</span>
                    <button onclick='alterarQtd(${index}, 1)'>+</button>
                    <button onclick='removerItem(${index})'>X</button>
                </div>
                <span class='item-subtotal'>
                    R$ ${subtotal.toFixed(2).replace('.', ',')}
                </span>
            </div>`;
    });

    lista.innerHTML += `<p class='total-carrinho'>Total: R$ ${total.toFixed(2).replace('.', ',')}</p>`;
}

// Aumenta ou diminui a quantidade de um item pelo seu índice no array
function alterarQtd(index, delta) {
    let carrinho = JSON.parse(sessionStorage.getItem('carrinho') || '[]');
    carrinho[index].quantidade += delta;

    // Se a quantidade chegar a 0, remove o item
    if (carrinho[index].quantidade <= 0) {
        carrinho.splice(index, 1);
    }

    sessionStorage.setItem('carrinho', JSON.stringify(carrinho));
    renderizarCarrinho(); // Re-renderiza após a mudança
}

// Remove um item do carrinho pelo seu índice
function removerItem(index) {
    let carrinho = JSON.parse(sessionStorage.getItem('carrinho') || '[]');
    carrinho.splice(index, 1); // Remove 1 elemento na posição 'index'
    sessionStorage.setItem('carrinho', JSON.stringify(carrinho));
    renderizarCarrinho();
}

// Navega para a tela de checkout
function confirmarPedido() {
    const carrinho = JSON.parse(sessionStorage.getItem('carrinho') || '[]');
    if (carrinho.length === 0) {
        alert('Adicione pelo menos um produto!');
        return;
    }
    window.location.href = '/checkout';
}

// Executa ao carregar a página
renderizarCarrinho();

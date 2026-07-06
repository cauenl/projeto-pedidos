// public/js/produtos.js

// ============================================================
// PARTE 1: Filtro de categorias
// ============================================================

// Seleciona todos os botões de filtro e adiciona evento de clique
document.querySelectorAll('.filtro').forEach(btn => {
    btn.addEventListener('click', () => {

        // Lê qual categoria foi clicada (ex: 'lanches', 'bebidas', 'todos')
        const cat = btn.dataset.categoria;

        // Remove a classe 'ativo' de todos os botões
        document.querySelectorAll('.filtro').forEach(b => b.classList.remove('ativo'));

        // Adiciona 'ativo' apenas no botão clicado (muda o estilo visual)
        btn.classList.add('ativo');

        // Para cada card de produto, mostra ou esconde conforme a categoria
        document.querySelectorAll('.card-produto').forEach(card => {
            const mostrar = cat === 'todos' || card.dataset.categoria === cat;
            card.style.display = mostrar ? 'block' : 'none';
        });
    });
});

// ============================================================
// PARTE 2: Adicionar produto ao carrinho
// ============================================================

// Função para atualizar o total exibido na barra superior
function atualizarTotalTopo() {
    const carrinho = JSON.parse(sessionStorage.getItem('carrinho') || '[]');
    let total = 0;
    carrinho.forEach(item => total += item.preco_unitario * item.quantidade);
    document.getElementById('total-topo').textContent =
        'R$ ' + total.toFixed(2).replace('.', ',');
}

// Para cada botão 'Adicionar', adiciona o evento de clique
document.querySelectorAll('.btn-add').forEach(btn => {
    btn.addEventListener('click', () => {

        // Lê o carrinho atual do sessionStorage (ou cria vazio)
        let carrinho = JSON.parse(sessionStorage.getItem('carrinho') || '[]');

        // Pega os dados do produto a partir dos atributos data-*
        const id    = btn.dataset.id;
        const nome  = btn.dataset.nome;
        const preco = parseFloat(btn.dataset.preco);

        // Verifica se o produto já existe no carrinho
        const existe = carrinho.find(i => i.id_produto == id);

        if (existe) {
            // Se já existe, apenas aumenta a quantidade
            existe.quantidade++;
        } else {
            // Se não existe, adiciona como novo item
            carrinho.push({
                id_produto:     id,
                nome:           nome,
                preco_unitario: preco,
                quantidade:     1
            });
        }

        // Salva o carrinho atualizado no sessionStorage
        sessionStorage.setItem('carrinho', JSON.stringify(carrinho));

        // Atualiza o total na barra superior
        atualizarTotalTopo();
    });
});

// Chama ao carregar a página para mostrar o total caso já haja itens
atualizarTotalTopo();


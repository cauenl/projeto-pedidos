<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidoModel extends Model
{
    protected $table         = 'pedidos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['status', 'totem_id'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;

    // Busca um pedido com todos os seus produtos, já com nome e descrição
    public function buscarComProdutos($idPedido)
    {
        $pedido = $this->find($idPedido);

        if (!$pedido) {
            return null;
        }

        $pedidoProdutoModel = new PedidoProdutoModel();
        $produtoModel       = new ProdutoModel();

        // Busca os itens do pedido (id_produto, quantidade, preco_unitario)
        $itens = $pedidoProdutoModel
            ->where('id_pedido', $idPedido)
            ->findAll();

        // Para cada item, busca o produto correspondente e junta nome/descrição
        foreach ($itens as &$item) {
            $produto = $produtoModel->find($item['id_produto']);

            // Se o produto ainda existir no banco, usa o nome e descrição reais
            $item['nome']      = $produto['nome']      ?? 'Produto removido';
            $item['descricao'] = $produto['descricao'] ?? '';
        }

        $pedido['produtos'] = $itens;

        return $pedido;
    }
}
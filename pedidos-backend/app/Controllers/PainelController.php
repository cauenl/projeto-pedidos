<?php

namespace App\Controllers;

class PainelController extends BaseController
{
    // TELA: Painel inicial (atalhos)
    public function index()
    {
        return view('painel/index');
    }

    // TELA: Painel de Consumo
    public function consumo()
    {
        $categoria  = $this->request->getGet('categoria') ?? 'todos';
        $dataInicio = $this->request->getGet('data_inicio');
        $dataFim    = $this->request->getGet('data_fim');

        $db = \Config\Database::connect();

        $builder = $db->table('produtos p');
        $builder->select('
            p.id, p.nome, p.categoria, p.preco,
            COALESCE(SUM(pp.quantidade), 0) as quantidade_vendida
        ');
        $builder->join('pedido_produtos pp', 'pp.id_produto = p.id', 'left');
        $builder->join('pedidos pe', 'pe.id = pp.id_pedido', 'left');

        if ($categoria && $categoria !== 'todos') {
            $builder->where('p.categoria', $categoria);
        }

        if ($dataInicio && $dataFim) {
            $builder->where('pe.created_at >=', $dataInicio . ' 00:00:00');
            $builder->where('pe.created_at <=', $dataFim . ' 23:59:59');
        }

        $builder->groupBy('p.id');
        $produtos = $builder->get()->getResultArray();

        return view('painel/consumo', [
            'produtos'       => $produtos,
            'categoriaAtual' => $categoria,
            'dataInicio'     => $dataInicio,
            'dataFim'        => $dataFim,
        ]);
    }

    // TELA: Painel de Vendas
    public function vendas()
    {
        $dataInicio = $this->request->getGet('data_inicio');
        $dataFim    = $this->request->getGet('data_fim');

        $db = \Config\Database::connect();

        $builder = $db->table('pedidos pe');
        $builder->select('
            DATE(pe.created_at) as data,
            SUM(pp.quantidade * pp.preco_unitario) as valor_total
        ');
        $builder->join('pedido_produtos pp', 'pp.id_pedido = pe.id');
        $builder->where('pe.status', 'finalizado');

        if ($dataInicio && $dataFim) {
            $builder->where('pe.created_at >=', $dataInicio . ' 00:00:00');
            $builder->where('pe.created_at <=', $dataFim . ' 23:59:59');
        }

        $builder->groupBy('DATE(pe.created_at)');
        $builder->orderBy('data', 'ASC');

        $vendas = $builder->get()->getResultArray();

        return view('painel/vendas', [
            'vendas'     => $vendas,
            'dataInicio' => $dataInicio,
            'dataFim'    => $dataFim,
        ]);
    }
}
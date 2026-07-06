<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;   // Trait com métodos de resposta JSON
use App\Models\PedidoModel;
use App\Models\PedidoProdutoModel;
use App\Models\ProdutoModel;

class ApiController extends BaseController
{
    // ResponseTrait adiciona métodos como respond(), respondCreated(), failUnauthorized()
    use ResponseTrait;

    // ----------------------------------------------------------------
    // MÉTODO AUXILIAR: Valida a API Key em toda requisição protegida
    // ----------------------------------------------------------------
    private function validarApiKey()
    {
        // Lê o cabeçalho 'apiKey' enviado pelo cliente
        $apiKey = $this->request->getHeaderLine('apiKey');

        // Se não foi enviada nenhuma chave
        if (!$apiKey) {
            return $this->failUnauthorized('API Key não informada.');
        }

        // Se a chave enviada não bate com a do .env
        if ($apiKey !== env('API_KEY')) {
            return $this->failUnauthorized('API Key inválida.');
        }

        // Retorna null se a chave for válida (sem erro)
        return null;
    }

    // ----------------------------------------------------------------
    // ENDPOINT 1: GET /api/api_status
    // Verifica se a API está no ar — útil para diagnóstico
    // ----------------------------------------------------------------
    public function api_status()
    {
        return $this->respond(['status' => true], 200, 'API funcionando');
    }

    // ----------------------------------------------------------------
    // ENDPOINT 2: GET /api/get_produtos
    // Retorna todos os produtos cadastrados no banco em formato JSON
    // ----------------------------------------------------------------
    public function get_produtos()
    {
        // Valida a API Key antes de processar
        $erro = $this->validarApiKey();
        if ($erro) return $erro;

        $produtoModel = new ProdutoModel();

        // findAll() busca todos os registros da tabela produtos
        // Como useSoftDeletes = true, registros com deleted_at preenchido são ignorados
        $produtos = $produtoModel->findAll();

        // respond() devolve os dados em JSON com status HTTP 200
        return $this->respond($produtos, 200);
    }

    // ----------------------------------------------------------------
    // ENDPOINT 3: POST /api/checkout
    // Recebe um pedido, valida e salva no banco usando transação
    // ----------------------------------------------------------------
    public function checkout()
    {
        // Valida a API Key antes de processar
        $erro = $this->validarApiKey();
        if ($erro) return $erro;

        // Lê o corpo da requisição como JSON e converte para array PHP
        $dados = $this->request->getJSON(true);

        // Valida se o corpo da requisição contém JSON válido
        if (!$dados) {
            return $this->failValidationErrors('JSON inválido ou ausente.');
        }

        // Valida se o pedido contém pelo menos um produto
        if (!isset($dados['produtos']) || empty($dados['produtos'])) {
            return $this->failValidationErrors('O pedido precisa ter pelo menos um produto.');
        }

        $pedidoModel        = new PedidoModel();
        $pedidoProdutoModel = new PedidoProdutoModel();

        // Conecta ao banco para usar transações
        $db = \Config\Database::connect();

        // transStart() inicia uma transação:
        // Se qualquer insert falhar, todos os inserts são desfeitos (rollback)
        $db->transStart();

        // 1. Insere o pedido e obtém o ID gerado
$idPedido = $pedidoModel->insert([
    'status'   => $dados['status'] ?? 'novo',
    'totem_id' => $dados['totem_id'] ?? null,   // <- linha adicionada
    // null = compatibilidade com pedidos antigos que não enviaram totem_id
]);


        // 2. Para cada produto enviado, insere um registro em pedido_produtos
        foreach ($dados['produtos'] as $produto) {
            $pedidoProdutoModel->insert([
                'id_pedido'      => $idPedido,
                'id_produto'     => $produto['id_produto'],
                'quantidade'     => $produto['quantidade'],
                'preco_unitario' => $produto['preco_unitario'],
            ]);
        }

        // transComplete() finaliza a transação (commit ou rollback automático)
        $db->transComplete();

        // Verifica se a transação foi bem-sucedida
        if ($db->transStatus() === false) {
            return $this->failServerError('Erro ao salvar o pedido no banco de dados.');
        }

        // Retorna sucesso com o ID do pedido criado (HTTP 201 = Created)
        return $this->respondCreated([
            'status'    => true,
            'message'   => 'Pedido cadastrado com sucesso.',
            'id_pedido' => $idPedido,
        ]);
    }

    public function get_pedidos()
    {
        $erro = $this->validarApiKey();
        if($erro) return $erro;

        $pedidoModel = new PedidoModel();

            // NOVO: lê o parâmetro ?totem=... da URL (null se não enviado)
    $totem = $this->request->getGet('totem');

    // NOVO: monta a query com ordenação
    $query = $pedidoModel->orderBy('id', 'DESC');

    // NOVO: só filtra se um totem foi informado
    if ($totem) {
        $query = $query->where('totem_id', $totem);
    }


        $pedidos = $query->findAll();

        return $this->respond($pedidos, 200);
    }

    // ----------------------------------------------------------------
    // ENDPOINT: GET /api/get_totens
    // Retorna a lista de codigos de computador/terminal que ja aparecem
    // em algum pedido, usada pela cozinha para montar o filtro dinamico
    // (sem precisar cadastrar manualmente cada computador novo).
    // ----------------------------------------------------------------
    public function get_totens()
    {
        $erro = $this->validarApiKey();
        if ($erro) return $erro;

        $pedidoModel = new PedidoModel();

        $linhas = $pedidoModel
            ->select('totem_id')
            ->where('totem_id IS NOT NULL')
            ->groupBy('totem_id')
            ->orderBy('totem_id', 'ASC')
            ->findAll();

        $totens = array_column($linhas, 'totem_id');

        return $this->respond($totens, 200);
    }

    public function get_pedido($id = null)
    {
        $erro = $this->validarApiKey();
        if($erro) return $erro;

        if(!$id) {
            return $this->failValidationErrors('ID do pedido não informado.');
        }

        $pedidoModel = new PedidoModel();

        $pedido = $pedidoModel->buscarComProdutos($id);
        if(!$pedido){
            return $this->failNotFound('Pedido não encontrado.');
        }

        return $this->respond($pedido, 200);
    }

    public function atualizar_status($id = null)
{
    $erro = $this->validarApiKey();
    if ($erro) return $erro;

    if (!$id) {
        return $this->failValidationErrors('ID do pedido não informado.');
    }

    $dados = $this->request->getJSON(true);

    // Valida se o novo status foi enviado
    if (!isset($dados['status']) || empty($dados['status'])) {
        return $this->failValidationErrors('O novo status precisa ser informado.');
    }

    // Lista de status permitidos — protege contra valores inválidos
    $statusPermitidos = ['novo', 'em_preparo', 'finalizado', 'cancelado'];

    if (!in_array($dados['status'], $statusPermitidos)) {
        return $this->failValidationErrors('Status inválido.');
    }

    $pedidoModel = new PedidoModel();
    $pedido      = $pedidoModel->find($id);

    if (!$pedido) {
        return $this->failNotFound('Pedido não encontrado.');
    }

    // Atualiza apenas o campo status
    $pedidoModel->update($id, ['status' => $dados['status']]);

    return $this->respond([
        'status'  => true,
        'message' => 'Status do pedido atualizado com sucesso.',
    ], 200);
}

    // ENDPOINT: GET /api/relatorio_consumo
// Retorna cada produto com a quantidade total vendida (somando todos os pedidos)
// Parâmetros opcionais via query string: ?categoria=lanches&data_inicio=2026-01-01&data_fim=2026-01-31
// ----------------------------------------------------------------
public function relatorio_consumo()
{
    $erro = $this->validarApiKey();
    if ($erro) return $erro;

    $db = \Config\Database::connect();

    // Lê os filtros enviados na URL (todos opcionais)
    $categoria   = $this->request->getGet('categoria');
    $dataInicio  = $this->request->getGet('data_inicio');
    $dataFim     = $this->request->getGet('data_fim');

    // Monta a consulta: produtos + soma das quantidades vendidas
    $builder = $db->table('produtos p');
    $builder->select('
        p.id, p.nome, p.categoria, p.preco,
        COALESCE(SUM(pp.quantidade), 0) as quantidade_vendida
    ');
    // LEFT JOIN garante que produtos sem nenhuma venda também apareçam (com 0)
    $builder->join('pedido_produtos pp', 'pp.id_produto = p.id', 'left');
    $builder->join('pedidos pe', 'pe.id = pp.id_pedido', 'left');

    // Aplica o filtro de categoria, se enviado
    if ($categoria && $categoria !== 'todos') {
        $builder->where('p.categoria', $categoria);
    }

    // Aplica o filtro de intervalo de datas, se enviado
    if ($dataInicio && $dataFim) {
        $builder->where('pe.created_at >=', $dataInicio . ' 00:00:00');
        $builder->where('pe.created_at <=', $dataFim . ' 23:59:59');
    }

    $builder->groupBy('p.id');
    $resultado = $builder->get()->getResultArray();

    return $this->respond($resultado, 200);
}

}

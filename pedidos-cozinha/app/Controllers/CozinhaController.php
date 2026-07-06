<?php

namespace App\Controllers;

class CozinhaController extends BaseController
{
    private $apiBase;
    private $apiKey;

    public function __construct()
    {
        $this->apiBase = env('API_BASE_URL');
        $this->apiKey  = env('API_KEY');
    }

    // TELA 1: Lista de pedidos
    public function index()
    {
        $client = \Config\Services::curlrequest();

        // Lê o parâmetro ?totem da URL
        $totem = $this->request->getGet('totem');

        // Monta a URL com o filtro, se informado
        $url = $this->apiBase . '/get_pedidos'
             . ($totem ? '?totem=' . urlencode($totem) : '');

        $response = $client->get($url, [
            'headers' => ['apiKey' => $this->apiKey]
        ]);

        $pedidos = json_decode($response->getBody(), true);

        // Busca a lista de computadores/terminais que ja fizeram pedidos,
        // para montar o filtro automaticamente (sem editar codigo a cada PC novo)
        $respTotens = $client->get($this->apiBase . '/get_totens', [
            'headers' => ['apiKey' => $this->apiKey]
        ]);
        $totens = json_decode($respTotens->getBody(), true);

        // Passa o totem ativo para a view poder marcar o option como selected
        return view('cozinha/lista', [
            'pedidos'    => $pedidos,
            'totemAtivo' => $totem,
            'totens'     => $totens ?? [],
        ]);
    }

    // TELA 2: Detalhes de um pedido
    public function detalhes($id)
    {
        $client = \Config\Services::curlrequest();

        $response = $client->get($this->apiBase . '/get_pedido/' . $id, [
            'headers' => ['apiKey' => $this->apiKey]
        ]);

        $pedido = json_decode($response->getBody(), true);

        return view('cozinha/detalhes', ['pedido' => $pedido]);
    }

    // AÇÃO: Finalizar pedido
    public function finalizar($id)
    {
        return $this->atualizarStatus($id, 'finalizado');
    }

    // AÇÃO: Cancelar pedido
    public function cancelar($id)
    {
        return $this->atualizarStatus($id, 'cancelado');
    }

    // MÉTODO AUXILIAR: chama a API para mudar o status
    private function atualizarStatus($id, $novoStatus)
    {
        $client = \Config\Services::curlrequest();

        $response = $client->post($this->apiBase . '/atualizar_status/' . $id, [
            'headers' => [
                'apiKey'       => $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'body' => json_encode(['status' => $novoStatus])
        ]);

        $resultado = json_decode($response->getBody(), true);

        // Após atualizar, redireciona de volta para a lista de pedidos
        return redirect()->to('/')->with('mensagem', $resultado['message'] ?? 'Atualizado!');
    }
}

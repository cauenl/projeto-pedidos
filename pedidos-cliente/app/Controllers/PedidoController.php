<?php

namespace App\Controllers;

class PedidoController extends BaseController
{
    // Guarda a URL da API e a chave de acesso
    private $apiBase;
    private $apiKey;

    // __construct() é chamado automaticamente ao criar o controller
    public function __construct()
    {
        $this->apiBase = env('API_BASE_URL'); // Lê do .env
        $this->apiKey  = env('API_KEY');       // Lê do .env
    }

    // TELA 1: Página inicial
    public function index()
    {
        return view('pedidos/inicio'); // Carrega a View inicio.php
    }

    // TELA 2: Produtos — busca da API e exibe na tela
    public function produtos()
    {
        // Cria um cliente HTTP para fazer requisições
        $client = \Config\Services::curlrequest();

        // Faz GET na API passando a apiKey no cabeçalho
        $response = $client->get($this->apiBase . '/get_produtos', [
            'headers' => ['apiKey' => $this->apiKey]
        ]);

        // Converte o JSON retornado em array PHP
        $produtos = json_decode($response->getBody(), true);

        // Envia os produtos para a View
        return view('pedidos/produtos', ['produtos' => $produtos]);
    }

    // TELA 3: Carrinho — apenas carrega a View (dados estão no JS)
    public function carrinho()
    {
        return view('pedidos/carrinho');
    }

    // TELA 4: Checkout — apenas carrega a View
    public function checkout()
    {
        return view('pedidos/checkout');
    }

    // AÇÃO: Recebe o pedido do JS e envia para a API
    public function finalizarPedido()
    {
        // Lê o JSON enviado pelo JavaScript
        $dados  = $this->request->getJSON(true);
        $client = \Config\Services::curlrequest();

        // Envia os dados para a API do back-end via POST
        $response = $client->post($this->apiBase . '/checkout', [
            'headers' => [
                'apiKey'       => $this->apiKey,
                'Content-Type' => 'application/json'
            ],
            'body' => json_encode($dados) // Converte array PHP para JSON
        ]);

        // Lê a resposta da API
        $resultado = json_decode($response->getBody(), true);

        // Devolve o resultado para o JavaScript
        return $this->response
            ->setContentType('application/json')
            ->setBody(json_encode($resultado));
    }

    // TELA 5: Nota — exibe após o pedido ser confirmado
   public function nota()
{
    // Apenas carrega a view, sem dados — o JS vai preencher
    return view('pedidos/nota');
}
}

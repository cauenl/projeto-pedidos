<?php

// Localize o arquivo app/Config/Routes.php
// Adicione as linhas abaixo antes do fechamento do arquivo

// Agrupa as rotas da API sob o prefixo /api
// Isso significa que todas as rotas dentro do grupo terão /api/ antes
$routes->group('api', function($routes) {

    // GET http://localhost:8080/api/api_status
    $routes->get('api_status', 'Api\ApiController::api_status');

    // GET http://localhost:8080/api/get_produtos
    $routes->get('get_produtos', 'Api\ApiController::get_produtos');

    // POST http://localhost:8080/api/checkout
    $routes->post('checkout', 'Api\ApiController::checkout');

        $routes->get('get_pedidos',            'Api\ApiController::get_pedidos');
        $routes->get('get_totens',             'Api\ApiController::get_totens');
        $routes->get('get_pedido/(:num)',      'Api\ApiController::get_pedido/$1');
        $routes->post('atualizar_status/(:num)','Api\ApiController::atualizar_status/$1');
        $routes->get('relatorio_consumo',      'Api\ApiController::relatorio_consumo');

});

    // Rotas públicas (qualquer pessoa acessa)
$routes->get('/cadastro',  'AuthController::cadastro');
$routes->post('/cadastro', 'AuthController::processarCadastro');
$routes->get('/login',     'AuthController::login');
$routes->post('/login', 'AuthController::processarLogin');
$routes->get('/logout',    'AuthController::logout');

// Rotas protegidas — exigem login (filtro 'auth')
$routes->group('', ['filter' => 'auth'], function($routes) {
   $routes->get('/painel',         'PainelController::index');
$routes->get('/painel/consumo', 'PainelController::consumo');
$routes->get('/painel/vendas',  'PainelController::vendas');

    $routes->get('/meus-dados',      'UsuarioController::meusDados');
    $routes->post('/meus-dados',     'UsuarioController::atualizarMeusDados');
});

// Rotas exclusivas do Super Admin (filtro 'admin')
$routes->group('usuarios', ['filter' => 'admin'], function($routes) {
    $routes->get('/',                  'UsuarioController::index');
    $routes->get('novo',               'UsuarioController::novo');
    $routes->post('novo',              'UsuarioController::salvarNovo');
    $routes->get('(:num)/editar',      'UsuarioController::editar/$1');
    $routes->post('(:num)/editar',     'UsuarioController::atualizar/$1');
    $routes->post('(:num)/bloquear',   'UsuarioController::bloquear/$1');
    $routes->post('(:num)/desbloquear','UsuarioController::desbloquear/$1');
});



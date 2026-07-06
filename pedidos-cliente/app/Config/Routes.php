<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'PedidoController::index');
$routes->get('/produtos', 'PedidoController::produtos');
$routes->get('/carrinho', 'PedidoController::carrinho');
$routes->get('/checkout', 'PedidoController::checkout');
$routes->post('/finalizar', 'PedidoController::finalizarPedido');
$routes->get('/nota', 'PedidoController::nota');

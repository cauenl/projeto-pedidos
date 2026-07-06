<?php

$routes->get('/',                    'CozinhaController::index');
$routes->get('/pedido/(:num)',       'CozinhaController::detalhes/$1');
$routes->post('/pedido/(:num)/finalizar','CozinhaController::finalizar/$1');
$routes->post('/pedido/(:num)/cancelar', 'CozinhaController::cancelar/$1');

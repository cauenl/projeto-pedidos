<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    // Executado ANTES da rota — verifica se o usuário está logado
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login')->with('erro', 'Você precisa fazer login para acessar esta página.');
        }
    }

    // Executado DEPOIS da rota — não precisamos fazer nada aqui
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}

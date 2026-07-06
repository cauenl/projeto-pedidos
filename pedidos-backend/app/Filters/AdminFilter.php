<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Primeiro verifica se está logado
        if (!session()->get('logado')) {
            return redirect()->to('/login')->with('erro', 'Você precisa fazer login.');
        }

        // Depois verifica se é Super Admin
        if (session()->get('usuario_tipo') !== 'admin') {
            return redirect()->to('/painel')->with('erro', 'Acesso restrito ao administrador.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}

<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    // TELA: Formulário de cadastro
    public function cadastro()
    {
        return view('auth/cadastro');
    }

    // AÇÃO: Processa o cadastro enviado pelo formulário
    public function processarCadastro()
    {
        $userModel = new UserModel();

        $nome  = $this->request->getPost('nome');
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        // Validações básicas
        if (!$nome || !$email || !$senha) {
            return redirect()->back()->with('erro', 'Preencha todos os campos.');
        }

        if (strlen($senha) < 6) {
            return redirect()->back()->with('erro', 'A senha precisa ter no mínimo 6 caracteres.');
        }

        // Verifica se o e-mail já existe
        if ($userModel->buscarPorEmail($email)) {
            return redirect()->back()->with('erro', 'Este e-mail já está cadastrado.');
        }

        // Cria o hash da senha — NUNCA salve a senha em texto puro
        $hash = password_hash($senha, PASSWORD_DEFAULT);

        $userModel->insert([
            'nome'      => $nome,
            'email'     => $email,
            'senha'     => $hash,
            'tipo'      => 'comum', // novos cadastros são sempre 'comum'
            'bloqueado' => 0,
        ]);

        return redirect()->to('/login')->with('sucesso', 'Cadastro realizado! Faça login.');
    }

    // TELA: Formulário de login
    public function login()
    {
        return view('auth/login');
    }

    // AÇÃO: Processa o login enviado pelo formulário
    public function processarLogin()
    {
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        $usuario = $userModel->buscarPorEmail($email);

        // Verifica se o usuário existe E se a senha bate com o hash salvo
        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            return redirect()->back()->with('erro', 'E-mail ou senha inválidos.');
        }

        // Verifica se o usuário está bloqueado
        if ($usuario['bloqueado']) {
            return redirect()->back()->with('erro', 'Este usuário está bloqueado. Contate o administrador.');
        }

        // Login OK — guarda os dados na sessão (NUNCA guarde a senha na sessão)
        session()->set([
            'usuario_id'    => $usuario['id'],
            'usuario_nome'  => $usuario['nome'],
            'usuario_email' => $usuario['email'],
            'usuario_tipo'  => $usuario['tipo'],
            'logado'        => true,
        ]);

        return redirect()->to('/painel');
    }

    // AÇÃO: Logout
    public function logout()
    {
        // Remove todos os dados da sessão
        session()->destroy();
        return redirect()->to('/login')->with('sucesso', 'Você saiu da sua conta.');
    }
}

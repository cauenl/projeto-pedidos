<?php

namespace App\Controllers;

use App\Models\UserModel;

class UsuarioController extends BaseController
{
    // TELA (Super Admin): Lista todos os usuários
    public function index()
    {
        $userModel = new UserModel();
        $usuarios  = $userModel->orderBy('nome', 'ASC')->findAll();

        return view('usuarios/lista', ['usuarios' => $usuarios]);
    }

    // TELA (Super Admin): Formulário de novo usuário
    public function novo()
    {
        return view('usuarios/form', ['usuario' => null]);
    }

    // AÇÃO (Super Admin): Salva o novo usuário cadastrado por ele
    public function salvarNovo()
    {
        $userModel = new UserModel();

        $nome  = $this->request->getPost('nome');
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');
        $tipo  = $this->request->getPost('tipo'); // 'comum' ou 'admin'

        if ($userModel->buscarPorEmail($email)) {
            return redirect()->back()->with('erro', 'Este e-mail já está cadastrado.');
        }

        $userModel->insert([
            'nome'      => $nome,
            'email'     => $email,
            'senha'     => password_hash($senha, PASSWORD_DEFAULT),
            'tipo'      => $tipo,
            'bloqueado' => 0,
        ]);

        return redirect()->to('/usuarios')->with('sucesso', 'Usuário criado com sucesso.');
    }

    // TELA (Super Admin): Formulário de edição de um usuário específico
    public function editar($id)
    {
        $userModel = new UserModel();
        $usuario   = $userModel->find($id);

        if (!$usuario) {
            return redirect()->to('/usuarios')->with('erro', 'Usuário não encontrado.');
        }

        return view('usuarios/form', ['usuario' => $usuario]);
    }

    // AÇÃO (Super Admin): Atualiza os dados de qualquer usuário
    public function atualizar($id)
    {
        $userModel = new UserModel();

        $dados = [
            'nome'  => $this->request->getPost('nome'),
            'email' => $this->request->getPost('email'),
            'tipo'  => $this->request->getPost('tipo'),
        ];

        // Só atualiza a senha se um novo valor foi digitado
        $novaSenha = $this->request->getPost('senha');
        if (!empty($novaSenha)) {
            $dados['senha'] = password_hash($novaSenha, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $dados);

        return redirect()->to('/usuarios')->with('sucesso', 'Usuário atualizado com sucesso.');
    }

    // AÇÃO (Super Admin): Bloqueia um usuário (impede login)
    public function bloquear($id)
    {
        $userModel = new UserModel();
        $userModel->update($id, ['bloqueado' => 1]);

        return redirect()->to('/usuarios')->with('sucesso', 'Usuário bloqueado.');
    }

    // AÇÃO (Super Admin): Desbloqueia um usuário
    public function desbloquear($id)
    {
        $userModel = new UserModel();
        $userModel->update($id, ['bloqueado' => 0]);

        return redirect()->to('/usuarios')->with('sucesso', 'Usuário desbloqueado.');
    }

    // ----------------------------------------------------------------
    // A partir daqui: ações que QUALQUER usuário logado pode fazer
    // ----------------------------------------------------------------

    // TELA: Edição dos próprios dados
    public function meusDados()
    {
        $userModel = new UserModel();
        $usuario   = $userModel->find(session()->get('usuario_id'));

        return view('usuarios/meus_dados', ['usuario' => $usuario]);
    }

    // AÇÃO: Atualiza os próprios dados (nunca o tipo ou o bloqueio)
    public function atualizarMeusDados()
    {
        $userModel = new UserModel();
        $idLogado  = session()->get('usuario_id');

        $dados = [
            'nome'  => $this->request->getPost('nome'),
            'email' => $this->request->getPost('email'),
        ];

        $novaSenha = $this->request->getPost('senha');
        if (!empty($novaSenha)) {
            $dados['senha'] = password_hash($novaSenha, PASSWORD_DEFAULT);
        }

        // Atualiza somente o próprio registro — note que usamos $idLogado,
        // nunca um ID vindo do formulário, evitando que o usuário edite outra conta
        $userModel->update($idLogado, $dados);

        // Atualiza também os dados na sessão, para refletir a mudança
        session()->set('usuario_nome', $dados['nome']);
        session()->set('usuario_email', $dados['email']);

        return redirect()->to('/meus-dados')->with('sucesso', 'Dados atualizados com sucesso.');
    }
}

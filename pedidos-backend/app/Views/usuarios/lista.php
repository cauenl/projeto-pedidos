<!-- app/Views/usuarios/lista.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Usuários</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <div class='topo-admin'>
        <h1>Usuários</h1>
        <a href='/usuarios/novo' class='btn-confirmar'>+ Novo Usuário</a>
    </div>

    <?php if (session()->getFlashdata('sucesso')): ?>
        <p class='mensagem-sucesso'><?= esc(session()->getFlashdata('sucesso')) ?></p>
    <?php endif; ?>

    <table class='tabela-usuarios'>
        <thead>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Tipo</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?= esc($usuario['nome']) ?></td>
                <td><?= esc($usuario['email']) ?></td>
                <td><?= $usuario['tipo'] === 'admin' ? 'Super Admin' : 'Comum' ?></td>
                <td>
                    <span class='badge-<?= $usuario['bloqueado'] ? 'bloqueado' : 'ativo' ?>'>
                        <?= $usuario['bloqueado'] ? 'Bloqueado' : 'Ativo' ?>
                    </span>
                </td>
                <td class='acoes-tabela'>
                    <a href='/usuarios/<?= $usuario['id'] ?>/editar'>Editar</a>

                    <?php if ($usuario['bloqueado']): ?>
                        <form action='/usuarios/<?= $usuario['id'] ?>/desbloquear' method='post' class='form-inline'>
                            <?= csrf_field() ?>
                            <button type='submit' class='link-acao'>Desbloquear</button>
                        </form>
                    <?php else: ?>
                        <form action='/usuarios/<?= $usuario['id'] ?>/bloquear' method='post' class='form-inline'>
                            <?= csrf_field() ?>
                            <button type='submit' class='link-acao'>Bloquear</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

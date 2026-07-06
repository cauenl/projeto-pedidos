<!-- app/Views/usuarios/form.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title><?= $usuario ? 'Editar' : 'Novo' ?> Usuário</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <a href='/usuarios' class='btn-voltar'>&larr; Voltar</a>

    <h1><?= $usuario ? 'Editar Usuário' : 'Novo Usuário' ?></h1>

    <?php if (session()->getFlashdata('erro')): ?>
        <p class='mensagem-erro'><?= esc(session()->getFlashdata('erro')) ?></p>
    <?php endif; ?>

    <!-- Se $usuario existir, é edição (action diferente); senão, é criação -->
    <form action='<?= $usuario ? "/usuarios/{$usuario['id']}/editar" : "/usuarios/novo" ?>' method='post' class='form-painel'>
        <?= csrf_field() ?>

        <label>Nome</label>
        <input type='text' name='nome' value='<?= esc($usuario['nome'] ?? '') ?>' required>

        <label>E-mail</label>
        <input type='email' name='email' value='<?= esc($usuario['email'] ?? '') ?>' required>

        <label>Senha <?= $usuario ? '(deixe em branco para não alterar)' : '' ?></label>
        <input type='password' name='senha' <?= $usuario ? '' : 'required' ?> minlength='6'>

        <label>Tipo de usuário</label>
        <select name='tipo'>
            <option value='comum'  <?= ($usuario['tipo'] ?? '') === 'comum' ? 'selected' : '' ?>>Comum</option>
            <option value='admin'  <?= ($usuario['tipo'] ?? '') === 'admin' ? 'selected' : '' ?>>Super Admin</option>
        </select>

        <button type='submit'>Salvar</button>
    </form>
</body>
</html>

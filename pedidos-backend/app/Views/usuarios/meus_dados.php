<!-- app/Views/usuarios/meus_dados.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Meus Dados</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <a href='/painel' class='btn-voltar'>&larr; Voltar ao painel</a>

    <h1>Meus Dados</h1>

    <?php if (session()->getFlashdata('sucesso')): ?>
        <p class='mensagem-sucesso'><?= esc(session()->getFlashdata('sucesso')) ?></p>
    <?php endif; ?>

    <form action='/meus-dados' method='post' class='form-painel'>
        <?= csrf_field() ?>

        <label>Nome</label>
        <input type='text' name='nome' value='<?= esc($usuario['nome']) ?>' required>

        <label>E-mail</label>
        <input type='email' name='email' value='<?= esc($usuario['email']) ?>' required>

        <label>Nova senha (deixe em branco para não alterar)</label>
        <input type='password' name='senha' minlength='6'>

        <button type='submit'>Salvar Alterações</button>
    </form>

    <a href='/logout' class='btn-cancelar'>Sair da conta</a>
</body>
</html>

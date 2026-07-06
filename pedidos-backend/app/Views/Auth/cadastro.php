<!-- app/Views/auth/cadastro.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Criar Conta</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <div class='caixa-auth'>
        <h1>Criar Conta</h1>

        <!-- Exibe mensagens de erro vindas do redirect()->with('erro', ...) -->
        <?php if (session()->getFlashdata('erro')): ?>
            <p class='mensagem-erro'><?= esc(session()->getFlashdata('erro')) ?></p>
        <?php endif; ?>

        <form action='/cadastro' method='post'>
            <!-- csrf_field() protege o formulário contra ataques CSRF -->
            <?= csrf_field() ?>

            <label>Nome</label>
            <input type='text' name='nome' required>

            <label>E-mail</label>
            <input type='email' name='email' required>

            <label>Senha</label>
            <input type='password' name='senha' minlength='6' required>

            <button type='submit'>Cadastrar</button>
        </form>

        <a href='/login'>Já tenho conta — fazer login</a>
    </div>
</body>
</html>


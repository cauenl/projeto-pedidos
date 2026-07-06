<!-- app/Views/auth/login.php -->
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Login</title>
    <link rel='stylesheet' href='/css/style.css'>
</head>
<body>
    <div class='caixa-auth'>
        <h1>Entrar</h1>

        <?php if (session()->getFlashdata('erro')): ?>
            <p class='mensagem-erro'><?= esc(session()->getFlashdata('erro')) ?></p>
        <?php endif; ?>

        <?php if (session()->getFlashdata('sucesso')): ?>
            <p class='mensagem-sucesso'><?= esc(session()->getFlashdata('sucesso')) ?></p>
        <?php endif; ?>

        <form action='/login' method='post'>
            <?= csrf_field() ?>

            <label>E-mail</label>
            <input type='email' name='email' required>

            <label>Senha</label>
            <input type='password' name='senha' required>

            <button type='submit'>Entrar</button>
        </form>

        <a href='/cadastro'>Não tenho conta — cadastrar</a>
    </div>
</body>
</html>


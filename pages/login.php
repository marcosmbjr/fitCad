<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/login.css">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="logo">Fit<span>Buddy</span></div>

        <nav>
            <a href="#">Nutricionistas</a>
            <a href="#">Imc</a>
            <a href="#">Orientação</a>
            <a href="#">Dicas</a>
            <a href="./cadastro.php">Criar Conta</a>
            <a href="./login.php" class="btn-login">Login</a>
        </nav>
    </header>


    <main class="login-container">

        <h1>Login <span>FitBuddy</span></h1>


        <form class="login-form" method="POST" action="login.php">

            <label>Email</label>
            <input type="email" name="email" placeholder="Digite seu email" required>

            <label>Senha</label>
            <input type="password" name="senha" placeholder="Digite sua senha" required>

            <div class="recuperar">
                <input type="checkbox" id="lembrar" name="lembrar">
                <label for="lembrar">Lembrar-me</label>
            </div>

            <button type="submit" class="btn-login-page">Entrar</button>

            <p class="esqueceu">
                Esqueceu sua senha? <a href="#">Recuperar</a>
            </p>

            <?php if (isset($erro)) : ?>
                <p class="msg-erro"><?= $erro ?></p>
            <?php endif; ?>

        </form>

    </main>

</body>

</html>
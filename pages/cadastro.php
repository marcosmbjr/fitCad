<!DOCTYPE html>
<html lang="pt-br
">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/cadastro.css">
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

    <main class="criar-conta">

        <h1>Crie sua conta</h1>
        <p class="subtitulo">Comece criando sua conta selecionando o que se adequa a ti</p>

        <div class="opcoes">
            <div class="tipo-card" onclick="selectType('nutri')" id="nutri">
                <img src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png" class="tipo-icon">
                <h2>Nutricionista</h2>
                <p>Área de cadastro destinada a profissionais que desejam prestar serviços em nosso site.</p>
            </div>

            <div class="tipo-card" onclick="selectType('cliente')" id="cliente">
                <img src="https://cdn-icons-png.flaticon.com/512/456/456212.png" class="tipo-icon">
                <h2>Cliente Buddy</h2>
                <p>Área destinada a clientes que desejam começar a ter uma vida mais saudável.</p>
            </div>
        </div>
        <button class="btn-continue">Continue</button>

    </main>

    <script>
        let tipoSelecionado = null;

        function selectType(id) {
            document.querySelectorAll(".tipo-card")
                .forEach(c => c.classList.remove("selecionado"));
            document.getElementById(id).classList.add("selecionado");
            tipoSelecionado = id;
        }

        document.querySelector(".btn-continue").addEventListener("click", () => {
            if (!tipoSelecionado) {
                alert("Selecione uma opção antes de continuar!");
                return;
            }
            if (tipoSelecionado === "nutri") {
                window.location.href = "cadastro_nutri.php";
            } else if (tipoSelecionado === "cliente") {
                window.location.href = "cadastro_cliente.php";
            }
        });
    </script>



</body>

</html>
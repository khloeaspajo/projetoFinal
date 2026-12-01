<?php
session_start();
include "includes/conexao.php";

if (isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

$erro = "";
$nome = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos.";
    } elseif (strlen($senha) < 4) {
        $erro = "A senha deve ter pelo menos 4 caracteres.";
    } else {
   
        $sql_busca = "SELECT id FROM usuarios WHERE email = ?";
        $stmt_busca = mysqli_prepare($conexao, $sql_busca);
        mysqli_stmt_bind_param($stmt_busca, "s", $email);
        mysqli_stmt_execute($stmt_busca);
        $resultado = mysqli_stmt_get_result($stmt_busca);

        if (mysqli_num_rows($resultado) > 0) {
            $erro = "Este e-mail já está cadastrado.";
            mysqli_stmt_close($stmt_busca);
        } else {
            mysqli_stmt_close($stmt_busca);

            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $tipo = "comum";

            $sql_inserir = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)";
            $stmt_inserir = mysqli_prepare($conexao, $sql_inserir);
            mysqli_stmt_bind_param($stmt_inserir, "ssss", $nome, $email, $senha_hash, $tipo);
            mysqli_stmt_execute($stmt_inserir);
            mysqli_stmt_close($stmt_inserir);

            mysqli_close($conexao);
            header("Location: login.php?cadastrado=1");
            exit;
        }
    }
}

mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta - Beauty Store</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <header>
        <div class="container topo">
            <a href="index.php" class="logo">Beauty Store</a>

            <button type="button" class="botao-menu" id="botao-menu">Menu</button>

            <nav id="menu-navegacao">
                <a href="index.php">Início</a>
                <a href="login.php">Entrar</a>
                <a href="cadastro.php" class="ativo">Criar conta</a>
            </nav>
        </div>
    </header>

    <section class="conteudo">
        <div class="container">
            <div class="caixa-form">
                <h2>Criar conta</h2>

                <?php if ($erro != "") { ?>
                    <div class="mensagem-erro"><?php echo htmlspecialchars($erro); ?></div>
                <?php } ?>

                <div class="mensagem-erro" id="erro-js" style="display: none;"></div>

                <form method="POST" action="cadastro.php" onsubmit="return validarCadastro();">
                    <div class="campo">
                        <label for="nome">Nome completo</label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Digite seu nome"
                            value="<?php echo htmlspecialchars($nome); ?>"
                            required
                        >
                    </div>

                    <div class="campo">
                        <label for="email">E-mail</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="seuemail@exemplo.com"
                            value="<?php echo htmlspecialchars($email); ?>"
                            required
                        >
                    </div>

                    <div class="campo">
                        <label for="senha">Senha</label>
                        <input
                            type="password"
                            id="senha"
                            name="senha"
                            placeholder="Crie uma senha"
                            required
                        >
                    </div>

                    <button type="submit" class="botao botao-largo">Cadastrar</button>
                </form>

                <p class="link-extra">
                    Já tem conta? <a href="login.php">Entrar agora</a>
                </p>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>Beauty Store - <?php echo date("Y"); ?> - Trabalho de Tecnologias Computacionais</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>

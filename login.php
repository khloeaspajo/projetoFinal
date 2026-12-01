<?php
session_start();
include "includes/conexao.php";


if (isset($_SESSION["usuario_id"])) {
    if (isset($_SESSION["usuario_tipo"]) && $_SESSION["usuario_tipo"] == "admin") {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$erro = "";
$email = "";
$sucesso = "";

if (isset($_GET["cadastrado"])) {
    $sucesso = "Conta criada com sucesso! Agora faça seu login.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    if (empty($email) || empty($senha)) {
        $erro = "Preencha o e-mail e a senha.";
    } else {
        $sql = "SELECT id, nome, email, senha, tipo FROM usuarios WHERE email = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) > 0) {
            $usuario = mysqli_fetch_assoc($resultado);

            if (password_verify($senha, $usuario["senha"])) {
                $_SESSION["usuario_id"] = $usuario["id"];
                $_SESSION["usuario_nome"] = $usuario["nome"];
                $_SESSION["usuario_tipo"] = $usuario["tipo"];

                mysqli_stmt_close($stmt);
                mysqli_close($conexao);

                if ($usuario["tipo"] == "admin") {
                    header("Location: admin.php");
                } else {
                    header("Location: index.php");
                }
                exit;
            } else {
                $erro = "E-mail ou senha incorretos.";
            }
        } else {
            $erro = "E-mail ou senha incorretos.";
        }

        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Beauty Store</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <header>
        <div class="container topo">
            <a href="index.php" class="logo">Beauty Store</a>

            <button type="button" class="botao-menu" id="botao-menu">Menu</button>

            <nav id="menu-navegacao">
                <a href="index.php">Início</a>
                <a href="login.php" class="ativo">Entrar</a>
                <a href="cadastro.php">Criar conta</a>
            </nav>
        </div>
    </header>

    <section class="conteudo">
        <div class="container">
            <div class="caixa-form">
                <h2>Entrar na conta</h2>

                <?php if ($sucesso != "") { ?>
                    <div class="mensagem-sucesso"><?php echo $sucesso; ?></div>
                <?php } ?>

                <?php if ($erro != "") { ?>
                    <div class="mensagem-erro"><?php echo htmlspecialchars($erro); ?></div>
                <?php } ?>

                <div class="mensagem-erro" id="erro-js" style="display: none;"></div>

                <form method="POST" action="login.php" onsubmit="return validarLogin();">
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
                            placeholder="Digite sua senha"
                            required
                        >
                    </div>

                    <button type="submit" class="botao botao-largo">Entrar</button>
                </form>

                <p class="link-extra">
                    Ainda não tem conta? <a href="cadastro.php">Cadastre-se aqui</a>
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

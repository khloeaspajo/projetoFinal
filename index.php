<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty Store - Loja de Maquiagem</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <header>
        <div class="container topo">
            <a href="index.php" class="logo">Beauty Store</a>

            <button type="button" class="botao-menu" id="botao-menu">Menu</button>

            <nav id="menu-navegacao">
                <a href="index.php" class="ativo">Início</a>
                <?php if (isset($_SESSION["usuario_id"])) { ?>
                    <a href="produtos.php">Produtos</a>
                    <a href="carrinho.php">Carrinho</a>
                    <?php if (isset($_SESSION["usuario_tipo"]) && $_SESSION["usuario_tipo"] == "admin") { ?>
                        <a href="admin.php">Área Admin</a>
                    <?php } ?>
                    <a href="logout.php">Sair</a>
                <?php } else { ?>
                    <a href="login.php">Entrar</a>
                    <a href="cadastro.php">Criar conta</a>
                <?php } ?>
            </nav>
        </div>
    </header>

    <section class="conteudo">
        <div class="container">
            <div class="apresentacao">
                <h1>Beauty Store</h1>

                <?php if (isset($_SESSION["usuario_id"])) { ?>
                    <p>
                        Olá, <strong><?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?></strong>!
                        Seja bem-vinda à nossa loja de maquiagem. Veja os produtos disponíveis e organize o seu carrinho.
                    </p>
                    <a href="produtos.php" class="botao">Ver produtos</a>
                    <a href="carrinho.php" class="botao botao-secundario">Meu carrinho</a>
                <?php } else { ?>
                    <p>
                        Bem-vinda à Beauty Store! Aqui você encontra batons, bases, paletas de sombras e
                        máscaras de cílios para o seu dia a dia. Entre na sua conta ou faça o cadastro para começar.
                    </p>
                    <a href="login.php" class="botao">Começar agora</a>
                <?php } ?>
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

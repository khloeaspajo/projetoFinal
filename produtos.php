<?php
session_start();
include "includes/conexao.php";


if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT id, nome, descricao, preco, imagem FROM produtos ORDER BY id DESC";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - Beauty Store</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <header>
        <div class="container topo">
            <a href="index.php" class="logo">Beauty Store</a>

            <button type="button" class="botao-menu" id="botao-menu">Menu</button>

            <nav id="menu-navegacao">
                <a href="index.php">Início</a>
                <a href="produtos.php" class="ativo">Produtos</a>
                <a href="carrinho.php">Carrinho</a>
                <?php if (isset($_SESSION["usuario_tipo"]) && $_SESSION["usuario_tipo"] == "admin") { ?>
                    <a href="admin.php">Área Admin</a>
                <?php } ?>
                <a href="logout.php">Sair</a>
            </nav>
        </div>
    </header>

    <section class="conteudo">
        <div class="container">
            <h1>Produtos disponíveis</h1>
            <p>Escolha seus produtos de maquiagem e adicione ao seu carrinho.</p>

            <?php if (isset($_GET["adicionado"])) { ?>
                <div class="mensagem-sucesso topo-espaco">
                    Produto adicionado ao seu carrinho! <a href="carrinho.php"><strong>Ver carrinho</strong></a>
                </div>
            <?php } ?>

            <?php if (mysqli_num_rows($resultado) > 0) { ?>
                <div class="grade-produtos">
                    <?php while ($produto = mysqli_fetch_assoc($resultado)) { ?>
                        <div class="card-produto">
                            <div>
                                <img
                                    src="<?php echo htmlspecialchars($produto["imagem"]); ?>"
                                    alt="<?php echo htmlspecialchars($produto["nome"]); ?>"
                                >
                                <h3><?php echo htmlspecialchars($produto["nome"]); ?></h3>
                                <p><?php echo htmlspecialchars($produto["descricao"]); ?></p>
                            </div>

                            <div>
                                <div class="preco">
                                    R$ <?php echo str_replace(".", ",", $produto["preco"]); ?>
                                </div>

                                <form method="POST" action="carrinho.php">
                                    <input type="hidden" name="acao" value="adicionar">
                                    <input type="hidden" name="produto_id" value="<?php echo $produto["id"]; ?>">
                                    <button type="submit" class="botao botao-largo">
                                        Adicionar ao carrinho
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <p class="topo-espaco">Nenhum produto cadastrado no momento.</p>
            <?php } ?>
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
<?php
mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>

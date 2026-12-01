<?php
require_once "includes/verificar_login.php";
require_once "includes/conexao.php";

// Se o formulário de confirmação foi enviado via POST, exclui o produto
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_excluir = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if ($id_excluir) {
        $excluir = $conexao->prepare("DELETE FROM produtos WHERE id = ?");
        $excluir->execute([$id_excluir]);

        header("Location: gerenciar.php?mensagem=excluido");
        exit;
    }

    header("Location: gerenciar.php");
    exit;
}

// Quando acessado via GET, busca o produto para exibir a confirmação na tela
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: gerenciar.php");
    exit;
}

$consulta = $conexao->prepare("SELECT id, nome, categoria, preco, imagem FROM produtos WHERE id = ?");
$consulta->execute([$id]);
$produto = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    header("Location: gerenciar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Produto — Beauty Store</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <header class="cabecalho">
        <div class="container cabecalho-conteudo">
            <a href="index.php" class="logo">Beauty <span>Store</span></a>

            <button type="button" class="botao-menu" id="botao-menu" aria-label="Abrir menu">
                ☰ Menu
            </button>

            <nav class="menu-navegacao" id="menu-navegacao">
                <a href="index.php">Início</a>
                <a href="produtos.php">Produtos</a>
                <a href="gerenciar.php" class="ativo">Gerenciar</a>
                <a href="logout.php">Sair</a>
            </nav>
        </div>
    </header>

    <main class="secao">
        <div class="container">
            <div class="caixa-formulario">
                <h1>Confirmar Exclusão</h1>

                <div class="alerta alerta-erro">
                    Tem certeza de que deseja excluir o produto abaixo? Essa ação não pode ser desfeita.
                </div>

                <article class="card-produto" style="margin-bottom: 20px;">
                    <img
                        src="<?php echo htmlspecialchars($produto["imagem"], ENT_QUOTES, "UTF-8"); ?>"
                        alt="<?php echo htmlspecialchars($produto["nome"], ENT_QUOTES, "UTF-8"); ?>"
                        class="card-imagem"
                    >
                    <div class="card-corpo">
                        <span class="categoria-badge">
                            <?php echo htmlspecialchars($produto["categoria"], ENT_QUOTES, "UTF-8"); ?>
                        </span>
                        <h3><?php echo htmlspecialchars($produto["nome"], ENT_QUOTES, "UTF-8"); ?></h3>
                        <div class="card-preco">
                            R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?>
                        </div>
                    </div>
                </article>

                <form method="POST" action="excluir.php">
                    <input type="hidden" name="id" value="<?php echo (int) $produto["id"]; ?>">

                    <div class="acoes-formulario">
                        <button type="submit" class="botao botao-perigo">Confirmar Exclusão</button>
                        <a href="gerenciar.php" class="botao botao-secundario">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="rodape">
        <div class="container">
            <p>Beauty Store &copy; <?php echo date("Y"); ?> — Trabalho de Tecnologias Computacionais (IFRJ)</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>

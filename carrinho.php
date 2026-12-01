<?php
session_start();
include "includes/conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION["usuario_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $acao = $_POST["acao"];

    if ($acao == "adicionar") {
        $produto_id = $_POST["produto_id"];

        
        $sql_prod = "SELECT id FROM produtos WHERE id = ?";
        $stmt_prod = mysqli_prepare($conexao, $sql_prod);
        mysqli_stmt_bind_param($stmt_prod, "i", $produto_id);
        mysqli_stmt_execute($stmt_prod);
        $res_prod = mysqli_stmt_get_result($stmt_prod);

        if (mysqli_num_rows($res_prod) > 0) {
            mysqli_stmt_close($stmt_prod);


            $sql_item = "SELECT id FROM carrinho WHERE usuario_id = ? AND produto_id = ?";
            $stmt_item = mysqli_prepare($conexao, $sql_item);
            mysqli_stmt_bind_param($stmt_item, "ii", $usuario_id, $produto_id);
            mysqli_stmt_execute($stmt_item);
            $res_item = mysqli_stmt_get_result($stmt_item);

            if (mysqli_num_rows($res_item) > 0) {
                $item_existente = mysqli_fetch_assoc($res_item);
                mysqli_stmt_close($stmt_item);

                $sql_up = "UPDATE carrinho SET quantidade = quantidade + 1 WHERE id = ? AND usuario_id = ?";
                $stmt_up = mysqli_prepare($conexao, $sql_up);
                mysqli_stmt_bind_param($stmt_up, "ii", $item_existente["id"], $usuario_id);
                mysqli_stmt_execute($stmt_up);
                mysqli_stmt_close($stmt_up);
            } else {
                mysqli_stmt_close($stmt_item);

                $sql_in = "INSERT INTO carrinho (usuario_id, produto_id, quantidade) VALUES (?, ?, 1)";
                $stmt_in = mysqli_prepare($conexao, $sql_in);
                mysqli_stmt_bind_param($stmt_in, "ii", $usuario_id, $produto_id);
                mysqli_stmt_execute($stmt_in);
                mysqli_stmt_close($stmt_in);
            }
        } else {
            mysqli_stmt_close($stmt_prod);
        }

        mysqli_close($conexao);
        header("Location: produtos.php?adicionado=1");
        exit;
    }

    if ($acao == "aumentar") {
        $item_id = $_POST["item_id"];
        $sql_up = "UPDATE carrinho SET quantidade = quantidade + 1 WHERE id = ? AND usuario_id = ?";
        $stmt_up = mysqli_prepare($conexao, $sql_up);
        mysqli_stmt_bind_param($stmt_up, "ii", $item_id, $usuario_id);
        mysqli_stmt_execute($stmt_up);
        mysqli_stmt_close($stmt_up);

        mysqli_close($conexao);
        header("Location: carrinho.php");
        exit;
    }

    if ($acao == "diminuir") {
        $item_id = $_POST["item_id"];
        $sql_busca = "SELECT quantidade FROM carrinho WHERE id = ? AND usuario_id = ?";
        $stmt_busca = mysqli_prepare($conexao, $sql_busca);
        mysqli_stmt_bind_param($stmt_busca, "ii", $item_id, $usuario_id);
        mysqli_stmt_execute($stmt_busca);
        $res_busca = mysqli_stmt_get_result($stmt_busca);

        if (mysqli_num_rows($res_busca) > 0) {
            $item = mysqli_fetch_assoc($res_busca);
            mysqli_stmt_close($stmt_busca);

            if ($item["quantidade"] > 1) {
                $sql_up = "UPDATE carrinho SET quantidade = quantidade - 1 WHERE id = ? AND usuario_id = ?";
                $stmt_up = mysqli_prepare($conexao, $sql_up);
                mysqli_stmt_bind_param($stmt_up, "ii", $item_id, $usuario_id);
                mysqli_stmt_execute($stmt_up);
                mysqli_stmt_close($stmt_up);
            } else {
                $sql_del = "DELETE FROM carrinho WHERE id = ? AND usuario_id = ?";
                $stmt_del = mysqli_prepare($conexao, $sql_del);
                mysqli_stmt_bind_param($stmt_del, "ii", $item_id, $usuario_id);
                mysqli_stmt_execute($stmt_del);
                mysqli_stmt_close($stmt_del);
            }
        } else {
            mysqli_stmt_close($stmt_busca);
        }

        mysqli_close($conexao);
        header("Location: carrinho.php");
        exit;
    }

    if ($acao == "remover") {
        $item_id = $_POST["item_id"];
        $sql_del = "DELETE FROM carrinho WHERE id = ? AND usuario_id = ?";
        $stmt_del = mysqli_prepare($conexao, $sql_del);
        mysqli_stmt_bind_param($stmt_del, "ii", $item_id, $usuario_id);
        mysqli_stmt_execute($stmt_del);
        mysqli_stmt_close($stmt_del);

        mysqli_close($conexao);
        header("Location: carrinho.php");
        exit;
    }
}

// Busca somente os itens do carrinho do usuário logado
$sql = "SELECT carrinho.id, carrinho.quantidade, produtos.nome, produtos.preco, produtos.imagem
        FROM carrinho
        INNER JOIN produtos ON carrinho.produto_id = produtos.id
        WHERE carrinho.usuario_id = ?
        ORDER BY carrinho.id DESC";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $usuario_id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

$total_geral = 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Carrinho - Beauty Store</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <header>
        <div class="container topo">
            <a href="index.php" class="logo">Beauty Store</a>

            <button type="button" class="botao-menu" id="botao-menu">Menu</button>

            <nav id="menu-navegacao">
                <a href="index.php">Início</a>
                <a href="produtos.php">Produtos</a>
                <a href="carrinho.php" class="ativo">Carrinho</a>
                <?php if (isset($_SESSION["usuario_tipo"]) && $_SESSION["usuario_tipo"] == "admin") { ?>
                    <a href="admin.php">Área Admin</a>
                <?php } ?>
                <a href="logout.php">Sair</a>
            </nav>
        </div>
    </header>

    <section class="conteudo">
        <div class="container">
            <h1>Meu Carrinho</h1>
            <p>Produtos salvos na conta de <strong><?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?></strong>.</p>

            <?php if (mysqli_num_rows($resultado) > 0) { ?>
                <div class="tabela-box">
                    <table>
                        <thead>
                            <tr>
                                <th>Imagem</th>
                                <th>Produto</th>
                                <th>Preço</th>
                                <th>Quantidade</th>
                                <th>Subtotal</th>
                                <th>Remover</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($item = mysqli_fetch_assoc($resultado)) {
                                $subtotal = $item["preco"] * $item["quantidade"];
                                $total_geral = $total_geral + $subtotal;
                            ?>
                                <tr>
                                    <td>
                                        <img
                                            src="<?php echo htmlspecialchars($item["imagem"]); ?>"
                                            alt="<?php echo htmlspecialchars($item["nome"]); ?>"
                                        >
                                    </td>
                                    <td><?php echo htmlspecialchars($item["nome"]); ?></td>
                                    <td>R$ <?php echo number_format($item["preco"], 2, ",", "."); ?></td>
                                    <td>
                                        <div class="acoes-linha">
                                            <form method="POST" action="carrinho.php">
                                                <input type="hidden" name="acao" value="diminuir">
                                                <input type="hidden" name="item_id" value="<?php echo $item["id"]; ?>">
                                                <button type="submit" class="botao botao-secundario">-</button>
                                            </form>

                                            <span><strong><?php echo $item["quantidade"]; ?></strong></span>

                                            <form method="POST" action="carrinho.php">
                                                <input type="hidden" name="acao" value="aumentar">
                                                <input type="hidden" name="item_id" value="<?php echo $item["id"]; ?>">
                                                <button type="submit" class="botao botao-secundario">+</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td>R$ <?php echo number_format($subtotal, 2, ",", "."); ?></td>
                                    <td>
                                        <form method="POST" action="carrinho.php">
                                            <input type="hidden" name="acao" value="remover">
                                            <input type="hidden" name="item_id" value="<?php echo $item["id"]; ?>">
                                            <button type="submit" class="botao botao-excluir">Remover</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="resumo-carrinho">
                    <div>
                        <strong>Total estimado:</strong>
                        <span class="preco">
                            R$ <?php echo number_format($total_geral, 2, ",", "."); ?>
                        </span>
                    </div>
                    <a href="produtos.php" class="botao">Continuar vendo produtos</a>
                </div>
            <?php } else { ?>
                <div class="apresentacao topo-espaco">
                    <p>Seu carrinho está vazio no momento.</p>
                    <a href="produtos.php" class="botao">Escolher produtos</a>
                </div>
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

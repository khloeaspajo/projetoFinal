<?php
session_start();
include "includes/conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION["usuario_tipo"]) || $_SESSION["usuario_tipo"] != "admin") {
    header("Location: index.php");
    exit;
}

$erro = "";
$sucesso = "";

$id_edicao = 0;
$nome = "";
$preco = "";
$descricao = "";
$imagem = "";

if (isset($_GET["editar"])) {
    $id_edicao = $_GET["editar"];
    $sql_busca = "SELECT id, nome, descricao, preco, imagem FROM produtos WHERE id = ?";
    $stmt_busca = mysqli_prepare($conexao, $sql_busca);
    mysqli_stmt_bind_param($stmt_busca, "i", $id_edicao);
    mysqli_stmt_execute($stmt_busca);
    $res_busca = mysqli_stmt_get_result($stmt_busca);

    if (mysqli_num_rows($res_busca) > 0) {
        $produto_atual = mysqli_fetch_assoc($res_busca);
        $nome = $produto_atual["nome"];
        $descricao = $produto_atual["descricao"];
        $preco = $produto_atual["preco"];
        $imagem = $produto_atual["imagem"];
    } else {
        $id_edicao = 0;
    }

    mysqli_stmt_close($stmt_busca);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $acao = $_POST["acao"];

    if ($acao == "excluir") {
        $id_excluir = $_POST["id"];
        $sql_del = "DELETE FROM produtos WHERE id = ?";
        $stmt_del = mysqli_prepare($conexao, $sql_del);
        mysqli_stmt_bind_param($stmt_del, "i", $id_excluir);
        mysqli_stmt_execute($stmt_del);
        mysqli_stmt_close($stmt_del);

        $sucesso = "Produto excluído com sucesso!";
    } else {
        $id_edicao = $_POST["id"];
        $nome = $_POST["nome"];
        $preco = str_replace(",", ".", $_POST["preco"]);
        $descricao = $_POST["descricao"];
        $imagem = $_POST["imagem"];

        if (empty($nome) || empty($preco) || empty($descricao) || empty($imagem)) {
            $erro = "Preencha todos os campos do produto.";
        } elseif ($preco <= 0) {
            $erro = "Informe um preço maior que zero.";
        } else {
            if ($id_edicao > 0) {
                $sql_up = "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, imagem = ? WHERE id = ?";
                $stmt_up = mysqli_prepare($conexao, $sql_up);
                mysqli_stmt_bind_param($stmt_up, "ssdsi", $nome, $descricao, $preco, $imagem, $id_edicao);
                mysqli_stmt_execute($stmt_up);
                mysqli_stmt_close($stmt_up);

                $sucesso = "Produto atualizado com sucesso!";
            } else {
                $sql_in = "INSERT INTO produtos (nome, descricao, preco, imagem) VALUES (?, ?, ?, ?)";
                $stmt_in = mysqli_prepare($conexao, $sql_in);
                mysqli_stmt_bind_param($stmt_in, "ssds", $nome, $descricao, $preco, $imagem);
                mysqli_stmt_execute($stmt_in);
                mysqli_stmt_close($stmt_in);

                $sucesso = "Produto cadastrado com sucesso!";
            }

            $id_edicao = 0;
            $nome = "";
            $preco = "";
            $descricao = "";
            $imagem = "";
        }
    }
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
    <title>Área Administrativa - Beauty Store</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <header>
        <div class="container topo">
            <a href="admin.php" class="logo">Beauty Store - Admin</a>

            <button type="button" class="botao-menu" id="botao-menu">Menu</button>

            <nav id="menu-navegacao">
                <a href="admin.php" class="ativo">Gerenciar Produtos</a>
                <a href="produtos.php">Ver Loja</a>
                <a href="logout.php">Sair</a>
            </nav>
        </div>
    </header>

    <section class="conteudo">
        <div class="container">
            <h1>Área Administrativa</h1>
            <p>Olá, <strong><?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?></strong>. Cadastre ou gerencie os produtos da loja.</p>

            <div class="caixa-form caixa-form-larga">
                <h2><?php echo ($id_edicao > 0) ? "Editar Produto" : "Cadastrar Novo Produto"; ?></h2>

                <?php if ($erro != "") { ?>
                    <div class="mensagem-erro"><?php echo htmlspecialchars($erro); ?></div>
                <?php } ?>

                <?php if ($sucesso != "") { ?>
                    <div class="mensagem-sucesso"><?php echo htmlspecialchars($sucesso); ?></div>
                <?php } ?>

                <div class="mensagem-erro" id="erro-js" style="display: none;"></div>

                <form method="POST" action="admin.php" onsubmit="return validarProduto();">
                    <input type="hidden" name="acao" value="salvar">
                    <input type="hidden" name="id" value="<?php echo $id_edicao; ?>">

                    <div class="campo">
                        <label for="nome">Nome do produto</label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Ex: Blush Cremoso Rosado"
                            value="<?php echo htmlspecialchars($nome); ?>"
                            required
                        >
                    </div>

                    <div class="campo">
                        <label for="preco">Preço (R$)</label>
                        <input
                            type="number"
                            step="0.01"
                            id="preco"
                            name="preco"
                            placeholder="Ex: 49.90"
                            value="<?php echo htmlspecialchars($preco); ?>"
                            required
                        >
                    </div>

                    <div class="campo">
                        <label for="descricao">Descrição</label>
                        <textarea
                            id="descricao"
                            name="descricao"
                            placeholder="Descreva o produto..."
                            required
                        ><?php echo htmlspecialchars($descricao); ?></textarea>
                    </div>

                    <div class="campo">
                        <label for="imagem">Caminho ou link da imagem</label>
                        <input
                            type="text"
                            id="imagem"
                            name="imagem"
                            placeholder="Ex: imagens/batom.png"
                            value="<?php echo htmlspecialchars($imagem); ?>"
                            required
                        >
                    </div>

                    <div class="acoes-linha">
                        <button type="submit" class="botao">
                            <?php echo ($id_edicao > 0) ? "Salvar Alterações" : "Cadastrar Produto"; ?>
                        </button>
                        <?php if ($id_edicao > 0) { ?>
                            <a href="admin.php" class="botao botao-secundario">Cancelar</a>
                        <?php } ?>
                    </div>
                </form>
            </div>

            <h2 class="topo-espaco">Produtos Cadastrados</h2>

            <?php if (mysqli_num_rows($resultado) > 0) { ?>
                <div class="tabela-box">
                    <table>
                        <thead>
                            <tr>
                                <th>Imagem</th>
                                <th>Nome</th>
                                <th>Preço</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($produto = mysqli_fetch_assoc($resultado)) { ?>
                                <tr>
                                    <td>
                                        <img
                                            src="<?php echo htmlspecialchars($produto["imagem"]); ?>"
                                            alt="<?php echo htmlspecialchars($produto["nome"]); ?>"
                                        >
                                    </td>
                                    <td><?php echo htmlspecialchars($produto["nome"]); ?></td>
                                    <td>R$ <?php echo str_replace(".", ",", $produto["preco"]); ?></td>
                                    <td>
                                        <div class="acoes-linha">
                                            <a href="admin.php?editar=<?php echo $produto["id"]; ?>" class="botao botao-secundario">
                                                Editar
                                            </a>
                                            <form method="POST" action="admin.php">
                                                <input type="hidden" name="acao" value="excluir">
                                                <input type="hidden" name="id" value="<?php echo $produto["id"]; ?>">
                                                <button type="submit" class="botao botao-excluir" onclick="return confirmarExclusao();">
                                                    Excluir
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <p>Nenhum produto cadastrado.</p>
            <?php } ?>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>Beauty Store - <?php echo date("Y"); ?> - Área Administrativa</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>

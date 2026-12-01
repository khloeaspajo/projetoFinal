<?php
require_once "includes/verificar_login.php";
require_once "includes/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: gerenciar.php");
    exit;
}

// Busca os dados atuais do produto para preencher o formulário
$consulta = $conexao->prepare("SELECT id, nome, categoria, descricao, preco, imagem FROM produtos WHERE id = ?");
$consulta->execute([$id]);
$produto = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    header("Location: gerenciar.php");
    exit;
}

$erro = "";
$nome = $produto["nome"];
$categoria = $produto["categoria"];
$descricao = $produto["descricao"];
$preco = number_format((float) $produto["preco"], 2, ",", "");
$imagem = $produto["imagem"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $categoria = trim($_POST["categoria"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    $preco_texto = trim($_POST["preco"] ?? "");
    $imagem = trim($_POST["imagem"] ?? "");

    $preco_limpo = str_replace(",", ".", $preco_texto);
    $preco = $preco_texto;

    // Caso o usuário envie uma nova imagem pelo computador, substitui o caminho anterior
    if (isset($_FILES["arquivo_imagem"]) && $_FILES["arquivo_imagem"]["error"] === UPLOAD_ERR_OK) {
        $extensao = strtolower(pathinfo($_FILES["arquivo_imagem"]["name"], PATHINFO_EXTENSION));
        $extensoes_permitidas = ["jpg", "jpeg", "png", "webp", "gif"];

        if (!in_array($extensao, $extensoes_permitidas, true)) {
            $erro = "Formato de imagem inválido. Use JPG, PNG, WEBP ou GIF.";
        } else {
            $nome_arquivo = uniqid("produto_") . "." . $extensao;
            $destino = "imagens/" . $nome_arquivo;

            if (move_uploaded_file($_FILES["arquivo_imagem"]["tmp_name"], $destino)) {
                $imagem = $destino;
            } else {
                $erro = "Não foi possível salvar a nova imagem.";
            }
        }
    }

    if ($erro === "") {
        if ($nome === "" || $categoria === "" || $descricao === "" || $preco_texto === "" || $imagem === "") {
            $erro = "Preencha todos os campos obrigatórios.";
        } elseif (!is_numeric($preco_limpo) || (float) $preco_limpo <= 0) {
            $erro = "Informe um preço válido maior que zero.";
        } else {
            $atualizar = $conexao->prepare(
                "UPDATE produtos SET nome = ?, categoria = ?, descricao = ?, preco = ?, imagem = ? WHERE id = ?"
            );
            $atualizar->execute([
                $nome,
                $categoria,
                $descricao,
                number_format((float) $preco_limpo, 2, ".", ""),
                $imagem,
                $id
            ]);

            header("Location: gerenciar.php?mensagem=editado");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto — Beauty Store</title>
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
                <h1>Editar Produto</h1>

                <?php if ($erro !== ""): ?>
                    <div class="alerta alerta-erro">
                        <?php echo htmlspecialchars($erro, ENT_QUOTES, "UTF-8"); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="editar.php?id=<?php echo (int) $id; ?>" enctype="multipart/form-data" id="form-produto">
                    <div class="grupo-campo">
                        <label for="nome">Nome do produto</label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            value="<?php echo htmlspecialchars($nome, ENT_QUOTES, "UTF-8"); ?>"
                            required
                        >
                    </div>

                    <div class="grupo-campo">
                        <label for="categoria">Categoria</label>
                        <select id="categoria" name="categoria" required>
                            <option value="">Selecione uma categoria</option>
                            <?php
                            $categorias = ["Lábios", "Rosto", "Olhos", "Sobrancelhas", "Pincéis e Acessórios", "Outros"];
                            if (!in_array($categoria, $categorias, true) && $categoria !== "") {
                                $categorias[] = $categoria;
                            }
                            foreach ($categorias as $item_categoria):
                                $selecionado = ($categoria === $item_categoria) ? "selected" : "";
                            ?>
                                <option value="<?php echo htmlspecialchars($item_categoria, ENT_QUOTES, "UTF-8"); ?>" <?php echo $selecionado; ?>>
                                    <?php echo htmlspecialchars($item_categoria, ENT_QUOTES, "UTF-8"); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grupo-campo">
                        <label for="descricao">Descrição</label>
                        <textarea id="descricao" name="descricao" required><?php echo htmlspecialchars($descricao, ENT_QUOTES, "UTF-8"); ?></textarea>
                    </div>

                    <div class="grupo-campo">
                        <label for="preco">Preço (R$)</label>
                        <input
                            type="text"
                            id="preco"
                            name="preco"
                            value="<?php echo htmlspecialchars($preco, ENT_QUOTES, "UTF-8"); ?>"
                            required
                        >
                    </div>

                    <div class="grupo-campo">
                        <label for="arquivo_imagem">Trocar imagem (opcional)</label>
                        <input type="file" id="arquivo_imagem" name="arquivo_imagem" accept="image/*">
                    </div>

                    <div class="grupo-campo">
                        <label for="imagem">Caminho/endereço da imagem</label>
                        <input
                            type="text"
                            id="imagem"
                            name="imagem"
                            value="<?php echo htmlspecialchars($imagem, ENT_QUOTES, "UTF-8"); ?>"
                            required
                        >
                    </div>

                    <div class="acoes-formulario">
                        <button type="submit" class="botao">Atualizar Produto</button>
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

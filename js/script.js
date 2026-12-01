const botaoMenu = document.getElementById("botao-menu");
const menuNavegacao = document.getElementById("menu-navegacao");

if (botaoMenu && menuNavegacao) {
    botaoMenu.addEventListener("click", function () {
        if (menuNavegacao.style.display == "flex") {
            menuNavegacao.style.display = "none";
        } else {
            menuNavegacao.style.display = "flex";
        }
    });
}

function mostrarErro(texto) {
    const aviso = document.getElementById("erro-js");
    if (aviso) {
        aviso.innerHTML = texto;
        aviso.style.display = "block";
    }
}

function validarLogin() {
    const email = document.getElementById("email").value;
    const senha = document.getElementById("senha").value;

    if (email == "" || senha == "") {
        mostrarErro("Preencha o e-mail e a senha.");
        return false;
    }

    return true;
}

function validarCadastro() {
    const nome = document.getElementById("nome").value;
    const email = document.getElementById("email").value;
    const senha = document.getElementById("senha").value;

    if (nome == "" || email == "" || senha == "") {
        mostrarErro("Preencha nome, e-mail e senha.");
        return false;
    }

    if (senha.length < 4) {
        mostrarErro("A senha deve ter pelo menos 4 caracteres.");
        return false;
    }

    return true;
}

function validarProduto() {
    const nome = document.getElementById("nome").value;
    const preco = document.getElementById("preco").value;
    const descricao = document.getElementById("descricao").value;
    const imagem = document.getElementById("imagem").value;

    if (nome == "" || preco == "" || descricao == "" || imagem == "") {
        mostrarErro("Preencha todos os campos do produto.");
        return false;
    }

    if (isNaN(preco) || preco <= 0) {
        mostrarErro("Informe um preço válido maior que zero.");
        return false;
    }

    return true;
}

function confirmarExclusao() {
    return confirm("Tem certeza que deseja excluir este produto?");
}

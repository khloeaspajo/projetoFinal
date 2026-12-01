<?php
$servidor = "127.0.0.1";
$usuario  = "root";
$senha    = "";
$banco    = "beauty_store";
$porta    = 3307;

// Cria a conexão com o MySQL
$conexao = mysqli_connect($servidor, $usuario, $senha, $banco, $porta);

// Verifica se houve erro na conexão
if (!$conexao) {
    die("Falha na conexão! " . mysqli_connect_error());
}

// Garante o uso correto de acentos
mysqli_set_charset($conexao, "utf8mb4");
?>

<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO abrigos (nome, email, telefone, cep, cidade, uf)
            VALUES (?, ?, ?, ?, ?, ?)";
    $cadastro = $pdo->prepare($sql);
    $cadastro->execute([
        $_POST["nome"], $_POST["email"], $_POST["telefone"],
        $_POST["cep"], $_POST["cidade"], $_POST["uf"]
    ]);
    $mensagem = "Abrigo cadastrado!";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de abrigo</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/tema.js" defer></script>
    <script src="assets/cep.js" defer></script>
</head>
<body>
<header><h1>AdotaPet</h1><nav><a href="index.php">Início</a></nav><button id="tema" class="btn-tema">Tema</button></header>
<main class="page active">
    <h2>Cadastro de abrigo</h2>
    <?php if (isset($mensagem)) echo "<p>$mensagem</p>"; ?>
    <form method="POST">
        <label>Nome do abrigo:</label>
        <input type="text" name="nome" required>
        <label>E-mail:</label>
        <input type="email" name="email" required>
        <label>Telefone:</label>
        <input type="text" name="telefone">

        <label>CEP:</label>
        <input type="text" id="cep" name="cep" maxlength="9" required>
        <button type="button" id="buscarCep" class="btn">Buscar CEP</button>

        <label>Cidade:</label>
        <input type="text" id="cidade" name="cidade" required>
        <label>Estado (UF):</label>
        <input type="text" id="uf" name="uf" maxlength="2" required>

        <button class="btn">Cadastrar abrigo</button>
    </form>
</main>
</body>
</html>
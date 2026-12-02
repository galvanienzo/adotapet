<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
    $cadastro = $pdo->prepare($sql);
    $cadastro->execute([$_POST["nome"], $_POST["email"], $senha]);

    $mensagem = "Usuário cadastrado com sucesso!";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de usuário</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/tema.js" defer></script>
</head>
<body>
<header><h1>AdotaPet</h1><nav><a href="login.php">Login</a></nav><button id="tema" class="btn-tema">Tema</button></header>
<main class="page active">
    <h2>Cadastro de usuário</h2>
    <?php if (isset($mensagem)) echo "<p>$mensagem</p>"; ?>
    <form method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" required>
        <label>E-mail:</label>
        <input type="email" name="email" required>
        <label>Senha:</label>
        <input type="password" name="senha" required>
        <button class="btn">Cadastrar</button>
    </form>
</main>
</body>
</html>
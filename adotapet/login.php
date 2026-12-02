<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $consulta = $pdo->prepare($sql);
    $consulta->execute([$_POST["email"]]);
    $usuario = $consulta->fetch();

    if ($usuario && password_verify($_POST["senha"], $usuario["senha"])) {
        $_SESSION["usuario"] = $usuario["nome"];
        header("Location: index.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/tema.js" defer></script>
</head>
<body>
<header><h1>AdotaPet</h1><a href="cadastro_usuario.php">Criar conta</a><button id="tema" class="btn-tema">Tema</button></header>
<main class="page active">
    <h2>Login</h2>
    <?php if (isset($erro)) echo "<p>$erro</p>"; ?>
    <form method="POST">
        <label>E-mail:</label>
        <input type="email" name="email" required>
        <label>Senha:</label>
        <input type="password" name="senha" required>
        <button class="btn">Entrar</button>
    </form>
</main>
</body>
</html>
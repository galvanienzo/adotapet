<?php
include "conexao.php";

$abrigos = $pdo->query("SELECT * FROM abrigos")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO animais (nome, especie, raca, idade, tempo_adocao, id_abrigo)
            VALUES (?, ?, ?, ?, ?, ?)";
    $cadastro = $pdo->prepare($sql);
    $cadastro->execute([
        $_POST["nome"], $_POST["especie"], $_POST["raca"],
        $_POST["idade"], $_POST["tempo_adocao"], $_POST["id_abrigo"]
    ]);
    $mensagem = "Animal cadastrado!";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de pet</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/tema.js" defer></script>
</head>
<body>
<header><h1>AdotaPet</h1><nav><a href="index.php">Início</a></nav><button id="tema" class="btn-tema">Tema</button></header>
<main class="page active">
    <h2>Cadastro de animais</h2>
    <?php if (isset($mensagem)) echo "<p>$mensagem</p>"; ?>
    <form method="POST">
        <label>Nome do animal:</label>
        <input type="text" name="nome" required>

        <label>Espécie:</label>
        <select name="especie" required>
            <option value="">Escolha</option>
            <option>Cachorro</option>
            <option>Gato</option>
            <option>Coelho</option>
            <option>Outro</option>
        </select>

        <label>Raça:</label>
        <input type="text" name="raca">

        <label>Idade:</label>
        <input type="text" name="idade" placeholder="Ex: 2 anos" required>

        <label>Tempo na adoção:</label>
        <input type="text" name="tempo_adocao" placeholder="Ex: 3 meses" required>

        <label>Abrigo:</label>
        <select name="id_abrigo" required>
            <option value="">Escolha um abrigo</option>
            <?php foreach ($abrigos as $abrigo) { ?>
                <option value="<?= $abrigo["id"] ?>"><?= htmlspecialchars($abrigo["nome"]) ?></option>
            <?php } ?>
        </select>

        <button class="btn">Cadastrar</button>
    </form>
</main>
</body>
</html>
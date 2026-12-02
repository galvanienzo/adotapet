<?php
include "conexao.php";

$cep = $_GET["cep"] ?? "";

$sql = "SELECT animais.*, abrigos.nome AS nome_abrigo, abrigos.cidade
        FROM animais
        INNER JOIN abrigos ON animais.id_abrigo = abrigos.id";

if ($cep != "") {
    $sql .= " WHERE abrigos.cep LIKE :cep";
}

$consulta = $pdo->prepare($sql);

if ($cep != "") {
    $consulta->execute(["cep" => $cep . "%"]);
} else {
    $consulta->execute();
}

$animais = $consulta->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdotaPet</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/tema.js" defer></script>
</head>
<body>
<header>
    <h1>AdotaPet</h1>
    <nav>
        <a href="index.php">Início</a>
        <a href="cadastro_pet.php">Cadastrar pet</a>
        <a href="cadastro_abrigo.php">Cadastrar abrigo</a>
        <a href="cadastro_usuario.php">Criar conta</a>
        <a href="login.php">Login</a>
    </nav>
    <button id="tema" class="btn-tema">Tema</button>
</header>

<main class="page active">
    <h2>Encontre seu novo melhor amigo!</h2>
    <p>Tem muitos animais esperando por um lar cheio de carinho.</p>

    <h2>Procurar animais por CEP</h2>
    <form method="GET">
        <label>Digite o CEP do abrigo:</label>
        <input type="text" name="cep" placeholder="Ex: 17000" value="<?= htmlspecialchars($cep) ?>">
        <button class="btn">Pesquisar</button>
        <a href="index.php">Limpar</a>
    </form>

    <h2>Animais disponíveis</h2>
    <div class="animais">
        <?php foreach ($animais as $animal) { ?>
            <div class="animal">
                <h3><?= htmlspecialchars($animal["nome"]) ?></h3>
                <p>Espécie: <?= htmlspecialchars($animal["especie"]) ?></p>
                <p>Raça: <?= htmlspecialchars($animal["raca"]) ?></p>
                <p>Idade: <?= htmlspecialchars($animal["idade"]) ?></p>
                <p>Está para adoção há: <?= htmlspecialchars($animal["tempo_adocao"]) ?></p>
                <p>Abrigo: <?= htmlspecialchars($animal["nome_abrigo"]) ?></p>
                <p>Cidade: <?= htmlspecialchars($animal["cidade"]) ?></p>
            </div>
        <?php } ?>
        <?php if (count($animais) == 0) { ?>
            <p>Nenhum animal encontrado.</p>
        <?php } ?>
    </div>
</main>
</body>
</html>
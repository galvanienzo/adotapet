<?php
include "../conexao.php";

header("Content-Type: application/json");

$cep = $_GET["cep"] ?? "";

$sql = "SELECT nome, cep, cidade, uf FROM abrigos WHERE cep LIKE ?";
$consulta = $pdo->prepare($sql);
$consulta->execute([$cep . "%"]);

echo json_encode($consulta->fetchAll());
?>
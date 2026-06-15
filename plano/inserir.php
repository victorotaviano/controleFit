<?php
include '../conexao.php';
include '../sessao.php';

$nome_plano    = $_GET['nome_plano'] ?? '';
$descricao     = $_GET['descricao'] ?? '';
$valor         = $_GET['valor'] ?? '';
$duracao_meses = $_GET['duracao_meses'] ?? '';

$sql = "INSERT INTO planos (nome_plano, descricao, valor, duracao_meses) VALUES (:n, :d, :v, :dm)";
$smt = $conexao->prepare($sql);
$smt->bindParam(':n',  $nome_plano);
$smt->bindParam(':d',  $descricao);
$smt->bindParam(':v',  $valor);
$smt->bindParam(':dm', $duracao_meses);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'success', 'texto' => 'Plano cadastrado!'];
header('Location: index.php');
exit;

<?php
include '../conexao.php';
include '../sessao.php';

$id            = $_GET['id'] ?? '';
$nome_plano    = $_GET['nome_plano'] ?? '';
$descricao     = $_GET['descricao'] ?? '';
$valor         = $_GET['valor'] ?? '';
$duracao_meses = $_GET['duracao_meses'] ?? '';

$sql = "UPDATE planos SET nome_plano=:n, descricao=:d, valor=:v, duracao_meses=:dm WHERE id_plano=:id";
$smt = $conexao->prepare($sql);
$smt->bindParam(':n',  $nome_plano);
$smt->bindParam(':d',  $descricao);
$smt->bindParam(':v',  $valor);
$smt->bindParam(':dm', $duracao_meses);
$smt->bindParam(':id', $id);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'success', 'texto' => 'Plano atualizado!'];
header('Location: index.php');
exit;

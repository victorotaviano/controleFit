<?php
include '../conexao.php';
include '../sessao.php';

$id  = $_GET['id'] ?? '';
$smt = $conexao->prepare("DELETE FROM treinos WHERE id_treino = :id");
$smt->bindParam(':id', $id);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'warning', 'texto' => 'Treino excluído.'];
header('Location: index.php');
exit;

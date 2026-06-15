<?php
include '../conexao.php';
include '../sessao.php';

$id  = $_GET['id'] ?? '';
$smt = $conexao->prepare("DELETE FROM planos WHERE id_plano = :id");
$smt->bindParam(':id', $id);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'warning', 'texto' => 'Plano excluído.'];
header('Location: index.php');
exit;

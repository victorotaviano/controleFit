<?php
include '../conexao.php';
include '../sessao.php';

$id  = $_GET['id'] ?? '';
$smt = $conexao->prepare("DELETE FROM professores WHERE id_professor = :id");
$smt->bindParam(':id', $id);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'warning', 'texto' => 'Professor excluído.'];
header('Location: index.php');
exit;

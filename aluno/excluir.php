<?php
include '../conexao.php';
include '../sessao.php';

$id  = $_GET['id'] ?? '';
$sql = "DELETE FROM alunos WHERE id_aluno = :id";
$smt = $conexao->prepare($sql);
$smt->bindParam(':id', $id);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'warning', 'texto' => 'Aluno excluído.'];
header('Location: index.php');
exit;

<?php
include '../conexao.php';
include '../sessao.php';

$id           = $_GET['id'] ?? '';
$id_aluno     = $_GET['id_aluno'] ?? '';
$id_professor = $_GET['id_professor'] ?? '';
$data_treino  = $_GET['data_treino'] ?? '';
$descricao    = $_GET['descricao'] ?? '';
$observacoes  = $_GET['observacoes'] ?? '';

$sql = "UPDATE treinos SET id_aluno=:ia, id_professor=:ip, data_treino=:dt, descricao=:desc, observacoes=:obs WHERE id_treino=:id";
$smt = $conexao->prepare($sql);
$smt->bindParam(':ia',   $id_aluno);
$smt->bindParam(':ip',   $id_professor);
$smt->bindParam(':dt',   $data_treino);
$smt->bindParam(':desc', $descricao);
$smt->bindParam(':obs',  $observacoes);
$smt->bindParam(':id',   $id);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'success', 'texto' => 'Treino atualizado!'];
header('Location: index.php');
exit;

<?php
include '../conexao.php';
include '../sessao.php';

$id_aluno     = $_GET['id_aluno'] ?? '';
$id_professor = $_GET['id_professor'] ?? '';
$data_treino  = $_GET['data_treino'] ?? '';
$descricao    = $_GET['descricao'] ?? '';
$observacoes  = $_GET['observacoes'] ?? '';

$sql = "INSERT INTO treinos (id_aluno, id_professor, data_treino, descricao, observacoes)
        VALUES (:ia, :ip, :dt, :desc, :obs)";
$smt = $conexao->prepare($sql);
$smt->bindParam(':ia',   $id_aluno);
$smt->bindParam(':ip',   $id_professor);
$smt->bindParam(':dt',   $data_treino);
$smt->bindParam(':desc', $descricao);
$smt->bindParam(':obs',  $observacoes);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'success', 'texto' => 'Treino cadastrado!'];
header('Location: index.php');
exit;

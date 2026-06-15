<?php
include '../conexao.php';
include '../sessao.php';

$id            = $_GET['id'] ?? '';
$nome          = $_GET['nome'] ?? '';
$especialidade = $_GET['especialidade'] ?? '';
$telefone      = $_GET['telefone'] ?? '';
$email         = $_GET['email'] ?? '';
$registro_cref = $_GET['registro_cref'] ?? '';

$sql = "UPDATE professores SET nome=:nome, especialidade=:esp, telefone=:tel, email=:email, registro_cref=:cref WHERE id_professor=:id";
$smt = $conexao->prepare($sql);
$smt->bindParam(':nome',  $nome);
$smt->bindParam(':esp',   $especialidade);
$smt->bindParam(':tel',   $telefone);
$smt->bindParam(':email', $email);
$smt->bindParam(':cref',  $registro_cref);
$smt->bindParam(':id',    $id);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'success', 'texto' => 'Professor atualizado!'];
header('Location: index.php');
exit;

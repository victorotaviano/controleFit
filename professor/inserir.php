<?php
include '../conexao.php';
include '../sessao.php';

$nome         = $_GET['nome'] ?? '';
$especialidade = $_GET['especialidade'] ?? '';
$telefone     = $_GET['telefone'] ?? '';
$email        = $_GET['email'] ?? '';
$registro_cref = $_GET['registro_cref'] ?? '';

$sql = "INSERT INTO professores (nome, especialidade, telefone, email, registro_cref)
        VALUES (:nome, :esp, :tel, :email, :cref)";
$smt = $conexao->prepare($sql);
$smt->bindParam(':nome',  $nome);
$smt->bindParam(':esp',   $especialidade);
$smt->bindParam(':tel',   $telefone);
$smt->bindParam(':email', $email);
$smt->bindParam(':cref',  $registro_cref);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'success', 'texto' => 'Professor cadastrado com sucesso!'];
header('Location: index.php');
exit;

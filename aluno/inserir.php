<?php
include '../conexao.php';
include '../sessao.php';

$nome            = $_GET['nome'] ?? '';
$cpf             = $_GET['cpf'] ?? '';
$data_nascimento = $_GET['data_nascimento'] ?? '';
$telefone        = $_GET['telefone'] ?? '';
$endereco        = $_GET['endereco'] ?? '';
$email           = $_GET['email'] ?? '';
$id_plano        = $_GET['id_plano'] ?? '';

$sql = "INSERT INTO alunos (nome, cpf, data_nascimento, telefone, endereco, email, id_plano)
        VALUES (:nome, :cpf, :dn, :tel, :end, :email, :id_plano)";
$smt = $conexao->prepare($sql);
$smt->bindParam(':nome',     $nome);
$smt->bindParam(':cpf',      $cpf);
$smt->bindParam(':dn',       $data_nascimento);
$smt->bindParam(':tel',      $telefone);
$smt->bindParam(':end',      $endereco);
$smt->bindParam(':email',    $email);
$smt->bindParam(':id_plano', $id_plano);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'success', 'texto' => 'Aluno cadastrado com sucesso!'];
header('Location: index.php');
exit;

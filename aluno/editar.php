<?php
include '../conexao.php';
include '../sessao.php';

$id              = $_GET['id'] ?? '';
$nome            = $_GET['nome'] ?? '';
$cpf             = $_GET['cpf'] ?? '';
$data_nascimento = $_GET['data_nascimento'] ?? '';
$telefone        = $_GET['telefone'] ?? '';
$endereco        = $_GET['endereco'] ?? '';
$email           = $_GET['email'] ?? '';
$id_plano        = $_GET['id_plano'] ?? '';

$sql = "UPDATE alunos SET nome=:nome, cpf=:cpf, data_nascimento=:dn, telefone=:tel,
        endereco=:end, email=:email, id_plano=:id_plano WHERE id_aluno=:id";
$smt = $conexao->prepare($sql);
$smt->bindParam(':nome',     $nome);
$smt->bindParam(':cpf',      $cpf);
$smt->bindParam(':dn',       $data_nascimento);
$smt->bindParam(':tel',      $telefone);
$smt->bindParam(':end',      $endereco);
$smt->bindParam(':email',    $email);
$smt->bindParam(':id_plano', $id_plano);
$smt->bindParam(':id',       $id);
$smt->execute();

$_SESSION['msg'] = ['tipo' => 'success', 'texto' => 'Aluno atualizado com sucesso!'];
header('Location: index.php');
exit;

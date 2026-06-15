<?php
session_start();
include 'conexao.php';

$login = $_POST['login'] ?? '';
$senha = md5($_POST['senha'] ?? '');

$sql = "SELECT * FROM usuarios WHERE email = :login AND senha = :senha";
$smt = $conexao->prepare($sql);
$smt->bindParam(':login', $login);
$smt->bindParam(':senha', $senha);
$smt->execute();

if ($smt->rowCount() > 0) {
    $usuario = $smt->fetch(PDO::FETCH_OBJ);
    $_SESSION['logado'] = true;
    $_SESSION['login']  = $usuario->email;
    $_SESSION['nome']   = $usuario->nome;
    $_SESSION['nivel']  = $usuario->nivel;
    header('Location: dashboard.php');
} else {
    $_SESSION['logado']      = false;
    $_SESSION['erro_login']  = 'E-mail ou senha incorretos.';
    header('Location: index.php');
}
exit;

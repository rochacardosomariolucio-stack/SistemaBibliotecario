<?php
// ARQUIVO: controllers/login.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("../config/persistencia.php");

$user = $_POST["usuario"] ?? "";
$pass = $_POST["senha"] ?? "";

conectarSGBD("localhost", "root", "root", "mario01");

$sql = "SELECT idUsuario, nome, tipo FROM usuarios WHERE login = ? AND senha = ?";
$res = consultarSQL($sql, "ss", [$user, $pass]);
$usuarioLogado = obterLinha($res);

if ($usuarioLogado) {
    $_SESSION["usuario"] = $usuarioLogado["nome"];
    $_SESSION["idUsuario"] = $usuarioLogado["idUsuario"];
    $_SESSION["tipoUsuario"] = $usuarioLogado["tipo"];

    desconectarSGBD();
    header("Location: ../views/principal.php");
    exit();
} else {
    desconectarSGBD();
    header("Location: ../views/formlogin.php?mensagem=Usuário ou senha inválidos!");
    exit();
}
?>
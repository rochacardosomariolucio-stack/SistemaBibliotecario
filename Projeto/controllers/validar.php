<?php
// ARQUIVO: controllers/validar.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["usuario"])) {
    // Redireciona apontando para fora da pasta controllers e entrando em views
    header("Location: ../views/formlogin.php?mensagem=Acesso negado. Faça login primeiro.");
    exit();
}

function verificarAcessoBibliotecario()
{
    if (!isset($_SESSION["tipoUsuario"]) || $_SESSION["tipoUsuario"] !== "bibliotecario") {
        header("Location: ../views/principal.php?erro=apenas_bibliotecarios");
        exit();
    }
}
?>
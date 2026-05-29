<?php
// ARQUIVO: controllers/logout.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_destroy();
header("Location: ../views/formlogin.php?mensagem=Você saiu do sistema.");
exit();
?>
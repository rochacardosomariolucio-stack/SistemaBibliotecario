<?php
// ARQUIVO: controllers/controladorB.php
include_once("validar.php");

// Garante que o PHP encontre o model sem quebrar caminhos
include_once(__DIR__ . "/../models/pml.php");

$op = $_GET["operacao"] ?? "";

if ($op == "incluirLivro") {
    $t  = $_GET["txtTitulo"] ?? "";
    $a  = $_GET["txtAutor"] ?? "";
    $i  = $_GET["txtISBN"] ?? "";
    $an = $_GET["txtAno"] ?? "";
    $q  = $_GET["txtQtde"] ?? "";

    if (!empty($t)) {
        
        $res = incluirLivro($t, $a, $i, $an, $q);

        if ($res == "sucesso") {
            header("Location: ../views/pesq_livros.php?mensagem=" . urlencode("Livro cadastrado com sucesso!"));
            exit();
        } else {
            header("Location: ../views/formlivros.php?mensagem=" . urlencode("Erro ao cadastrar."));
            exit();
        }
    }
}

if ($op == "registrarEmprestimo") {
    $idLivro = $_GET["idLivro"] ?? "";
    $idUser = $_SESSION["idUsuario"] ?? "";

    $res = registrarEmprestimo($idUser, $idLivro);

    if ($res == "sucesso") {
        header("Location: ../views/me.php?mensagem=" . urlencode("Empréstimo realizado com sucesso!"));
    } else {
        header("Location: ../views/pesq_livros.php?mensagem=" . urlencode("Erro: " . $res));
    }
    exit();
}
?>
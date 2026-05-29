<?php
// ARQUIVO: controllers/cb.php ou controlador_biblioteca.php
include_once("validar.php");
include_once("../models/pml.php");

$op = $_GET["operacao"] ?? "";

if ($op == "registrarEmprestimo") {
    $idLivro = $_GET["idLivro"] ?? "";
    $idUser = $_SESSION["idUsuario"] ?? "";

    if ($idLivro != "" && $idUser != "") {
        $res = registrarEmprestimo($idUser, $idLivro);

        if ($res == "sucesso") {
            header("Location: ../views/pesq_livros.php?mensagem=Empréstimo realizado com sucesso!");
        } else {
            header("Location: ../views/pesq_livros.php?mensagem=Erro: " . $res);
        }
    } else {
        header("Location: ../views/pesq_livros.php?mensagem=Dados insuficientes para empréstimo.");
    }
    exit();
}

if ($op == "cadastrarLivro") {
    $t = $_POST["titulo"] ?? "";
    $a = $_POST["autor"] ?? "";
    $i = $_POST["isbn"] ?? "";
    $an = $_POST["ano"] ?? "";
    $q = $_POST["quantidade"] ?? "";

    $res = incluirLivro($t, $a, $i, $an, $q);

    if ($res == "sucesso") {
        header("Location: ../views/formlivros.php?mensagem=Livro cadastrado com sucesso!");
    } else {
        header("Location: ../views/formlivros.php?mensagem=Erro ao cadastrar.");
    }
    exit();
}
?>
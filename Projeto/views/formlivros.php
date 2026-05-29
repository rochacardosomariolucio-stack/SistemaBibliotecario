<?php
// ARQUIVO: views/formlivros.php
include_once("../controllers/validar.php"); // Entra na pasta controllers para validar

// Se não for bibliotecário, tchau!
if ($_SESSION["tipoUsuario"] !== "bibliotecario") {
    header("Location: principal.php?erro=sem_permissao");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Livros - Biblioteca</title>
</head>
<body>
    <h1>📖 Cadastrar Novo Livro</h1>
    <hr>

    <?php
    // Exibe mensagens de sucesso ou erro vindas do controlador
    if (isset($_GET["mensagem"])) {
        echo "<p style='color: blue;'><b>" . htmlspecialchars($_GET["mensagem"]) . "</b></p>";
    }
    ?>

    <form action="../controllers/controladorB.php" method="GET">
        <input type="hidden" name="operacao" value="incluirLivro">

        <label>Título do Livro:</label><br>
        <input type="text" name="txtTitulo" required><br><br>

        <label>Autor:</label><br>
        <input type="text" name="txtAutor" required><br><br>

        <label>ISBN:</label><br>
        <input type="text" name="txtISBN" required><br><br>

        <label>Ano de Publicação:</label><br>
        <input type="number" name="txtAno" required><br><br>

        <label>Quantidade Disponível:</label><br>
        <input type="number" name="txtQtde" value="1" required><br><br>

        <input type="submit" value="Cadastrar Livro">
        <input type="reset" value="Limpar">
    </form>

    <br>
    <a href="principal.php">Voltar ao Menu</a> |
    <a href="pesq_livros.php">Pesquisar Livros</a>
</body>
</html>
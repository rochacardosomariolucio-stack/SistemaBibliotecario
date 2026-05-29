<?php
include_once("../controllers/validar.php"); 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Menu Principal - Biblioteca</title>
</head>
<body>
    <h1>📚 Biblioteca do Mario</h1>
    <hr>

    <h3>Olá, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>! Escolha uma opção:</h3>

    <a href="formlivros.php">➡️ Cadastrar Livros</a><br><br>
    <a href="pesq_livros.php">➡️ Pesquisar Livros</a><br><br>
    <a href="me.php">➡️ Meus Empréstimos</a><br><br>
    <a href="relatorio.php">➡️ Relatórios</a><br><br>

    <hr>
    <a href="../controllers/logout.php" style="color: red; font-weight: bold;">❌ Sair do Sistema</a>
</body>
</html>
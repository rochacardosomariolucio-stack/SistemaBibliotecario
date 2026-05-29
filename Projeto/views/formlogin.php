<html>
<?php
include_once("../models/pml.php"); 
?>
<head>
    <meta charset="UTF-8">
    <title>Login - Biblioteca do Mario</title>
</head>

<body>
    <h1>Biblioteca 📖</h1>
    <?php
    if (isset($_GET["mensagem"])) {
        echo "<p style='color:red;'>" . htmlspecialchars($_GET["mensagem"]) . "</p>";
    }
    ?>
    <form action="../controllers/login.php" method="POST">
        <label>Usuário:</label><br>
        <input type="text" name="usuario" required><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>

        <input type="submit" value="Entrar">
    </form>
</body>

</html>
<?php
// Define caminhos corretos a partir da raiz
include_once("config/persistencia.php");
include_once("models/pml.php");
include_once("controllers/validar.php"); // Garante que a sessão está ativa para o teste

echo "<h1>Teste do Sistema da Biblioteca</h1>";

$res = incluirLivro("O Hobbit", "J.R.R. Tolkien", "12345", 1937, 10);

if ($res == "sucesso") {
    echo "<p style='color: green;'>✅ Sucesso! O livro foi salvo no banco mario01.</p>";
} else {
    echo "<p style='color: red;'>❌ Erro: " . $res . "</p>";
}

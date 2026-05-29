<?php
// ARQUIVO: views/relatorio.php
include_once(__DIR__ . "/../controllers/validar.php"); // Segurança da Sessão
include_once(__DIR__ . "/../config/persistencia.php"); // Conexão com o banco (Resolve o erro do Call to undefined function)
include_once(__DIR__ . "/../models/pml.php");          // Funções de contagem do acervo
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relatório do Acervo</title>
    <style>
        .box {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 10px;
            background-color: #f9f9f9;
            border-radius: 5px;
            width: 300px;
        }
    </style>
</head>
<body>
    <h2>📊 Relatório Geral do Sistema</h2>
    <hr>

    <div class="box">
        <h3>📚 Total de Livros no Acervo:</h3>
        <p style="font-size: 20px; font-weight: bold; color: blue;">
            <?php echo totalLivrosAcervo(); ?> Livros
        </p>
    </div>

    <div class="box">
        <h3>🤝 Empréstimos Realizados:</h3>
        <p style="font-size: 20px; font-weight: bold; color: green;">
            <?php echo totalEmprestimosRealizados(); ?> Empréstimos ativos
        </p>
    </div>

    <br>
    <a href="principal.php">Voltar ao Menu</a>
</body>
</html>
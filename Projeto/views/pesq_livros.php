<?php
include_once("../controllers/validar.php");
include_once("../models/pml.php");          
?>
<html>

<head>
    <meta charset="UTF-8">
    <title>Pesquisar Livros</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        .btn-emp {
            background: green;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <h2>🔍 Pesquisar Livros</h2>
    <hr>

    <?php
    if (isset($_GET["mensagem"])) {
        echo "<p style='color:blue;'><b>" . htmlspecialchars($_GET["mensagem"]) . "</b></p>";
    }
    ?>

    <form action="pesq_livros.php" method="GET">
        <select name="tipo">
            <option value="titulo">Título</option>
            <option value="autor">Autor</option>
        </select>
        <input type="text" name="valor" placeholder="Digite aqui..." required>
        <input type="submit" value="Pesquisar">
    </form>

    <?php
    if (isset($_GET["valor"])) {
        $tipo = $_GET["tipo"];
        $valor = $_GET["valor"];

        $resultado = pesquisarLivros($tipo, $valor);
        $total = ($resultado) ? mysqli_num_rows($resultado) : 0;

        echo "<h3>$total livro(s) encontrado(s):</h3>";

        if ($total > 0) {
            echo "<table>";
            echo "<tr><th>Título</th><th>Autor</th><th>Ano</th><th>Disponível</th><th>Ação</th></tr>";

            while ($linha = obterLinha($resultado)) {
                $id = $linha['idLivro'];
                $qtde = $linha['qtdeDisponivel'];

                echo "<tr>";
                echo "<td>" . htmlspecialchars($linha['titulo']) . "</td>";
                echo "<td>" . htmlspecialchars($linha['autor']) . "</td>";
                echo "<td>" . htmlspecialchars($linha['anoPublicacao']) . "</td>";
                echo "<td>" . $qtde . "</td>";
                echo "<td>";

                if ($qtde > 0) {
                    
                    echo "<a href='../controllers/controladorB.php?operacao=registrarEmprestimo&idLivro=$id' class='btn-emp'>✅ Emprestar</a>";
                } else {
                    echo "<span style='color: red;'>Indisponível</span>";
                }

                echo "</td>";
                echo "</tr>";
            } // Fim do While

            echo "</table>";
        } else {
            echo "<p>Nenhum livro encontrado para essa busca.</p>";
        }
    } // Fim do If valor
    ?>
    <br>
    <a href="principal.php">Voltar ao Menu</a>
</body>

</html>
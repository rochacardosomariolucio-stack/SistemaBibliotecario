<?php
// ARQUIVO: views/me.php
include_once(__DIR__ . "/../controllers/validar.php"); // Segurança da Sessão
include_once(__DIR__ . "/../config/persistencia.php"); // Estrutura bruta do banco
include_once(__DIR__ . "/../models/pml.php");          // Funções de busca

$idUser = $_SESSION["idUsuario"] ?? 0;
$nomeUser = $_SESSION["usuario"] ?? "Usuário"; 
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Meus Empréstimos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .voltar {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: blue;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <a href="principal.php" class="voltar">← Voltar ao Menu</a>

    <h2>📚 Meus Empréstimos</h2>
    <h3>Listagem de: <?php echo htmlspecialchars($nomeUser); ?></h3>

    <?php
    if (function_exists('buscarEmprestimosUsuario')) {
        
        $resultado = buscarEmprestimosUsuario($idUser);

        if ($resultado && obterNumLinhas($resultado) > 0) {
            echo "<table>";
            echo "<thead><tr><th>Título do Livro</th><th>Data do Empréstimo</th></tr></thead>";
            echo "<tbody>";

            while ($linha = obterLinha($resultado)) {
                $data = date('d/m/Y H:i', strtotime($linha['dataEmprestimo']));
                
                echo "<tr>
                        <td>" . htmlspecialchars($linha['titulo']) . "</td>
                        <td>" . $data . "</td>
                      </tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<p style='color: red; font-weight: bold;'>Você ainda não possui livros emprestados.</p>";
        }
    } else {
        echo "<p style='color: orange;'>Erro: A função de busca não foi encontrada no pml.php.</p>";
    }
    ?>
</body>

</html>
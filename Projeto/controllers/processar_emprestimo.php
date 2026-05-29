<?php
function registrarEmprestimo($idUsuario, $idLivro) {
    conectarBanco();

    // 1. Busca se o livro existe e tem estoque
    $sqlLivro = "SELECT qtdeDisponivel FROM livros WHERE idLivro = ?";
    $resLivro = consultarSQL($sqlLivro, "i", [$idLivro]);
    $livro = obterLinha($resLivro);

    if ($livro && $livro['qtdeDisponivel'] > 0) {
        
        $hoje = date('Y-m-d H:i:s'); 
        
        // Calcula o prazo de devolução (15 dias para frente)
        $prazo = date('Y-m-d', strtotime('+15 days')); 

        // 2. Insere o registro na tabela de empréstimos
        $sqlEmp = "INSERT INTO emprestimos (idUsuario, idLivro, dataEmprestimo, prazoDevolucao) VALUES (?, ?, ?, ?)";
        executarSQL($sqlEmp, "iiss", [$idUsuario, $idLivro, $hoje, $prazo]);

        // 3. Retira 1 da quantidade disponível do livro no estoque
        $novaQtde = $livro['qtdeDisponivel'] - 1;
        $sqlAtu = "UPDATE livros SET qtdeDisponivel = ? WHERE idLivro = ?";
        executarSQL($sqlAtu, "ii", [$novaQtde, $idLivro]);

        return "sucesso";
    } else {
        return "Livro indisponível no estoque.";
    }
}
?>
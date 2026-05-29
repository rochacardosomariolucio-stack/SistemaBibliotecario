<?php
// ARQUIVO: models/pml.php

// Garante que o PHP use o fuso horário correto do Brasil para tudo
date_default_timezone_set('America/Sao_Paulo');

// Garante a inclusão da estrutura do banco usando caminho absoluto
include_once(__DIR__ . "/../config/persistencia.php");

function conectarBanco() {
    // Abre a conexão usando a senha 'root' do seu ambiente XAMPP
    conectarSGBD('localhost', 'root', 'root', 'mario01');
}

// 🔴 GARANTIDA: Função exata que o controladorB chama para cadastrar os livros
function incluirLivro($titulo, $autor, $isbn, $ano, $quantidade) {
    conectarBanco();
    $sql = "INSERT INTO livros (titulo, autor, isbn, anoPublicacao, qtdeDisponivel) VALUES (?, ?, ?, ?, ?)";
    
    // Executa o SQL passando os tipos correspondentes (s = string, i = inteiro)
    executarSQL($sql, "ssssi", [$titulo, $autor, $isbn, $ano, $quantidade]);
    return "sucesso";
}

function pesquisarLivros($tipo, $valor) {
    conectarBanco();
    $sql = "SELECT * FROM livros WHERE $tipo LIKE ?";
    $resultado = consultarSQL($sql, "s", ["%$valor%"]);
    return $resultado;
}

function buscarEmprestimosUsuario($idUsuario) {
    conectarBanco();
    $sql = "SELECT e.*, l.titulo 
            FROM emprestimos e 
            INNER JOIN livros l ON e.idLivro = l.idLivro 
            WHERE e.idUsuario = ?";
    $resultado = consultarSQL($sql, "i", [$idUsuario]);
    return $resultado;
}

function registrarEmprestimo($idUsuario, $idLivro) {
    conectarBanco();

    // 1. Busca se o livro existe e tem estoque
    $sqlLivro = "SELECT qtdeDisponivel FROM livros WHERE idLivro = ?";
    $resLivro = consultarSQL($sqlLivro, "i", [$idLivro]);
    $livro = obterLinha($resLivro);

    if ($livro && $livro['qtdeDisponivel'] > 0) {
        
        // Salva a Data E a Hora atualizada no fuso horário certo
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

function totalLivrosAcervo() {
    conectarBanco();
    $sql = "SELECT SUM(qtdeDisponivel) as total FROM livros";
    $resultado = consultarSQL($sql);
    $linha = obterLinha($resultado);
    return $linha['total'] ?? 0;
}

function totalEmprestimosRealizados() {
    conectarBanco();
    $sql = "SELECT COUNT(*) as total FROM emprestimos";
    $resultado = consultarSQL($sql);
    $linha = obterLinha($resultado);
    return $linha['total'] ?? 0;
}
?>
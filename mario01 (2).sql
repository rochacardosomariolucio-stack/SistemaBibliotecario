-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 29/05/2026 às 14:53
-- Versão do servidor: 8.0.40
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `mario01`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `emprestimos`
--

CREATE TABLE `emprestimos` (
  `idEmprestimo` int NOT NULL,
  `idUsuario` int NOT NULL,
  `idLivro` int NOT NULL,
  `dataEmprestimo` datetime NOT NULL,
  `dataDevolucao` date DEFAULT NULL,
  `devolvido` tinyint(1) DEFAULT '0',
  `prazoDevolucao` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `emprestimos`
--

INSERT INTO `emprestimos` (`idEmprestimo`, `idUsuario`, `idLivro`, `dataEmprestimo`, `dataDevolucao`, `devolvido`, `prazoDevolucao`) VALUES
(1, 1, 1, '2026-04-29 00:00:00', NULL, 0, NULL),
(2, 1, 1, '2026-04-29 00:00:00', NULL, 0, NULL),
(3, 1, 15, '2026-04-29 00:00:00', NULL, 0, '2026-05-14'),
(4, 1, 1, '2026-05-28 00:00:00', NULL, 0, '2026-06-12'),
(5, 1, 1, '2026-05-28 00:00:00', NULL, 0, '2026-06-12'),
(6, 1, 15, '2026-05-28 00:00:00', NULL, 0, '2026-06-12'),
(7, 1, 16, '2026-05-29 00:00:00', NULL, 0, '2026-06-13'),
(8, 1, 3, '2026-05-29 09:51:28', NULL, 0, '2026-06-13');

-- --------------------------------------------------------

--
-- Estrutura para tabela `livros`
--

CREATE TABLE `livros` (
  `idLivro` int NOT NULL,
  `titulo` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `autor` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `isbn` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `anoPublicacao` year DEFAULT NULL,
  `qtdeDisponivel` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `livros`
--

INSERT INTO `livros` (`idLivro`, `titulo`, `autor`, `isbn`, `anoPublicacao`, `qtdeDisponivel`) VALUES
(1, 'Harry Potter', 'J.K. Rowling', '12345678910', '2001', 6),
(2, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(3, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 9),
(4, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(5, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(6, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(7, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(8, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(9, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(10, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(11, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(12, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(13, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(14, 'O Hobbit', 'J.R.R. Tolkien', '12345', '1937', 10),
(15, 'Harry Potter', 'J.K. Rowling', '12345678910', '2002', 19),
(16, '1984', 'George Orwell', '9788535914849', '1949', 4),
(17, 'O Hobbit', 'J.R.R. Tolkien', '9788595086357', '1937', 15);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `idUsuario` int NOT NULL,
  `nome` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `login` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `senha` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `tipo` enum('bibliotecario','leitor') COLLATE utf8mb4_general_ci DEFAULT 'leitor'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`idUsuario`, `nome`, `login`, `senha`, `tipo`) VALUES
(1, 'admin', 'mario', '123', 'bibliotecario');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `emprestimos`
--
ALTER TABLE `emprestimos`
  ADD PRIMARY KEY (`idEmprestimo`),
  ADD KEY `idUsuario` (`idUsuario`),
  ADD KEY `idLivro` (`idLivro`);

--
-- Índices de tabela `livros`
--
ALTER TABLE `livros`
  ADD PRIMARY KEY (`idLivro`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`idUsuario`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `emprestimos`
--
ALTER TABLE `emprestimos`
  MODIFY `idEmprestimo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `livros`
--
ALTER TABLE `livros`
  MODIFY `idLivro` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `idUsuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `emprestimos`
--
ALTER TABLE `emprestimos`
  ADD CONSTRAINT `emprestimos_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`),
  ADD CONSTRAINT `emprestimos_ibfk_2` FOREIGN KEY (`idLivro`) REFERENCES `livros` (`idLivro`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

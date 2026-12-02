-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Tempo de geração: 02/12/2026 às 20:08
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12
CREATE database biblioteca;
use biblioteca;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `biblioteca`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `admin`
--

INSERT INTO `admin` (`id`, `email`, `senha`) VALUES
(1, 'admin@biblioteca.com', '123456');

-- --------------------------------------------------------

--
-- Estrutura para tabela `emprestimos`
--

CREATE TABLE `emprestimos` (
  `id` int(11) NOT NULL,
  `livro_id` int(11) NOT NULL,
  `nome_mutuario` varchar(100) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `cpf` varchar(20) NOT NULL,
  `data_retirada` date NOT NULL,
  `data_devolucao` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `emprestimos`
--

INSERT INTO `emprestimos` (`id`, `livro_id`, `nome_mutuario`, `telefone`, `cpf`, `data_retirada`, `data_devolucao`) VALUES
(9, 30, 'Paulo Ricardo Rodrigues', '22991460522', '102154789560', '2026-12-02', '2026-12-09'),
(10, 24, 'Mariana Nunes', '2299785488', '452364558952', '2026-12-01', '2026-12-08');

-- --------------------------------------------------------

--
-- Estrutura para tabela `livros`
--

CREATE TABLE `livros` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `autor` varchar(150) NOT NULL,
  `genero` varchar(50) NOT NULL,
  `classificacao` varchar(20) NOT NULL,
  `editora` varchar(50) NOT NULL,
  `capa` varchar(50) NOT NULL,
  `emprestado` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `livros`
--

INSERT INTO `livros` (`id`, `titulo`, `autor`, `genero`, `classificacao`, `editora`, `capa`, `emprestado`) VALUES
(19, 'Táticas do amor', 'Sarah Adams', 'Romance', '14 anos', 'Intrínseca', 'capas/capa_6b105558e1666.jpg', 0),
(20, 'o estrangeiro', 'albert camus', 'Romance', '16 anos', 'Editora Record', 'capas/capa_6b10565e7b4d9.jpg', 0),
(21, '1984', 'George Orwel', 'Ficção Científica', '16 anos', 'dominio publico', 'capas/capa_6b10575a71f23.jpg', 0),
(22, 'O grande Gatsby', 'F. Scott Fitzgerald', 'Romance', '14 anos', 'Penquin Companhia', 'capas/capa_6b10588d0cd66.jpg', 0),
(23, 'Divinos rivais', 'Rebecca Ross', 'Fantasia', '14 anos', 'Alt', 'capas/capa_6b10595b0310f.jpg', 0),
(24, 'O Príncipe Cruel', 'Holly Black', 'Fantasia', '14 anos', 'Galera Record', 'capas/capa_6b1059d55c269.jpg', 1),
(25, 'Se pudesse contar as estrelas', 'Becca Mackenzie', 'Fantasia', '16 anos', 'Thomas Nelson Brasil', 'capas/capa_6b105af7a4523.jpg', 0),
(26, 'Interestelar', 'Greg Keyes', 'Ficção Científica', '12 anos', 'Gryphus Geek', 'capas/capa_6b105c0b20022.jpg', 0),
(27, 'Os clãs da lua', 'Sara Gusella', 'Ficção Científica', '14 anos', 'Thomas Nelson Brasil', 'capas/capa_6b105c84de818.jpg', 0),
(28, 'Assassinato no Expresso do Oriente', 'Agatha Christie', 'Suspense', '12 anos', 'HarperCollins Brasil', 'capas/capa_6b105d57d3330.jpg', 0),
(30, 'A Paciente Silenciosa', 'Alex Michaelides', 'Suspense', '16 anos', 'Record', 'capas/capa_6b105ef91f672.jpg', 1),
(31, 'A Sangue Frio', 'Truman Capote', 'Não Ficção', '18 anos', 'Companhia das Letras', 'capas/capa_6b105ffe61e74.jpg', 0),
(32, 'Surpreendido pela Alegria', 'C. S. Lewis', 'Não Ficção', '14 anos', 'Thomas Nelson Brasil', 'capas/capa_6b1060522da3c.jpg', 0),
(33, 'Arco-Íris Sobre o Inferno', 'Tsuneyuki Mohri', 'Não Ficção', '14 anos', 'Casa Publicadora Brasileira (CPB)', 'capas/capa_6b1060fcf24fa.jpg', 0),
(34, 'O Hobbit', 'J. R. R. Tolkien', 'Fantasia', '12 anos', 'HarperCollins Brasil', 'capas/capa_6b10615f6a19c.jpg', 0),
(35, 'O Senhor dos Anéis', 'J. R. R. Tolkien', 'Fantasia', '10 anos', 'HarperCollins Brasil', 'capas/capa_6b1061fc428bf.jpg', 0),
(36, 'O Leão, a Feiticeira e o Guarda-Roupa', 'C. S. Lewis', 'Fantasia', '10 anos', 'HarperCollins Brasil', 'capas/capa_6b1062705d677.jpg', 0),
(37, 'Orgulho e Preconceito', 'Jane Austen', 'Romance', '12 anos', 'Martin Claret', 'capas/capa_6b1062ed794b8.jpg', 0),
(38, 'Seu lugar não é aqui', 'Arlene Diniz', 'Romance', '12 anos', 'Mundo Cristão', 'capas/capa_6b1063ad94c2c.jpg', 0),
(39, 'Manual de Assassinato para Boas Garotas', 'Holly Jackson', 'Suspense', '16 anos', 'Intrínseca', 'capas/capa_6b1066104279c.jpg', 0);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `emprestimos`
--
ALTER TABLE `emprestimos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `livros`
--
ALTER TABLE `livros`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `emprestimos`
--
ALTER TABLE `emprestimos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `livros`
--
ALTER TABLE `livros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

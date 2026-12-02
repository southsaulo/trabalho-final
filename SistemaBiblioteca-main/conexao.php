<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$servidor = "127.0.0.1";
$usuario = "root";
$senhaServidor = "";
$porta = 3307;


$conexaoServidor = new mysqli($servidor, $usuario, $senhaServidor, "", $porta);

if ($conexaoServidor->connect_error) {
    http_response_code(500);
    exit('Não foi possível conectar ao servidor MySQL. Confira se o XAMPP está ligado na porta 3307.');
}


$conexaoServidor->query("CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$conexaoServidor->close();


$conexao = new mysqli($servidor, $usuario, $senhaServidor, 'biblioteca', $porta);

if ($conexao->connect_error) {
    http_response_code(500);
    exit('Não foi possível conectar ao banco biblioteca.');
}

$conexao->set_charset('utf8mb4');

function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function flash($texto, $tipo = 'ok')
{
    $_SESSION['flash'] = ['texto' => $texto, 'tipo' => $tipo];
}

function consumirFlash()
{
    if (empty($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function formatarData($iso)
{
    $data = DateTime::createFromFormat('Y-m-d', (string) $iso);
    return $data ? $data->format('d/m/Y') : (string) $iso;
}

function senhaConfere($informada, $armazenada)
{
    if (str_starts_with($armazenada, '$2y$') || str_starts_with($armazenada, '$argon2')) {
        return password_verify($informada, $armazenada);
    }

    return hash_equals($armazenada, $informada);
}

function inicializarBanco(mysqli $conexao)
{
    // Cria a tabela admin caso ela não exista
    $conexao->query("CREATE TABLE IF NOT EXISTS admin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        senha VARCHAR(255) NOT NULL
    )");

    // Cria a tabela livros caso ela não exista
    $conexao->query("CREATE TABLE IF NOT EXISTS livros (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titulo VARCHAR(255) NOT NULL,
        autor VARCHAR(255) NOT NULL,
        genero VARCHAR(100) NOT NULL,
        classificacao VARCHAR(50) NOT NULL,
        editora VARCHAR(150) NOT NULL,
        capa TEXT,
        emprestado TINYINT DEFAULT 0
    )");

    // Cria a tabela emprestimos caso ela não exista
    $conexao->query("CREATE TABLE IF NOT EXISTS emprestimos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        livro_id INT NOT NULL,
        nome_mutuario VARCHAR(255) NOT NULL,
        telefone VARCHAR(50) NOT NULL,
        cpf VARCHAR(20) NOT NULL,
        data_retirada DATE NOT NULL,
        data_devolucao DATE NOT NULL
    )");

    $admins = $conexao->query('SELECT COUNT(*) AS total FROM admin')->fetch_assoc();
    if ((int) $admins['total'] === 0) {
        $email = 'admin@biblioteca.com';
        $senha = '123456';
        $stmt = $conexao->prepare('INSERT INTO admin (email, senha) VALUES (?, ?)');
        $stmt->bind_param('ss', $email, $senha);
        $stmt->execute();
        $stmt->close();
    }

    $livros = $conexao->query('SELECT COUNT(*) AS total FROM livros')->fetch_assoc();
    if ((int) $livros['total'] > 0) {
        return;
    }

    $iniciais = [
       
    ];

    $stmtLivro = $conexao->prepare(
        'INSERT INTO livros (titulo, autor, genero, classificacao, editora, capa, emprestado) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmtEmprestimo = $conexao->prepare(
        'INSERT INTO emprestimos (livro_id, nome_mutuario, telefone, cpf, data_retirada, data_devolucao) VALUES (?, ?, ?, ?, ?, ?)'
    );

    foreach ($iniciais as $item) {
        [$titulo, $autor, $genero, $classificacao, $editora, $emprestimo] = $item;
        $capa = '';
        $emprestado = $emprestimo ? 1 : 0;
        $stmtLivro->bind_param('ssssssi', $titulo, $autor, $genero, $classificacao, $editora, $capa, $emprestado);
        $stmtLivro->execute();
        $livroId = $conexao->insert_id;

        if ($emprestimo) {
            [$nome, $telefone, $cpf, $retirada, $devolucao] = $emprestimo;
            $stmtEmprestimo->bind_param('isssss', $livroId, $nome, $telefone, $cpf, $retirada, $devolucao);
            $stmtEmprestimo->execute();
        }
    }

    $stmtLivro->close();
    $stmtEmprestimo->close();
}

inicializarBanco($conexao);
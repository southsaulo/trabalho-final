<?php

require_once __DIR__ . '/auth.php';

$rotulosGenero = [
    'romance' => 'Romance',
    'fantasia' => 'Fantasia',
    'ficcao-cientifica' => 'Ficção Científica',
    'suspense' => 'Suspense',
    'nao-ficcao' => 'Não Ficção',
];

$rotulosClassificacao = [
    'livre' => 'Livre',
    '10' => '10 anos',
    '12' => '12 anos',
    '14' => '14 anos',
    '16' => '16 anos',
    '18' => '18 anos',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $editora = trim($_POST['editora'] ?? '');
    $genero = $_POST['genero'] ?? '';
    $classificacao = $_POST['classificacao'] ?? '';
    $arquivo = $_FILES['capa'] ?? null;

    if (
        $titulo === '' || $autor === '' || $editora === ''
        || !isset($rotulosGenero[$genero])
        || !isset($rotulosClassificacao[$classificacao])
        || !$arquivo || ($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
    ) {
        flash('Preencha todos os campos para cadastrar o livro.', 'erro');
        header('Location: telaCadastrarLivro.php');
        exit;
    }

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        flash('Não foi possível enviar a imagem da capa.', 'erro');
        header('Location: telaCadastrarLivro.php');
        exit;
    }

    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($extensao, $permitidas, true)) {
        flash('A capa precisa ser uma imagem JPG, PNG, GIF ou WEBP.', 'erro');
        header('Location: telaCadastrarLivro.php');
        exit;
    }

    $pasta = __DIR__ . '/capas';
    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }

    $capa = 'capas/' . uniqid('capa_', false) . '.' . $extensao;
    if (!move_uploaded_file($arquivo['tmp_name'], __DIR__ . '/' . $capa)) {
        flash('Não foi possível salvar a imagem da capa.', 'erro');
        header('Location: telaCadastrarLivro.php');
        exit;
    }

    $generoTexto = $rotulosGenero[$genero];
    $classificacaoTexto = $rotulosClassificacao[$classificacao];
    $emprestado = 0;

    $stmt = $conexao->prepare(
        'INSERT INTO livros (titulo, autor, genero, classificacao, editora, capa, emprestado) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssssssi', $titulo, $autor, $generoTexto, $classificacaoTexto, $editora, $capa, $emprestado);
    $stmt->execute();
    $stmt->close();

    flash('O livro foi cadastrado com sucesso.');
    header('Location: telaPrincipal.php');
    exit;
}

$paginaAtual = 'cadastro';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biblioteca - Cadastrar Livros</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: system-ui, -apple-system, sans-serif;
    }

    body {
      background-color: rgb(255, 248, 239);
      color: #4a6A4A;
    }

    header {
      background-color: #4a6A4A;
      border-bottom: 2px solid #e5e7eb;
      padding: 0 40px;
      height: 80px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 26px;
      font-weight: bold;
      color: rgb(255, 248, 239);
    }

    nav {
      display: flex;
      gap: 32px;
    }

    nav a {
      text-decoration: none;
      color: #d0d8d0;
      font-size: 18px;
      font-weight: 500;
    }

    nav a.ativo {
      color: rgb(255, 248, 239);
      font-weight: bold;
    }

    nav a:hover {
      color: rgb(255, 248, 239);
    }

    main {
      max-width: 750px;
      margin: 40px auto;
      padding: 0 24px;
    }

    .titulo-secao {
      font-size: 32px;
      font-weight: bold;
      margin-bottom: 24px;
      color: #4a6A4A;
    }

    .cartao-formulario {
      background-color: #ffffff;
      border: 2px solid #e5e7eb;
      border-radius: 12px;
      padding: 36px;
      display: flex;
      flex-direction: column;
      gap: 22px;
    }

    .campo {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .campo label {
      font-size: 17px;
      font-weight: 600;
      color: #1f2937;
    }

    .campo input[type="text"],
    .campo select {
      width: 100%;
      padding: 14px 16px;
      font-size: 17px;
      color: #1f2937;
      background-color: #ffffff;
      border: 2px solid #d1d5db;
      border-radius: 8px;
      outline: none;
    }

    .campo input[type="text"]:focus,
    .campo select:focus {
      border-color: #4a6A4A;
    }

    .campo input[type="file"] {
      width: 100%;
      padding: 14px;
      font-size: 16px;
      color: #4b5563;
      background-color: #f9fafb;
      border: 2px dashed #9ca3af;
      border-radius: 8px;
      cursor: pointer;
    }

    .linha-dupla {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    @media (max-width: 600px) {
      .linha-dupla {
        grid-template-columns: 1fr;
      }
    }

    .btn-salvar {
      margin-top: 8px;
      background-color: #4a6A4A;
      color: #ffffff;
      border: none;
      padding: 16px;
      font-size: 18px;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
    }

    .btn-salvar:hover {
      background-color: #3b533b;
    }
  </style>
</head>

<body>
  <?php require __DIR__ . '/menu.php'; ?>

  <main>
    <h1 class="titulo-secao">Cadastrar Livro</h1>
    <?php require __DIR__ . '/aviso.php'; ?>

    <form class="cartao-formulario" id="form-cadastro" method="post" action="telaCadastrarLivro.php" enctype="multipart/form-data">
      <div class="campo">
        <label for="capa">Imagem da Capa</label>
        <input type="file" id="capa" name="capa" accept="image/*" required>
      </div>

      <div class="campo">
        <label for="titulo">Título do Livro</label>
        <input type="text" id="titulo" name="titulo" maxlength="100" placeholder="Digite o título do livro" required>
      </div>

      <div class="campo">
        <label for="autor">Nome do Autor</label>
        <input type="text" id="autor" name="autor" maxlength="150" placeholder="Digite o nome do autor" required>
      </div>

      <div class="campo">
        <label for="editora">Editora</label>
        <input type="text" id="editora" name="editora" maxlength="50" placeholder="Digite o nome da editora" required>
      </div>

      <div class="linha-dupla">
        <div class="campo">
          <label for="genero">Gênero</label>
          <select id="genero" name="genero" required>
            <option value="" disabled selected>Selecione um gênero</option>
            <option value="romance">Romance</option>
            <option value="fantasia">Fantasia</option>
            <option value="ficcao-cientifica">Ficção Científica</option>
            <option value="suspense">Suspense</option>
            <option value="nao-ficcao">Não Ficção</option>
          </select>
        </div>

        <div class="campo">
          <label for="classificacao">Classificação Indicativa</label>
          <select id="classificacao" name="classificacao" required>
            <option value="" disabled selected>Selecione a classificação</option>
            <option value="livre">Livre (L)</option>
            <option value="10">10 anos</option>
            <option value="12">12 anos</option>
            <option value="14">14 anos</option>
            <option value="16">16 anos</option>
            <option value="18">18 anos</option>
          </select>
        </div>
      </div>

      <button type="submit" class="btn-salvar">Cadastrar Livro</button>
    </form>
  </main>

  <script src="biblioteca.js"></script>
</body>

</html>

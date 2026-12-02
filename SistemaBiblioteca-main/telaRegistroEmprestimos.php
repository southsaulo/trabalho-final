<?php

require_once __DIR__ . '/auth.php';

$id = (int) ($_POST['livro_id'] ?? $_GET['id'] ?? 0);
$stmt = $conexao->prepare('SELECT id, titulo, autor, editora, emprestado FROM livros WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$livro = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $retirada = $_POST['retirada'] ?? '';
    $devolucao = $_POST['devolucao'] ?? '';

    if (!$livro || (int) $livro['emprestado'] === 1) {
        flash('Selecione um livro disponível na tela principal.', 'erro');
        header('Location: telaPrincipal.php');
        exit;
    }

    $dataRetirada = DateTime::createFromFormat('Y-m-d', $retirada);
    $dataDevolucao = DateTime::createFromFormat('Y-m-d', $devolucao);
    $datasValidas = $dataRetirada && $dataDevolucao
        && $dataRetirada->format('Y-m-d') === $retirada
        && $dataDevolucao->format('Y-m-d') === $devolucao;

    if ($nome === '' || $telefone === '' || $cpf === '' || !$datasValidas) {
        flash('Os campos precisam estar preenchidos.', 'erro');
        header('Location: telaRegistroEmprestimos.php?id=' . $id);
        exit;
    }

    if ($dataDevolucao < $dataRetirada) {
        flash('A data de devolução não pode ser anterior à retirada.', 'erro');
        header('Location: telaRegistroEmprestimos.php?id=' . $id);
        exit;
    }

    $conexao->begin_transaction();

    $stmt = $conexao->prepare('UPDATE livros SET emprestado = 1 WHERE id = ? AND emprestado = 0');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $reservou = $stmt->affected_rows > 0;
    $stmt->close();

    if ($reservou) {
        $stmt = $conexao->prepare(
            'INSERT INTO emprestimos (livro_id, nome_mutuario, telefone, cpf, data_retirada, data_devolucao) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('isssss', $id, $nome, $telefone, $cpf, $retirada, $devolucao);
        $stmt->execute();
        $stmt->close();
        $conexao->commit();
        flash('Os dados foram salvos.');
        header('Location: telaEmprestimos.php');
        exit;
    }

    $conexao->rollback();
    flash('Este livro já foi emprestado.', 'erro');
    header('Location: telaPrincipal.php');
    exit;
}

$paginaAtual = '';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biblioteca - Registrar Empréstimo</title>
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
      max-width: 800px;
      margin: 40px auto;
      padding: 0 24px;
    }

    .voltar {
      display: inline-block;
      margin-bottom: 20px;
      text-decoration: none;
      color: #4a6A4A;
      font-weight: 600;
      font-size: 16px;
    }

    .voltar:hover {
      text-decoration: underline;
    }

    .titulo-secao {
      font-size: 32px;
      font-weight: bold;
      margin-bottom: 24px;
      color: #4a6A4A;
    }

    .cartao-registro {
      background-color: #ffffff;
      border: 2px solid #e5e7eb;
      border-radius: 12px;
      padding: 36px;
      display: flex;
      flex-direction: column;
      gap: 22px;
    }

    .resumo-livro {
      background-color: #fdfbf7;
      border: 1px solid #d0d8d0;
      border-radius: 8px;
      padding: 16px;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .resumo-livro h3 {
      font-size: 18px;
      color: #111827;
    }

    .resumo-livro p {
      font-size: 15px;
      color: #4b5563;
    }

    .campo {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .campo label {
      font-size: 16px;
      font-weight: 600;
      color: #1f2937;
    }

    .campo input {
      width: 100%;
      padding: 14px 16px;
      font-size: 17px;
      color: #1f2937;
      background-color: #ffffff;
      border: 2px solid #d1d5db;
      border-radius: 8px;
      outline: none;
    }

    .campo input:focus {
      border-color: #4a6A4A;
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
      text-align: center;
      transition: background-color 0.2s;
    }

    .btn-salvar:hover {
      background-color: #3b533b;
    }
  </style>
</head>

<body>
  <?php require __DIR__ . '/menu.php'; ?>

  <main>
    <a href="telaPrincipal.php" class="voltar">&larr; Voltar para a Tela Principal</a>
    <h1 class="titulo-secao">Registrar Empréstimo</h1>
    <?php require __DIR__ . '/aviso.php'; ?>

    <form class="cartao-registro" id="form-emprestimo" method="post" action="telaRegistroEmprestimos.php">
      <div class="resumo-livro">
        <span style="font-size: 13px; font-weight: bold; color: #4a6A4A; text-transform: uppercase;">Livro Selecionado</span>
        <?php if ($livro && (int) $livro['emprestado'] === 0): ?>
          <h3 id="livro-titulo"><?= e($livro['titulo']) ?></h3>
          <p id="livro-detalhes">Autor: <?= e($livro['autor']) ?> &bull; Editora: <?= e($livro['editora']) ?></p>
          <input type="hidden" name="livro_id" value="<?= (int) $livro['id'] ?>">
        <?php else: ?>
          <h3 id="livro-titulo">Nenhum livro selecionado</h3>
          <p id="livro-detalhes">Autor: — &bull; Editora: —</p>
        <?php endif; ?>
      </div>

      <div class="campo">
        <label for="nome">Nome Completo do Mutuário</label>
        <input type="text" id="nome" name="nome" maxlength="100" placeholder="Digite o nome completo" required>
      </div>

      <div class="campo">
        <label for="telefone">Telefone / WhatsApp</label>
        <input type="text" id="telefone" name="telefone" maxlength="20" placeholder="(00) 00000-0000" required>
      </div>

      <div class="campo">
        <label for="cpf">CPF</label>
        <input type="text" id="cpf" name="cpf" maxlength="20" placeholder="000.000.000-00" required>
      </div>

      <div class="linha-dupla">
        <div class="campo">
          <label for="retirada">Data de Retirada</label>
          <input type="date" id="retirada" name="retirada" required>
        </div>

        <div class="campo">
          <label for="devolucao">Data de Devolução</label>
          <input type="date" id="devolucao" name="devolucao" required>
        </div>
      </div>

      <button type="submit" class="btn-salvar">Salvar Empréstimo</button>
    </form>
  </main>

  <script src="biblioteca.js"></script>
</body>

</html>

<?php

require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'devolver') {
    $id = (int) ($_POST['id'] ?? 0);

    $conexao->begin_transaction();
    $stmt = $conexao->prepare('DELETE FROM emprestimos WHERE livro_id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conexao->prepare('UPDATE livros SET emprestado = 0 WHERE id = ? AND emprestado = 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $devolveu = $stmt->affected_rows > 0;
    $stmt->close();
    $conexao->commit();

    flash($devolveu ? 'Livro marcado como entregue.' : 'Este empréstimo não foi encontrado.', $devolveu ? 'ok' : 'erro');
    header('Location: telaEmprestimos.php');
    exit;
}

$sql = 'SELECT l.id, l.titulo, l.autor, l.genero, l.capa,
               e.nome_mutuario, e.telefone, e.cpf, e.data_retirada, e.data_devolucao
        FROM livros l
        INNER JOIN emprestimos e ON e.id = (
            SELECT MAX(id) FROM emprestimos WHERE livro_id = l.id
        )
        WHERE l.emprestado = 1
        ORDER BY e.data_devolucao';
$emprestimos = $conexao->query($sql)->fetch_all(MYSQLI_ASSOC);
$hoje = new DateTime('today');
$paginaAtual = 'emprestimos';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biblioteca - Empréstimos</title>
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
      max-width: 1400px;
      margin: 40px auto;
      padding: 0 40px;
    }

    .titulo-secao {
      font-size: 32px;
      font-weight: bold;
      margin-bottom: 24px;
      color: #4a6A4A;
    }

    .barra-pesquisa {
      margin-bottom: 20px;
      display: flex;
      gap: 12px;
      max-width: 500px;
    }

    .barra-pesquisa input {
      width: 100%;
      padding: 12px 16px;
      font-size: 16px;
      color: #1f2937;
      background-color: #ffffff;
      border: 2px solid #d1d5db;
      border-radius: 8px;
      outline: none;
    }

    .barra-pesquisa input:focus {
      border-color: #4a6A4A;
    }

    .barra-pesquisa button {
      background-color: #4a6A4A;
      color: #ffffff;
      border: none;
      padding: 12px 24px;
      font-size: 16px;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
    }

    .barra-pesquisa button:hover {
      background-color: #3b533b;
    }

    .filtros {
      display: flex;
      gap: 12px;
      margin-bottom: 32px;
      flex-wrap: wrap;
    }

    .filtro-btn {
      background-color: #ffffff;
      border: 2px solid #d1d5db;
      color: #374151;
      padding: 12px 24px;
      font-size: 16px;
      font-weight: 500;
      border-radius: 8px;
      cursor: pointer;
    }

    .filtro-btn.ativo {
      background-color: #4a6A4A;
      border-color: #4a6A4A;
      color: #ffffff;
    }

    .bandeja {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 32px;
    }

    .cartao-livro {
      background-color: #ffffff;
      border: 2px solid #e5e7eb;
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .cartao-livro[hidden],
    .mensagem-vazia[hidden] {
      display: none !important;
    }

    .capa-placeholder {
      background-color: #f3f4f6;
      height: 360px;
      padding: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #6b7280;
      font-size: 16px;
      font-weight: 500;
    }

    .capa-placeholder img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .info-livro {
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      flex: 1;
    }

    .topo-cartao {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .tag-genero {
      font-size: 13px;
      font-weight: bold;
      color: #4a6A4A;
      text-transform: uppercase;
    }

    .status {
      font-size: 12px;
      font-weight: bold;
      padding: 4px 10px;
      border-radius: 6px;
      text-transform: uppercase;
    }

    .status.ativo {
      background-color: #dcfce7;
      color: #166534;
    }

    .status.pendente {
      background-color: #fee2e2;
      color: #991b1b;
    }

    .titulo-livro {
      font-size: 20px;
      font-weight: bold;
      color: #111827;
    }

    .autor-livro {
      font-size: 15px;
      color: #4b5563;
      margin-bottom: 4px;
    }

    .detalhes-emprestimo {
      border-top: 1px solid #e5e7eb;
      padding-top: 12px;
      display: flex;
      flex-direction: column;
      gap: 6px;
      font-size: 14px;
      color: #4b5563;
      margin-bottom: 12px;
    }

    .bloco-dados {
      background-color: #f9fafb;
      padding: 8px 10px;
      border-radius: 6px;
      display: flex;
      flex-direction: column;
      gap: 2px;
      margin-bottom: 4px;
    }

    .detalhes-emprestimo span strong {
      color: #1f2937;
    }

    .btn-entregue {
      background-color: #4a6A4A;
      color: rgb(255, 248, 239);
      border: none;
      padding: 12px;
      font-size: 15px;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      text-align: center;
      transition: background-color 0.2s;
      margin-top: auto;
    }

    .btn-entregue:hover {
      background-color: #3b533b;
    }

    .mensagem-vazia {
      grid-column: 1 / -1;
      font-size: 16px;
      color: #4b5563;
    }
  </style>
</head>

<body>
  <?php require __DIR__ . '/menu.php'; ?>

  <main>
    <h1 class="titulo-secao">Empréstimos</h1>
    <?php require __DIR__ . '/aviso.php'; ?>

    <div class="barra-pesquisa">
      <input type="text" id="pesquisa" placeholder="Pesquisar título do livro...">
      <button type="button" id="btn-buscar">Buscar</button>
    </div>

    <div class="filtros" id="filtros">
      <button type="button" class="filtro-btn ativo" data-genero="todos">Todos</button>
      <button type="button" class="filtro-btn" data-genero="Romance">Romance</button>
      <button type="button" class="filtro-btn" data-genero="Fantasia">Fantasia</button>
      <button type="button" class="filtro-btn" data-genero="Ficção Científica">Ficção Científica</button>
      <button type="button" class="filtro-btn" data-genero="Suspense">Suspense</button>
      <button type="button" class="filtro-btn" data-genero="Não Ficção">Não Ficção</button>
    </div>

    <div class="bandeja" id="bandeja">
      <p class="mensagem-vazia" id="mensagem-vazia" <?= $emprestimos ? 'hidden' : '' ?>>Nenhum empréstimo encontrado.</p>
      <?php foreach ($emprestimos as $livro): ?>
        <?php
          $devolucao = new DateTime($livro['data_devolucao']);
          $atrasado = $hoje > $devolucao;
        ?>
        <div class="cartao-livro" data-titulo="<?= e($livro['titulo']) ?>" data-genero="<?= e($livro['genero']) ?>">
          <div class="capa-placeholder">
            <?php if ($livro['capa'] !== ''): ?>
              <img src="<?= e($livro['capa']) ?>" alt="Capa do livro">
            <?php else: ?>
              Capa do Livro
            <?php endif; ?>
          </div>
          <div class="info-livro">
            <div class="topo-cartao">
              <span class="tag-genero"><?= e($livro['genero']) ?></span>
              <span class="status <?= $atrasado ? 'pendente' : 'ativo' ?>"><?= $atrasado ? 'Atrasado' : 'No prazo' ?></span>
            </div>
            <h2 class="titulo-livro"><?= e($livro['titulo']) ?></h2>
            <p class="autor-livro"><?= e($livro['autor']) ?></p>
            <div class="detalhes-emprestimo">
              <div class="bloco-dados">
                <span><strong>Mutuário:</strong> <?= e($livro['nome_mutuario']) ?></span>
                <span><strong>Telefone:</strong> <?= e($livro['telefone']) ?></span>
                <span><strong>CPF:</strong> <?= e($livro['cpf']) ?></span>
              </div>
              <span>Retirada: <strong><?= e(formatarData($livro['data_retirada'])) ?></strong></span>
              <span>Devolução: <strong><?= e(formatarData($livro['data_devolucao'])) ?></strong></span>
            </div>
            <form method="post" action="telaEmprestimos.php" onsubmit="return confirm('Confirma que este livro foi entregue?');">
              <input type="hidden" name="acao" value="devolver">
              <input type="hidden" name="id" value="<?= (int) $livro['id'] ?>">
              <button type="submit" class="btn-entregue">Livro entregue</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>

  <script src="biblioteca.js"></script>
  <script>
    const pesquisa = document.getElementById("pesquisa");
    const filtros = configurarFiltros(document.getElementById("filtros"), mostrarEmprestimos);

    function mostrarEmprestimos() {
      aplicarBusca(pesquisa.value.trim(), filtros.generos());
    }

    document.getElementById("btn-buscar").addEventListener("click", mostrarEmprestimos);
    pesquisa.addEventListener("keydown", (evento) => {
      if (evento.key === "Enter") {
        mostrarEmprestimos();
      }
    });
  </script>
</body>

</html>

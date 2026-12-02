<?php

require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'excluir') {
    $id = (int) ($_POST['id'] ?? 0);

    $stmt = $conexao->prepare('DELETE FROM emprestimos WHERE livro_id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conexao->prepare('DELETE FROM livros WHERE id = ? AND emprestado = 0');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $apagou = $stmt->affected_rows > 0;
    $stmt->close();

    flash($apagou ? 'Livro excluído.' : 'Não foi possível excluir este livro.', $apagou ? 'ok' : 'erro');
    header('Location: telaPrincipal.php');
    exit;
}

$livros = $conexao->query('SELECT id, titulo, autor, genero, classificacao, editora, capa FROM livros WHERE emprestado = 0 ORDER BY titulo')->fetch_all(MYSQLI_ASSOC);
$paginaAtual = 'principal';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Tela Principal</title>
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
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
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
            font-size: 14px;
            font-weight: bold;
            color: #4a6A4A;
            text-transform: uppercase;
        }

        .tag-classificacao {
            font-size: 12px;
            font-weight: bold;
            background-color: #f3f4f6;
            color: #374151;
            padding: 4px 8px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
        }

        .titulo-livro {
            font-size: 20px;
            font-weight: bold;
            color: #111827;
        }

        .autor-livro {
            font-size: 16px;
            color: #4b5563;
        }

        .editora-livro {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .acoes-cartao {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: auto;
        }

        .btn-emprestar {
            background-color: #4a6A4A;
            color: rgb(255, 248, 239);
            border: none;
            padding: 10px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            text-align: center;
            text-decoration: none;
            display: block;
            transition: background-color 0.2s;
        }

        .btn-emprestar:hover {
            background-color: #3b533b;
        }

        .btn-excluir {
            background-color: #b94a48;
            color: rgb(255, 248, 239);
            border: none;
            padding: 10px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            text-align: center;
            transition: background-color 0.2s;
        }

        .btn-excluir:hover {
            background-color: #9c3b39;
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
        <h1 class="titulo-secao">Acervo de Livros</h1>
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
            <p class="mensagem-vazia" id="mensagem-vazia" <?= $livros ? 'hidden' : '' ?>>Nenhum livro encontrado.</p>
            <?php foreach ($livros as $livro): ?>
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
                            <span class="tag-classificacao"><?= e($livro['classificacao']) ?></span>
                        </div>
                        <h2 class="titulo-livro"><?= e($livro['titulo']) ?></h2>
                        <p class="autor-livro"><?= e($livro['autor']) ?></p>
                        <p class="editora-livro">Editora: <?= e($livro['editora']) ?></p>
                        <div class="acoes-cartao">
                            <a class="btn-emprestar" href="telaRegistroEmprestimos.php?id=<?= (int) $livro['id'] ?>">Emprestar livro</a>
                            <form method="post" action="telaPrincipal.php" onsubmit="return confirm('Excluir este livro do acervo?');">
                                <input type="hidden" name="acao" value="excluir">
                                <input type="hidden" name="id" value="<?= (int) $livro['id'] ?>">
                                <button type="submit" class="btn-excluir">Excluir livro</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script src="biblioteca.js"></script>
    <script>
        const pesquisa = document.getElementById("pesquisa");
        const filtros = configurarFiltros(document.getElementById("filtros"), mostrarLivros);

        function mostrarLivros() {
            aplicarBusca(pesquisa.value.trim(), filtros.generos());
        }

        document.getElementById("btn-buscar").addEventListener("click", mostrarLivros);
        pesquisa.addEventListener("keydown", (evento) => {
            if (evento.key === "Enter") {
                mostrarLivros();
            }
        });
    </script>
</body>

</html>

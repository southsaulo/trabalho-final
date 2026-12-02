<?php
$paginaAtual = $paginaAtual ?? '';
?>
<header>
    <div class="logo">Biblioteca</div>
    <nav>
        <a href="telaPrincipal.php"<?= $paginaAtual === 'principal' ? ' class="ativo"' : '' ?>>Tela principal</a>
        <a href="telaCadastrarLivro.php"<?= $paginaAtual === 'cadastro' ? ' class="ativo"' : '' ?>>Cadastrar livros</a>
        <a href="telaEmprestimos.php"<?= $paginaAtual === 'emprestimos' ? ' class="ativo"' : '' ?>>Empréstimos</a>
        <a href="sair.php" id="link-sair">Sair</a>
    </nav>
</header>

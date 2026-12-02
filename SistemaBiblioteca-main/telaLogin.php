<?php

require_once __DIR__ . '/conexao.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: telaPrincipal.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($email === '' || $senha === '') {
        $erro = 'Preencha o e-mail e a senha para entrar no sistema.';
    } else {
        $stmt = $conexao->prepare('SELECT id, senha FROM admin WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($admin && senhaConfere($senha, $admin['senha'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            header('Location: telaPrincipal.php');
            exit;
        }

        $erro = 'E-mail ou senha incorretos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>telaLogin</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            display: flex;
            min-height: 100vh;
            color: #4a6A4A;
            background-color: rgb(255, 248, 239);
        }

        .imagem {
            width: 60%;
        }

        .imagem img {
            width: 100%;
            height: 100vh;
            object-fit: cover;
            display: block;
        }

        .formulario {
            width: 40%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        form {
            width: 100%;
            max-width: 320px;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        h1 {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        label {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            font-size: 0.9rem;
        }

        input,
        button {
            padding: 0.75rem;
            font: inherit;
            border-radius: 6px;
        }

        input {
            border: 1px solid #ccc;
        }

        button {
            margin-top: 0.5rem;
            background: #4a6A4A;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        .aviso-erro {
            background: #fee2e2;
            color: #991b1b;
            padding: 0.75rem;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .imagem {
                display: none;
            }

            .formulario {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="formulario">
        <form id="form-login" method="post" action="telaLogin.php">
            <h1>Entrar</h1>

            <?php if ($erro !== ''): ?>
                <p class="aviso-erro"><?= e($erro) ?></p>
            <?php endif; ?>

            <label>
                E-mail
                <input type="email" id="email" name="email" placeholder="seu@email.com" value="<?= e($_POST['email'] ?? '') ?>" required>
            </label>

            <label>
                Senha
                <input type="password" id="senha" name="senha" placeholder="••••••••" required>
            </label>

            <button type="submit">Entrar</button>
        </form>
    </div>

    <div class="imagem">
        <img src="Estante.jpg" alt="Imagem de fundo">
    </div>
</body>

</html>

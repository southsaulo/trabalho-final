<?php

require_once __DIR__ . '/conexao.php';

header('Location: ' . (empty($_SESSION['admin_id']) ? 'telaLogin.php' : 'telaPrincipal.php'));
exit;

<?php

require_once __DIR__ . '/conexao.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: telaLogin.php');
    exit;
}

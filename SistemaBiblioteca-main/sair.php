<?php

require_once __DIR__ . '/conexao.php';

$_SESSION = [];
session_destroy();

header('Location: telaLogin.php');
exit;

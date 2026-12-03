<?php

require_once __DIR__ . '/../../env.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../helpers.php';

// caminho do site até a pasta public, funciona de qualquer subpasta de source/
$script = $_SERVER['SCRIPT_NAME'];
$login  = substr($script, 0, strpos($script, '/source/')) . '/public/login.php';

// Não está logado volta para o login
if (empty($_SESSION['usuario_id'])) {
    header('Location: ' . $login);
    exit;
}

// Ficou tempo demais sem usar fecha a sessão
if (time() - $_SESSION['ultimo_acesso'] > SESSION_TIMEOUT) {
    session_destroy();
    header('Location: ' . $login . '?expirou=1');
    exit;
}

// reinicia a contagem a cada requisição
$_SESSION['ultimo_acesso'] = time();
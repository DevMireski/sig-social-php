<?php

require_once __DIR__ . '/../../env.php';
require_once __DIR__ . '/session.php';

// Não está logado volta para o login
if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Ficou tempo demais sem usar fecha a sessão
if (time() - $_SESSION['ultimo_acesso'] > SESSION_TIMEOUT) {
    session_destroy();
    header('Location: login.php?expirou=1');
    exit;
}

// reinicia a contagem a cada requisição
$_SESSION['ultimo_acesso'] = time();
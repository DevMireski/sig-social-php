<?php

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../drive/connection.php';

if(!empty($_SESSION['usuario_id'])) {
    header('Location: ../source/admin/painel.php');
    exit;  
}

$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $erro = 'Preencha e-mail e senha.';
    } else {
        
        $stmt = $conn->prepare("
            SELECT id, nome, email, ativo, perfil, senha_hash
            FROM usuarios
            WHERE email = :email AND ativo = 1
            LIMIT 1
        ");
        $stmt->bindValue(':email', trim($_POST['email']), PDO::PARAM_STR);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($_POST['senha'], $usuario['senha_hash'])) {
            unset($usuario['senha_hash']);

            session_regenerate_id(true);
            $_SESSION['usuario_id']     = $usuario['id'];
            $_SESSION['usuario_nome']   = $usuario['nome'];
            $_SESSION['usuario_email']  = $usuario['email'];
            $_SESSION['usuario_perfil'] = $usuario['perfil'];
            $_SESSION['ultimo_acesso']  = time();

            header('Location: ../source/admin/painel.php');
            exit;
        }
        $erro = 'E-mail ou senha inválidos.';
    }
}
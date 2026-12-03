<?php

require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

if ($_SESSION['usuario_perfil'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: usuarios.php');
    exit;
}

$id     = (int) ($_POST['id'] ?? 0);
$nome   = trim($_POST['nome'] ?? '');
$email  = trim($_POST['email'] ?? '');
$senha  = $_POST['senha'] ?? '';
$perfil = $_POST['perfil'] ?? '';
$ativo  = isset($_POST['ativo']) ? 1 : 0;

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($perfil, ['admin', 'editor'], true)) {
    die('Preencha nome, e-mail válido e perfil. <a href="usuarios.php">Voltar</a>');
}

if ($id === 0 && strlen($senha) < 6) {
    die('A senha precisa de pelo menos 6 caracteres. <a href="usuarios.php">Voltar</a>');
}

if ($id === (int) $_SESSION['usuario_id']) {
    $perfil = 'admin';
    $ativo  = 1;
}

try {
    if ($id > 0) {
        $sql = "UPDATE usuarios SET nome = :nome, email = :email, perfil = :perfil,
                       ativo = :ativo, updated_at = NOW()";
        if ($senha !== '') {
            $sql .= ", senha_hash = :senha_hash";
        }
        $stmt = $conn->prepare($sql . " WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    } else {
        $stmt = $conn->prepare("
            INSERT INTO usuarios (nome, email, senha_hash, perfil, ativo)
            VALUES (:nome, :email, :senha_hash, :perfil, :ativo)
        ");
    }

    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':perfil', $perfil);
    $stmt->bindValue(':ativo', $ativo, PDO::PARAM_INT);
    if ($senha !== '') {
        $stmt->bindValue(':senha_hash', password_hash($senha, PASSWORD_DEFAULT));
    }
    $stmt->execute();
} catch (PDOException $e) {
    die('Não foi possível salvar. Esse e-mail já existe? <a href="usuarios.php">Voltar</a>');
}

header('Location: usuarios.php');
exit;

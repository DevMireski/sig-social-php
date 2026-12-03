<?php

require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: conteudos.php');
    exit;
}

$id    = (int) ($_POST['id'] ?? 0);
$chave = trim($_POST['chave'] ?? '');
$corpo = trim($_POST['corpo'] ?? '');

if ($chave === '' || $corpo === '') {
    die('Preencha a chave e o texto. <a href="conteudos.php">Voltar</a>');
}

try {
    if ($id > 0) {
        $stmt = $conn->prepare("
            UPDATE conteudos
            SET chave = :chave, corpo = :corpo, atualizado_por = :usuario, updated_at = NOW()
            WHERE id = :id
        ");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    } else {
        $stmt = $conn->prepare("
            INSERT INTO conteudos (chave, corpo, atualizado_por, updated_at)
            VALUES (:chave, :corpo, :usuario, NOW())
        ");
    }

    $stmt->bindValue(':chave', $chave);
    $stmt->bindValue(':corpo', $corpo);
    $stmt->bindValue(':usuario', $_SESSION['usuario_id'], PDO::PARAM_INT);
    $stmt->execute();
} catch (PDOException $e) {
    die('Não foi possível salvar. Essa chave já existe? <a href="conteudos.php">Voltar</a>');
}

header('Location: conteudos.php');
exit;

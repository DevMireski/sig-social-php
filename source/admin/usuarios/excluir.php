<?php

require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

if ($_SESSION['usuario_perfil'] !== 'admin') {
    header('Location: usuarios.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    // não deixa o admin excluir ele mesmo 
    if ($id === (int) $_SESSION['usuario_id']) {
        header('Location: usuarios.php');
        exit;
    }
    if ($id > 0) {
        try {
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = :id");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
        } catch (PDOException $e) {
            die('Não foi possível excluir. Esse usuário já tem registros; desative-o em vez de excluir. <a href="usuarios.php">Voltar</a>');
        }
    }
}

header('Location: usuarios.php');
exit;

<?php

require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM eventos WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}

header('Location: eventos.php');
exit;

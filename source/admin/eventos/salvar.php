<?php

require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: eventos.php');
    exit;
}

$id        = (int) ($_POST['id'] ?? 0);
$titulo    = trim($_POST['titulo'] ?? '');
$tipo      = trim($_POST['tipo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$data      = $_POST['data'] ?? '';
$horario   = $_POST['horario'] ?? '';
$local     = trim($_POST['local'] ?? '');

$horario = $horario !== '' ? $horario : null;
$local   = $local !== '' ? $local : null;

if ($titulo === '' || $data === '' || !strtotime($data)) {
    die('Preencha pelo menos o título e a data. <a href="eventos.php">Voltar</a>');
}

if ($id > 0) {
    $stmt = $conn->prepare("
        UPDATE eventos
        SET titulo = :titulo, tipo = :tipo, descricao = :descricao,
            data_evento = :data, horario = :horario, local = :local
        WHERE id = :id
    ");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
} else {
    $stmt = $conn->prepare("
        INSERT INTO eventos (criado_por, titulo, tipo, descricao, data_evento, horario, local)
        VALUES (:criado_por, :titulo, :tipo, :descricao, :data, :horario, :local)
    ");
    $stmt->bindValue(':criado_por', $_SESSION['usuario_id'], PDO::PARAM_INT);
}

$stmt->bindValue(':titulo', $titulo);
$stmt->bindValue(':tipo', $tipo);
$stmt->bindValue(':descricao', $descricao);
$stmt->bindValue(':data', $data);
$stmt->bindValue(':horario', $horario);
$stmt->bindValue(':local', $local);
$stmt->execute();

header('Location: eventos.php');
exit;

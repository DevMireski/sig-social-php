<?php

require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contatos.php');
    exit;
}

$id        = (int) ($_POST['id'] ?? 0);
$tipo      = $_POST['tipo'] ?? '';
$valor     = trim($_POST['valor'] ?? '');
$rotulo    = trim($_POST['rotulo'] ?? '');
$ordem     = (int) ($_POST['ordem'] ?? 0);
$principal = isset($_POST['principal']) ? 1 : 0;
$ativo     = isset($_POST['ativo']) ? 1 : 0;

$rotulo = $rotulo !== '' ? $rotulo : null;

$tiposValidos = ['email', 'telefone', 'instagram', 'whatsapp', 'facebook'];
if (!in_array($tipo, $tiposValidos, true) || $valor === '') {
    die('Preencha o tipo e o valor. <a href="contatos.php">Voltar</a>');
}

if ($id > 0) {
    $stmt = $conn->prepare("
        UPDATE contatos
        SET tipo = :tipo, valor = :valor, rotulo = :rotulo,
            principal = :principal, ordem = :ordem, ativo = :ativo
        WHERE id = :id
    ");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
} else {
    $stmt = $conn->prepare("
        INSERT INTO contatos (tipo, valor, rotulo, principal, ordem, ativo)
        VALUES (:tipo, :valor, :rotulo, :principal, :ordem, :ativo)
    ");
}

$stmt->bindValue(':tipo', $tipo);
$stmt->bindValue(':valor', $valor);
$stmt->bindValue(':rotulo', $rotulo);
$stmt->bindValue(':principal', $principal, PDO::PARAM_INT);
$stmt->bindValue(':ordem', $ordem, PDO::PARAM_INT);
$stmt->bindValue(':ativo', $ativo, PDO::PARAM_INT);
$stmt->execute();

header('Location: contatos.php');
exit;

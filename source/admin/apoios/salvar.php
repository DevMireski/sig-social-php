<?php
// Cria (sem id) ou atualiza (com id) um apoio. Só aceita POST.
require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: apoios.php');
    exit;
}

$id          = (int) ($_POST['id'] ?? 0);
$tipo        = $_POST['tipo'] ?? '';
$valor       = trim($_POST['valor'] ?? '');
$recorrencia = $_POST['recorrencia'] ?? '';
$nome        = trim($_POST['nome'] ?? '');
$contato     = trim($_POST['contato'] ?? '');
$mensagem    = trim($_POST['mensagem'] ?? '');
$status      = $_POST['status'] ?? 'novo';

// campos opcionais vazios viram NULL no banco
$valor       = ($valor !== '' && is_numeric($valor)) ? $valor : null;
$recorrencia = in_array($recorrencia, ['unica', 'mensal'], true) ? $recorrencia : null;
$contato     = $contato !== '' ? $contato : null;
$mensagem    = $mensagem !== '' ? $mensagem : null;

if (!in_array($tipo, ['valor', 'voluntario', 'itens', 'outro'], true)
    || !in_array($status, ['novo', 'em contato', 'concluido'], true)
    || $nome === '') {
    die('Preencha a forma de ajudar e o nome. <a href="apoios.php">Voltar</a>');
}

if ($id > 0) {
    $stmt = $conn->prepare("
        UPDATE apoios
        SET tipo = :tipo, valor = :valor, recorrencia = :recorrencia, nome = :nome,
            contato = :contato, mensagem = :mensagem, status = :status
        WHERE id = :id
    ");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
} else {
    $stmt = $conn->prepare("
        INSERT INTO apoios (tipo, valor, recorrencia, nome, contato, mensagem, status)
        VALUES (:tipo, :valor, :recorrencia, :nome, :contato, :mensagem, :status)
    ");
}

$stmt->bindValue(':tipo', $tipo);
$stmt->bindValue(':valor', $valor);
$stmt->bindValue(':recorrencia', $recorrencia);
$stmt->bindValue(':nome', $nome);
$stmt->bindValue(':contato', $contato);
$stmt->bindValue(':mensagem', $mensagem);
$stmt->bindValue(':status', $status);
$stmt->execute();

header('Location: apoios.php');
exit;

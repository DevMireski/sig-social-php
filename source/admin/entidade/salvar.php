<?php
// Grava os dados da entidade. Só existe um registro: se já há, atualiza; se não, cria.
require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: entidade.php');
    exit;
}

$nome      = trim($_POST['nome'] ?? '');
$endereco  = trim($_POST['endereco'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$cnpj      = preg_replace('/\D/', '', $_POST['cnpj'] ?? '');

$endereco  = $endereco !== '' ? $endereco : null;
$descricao = $descricao !== '' ? $descricao : null;

if ($nome === '' || strlen($cnpj) !== 14) {
    die('Preencha o nome e um CNPJ com 14 números. <a href="entidade.php">Voltar</a>');
}

try {
    $atual = $conn->query("SELECT id FROM entidade LIMIT 1")->fetchColumn();

    if ($atual) {
        $stmt = $conn->prepare("
            UPDATE entidade
            SET nome = :nome, endereco = :endereco, descricao = :descricao, cnpj = :cnpj
            WHERE id = :id
        ");
        $stmt->bindValue(':id', (int) $atual, PDO::PARAM_INT);
    } else {
        $stmt = $conn->prepare("
            INSERT INTO entidade (nome, endereco, descricao, cnpj)
            VALUES (:nome, :endereco, :descricao, :cnpj)
        ");
    }

    $stmt->bindValue(':nome', $nome);
    $stmt->bindValue(':endereco', $endereco);
    $stmt->bindValue(':descricao', $descricao);
    $stmt->bindValue(':cnpj', $cnpj);
    $stmt->execute();
} catch (PDOException $e) {
    die('Não foi possível salvar. <a href="entidade.php">Voltar</a>');
}

header('Location: entidade.php?salvo=1');
exit;

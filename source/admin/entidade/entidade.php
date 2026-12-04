<?php

require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

// a entidade é um registro único
$entidade = $conn->query("SELECT nome, endereco, descricao, cnpj FROM entidade LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$entidade = $entidade ?: ['nome' => '', 'endereco' => '', 'descricao' => '', 'cnpj' => ''];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entidade - Equovali</title>
    <link rel="shortcut icon" href="../../../public/assets/imgs/logo-icone.png" type="image/x-icon">
    <link rel="stylesheet" href="../../../public/assets/bootstrap/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../../public/assets/css/admin.css">
    <style>
        .navbar-nav .nav-link {
            border-radius: 0.375rem;
            transition: background-color 0.2s, color 0.2s;
        }
        .navbar-nav .nav-link:hover {
            background-color: #f8f9fa98;
            color: #000000c9;
        }
        .navbar-nav .nav-link.active {
            color: #0d6efd;
            background-color: rgba(13, 110, 253, 0.08);
        }
    </style>
</head>
<body>
    <?php include __DIR__ . "/../header.php" ?>

    <div class="container px-4 mt-4" style="max-width: 720px;">
        <h1 class="h4 mb-3">Dados da entidade</h1>

        <?php if (isset($_GET['salvo'])): ?>
            <div class="alert alert-success" role="alert">Dados salvos.</div>
        <?php endif; ?>

        <form action="salvar.php" method="POST" class="bg-white shadow-sm rounded p-4">
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="nome" maxlength="120" class="form-control" required value="<?= h($entidade['nome']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">CNPJ</label>
                <input type="text" name="cnpj" maxlength="18" class="form-control" required placeholder="Só os 14 números" value="<?= h($entidade['cnpj']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Endereço</label>
                <input type="text" name="endereco" maxlength="200" class="form-control" value="<?= h($entidade['endereco']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Descrição</label>
                <textarea name="descricao" rows="5" class="form-control"><?= h($entidade['descricao']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-success">Salvar</button>
        </form>
    </div>

    <script src="../../../public/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

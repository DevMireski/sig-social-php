<?php

require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

$stmt = $conn->prepare("
    SELECT id, tipo, valor, rotulo, principal, ordem, ativo
    FROM contatos
    ORDER BY ordem, id
    LIMIT 200
");
$stmt->execute();
$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contatos - Equovali</title>
    <link rel="shortcut icon" href="../../../public/assets/imgs/logo-icone.png" type="image/x-icon">
    <link rel="stylesheet" href="../../../public/assets/bootstrap/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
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
        .item-option {
            box-shadow: 0 0 1px 2px #0000001a;
            border-radius: 10px;
        }
        .item-option:hover {
            box-shadow: 0 0 1px 2px #0000002a;
            font-size: 1.02rem;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . "/../header.php" ?>

    <div class="container-fluid px-4">
        <div class="m-1">
            <ul class="d-flex align-items-center justify-content-start" style="list-style: none; padding-left: 0;">
                <li class="item-option">
                    <a class="nav-link p-2 px-4 pe-4" href="#" id="btnCriar" data-bs-toggle="modal" data-bs-target="#modalCadastro">Criar</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="container-fluid px-4">
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover table-striped align-middle mb-0 bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th>Rótulo</th>
                        <th>Principal</th>
                        <th>Ordem</th>
                        <th>Ativo</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$itens): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Nenhum registro cadastrado.</td></tr>
                <?php endif; ?>
                <?php foreach ($itens as $item): ?>
                    <tr>
                        <td><?= h($item['id']) ?></td>
                        <td><?= h($item['tipo']) ?></td>
                        <td><?= h($item['valor']) ?></td>
                        <td><?= h($item['rotulo']) ?></td>
                        <td><?= $item['principal'] ? 'Sim' : 'Não' ?></td>
                        <td><?= h($item['ordem']) ?></td>
                        <td><?= $item['ativo'] ? 'Sim' : 'Não' ?></td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-editar"
                                data-bs-toggle="modal" data-bs-target="#modalCadastro"
                                data-id="<?= h($item['id']) ?>"
                                data-tipo="<?= h($item['tipo']) ?>"
                                data-valor="<?= h($item['valor']) ?>"
                                data-rotulo="<?= h($item['rotulo']) ?>"
                                data-principal="<?= h($item['principal']) ?>"
                                data-ordem="<?= h($item['ordem']) ?>"
                                data-ativo="<?= h($item['ativo']) ?>">Editar</button>

                            <form action="excluir.php" method="POST" class="d-inline"
                                  onsubmit="return confirm('Tem certeza que deseja excluir?')">
                                <input type="hidden" name="id" value="<?= h($item['id']) ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalCadastro" tabindex="-1" aria-labelledby="modalCadastroLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form action="salvar.php" method="POST">
                    <input type="hidden" name="id" id="campoId">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalCadastroLabel">Novo registro</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tipo</label>
                            <select name="tipo" class="form-select" required>
                                <option value="">Selecione...</option>
                                <option value="email">E-mail</option>
                                <option value="telefone">Telefone</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="instagram">Instagram</option>
                                <option value="facebook">Facebook</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Valor</label>
                            <input type="text" name="valor" maxlength="150" class="form-control" required placeholder="Ex: contato@equovali.org">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rótulo</label>
                            <input type="text" name="rotulo" maxlength="60" class="form-control" placeholder="Ex: Secretaria">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ordem</label>
                            <input type="number" name="ordem" class="form-control" value="0">
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="principal" value="1" id="campoPrincipal" class="form-check-input">
                            <label class="form-check-label" for="campoPrincipal">Contato principal</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="ativo" value="1" id="campoAtivo" class="form-check-input" checked>
                            <label class="form-check-label" for="campoAtivo">Ativo</label>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Salvar</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="../../../public/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        var form = document.querySelector('#modalCadastro form');

        document.getElementById('btnCriar').addEventListener('click', function () {
            form.reset();
            document.getElementById('campoId').value = '';
            document.getElementById('modalCadastroLabel').textContent = 'Novo registro';
        });

        document.querySelectorAll('.btn-editar').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var d = btn.dataset;
                form.reset();
                document.getElementById('campoId').value = d.id;
                form.tipo.value = d.tipo;
                form.valor.value = d.valor;
                form.rotulo.value = d.rotulo;
                form.ordem.value = d.ordem;
                form.principal.checked = d.principal === '1';
                form.ativo.checked     = d.ativo === '1';
                document.getElementById('modalCadastroLabel').textContent = 'Editar registro';
            });
        });
    </script>
</body>
</html>

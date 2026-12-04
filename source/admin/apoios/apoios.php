<?php

require_once __DIR__ . '/../../auth/access.php';
require_once __DIR__ . '/../../drive/connection.php';

$stmt = $conn->prepare("
    SELECT id, tipo, valor, recorrencia, nome, contato, mensagem, status, created_at
    FROM apoios
    ORDER BY created_at DESC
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
    <title>Apoios - Equovali</title>
    <link rel="shortcut icon" href="../../../public/assets/imgs/logo-icone.png" type="image/x-icon">
    <link rel="stylesheet" href="../../../public/assets/bootstrap/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../../public/assets/datatables/dataTables.bootstrap5.min.css">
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

    <main class="admin-pagina container-fluid px-4">
        <div class="admin-topo">
            <h1>Apoios</h1>
            <button type="button" class="btn btn-success" id="btnCriar" data-bs-toggle="modal" data-bs-target="#modalCadastro">+ Novo apoio</button>
        </div>

        <div class="admin-tabela">
            <table class="table table-hover align-middle mb-0 tabela-dados" style="width: 100%">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Data</th>
                        <th>Forma</th>
                        <th>Valor</th>
                        <th>Frequência</th>
                        <th>Nome</th>
                        <th>Contato</th>
                        <th>Mensagem</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($itens as $item): ?>
                    <tr>
                        <td><?= h($item['id']) ?></td>
                        <td><?= h(date('d/m/Y', strtotime($item['created_at']))) ?></td>
                        <td><?= h($item['tipo']) ?></td>
                        <td><?= $item['valor'] !== null ? h('R$ ' . number_format($item['valor'], 2, ',', '.')) : '-' ?></td>
                        <td><?= h($item['recorrencia']) ?></td>
                        <td><?= h($item['nome']) ?></td>
                        <td><?= h($item['contato']) ?></td>
                        <td><?= h(mb_strimwidth((string) $item['mensagem'], 0, 60, '...')) ?></td>
                        <td><?= h($item['status']) ?></td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-editar"
                                data-bs-toggle="modal" data-bs-target="#modalCadastro"
                                data-id="<?= h($item['id']) ?>"
                                data-tipo="<?= h($item['tipo']) ?>"
                                data-valor="<?= h($item['valor']) ?>"
                                data-recorrencia="<?= h($item['recorrencia']) ?>"
                                data-nome="<?= h($item['nome']) ?>"
                                data-contato="<?= h($item['contato']) ?>"
                                data-mensagem="<?= h($item['mensagem']) ?>"
                                data-status="<?= h($item['status']) ?>">Editar</button>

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
    </main>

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
                            <label class="form-label">Forma de ajudar</label>
                            <select name="tipo" class="form-select" required>
                                <option value="valor">Doar um valor</option>
                                <option value="voluntario">Ser voluntário</option>
                                <option value="itens">Doar itens</option>
                                <option value="outro">Outro</option>
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Valor (R$)</label>
                                <input type="number" name="valor" step="0.01" min="0" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Frequência</label>
                                <select name="recorrencia" class="form-select">
                                    <option value="">-</option>
                                    <option value="unica">Única</option>
                                    <option value="mensal">Mensal</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" maxlength="120" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contato</label>
                            <input type="text" name="contato" maxlength="150" class="form-control" placeholder="E-mail ou telefone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mensagem</label>
                            <textarea name="mensagem" rows="3" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="novo">Novo</option>
                                <option value="em contato">Em contato</option>
                                <option value="concluido">Concluído</option>
                            </select>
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
    <script src="../../../public/assets/datatables/jquery.min.js"></script>
    <script src="../../../public/assets/datatables/dataTables.min.js"></script>
    <script src="../../../public/assets/datatables/dataTables.bootstrap5.min.js"></script>
    <script src="../../../public/assets/js/admin-tabela.js"></script>
    <script>
        // O mesmo modal serve para criar (campos vazios) e editar (campos preenchidos)
        var form = document.querySelector('#modalCadastro form');

        document.getElementById('btnCriar').addEventListener('click', function () {
            form.reset();
            document.getElementById('campoId').value = '';
            document.getElementById('modalCadastroLabel').textContent = 'Novo registro';
        });

        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-editar');
            if (!btn) { return; }
            var d = btn.dataset;
            form.reset();
            document.getElementById('campoId').value = d.id;
            form.tipo.value = d.tipo;
            form.valor.value = d.valor;
            form.recorrencia.value = d.recorrencia;
            form.nome.value = d.nome;
            form.contato.value = d.contato;
            form.mensagem.value = d.mensagem;
            form.status.value = d.status;
            document.getElementById('modalCadastroLabel').textContent = 'Editar registro';
        });
    </script>
</body>
</html>

<?php 

require_once __DIR__ . '/../../auth/access.php'; 
require_once __DIR__ . '/../../drive/connection.php';

$stmt = $conn->prepare("
    SELECT id, titulo, tipo, descricao, data_evento, horario, local
    FROM eventos
    ORDER BY data_evento DESC
    LIMIT 200
");

// limite de 200 pois tou sem tempo de fazer um paginate e distrubuir os registros

$stmt->execute();
$eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos - Equovali</title>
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
<body class="pagina-login">
    <?php include __DIR__ . "/../header.php" ?>

    <main class="admin-pagina container-fluid px-4">
        <div class="admin-topo">
            <h1>Eventos</h1>
            <button type="button" class="btn btn-success" id="btnCriar" data-bs-toggle="modal" data-bs-target="#modalCadastro">+ Novo evento</button>
        </div>

        <div class="admin-tabela">
            <table class="table table-hover align-middle mb-0 tabela-dados" style="width: 100%">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Local</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($eventos as $evento): ?>
                    <tr>
                        <td><?= h($evento['id']) ?></td>
                        <td class="fw-semibold"><?= h($evento['titulo']) ?></td>
                        <td><?= h($evento['tipo']) ?></td>
                        <td><?= h(date('d/m/Y', strtotime($evento['data_evento']))) ?></td>
                        <td><?= $evento['horario'] ? h(substr($evento['horario'], 0, 5)) : '-' ?></td>
                        <td><?= h($evento['local']) ?></td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-editar"
                                data-bs-toggle="modal" data-bs-target="#modalCadastro"
                                data-id="<?= h($evento['id']) ?>"
                                data-titulo="<?= h($evento['titulo']) ?>"
                                data-tipo="<?= h($evento['tipo']) ?>"
                                data-descricao="<?= h($evento['descricao']) ?>"
                                data-data="<?= h($evento['data_evento']) ?>"
                                data-horario="<?= h(substr((string) $evento['horario'], 0, 5)) ?>"
                                data-local="<?= h($evento['local']) ?>">Editar</button>

                            <form action="excluir.php" method="POST" class="d-inline"
                                  onsubmit="return confirm('Tem certeza que deseja excluir?')">
                                <input type="hidden" name="id" value="<?= h($evento['id']) ?>">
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
                        <h5 class="modal-title" id="modalCadastroLabel">Novo evento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                        
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" name="titulo" maxlength="150" class="form-control" required placeholder="Ex: Bazar Solidário">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo</label>
                            <select name="tipo" class="form-select" required>
                            <option value="">Selecione...</option>
                            <option value="Arrecadação">Arrecadação</option>
                            <option value="Confraternização">Confraternização</option>
                            <option value="Voluntariado">Voluntariado</option>
                            <option value="Equoterapia">Equoterapia</option>
                            <option value="Palestra">Palestra</option>
                            <option value="Outro">Outro</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descrição</label>
                            <textarea name="descricao" rows="3" class="form-control"></textarea>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                            <label class="form-label">Data</label>
                            <input type="date" name="data" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                            <label class="form-label">Horário</label>
                            <input type="time" name="horario" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Local</label>
                            <input type="text" name="local" maxlength="150" class="form-control" placeholder="Ex: Sede da Equovali">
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
        var form = document.querySelector('#modalCadastro form');

        document.getElementById('btnCriar').addEventListener('click', function () {
            form.reset();
            document.getElementById('campoId').value = '';
            document.getElementById('modalCadastroLabel').textContent = 'Novo evento';
        });

        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-editar');
            if (!btn) { return; }
            var d = btn.dataset;
            form.reset();
            document.getElementById('campoId').value = d.id;
            form.titulo.value    = d.titulo;
            form.tipo.value      = d.tipo;
            form.descricao.value = d.descricao;
            form.data.value      = d.data;
            form.horario.value   = d.horario;
            form.local.value     = d.local;
            document.getElementById('modalCadastroLabel').textContent = 'Editar evento';
        });
    </script>
</body>
</html>
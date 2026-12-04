<?php
require_once __DIR__ . '/../auth/access.php';
require_once __DIR__ . '/../drive/connection.php';

$stmt = $conn->prepare("
    SELECT titulo, tipo, data_evento, horario, local
    FROM eventos
    WHERE data_evento >= CURDATE()
    ORDER BY data_evento, horario
    LIMIT 5
");
$stmt->execute();
$proximos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$resumo = ['valor' => ['qtd' => 0, 'soma' => 0], 'voluntario' => ['qtd' => 0], 'itens' => ['qtd' => 0], 'outro' => ['qtd' => 0]];
foreach ($conn->query("SELECT tipo, COUNT(*) AS qtd, COALESCE(SUM(valor), 0) AS soma FROM apoios GROUP BY tipo") as $linha) {
    $resumo[$linha['tipo']]['qtd']  = (int) $linha['qtd'];
    $resumo[$linha['tipo']]['soma'] = (float) $linha['soma'];
}
$totalApoios = array_sum(array_column($resumo, 'qtd'));
$apoiosNovos = (int) $conn->query("SELECT COUNT(*) FROM apoios WHERE status = 'novo'")->fetchColumn();

$stmt = $conn->prepare("
    SELECT tipo, valor, nome, status, created_at
    FROM apoios
    ORDER BY created_at DESC, id DESC
    LIMIT 5
");
$stmt->execute();
$ultimos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalConteudos = (int) $conn->query("SELECT COUNT(*) FROM conteudos")->fetchColumn();

$nomesApoio   = ['valor' => 'Doação em valor', 'voluntario' => 'Voluntário', 'itens' => 'Doação de itens', 'outro' => 'Outra forma'];
$coresStatus  = ['novo' => 'text-bg-warning', 'em contato' => 'text-bg-info', 'concluido' => 'text-bg-success'];
$meses        = [1 => 'jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
$dinheiro     = fn($v) => 'R$ ' . number_format($v, 2, ',', '.');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Equovali</title>
    <link rel="shortcut icon" href="../../public/assets/imgs/logo-icone.png" type="image/x-icon">
    <link rel="stylesheet" href="../../public/assets/bootstrap/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../public/assets/css/admin.css">
    <style>
        .navbar-nav .nav-link {
            font-weight: 500;
            border-radius: 0.375rem;
            transition: background-color 0.2s, color 0.2s;
        }
        .navbar-nav .nav-link:hover {
            background-color: #f8f9fa;
            color: #0d6efd;
        }
        .navbar-nav .nav-link.active {
            color: #0d6efd;
            background-color: rgba(13, 110, 253, 0.08);
        }
    </style>
</head>
<body>
    <?php include __DIR__ . "/header.php" ?>

    <main class="admin-pagina container-fluid px-4">
        <div class="admin-topo">
            <h1>Olá, <?= h($_SESSION['usuario_nome']) ?>!</h1>
        </div>

        <section class="painel-secao">
            <div class="painel-secao-topo">
                <h2>Apoios</h2>
                <a href="apoios/apoios.php">Ver todos os apoios &rarr;</a>
            </div>

            <div class="painel-total">
                <span class="painel-total-numero"><?= $totalApoios ?></span>
                <span>apoios recebidos<?php if ($apoiosNovos): ?> &middot; <strong><?= $apoiosNovos ?> novo<?= $apoiosNovos > 1 ? 's' : '' ?></strong> para atender<?php endif; ?></span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <a href="apoios/apoios.php" class="painel-card">
                        <small>Doações em valor</small>
                        <strong><?= h($dinheiro($resumo['valor']['soma'])) ?></strong>
                        <span><?= $resumo['valor']['qtd'] ?> doaç<?= $resumo['valor']['qtd'] === 1 ? 'ão' : 'ões' ?></span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="apoios/apoios.php" class="painel-card">
                        <small>Voluntários</small>
                        <strong><?= $resumo['voluntario']['qtd'] ?></strong>
                        <span>pessoa<?= $resumo['voluntario']['qtd'] === 1 ? '' : 's' ?> querendo ajudar</span>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="apoios/apoios.php" class="painel-card">
                        <small>Doações de itens</small>
                        <strong><?= $resumo['itens']['qtd'] ?></strong>
                        <span>ração, alimentos e materiais</span>
                    </a>
                </div>
            </div>

            <h3 class="painel-subtitulo">Últimos apoios</h3>

            <?php if (!$ultimos): ?>
                <p class="painel-vazio">Ainda não chegou nenhum apoio.</p>
            <?php endif; ?>

            <ul class="painel-lista">
                <?php foreach ($ultimos as $apoio): ?>
                    <li>
                        <div class="painel-item">
                            <strong><?= h($apoio['nome']) ?></strong>
                            <small>
                                <?= h($nomesApoio[$apoio['tipo']]) ?>
                                <?php if ($apoio['valor'] !== null): ?> &middot; <?= h($dinheiro($apoio['valor'])) ?><?php endif; ?>
                                &middot; <?= h(date('d/m/Y', strtotime($apoio['created_at']))) ?>
                            </small>
                        </div>
                        <span class="badge <?= h($coresStatus[$apoio['status']] ?? 'text-bg-secondary') ?>"><?= h($apoio['status']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <div class="row g-3 painel-linha">
            <div class="col-lg-8">
            <section class="painel-secao">
                <div class="painel-secao-topo">
                    <h2>Próximos eventos</h2>
                    <a href="eventos/eventos.php">Gerenciar eventos &rarr;</a>
                </div>

                <?php if (!$proximos): ?>
                    <p class="painel-vazio">Nenhum evento marcado. <a href="eventos/eventos.php">Cadastre o primeiro</a>.</p>
                <?php endif; ?>

                <ul class="painel-lista">
                    <?php foreach ($proximos as $evento):
                        $data = new DateTimeImmutable($evento['data_evento']); ?>
                        <li>
                            <div class="painel-data">
                                <span><?= $data->format('j') ?></span>
                                <small><?= $meses[(int) $data->format('n')] ?></small>
                            </div>
                            <div class="painel-item">
                                <strong><?= h($evento['titulo']) ?></strong>
                                <small>
                                    <?= h($evento['tipo']) ?>
                                    <?php if ($evento['horario']): ?> &middot; <?= h(substr($evento['horario'], 0, 5)) ?><?php endif; ?>
                                    <?php if ($evento['local']): ?> &middot; <?= h($evento['local']) ?><?php endif; ?>
                                </small>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
            </div>
            <div class="col-lg-4">
            <section class="painel-secao">
                <div class="painel-secao-topo">
                    <h2>Conteúdos do site</h2>
                    <a href="conteudos/conteudos.php">Gerenciar conteúdos &rarr;</a>
                </div>
                <a href="conteudos/conteudos.php" class="painel-card">
                    <small>Conteúdos cadastrados</small>
                    <strong><?= $totalConteudos ?></strong>
                    <span>textos mostrados na página "O que fazemos"</span>
                </a>
            </section>
            </div>
        </div>
    </main>

    <script src="../../public/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
require_once __DIR__ . '/../source/auth/session.php';
require_once __DIR__ . '/../source/helpers.php';
require_once __DIR__ . '/../source/drive/connection.php';

$entidade = $conn->query("SELECT nome, endereco, descricao FROM entidade ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$entidade = $entidade ?: ['nome' => 'Equovali', 'endereco' => '', 'descricao' => ''];

$contatos = ['email' => [], 'telefone' => [], 'whatsapp' => [], 'instagram' => [], 'facebook' => []];
foreach ($conn->query("SELECT tipo, valor, rotulo FROM contatos WHERE ativo = 1 ORDER BY ordem, id") as $c) {
    $contatos[$c['tipo']][] = $c;
}

$somenteNumeros = fn($v) => preg_replace('/\D/', '', (string) $v);

$linkWhats = null;
if ($contatos['whatsapp']) {
    $w = $contatos['whatsapp'][0]['valor'];
    if (stripos($w, 'http') === 0) {
        $linkWhats = $w;
    } else {
        $n = $somenteNumeros($w);
        $linkWhats = 'https://wa.me/' . (strlen($n) <= 11 ? '55' . $n : $n);
    }
}
$linkInstagram = $contatos['instagram'][0]['valor'] ?? null;
$linkFacebook  = $contatos['facebook'][0]['valor'] ?? null;

$servicos = [];
foreach ($conn->query("SELECT chave, corpo FROM conteudos ORDER BY id") as $c) {
    $linhas = array_values(array_filter(array_map('trim', preg_split('/\R/', $c['corpo'])), 'strlen'));
    $servicos[] = [
        'titulo'  => $c['chave'],
        'chamada' => $linhas[0] ?? '',
        'pontos'  => array_slice($linhas, 1),
    ];
}

$mesesCurto = [1 => 'jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
$mesesLongo = [1 => 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];

$eventos = $conn->query("
    SELECT titulo, tipo, descricao, data_evento, horario, local
    FROM eventos
    ORDER BY data_evento
    LIMIT 200
")->fetchAll(PDO::FETCH_ASSOC);

$hoje = new DateTimeImmutable('today');
foreach ($eventos as &$ev) { $ev['dec'] = new DateTimeImmutable($ev['data_evento']); }
unset($ev);

$proximos = array_values(array_filter($eventos, fn($e) => $e['dec'] >= $hoje));
$passados = array_values(array_filter($eventos, fn($e) => $e['dec'] < $hoje));
usort($proximos, fn($a, $b) => $a['dec'] <=> $b['dec']);
usort($passados, fn($a, $b) => $b['dec'] <=> $a['dec']);

$destaque = $proximos[0] ?? null;
$demais   = array_merge(array_slice($proximos, 1), array_slice($passados, 0, 6));

$dataExtenso = fn($e) => $e['dec']->format('j') . ' de ' . $mesesLongo[(int) $e['dec']->format('n')] . ' de ' . $e['dec']->format('Y');
$horaTexto   = fn($e) => $e['horario'] ? str_replace(':', 'h', substr($e['horario'], 0, 5)) : '';

$cartaoEvento = function (array $e, bool $encerrado) use ($mesesCurto, $dataExtenso): string {
    return sprintf(
        '<article class="evento-card%s">'
        . '<div class="evento-data" aria-hidden="true"><span class="dia">%s</span><span class="mes">%s</span></div>'
        . '<div class="evento-info"><span class="evento-tipo">%s</span>%s<h3>%s</h3>'
        . '<p class="evento-meta"><span class="icone icone-calendario"></span><time datetime="%s">%s</time></p>%s</div>'
        . '</article>',
        $encerrado ? ' evento-card--encerrado' : '',
        $e['dec']->format('j'),
        $mesesCurto[(int) $e['dec']->format('n')],
        h($e['tipo']),
        $encerrado ? '<span class="evento-selo">Encerrado</span>' : '',
        h($e['titulo']),
        $e['dec']->format('Y-m-d'),
        h($dataExtenso($e)),
        $e['local'] ? '<p class="evento-meta"><span class="icone icone-local"></span>' . h($e['local']) . '</p>' : ''
    );
};

$valoresSugeridos = [20, 50, 100, 200];

$formasDeAjudar = [
    'valor'      => ['titulo' => 'Doar um valor',  'sub' => 'Uma vez ou todo mês',   'icone' => 'icone-doacao'],
    'voluntario' => ['titulo' => 'Ser voluntário', 'sub' => 'Doe seu tempo',         'icone' => 'icone-voluntario'],
    'itens'      => ['titulo' => 'Doar itens',     'sub' => 'Ração, feno, materiais', 'icone' => 'icone-presente'],
    'outro'      => ['titulo' => 'Outra forma',    'sub' => 'Parcerias e ideias',    'icone' => 'icone-conversa'],
];
$forma = $_GET['forma'] ?? 'valor';
if (!isset($formasDeAjudar[$forma])) {
    $forma = 'valor';
}

$aviso = $_SESSION['apoio_aviso'] ?? null;
unset($_SESSION['apoio_aviso']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($entidade['nome']) ?></title>
    <link rel="shortcut icon" href="assets/imgs/logo-icone.png" type="image/x-icon">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/principal.css?v=<?= filemtime(__DIR__ . '/assets/css/principal.css') ?>">
    <link rel="stylesheet" href="assets/css/paralaxe.css?v=<?= filemtime(__DIR__ . '/assets/css/paralaxe.css') ?>">
</head>
<body style="background: linear-gradient(135deg, #0E2918 0%, #1B4729 55%, #285E34 100%); min-height: 100vh;">
    <header class="site-header">
        <nav class="navbar navbar-expand-md navbar-dark justify-content-between align-items-center container">
            <a class="navbar-brand" href="./">
                <img src="assets/imgs/logo-icone.png" alt="<?= h($entidade['nome']) ?>" style="width: 50px;">
            </a>

            <button class="navbar-toggler me-2 button-buger" type="button"
                    data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                    aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
                <span class="hamburguer" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav me-auto acessos">
                    <li class="nav-item"><a class="nav-link" href="#inicio">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="#o-que-fazemos">O que fazemos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#eventos">Eventos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#doe-agora">Doe agora</a></li>
                </ul>

                <ul class="navbar-nav flex-row gap-3 social">
                    <?php if ($linkInstagram): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= h($linkInstagram) ?>"
                           target="_blank" rel="noopener noreferrer" aria-label="Instagram da <?= h($entidade['nome']) ?>">
                            <span class="icone icone-instagram"></span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if ($linkFacebook): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= h($linkFacebook) ?>"
                           target="_blank" rel="noopener noreferrer" aria-label="Facebook da <?= h($entidade['nome']) ?>">
                            <span class="icone icone-facebook"></span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if ($linkWhats): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= h($linkWhats) ?>"
                           target="_blank" rel="noopener noreferrer" aria-label="WhatsApp da <?= h($entidade['nome']) ?>">
                            <span class="icone icone-whatsapp"></span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>
    <main>
        <section id="inicio" class="apresentacao">
            <div>
                <p class="saudacao">Oi! Nós somos a</p>
                <h1 class="hero-nome"><?= h($entidade['nome']) ?></h1>
                <p class="hero-sub">Associação de Famílias e Apoiadores de Equoterapia do Alto Vale do Itajaí</p>
            </div>
        </section>
        <section id="sobre" class="hero container pt-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <p class="hero-texto">
                        Atendemos <strong>crianças, adolescentes e adultos</strong> com deficiência
                        ou necessidades especiais em Rio do Sul e região.
                    </p>
                    <p class="hero-texto">
                        Tudo <strong>de graça</strong>, mantido por parcerias, doações e voluntários.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a class="botao botao-destaque" href="#doe-agora">Doe agora</a>
                        <a class="botao botao-borda" href="#o-que-fazemos">Veja o que fazemos</a>
                    </div>

                    <?php if ($linkInstagram || $linkFacebook): ?>
                    <p class="hero-redes mt-4 mb-0">
                        E também no
                        <?php if ($linkInstagram): ?>
                        <a href="<?= h($linkInstagram) ?>" target="_blank" rel="noopener noreferrer">
                            <span class="icone icone-instagram"></span>
                            Instagram
                        </a>
                        <?php endif; ?>
                        <?php if ($linkInstagram && $linkFacebook): ?>e<?php endif; ?>
                        <?php if ($linkFacebook): ?>
                        <a href="<?= h($linkFacebook) ?>" target="_blank" rel="noopener noreferrer">
                            <span class="icone icone-facebook"></span>
                            Facebook.
                        </a>
                        <?php endif; ?>
                    </p>
                    <?php endif; ?>
                </div>

                <!-- Imagens -->
                <div class="col-lg-6">
                    <div class="sobre-fotos">
                        <img class="sobre-foto" src="assets/imgs/hero/passeio-a-cavalo.png" alt="Criança durante um passeio a cavalo, acompanhada por um profissional da equipe">
                        <img class="sobre-foto sobre-foto--baixo" src="assets/imgs/hero/ilustracao-equoterapia.jpg" alt="Ilustração de uma criança de capacete montada em um cavalo, ao lado de um adulto de chapéu que segura as rédeas">
                    </div>
                </div>

            </div>
        </section>

        <!-- Cena em parallax -->
        <div class="paralaxe-cena" aria-hidden="true">
            <div class="paralaxe-fundo">
                <div class="paralaxe-nuvens"></div>
                <div class="paralaxe-morros"></div>
            </div>
            <div class="paralaxe-chao"></div>
            <div class="paralaxe-cavalos">
                <span class="sombra potro"></span>
                <span class="sombra adulto"></span>
                <img class="potro" src="assets/imgs/cenario/potro.png" alt="">
                <img class="adulto" src="assets/imgs/cenario/cavalo-adulto.png" alt="">
            </div>
        </div>

        <div class="terra">
            <section id="o-que-fazemos" class="o-que-fazemos container py-5">
                <h2>O que fazemos:</h2>

                <?php foreach ($servicos as $servico): ?>
                    <article class="servico">
                        <div class="servico-rotulo">
                            <h3><?= h($servico['titulo']) ?></h3>
                        </div>

                        <div class="servico-conteudo">
                            <h4><?= h($servico['chamada']) ?></h4>
                            <?php if ($servico['pontos']): ?>
                                <ul>
                                    <?php foreach ($servico['pontos'] as $ponto): ?>
                                        <li><?= h($ponto) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        </div>

        <section id="eventos" class="eventos">
            <svg class="onda" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                <path d="M0,80 H1440 V40 C1200,0 960,70 720,40 C480,10 240,70 0,30 Z"/>
            </svg>

            <div class="container">
                <div class="eventos-titulo text-center mb-5">
                    <h2>Eventos</h2>
                    <p>Acompanhe o que vem por aí e relembre o que já realizamos.</p>
                </div>

                <?php if (!$destaque && !$demais): ?>
                    <p class="text-center">Em breve teremos novidades por aqui.</p>
                <?php endif; ?>

                <div class="eventos-layout">
                    <?php if ($destaque):
                        $dias = (int) $hoje->diff($destaque['dec'])->days;
                        $contagem = $dias === 0 ? 'É hoje!' : ($dias === 1 ? 'É amanhã!' : "Faltam {$dias} dias");
                    ?>
                        <article class="evento-destaque" aria-labelledby="destaque-titulo">
                            <span class="destaque-rotulo">Próximo evento</span>
                            <div class="destaque-corpo">
                                <div class="destaque-data" aria-hidden="true">
                                    <span class="dia"><?= $destaque['dec']->format('j') ?></span>
                                    <span class="mes"><?= $mesesCurto[(int) $destaque['dec']->format('n')] ?></span>
                                </div>
                                <div>
                                    <span class="evento-tipo evento-tipo--claro"><?= h($destaque['tipo']) ?></span>
                                    <h3 id="destaque-titulo"><?= h($destaque['titulo']) ?></h3>
                                </div>
                            </div>
                            <?php if ($destaque['descricao']): ?>
                                <p class="destaque-desc"><?= h($destaque['descricao']) ?></p>
                            <?php endif; ?>
                            <ul class="destaque-meta">
                                <li><span class="icone icone-calendario"></span>
                                    <time datetime="<?= $destaque['dec']->format('Y-m-d') ?>"><?= h($dataExtenso($destaque)) ?></time></li>
                                <?php if ($destaque['horario']): ?>
                                    <li><span class="icone icone-relogio"></span><?= h($horaTexto($destaque)) ?></li>
                                <?php endif; ?>
                                <?php if ($destaque['local']): ?>
                                    <li><span class="icone icone-local"></span><?= h($destaque['local']) ?></li>
                                <?php endif; ?>
                            </ul>
                            <span class="destaque-contagem"><?= h($contagem) ?></span>
                        </article>
                    <?php endif; ?>

                    <?php if ($demais): ?>
                        <div>
                            <input type="checkbox" id="eventosPausa" class="eventos-pausa-check">
                            <div class="eventos-lista" role="region" aria-label="Outros eventos, em rotação"
                                 style="--duracao: <?= max(24, count($demais) * 8) ?>s">
                                <div class="eventos-trilho">
                                    <div class="eventos-grupo">
                                        <?php foreach ($demais as $e) { echo $cartaoEvento($e, $e['dec'] < $hoje); } ?>
                                    </div>
                                    <div class="eventos-grupo" aria-hidden="true" inert>
                                        <?php foreach ($demais as $e) { echo $cartaoEvento($e, $e['dec'] < $hoje); } ?>
                                    </div>
                                </div>
                            </div>
                            <label for="eventosPausa" class="eventos-pausa">
                                <span class="txt-pausar">Pausar rotação</span><span class="txt-retomar">Retomar rotação</span>
                            </label>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section id="doe-agora" class="doacao">
            <svg class="onda" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                <path d="M0,0 H1440 V30 C1200,80 960,10 720,40 C480,70 240,10 0,50 Z"/>
            </svg>

            <div class="container">
                <header class="doacao-topo text-center">
                    <span class="doacao-selo"><span class="icone icone-doacao"></span> Faça parte</span>
                    <h2>Quer ajudar? Como você prefere?</h2>
                    <p>Escolha uma forma. Todas ajudam a manter a equoterapia gratuita.</p>
                </header>

                <div class="doacao-opcoes" aria-label="Forma de ajudar">
                    <?php foreach ($formasDeAjudar as $chave => $f): ?>
                        <a href="?forma=<?= h($chave) ?>#doe-agora" class="<?= $forma === $chave ? 'ativa' : '' ?>"<?= $forma === $chave ? ' aria-current="true"' : '' ?>>
                            <span class="icone <?= h($f['icone']) ?>"></span><strong><?= h($f['titulo']) ?></strong><small><?= h($f['sub']) ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="doacao-painel">
                    <?php if ($forma === 'valor'): ?>
                    <form class="doacao-form" method="post" action="apoio.php">
                        <input type="hidden" name="tipo" value="valor">
                        <input type="text" name="site" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
                        <h3>Escolha um valor</h3>

                        <div class="chips mb-3" role="group" aria-label="Frequência">
                            <input type="radio" name="recorrencia" id="freq-unica" value="unica" checked>
                            <label for="freq-unica">Uma vez</label>
                            <input type="radio" name="recorrencia" id="freq-mensal" value="mensal">
                            <label for="freq-mensal">Todo mês</label>
                        </div>

                        <div class="chips mb-3" role="group" aria-label="Valor da doação">
                            <?php foreach ($valoresSugeridos as $i => $v): ?>
                                <input type="radio" name="valor" id="valor-<?= (int) $v ?>" value="<?= (int) $v ?>"<?= $i === 1 ? ' checked' : '' ?>>
                                <label for="valor-<?= (int) $v ?>">R$ <?= (int) $v ?></label>
                            <?php endforeach; ?>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="valorOutro">Outro valor (R$), se preferir</label>
                                <input class="form-control" type="number" name="valor_outro" id="valorOutro" min="1" step="1" inputmode="numeric" placeholder="Ex.: 75">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="nomeDoador">Seu nome (opcional)</label>
                                <input class="form-control" type="text" name="nome" id="nomeDoador" maxlength="120" autocomplete="name">
                            </div>
                        </div>

                        <button type="submit" class="botao botao-destaque w-100 justify-content-center">Quero doar</button>
                        <p class="doacao-demo mb-0">Sua intenção é registrada e a equipe entra em contato para combinar a doação.</p>
                    </form>
                    <?php endif; ?>

                    <?php if ($forma === 'voluntario'): ?>
                    <form class="doacao-form" method="post" action="apoio.php">
                        <input type="hidden" name="tipo" value="voluntario">
                        <input type="text" name="site" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
                        <h3>Quero ser voluntário</h3>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="volNome">Seu nome</label>
                                <input class="form-control" type="text" name="nome" id="volNome" maxlength="120" autocomplete="name" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="volContato">WhatsApp ou telefone</label>
                                <input class="form-control" type="tel" name="contato" id="volContato" maxlength="150" autocomplete="tel" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="volQuando">Quando você pode ajudar?</label>
                                <select class="form-select" name="quando" id="volQuando">
                                    <option>Durante a semana</option>
                                    <option>Aos fins de semana</option>
                                    <option>Só em eventos</option>
                                    <option>Ainda não sei</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="volSobre">Conte um pouco sobre você (opcional)</label>
                                <textarea class="form-control" name="sobre" id="volSobre" rows="3" maxlength="1000"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="botao botao-destaque w-100 justify-content-center">Quero ser voluntário</button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>

                    <?php if ($forma === 'itens'): ?>
                    <form class="doacao-form" method="post" action="apoio.php">
                        <input type="hidden" name="tipo" value="itens">
                        <input type="text" name="site" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
                        <h3>O que você quer doar?</h3>
                        <div class="row g-2 mb-3">
                            <?php foreach (['Ração e feno', 'Materiais de montaria', 'Alimentos para eventos', 'Materiais de limpeza', 'Outros itens'] as $k => $item): ?>
                                <div class="col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="itens[]" id="item-<?= $k ?>" value="<?= h($item) ?>">
                                        <label class="form-check-label" for="item-<?= $k ?>"><?= h($item) ?></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="itensNome">Seu nome</label>
                                <input class="form-control" type="text" name="nome" id="itensNome" maxlength="120" autocomplete="name" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="itensContato">WhatsApp ou telefone</label>
                                <input class="form-control" type="tel" name="contato" id="itensContato" maxlength="150" autocomplete="tel" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="botao botao-destaque w-100 justify-content-center">Quero doar itens</button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>

                    <?php if ($forma === 'outro'): ?>
                    <form class="doacao-form" method="post" action="apoio.php">
                        <input type="hidden" name="tipo" value="outro">
                        <input type="text" name="site" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px">
                        <h3>Conte como você gostaria de ajudar</h3>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="outroMsg">Sua ideia ou proposta</label>
                                <textarea class="form-control" name="mensagem" id="outroMsg" rows="4" maxlength="1000" placeholder="Parceria, divulgação, um evento, uma ideia…"></textarea>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="outroNome">Seu nome</label>
                                <input class="form-control" type="text" name="nome" id="outroNome" maxlength="120" autocomplete="name" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="outroContato">E-mail ou telefone</label>
                                <input class="form-control" type="text" name="contato" id="outroContato" maxlength="150" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="botao botao-destaque w-100 justify-content-center">Enviar</button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>

                    <?php if ($aviso): ?>
                        <p class="doacao-aviso<?= $aviso['ok'] ? '' : ' doacao-aviso--erro' ?>" role="status"><?= h($aviso['mensagem']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container pt-5 pb-4">
            <div class="row g-5">

                <!-- Marca -->
                <div class="col-lg-4">
                    <img class="footer-logo mb-3" src="assets/imgs/logo-icone.png" alt="Logo da <?= h($entidade['nome']) ?>">
                    <h2 class="mb-2"><?= h($entidade['nome']) ?></h2>
                    <?php if ($entidade['descricao']): ?>
                        <p class="mb-2"><strong class="text-white"><?= h($entidade['descricao']) ?></strong></p>
                    <?php endif; ?>
                    <p class="mb-0">
                        Associação de Famílias e Apoiadores de Equoterapia do Alto Vale do Itajaí.
                        Atendimentos gratuitos para crianças, adolescentes e adultos com deficiência
                        ou necessidades especiais.
                    </p>
                </div>

                <!-- Links -->
                <div class="col-6 col-lg-2">
                    <h2>Links</h2>
                    <ul>
                        <li><a href="#inicio">Início</a></li>
                        <li><a href="#o-que-fazemos">O que fazemos</a></li>
                        <li><a href="#eventos">Eventos</a></li>
                        <li><a href="#doe-agora">Doe agora</a></li>
                    </ul>
                </div>

                <!-- Contato -->
                <div class="col-lg-4">
                    <h2>Contato</h2>
                    <ul class="footer-contato">
                        <?php foreach ($contatos['telefone'] as $telefone): ?>
                            <li>
                                <span class="icone icone-telefone"></span>
                                <a href="tel:+55<?= h($somenteNumeros($telefone['valor'])) ?>"><?= h($telefone['valor']) ?></a>
                            </li>
                        <?php endforeach; ?>
                        <?php foreach ($contatos['email'] as $email): ?>
                            <li>
                                <span class="icone icone-conversa"></span>
                                <a href="mailto:<?= h($email['valor']) ?>"><?= h($email['valor']) ?></a>
                            </li>
                        <?php endforeach; ?>
                        <li>
                            <span class="icone icone-local"></span>
                            <span>
                                <strong class="text-white">Onde atendemos:</strong><br>
                                Parque Municipal de Eventos, Rua 7 de Setembro, 215, Centro,
                                Agronômica - SC
                            </span>
                        </li>
                        <?php if ($entidade['endereco']): ?>
                        <li>
                            <span class="icone icone-local"></span>
                            <span>
                                <strong class="text-white">Endereço em Rio do Sul:</strong><br>
                                <?= h($entidade['endereco']) ?>
                            </span>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Redes -->
                <div class="col-6 col-lg-2">
                    <h2>Redes sociais</h2>
                    <div class="footer-social">
                        <?php if ($linkInstagram): ?>
                        <a href="<?= h($linkInstagram) ?>" target="_blank"
                            rel="noopener noreferrer" aria-label="Instagram da <?= h($entidade['nome']) ?>">
                            <span class="icone icone-instagram"></span>
                        </a>
                        <?php endif; ?>
                        <?php if ($linkFacebook): ?>
                        <a href="<?= h($linkFacebook) ?>" target="_blank"
                            rel="noopener noreferrer" aria-label="Facebook da <?= h($entidade['nome']) ?>">
                            <span class="icone icone-facebook"></span>
                        </a>
                        <?php endif; ?>
                        <?php if ($linkWhats): ?>
                        <a href="<?= h($linkWhats) ?>" target="_blank"
                            rel="noopener noreferrer" aria-label="WhatsApp da <?= h($entidade['nome']) ?>">
                            <span class="icone icone-whatsapp"></span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- Mapa -->
            <div class="footer-mapa mt-5">
                <iframe title="Mapa com a localização da Equovali Equoterapia"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3545.8982728684878!2d-49.74913742454749!3d-27.285062476426972!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94dfc760409ab951%3A0x1965eb5264292f81!2sEquovali%20Equoterapia!5e0!3m2!1spt-BR!2sbr!4v1795750858508!5m2!1spt-BR!2sbr"
                    allowfullscreen="" loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin">
                </iframe>
            </div>

            <div class="footer-direitos mt-5 pt-4 text-center">
                &copy; <?= date('Y') ?> <?= h($entidade['nome']) ?> &ndash; Associação de Famílias e Apoiadores de
                Equoterapia do Alto Vale do Itajaí. Todos os direitos reservados.
            </div>
        </div>
    </footer>

    <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var cena = document.querySelector('.paralaxe-cena');
            var img = cena && cena.querySelector('.paralaxe-fundo');
            if (!img || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            var aguardando = false;

            function atualizar() {
                aguardando = false;
                var r = cena.getBoundingClientRect();
                var vh = window.innerHeight;
                if (r.bottom < 0 || r.top > vh) return;

                var progresso = (vh - r.top) / (vh + r.height);
                var max = r.height * 0.05;
                img.style.transform = 'translate3d(0,' + ((progresso - 0.5) * 2 * max).toFixed(1) + 'px,0)';
            }

            function aoRolar() {
                if (!aguardando) {
                    aguardando = true;
                    requestAnimationFrame(atualizar);
                }
            }

            window.addEventListener('scroll', aoRolar, { passive: true });
            window.addEventListener('resize', aoRolar);
            atualizar();
        })();
    </script>
</body>
</html>

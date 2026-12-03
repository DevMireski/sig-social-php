<?php
$telefones = ['(47) 98841-4192', '(47) 98814-8688', '(47) 99106-0532'];
$linkWhats = 'https://wa.me/555547988414192';

require_once __DIR__ . '/../source/helpers.php';
require_once __DIR__ . '/../source/drive/connection.php';

$stmt = $conn->prepare("
    SELECT titulo, tipo, descricao, data_evento, horario, local
    FROM eventos
    WHERE data_evento >= CURDATE()
    ORDER BY data_evento, horario
    LIMIT 4
");
$stmt->execute();
$eventos   = $stmt->fetchAll(PDO::FETCH_ASSOC);
$principal = array_shift($eventos);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equovali</title>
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
                <img src="assets/imgs/logo-icone.png" alt="Equovali" style="width: 50px;">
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
                    <li class="nav-item"><a class="nav-link" href="#quem-somos">Quem Somos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#doe-agora">Doe agora</a></li>
                </ul>

                <ul class="navbar-nav flex-row gap-3 social">
                    <li class="nav-item">
                        <a class="nav-link" href="https://www.instagram.com/equovaliequoterapia/"
                           target="_blank" rel="noopener noreferrer" aria-label="Instagram da Equovali">
                            <span class="icone icone-instagram"></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://www.facebook.com/EQUOVALI/?locale=pt_BR"
                           target="_blank" rel="noopener noreferrer" aria-label="Facebook da Equovali">
                            <span class="icone icone-facebook"></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= htmlspecialchars($linkWhats) ?>"
                           target="_blank" rel="noopener noreferrer" aria-label="WhatsApp da Equovali">
                            <span class="icone icone-whatsapp"></span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <main>
        <section id="inicio" class="apresentacao">
            <div>
                <p class="saudacao">Oi! Nós somos a</p>
                <h1 class="hero-nome">Equovali</h1>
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

                    <p class="hero-redes mt-4 mb-0">
                        E também no
                        <a href="https://www.instagram.com/equovaliequoterapia/" target="_blank" rel="noopener noreferrer">
                            <span class="icone icone-instagram"></span>
                            Instagram
                        </a>
                        e
                        <a href="https://www.facebook.com/EQUOVALI/?locale=pt_BR" target="_blank" rel="noopener noreferrer">
                            <span class="icone icone-facebook"></span>
                            Facebook.
                        </a>
                    </p>
                </div>

                <!-- Imagens -->
                <div class="col-lg-6">
                    <div class="sobre-fotos">
                        <img class="sobre-foto"
                             src="assets/imgs/hero/passeio-a-cavalo.png"
                             alt="Criança durante um passeio a cavalo, acompanhada por um profissional da equipe">
                        <img class="sobre-foto sobre-foto--baixo"
                             src="assets/imgs/hero/ilustracao-equoterapia.jpg"
                             alt="Ilustração de uma criança de capacete montada em um cavalo, ao lado de um adulto de chapéu que segura as rédeas">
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
                        <h3><?= htmlspecialchars($servico['titulo']) ?></h3>
                        <p><?= htmlspecialchars($servico['subtitulo']) ?></p>
                    </div>

                    <div class="servico-conteudo">
                        <!-- Espaço para fotos 
                        <div class="d-flex gap-2 mb-4">
                            <img src="assets/imgs/..." alt="..." class="rounded-4" height="200">
                        </div>-->
                        <h4><?= htmlspecialchars($servico['chamada']) ?></h4>
                        <ul>
                            <?php foreach ($servico['pontos'] as $ponto): ?>
                                <li><?= htmlspecialchars($ponto) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
        </div>

        <section id="eventos" class="bg-white">
            <div class="container py-5">
                <h2>Eventos</h2>
                <p class="mb-4">Acompanhe o que vem por aí.</p>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="border rounded-4 p-4 h-100">
                            <?php if ($principal): ?>
                                <span class="badge text-bg-success mb-2">Em destaque</span>
                                <h3><?= h($principal['titulo']) ?></h3>
                                <p class="text-muted mb-2">
                                    <?= h(date('d/m/Y', strtotime($principal['data_evento']))) ?>
                                    <?php if ($principal['horario']): ?> &middot; <?= h(substr($principal['horario'], 0, 5)) ?><?php endif; ?>
                                    <?php if ($principal['local']): ?> &middot; <?= h($principal['local']) ?><?php endif; ?>
                                </p>
                                <p class="mb-0"><?= h($principal['descricao']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6 d-flex flex-column gap-3">
                        <?php foreach ($eventos as $evento): ?>
                            <div class="border rounded-4 p-3">
                                <h4 class="h6 mb-1"><?= h($evento['titulo']) ?></h4>
                                <p class="mb-0 small text-muted">
                                    <?= h(date('d/m/Y', strtotime($evento['data_evento']))) ?>
                                    <?php if ($evento['horario']): ?> &middot; <?= h(substr($evento['horario'], 0, 5)) ?><?php endif; ?>
                                    <?php if ($evento['local']): ?> &middot; <?= h($evento['local']) ?><?php endif; ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="doe-agora" class="bg-white border-top">
            <div class="container py-5">
                <h2>Quer ajudar? Como você prefere?</h2>
                <p class="mb-4">Escolha uma forma.</p>

                <div class="row g-3 mb-5">
                    <div class="col-6 col-md-3">
                        <button type="button" class="btn btn-outline-success w-100 py-3">
                            <img src="assets/icons/hand-holding-heart-solid-full.svg" alt="" width="28" height="28"><br>
                            Doar um valor
                        </button>
                    </div>
                    <div class="col-6 col-md-3">
                        <button type="button" class="btn btn-outline-success w-100 py-3">
                            <img src="assets/icons/handshake-angle-solid-full.svg" alt="" width="28" height="28"><br>
                            Ser voluntário
                        </button>
                    </div>
                    <div class="col-6 col-md-3">
                        <button type="button" class="btn btn-outline-success w-100 py-3">
                            <img src="assets/icons/gift-solid-full.svg" alt="" width="28" height="28"><br>
                            Doar itens
                        </button>
                    </div>
                    <div class="col-6 col-md-3">
                        <button type="button" class="btn btn-outline-success w-100 py-3">
                            <img src="assets/icons/comment-dots-solid-full.svg" alt="" width="28" height="28"><br>
                            Outra forma
                        </button>
                    </div>
                </div>

                <h3>Escolha um valor</h3>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button type="button" class="btn btn-outline-secondary">R$ 25</button>
                    <button type="button" class="btn btn-outline-secondary">R$ 50</button>
                    <button type="button" class="btn btn-outline-secondary">R$ 100</button>
                    <button type="button" class="btn btn-outline-secondary">Outro valor</button>
                </div>
                <button type="button" class="btn btn-success mt-4">Quero doar</button>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container pt-5 pb-4">
            <div class="row g-5">

                <!-- Marca -->
                <div class="col-lg-4">
                    <img class="footer-logo mb-3" src="assets/imgs/logo-icone.png" alt="Logo da Equovali">
                    <h2 class="mb-2">Equovali</h2>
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
                        <li><a href="#doe-agora">Doe agora</a></li>
                    </ul>
                </div>

                <!-- Contato -->
                <div class="col-lg-4">
                    <h2>Contato</h2>
                    <ul class="footer-contato">
                        <?php foreach ($telefones as $telefone): ?>
                            <li>
                                <span class="icone icone-telefone"></span>
                                <a href="tel:+55<?= preg_replace('/\D/', '', $telefone) ?>"><?= htmlspecialchars($telefone) ?></a>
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
                        <li>
                            <span class="icone icone-local"></span>
                            <span>
                                <strong class="text-white">Endereço em Rio do Sul:</strong><br>
                                Rua Leandro Dellagiustina, 330, Eugênio Schneider,
                                Rio do Sul - SC, CEP 89167-084
                            </span>
                        </li>
                    </ul>
                </div>

                <!-- Redes -->
                <div class="col-6 col-lg-2">
                    <h2>Redes sociais</h2>
                    <div class="footer-social">
                        <a href="https://www.instagram.com/equovaliequoterapia/" target="_blank"
                            rel="noopener noreferrer" aria-label="Instagram da Equovali">
                            <span class="icone icone-instagram"></span>
                        </a>
                        <a href="https://www.facebook.com/EQUOVALI/?locale=pt_BR" target="_blank"
                            rel="noopener noreferrer" aria-label="Facebook da Equovali">
                            <span class="icone icone-facebook"></span>
                        </a>
                        <a href="<?= htmlspecialchars($linkWhats) ?>" target="_blank"
                            rel="noopener noreferrer" aria-label="WhatsApp da Equovali">
                            <span class="icone icone-whatsapp"></span>
                        </a>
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
                &copy; <?= date('Y') ?> Equovali &ndash; Associação de Famílias e Apoiadores de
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

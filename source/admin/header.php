<?php
$rotaAtual = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$file = basename($rotaAtual);

$script = $_SERVER['SCRIPT_NAME'];
$admin  = substr($script, 0, strpos($script, '/source/admin') + strlen('/source/admin'));

?>
<header class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center fw-bold text-primary" href="#">
            <img class="login-logo" src="<?= $admin ?>/../../public/assets/imgs/logo-icone.png" alt="Equovali" style="width: 47px; height: 47px; border-radius: 10px;">
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuSistema" aria-controls="menuSistema" aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuSistema">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-1">
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($file == "painel.php") ? "active" : "" ?>" href="<?= $admin ?>/painel.php">Visão Geral</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($file == "eventos.php") ? "active" : "" ?>" href="<?= $admin ?>/eventos/eventos.php">Eventos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($file == "contatos.php") ? "active" : "" ?>" href="<?= $admin ?>/contatos/contatos.php">Contatos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($file == "conteudos.php") ? "active" : "" ?>" href="<?= $admin ?>/conteudos/conteudos.php">Conteúdos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($file == "apoios.php") ? "active" : "" ?>" href="<?= $admin ?>/apoios/apoios.php">Apoios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($file == "entidade.php") ? "active" : "" ?>" href="<?= $admin ?>/entidade/entidade.php">Entidade</a>
                </li>
                <?php if ($_SESSION['usuario_perfil'] === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link px-3 <?= ($file == "usuarios.php") ? "active" : "" ?>" href="<?= $admin ?>/usuarios/usuarios.php">Usuários</a>
                </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="d-none d-sm-block text-start lh-1">
                            <span class="d-block fw-semibold small"><?= h($_SESSION['usuario_nome']) ?></span>
                            <small class="text-muted" style="font-size: 0.75rem;"><?= h($_SESSION['usuario_perfil']) ?></small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-2" aria-labelledby="dropdownUser">
                        <li class="px-3 py-2 d-sm-none">
                            <span class="d-block fw-semibold"><?= h($_SESSION['usuario_nome']) ?></span>
                            <small class="text-muted"><?= h($_SESSION['usuario_perfil']) ?></small>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger fw-medium" href="<?= $admin ?>/../auth/logout.php">Sair</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
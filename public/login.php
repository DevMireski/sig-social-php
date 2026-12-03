<?php
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'domain' => '',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    
    session_start();

    $erro = null;

    require_once __DIR__ . '/../source/drive/connection.php';

    if(!empty($_SESSION['usuario_id'])) {
        header('Location: painel.php');
        exit;  
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['email']) && !empty($_POST['senha'])) {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $stmt = $conn->prepare("
            SELECT id, nome, email, ativo, perfil, senha_hash
            FROM usuarios
            WHERE email = :email AND ativo = 1
            LIMIT 1
        ");
        $stmt->bindValue(':email', trim($_POST['email']), PDO::PARAM_STR);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($_POST['senha'], $usuario['senha_hash'])) {
            unset($usuario['senha_hash']);

            session_regenerate_id(true);
            $_SESSION['usuario_id']     = $usuario['id'];
            $_SESSION['usuario_nome']   = $usuario['nome'];
            $_SESSION['usuario_email']  = $usuario['email'];
            $_SESSION['usuario_perfil'] = $usuario['perfil'];
            $_SESSION['ultimo_acesso']  = time();

            header('Location: painel.php');
            exit;
        }
        $erro = 'E-mail ou senha inválidos.';
    } else {
        $erro = 'Preencha e-mail e senha.';
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Entrar - Equovali</title>
    <link rel="shortcut icon" href="assets/imgs/logo-icone.png" type="image/x-icon">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <style>
        :root {
            --cor-primaria: #3B8734;
            --cor-primaria-hover: #2E6E28;
            --cor-verde-forte: #163B22;
            --cor-verde-suave: #EAF4EA;
            --texto-principal: #0C2113;
            --texto-secundario: #526056;
            --borda-suave: #D8E4D9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito';
        }

        .botao {
            display: inline-flex;
            align-items: center;
            padding: .8rem 1.6rem;
            border: 2px solid transparent;
            border-radius: 999px;
            font-weight: 800;
            text-decoration: none;
            transition: transform .25s ease, background-color .25s ease;
        }
                
        .pagina-login {
            min-height: 100vh;
            background: linear-gradient(135deg, #0E2918 0%, #1B4729 55%, #285E34 100%);
        }

        .login {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 4.5rem 1rem 2rem;
        }

        .login-voltar {
            position: absolute;
            top: 1.25rem;
            left: 1.25rem;
            padding: .4rem .9rem;
            border-radius: 999px;
            color: #fff;
            text-decoration: none;
            background: rgba(255, 255, 255, .12);
            transition: background-color .25s ease;
        }

        .login-voltar:hover {
            background: rgba(255, 255, 255, .22);
            color: #fff;
        }

        .login-cartao {
            width: 100%;
            max-width: 430px;
            padding: 1rem;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 28px 60px rgba(0, 0, 0, .35);
            text-align: center;
        }

        .login-logo {
            width: 84px;
            height: 84px;
            margin-bottom: 1rem;
            padding: 12px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 8px 20px rgba(18, 49, 28, 0.23);
            object-fit: contain;
        }

        .login-cartao h1 {
            margin-bottom: .25rem;
            font-size: 1.75rem;
            font-weight: 800;
        }

        .login-sub {
            margin-bottom: 1.5rem;
        }

        .login-cartao form { text-align: left; }
        .campo { margin-bottom: 1.1rem; }

        .campo label {
            display: block;
            margin-bottom: .35rem;
            font-weight: 700;
        }

        .campo input {
            width: 100%;
            padding: .8rem 1rem;
            border: 2px solid var(--borda-suave);
            border-radius: .9rem;
            background: #fff;
            color: var(--texto-principal);
            font-size: 1rem;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .campo input:focus {
            border-color: var(--cor-primaria);
            box-shadow: 0 0 0 .2rem rgba(59, 135, 52, .25);
            outline: 0;
        }
        
        .botao-verde {
            border: 0;
            background: var(--cor-primaria);
            color: #fff;
        }

        .botao-verde:hover,
        .botao-verde:focus-visible {
            background: var(--cor-primaria-hover);
            color: #fff;
        }

        @media (prefers-reduced-motion: reduce) {
            .login-voltar, .campo input { transition: none; }
        }
    </style>
</head>
<body class="pagina-login">
    <main class="login">
        <a class="login-voltar" href="./">Voltar ao site</a>

        <div class="login-cartao">
            <img class="login-logo" src="assets/imgs/logo-icone.png" alt="Equovali">
            <h1>Área restrita</h1>
            <p class="login-sub">Entre para gerenciar o conteúdo do site.</p>

            <form method="post" novalidate>
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" autocomplete="username" placeholder="nome@exemplo.com" required autofocus>
                </div>

                <div class="campo">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" autocomplete="current-password" required>
                </div>

                <?php if (isset($erro)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <button type="submit" class="botao botao-verde w-100 justify-content-center">Entrar</button>
            </form>
        </div>
    </main>
</body>
</html>

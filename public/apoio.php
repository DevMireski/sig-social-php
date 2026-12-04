<?php
// Recebe os formulários "Como ajudar" da home, grava em apoios e volta para a home.
require_once __DIR__ . '/../source/auth/session.php';
require_once __DIR__ . '/../source/drive/connection.php';

$formasValidas = ['valor', 'voluntario', 'itens', 'outro'];

// guarda a resposta na sessão e volta para a seção "Como ajudar"
function voltar($ok, $mensagem, $forma) {
    $_SESSION['apoio_aviso'] = ['ok' => $ok, 'mensagem' => $mensagem];
    header('Location: index.php?forma=' . urlencode($forma) . '#doe-agora');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#doe-agora');
    exit;
}

$tipo = $_POST['tipo'] ?? '';
if (!in_array($tipo, $formasValidas, true)) {
    voltar(false, 'Escolha uma forma de ajudar.', 'valor');
}

// campo escondido que só robô preenche
if (!empty($_POST['site'])) {
    voltar(true, 'Recebido.', $tipo);
}

// no máximo um envio a cada 10 segundos por visitante
if (isset($_SESSION['ultimo_apoio']) && time() - $_SESSION['ultimo_apoio'] < 10) {
    voltar(false, 'Aguarde alguns segundos antes de enviar de novo.', $tipo);
}

$nome        = trim($_POST['nome'] ?? '');
$contato     = trim($_POST['contato'] ?? '');
$mensagem    = trim($_POST['mensagem'] ?? '');
$valor       = null;
$recorrencia = null;

if ($tipo === 'valor') {
    // "outro valor" tem prioridade sobre os valores sugeridos
    $informado = trim($_POST['valor_outro'] ?? '') !== '' ? $_POST['valor_outro'] : ($_POST['valor'] ?? '');
    $valor = str_replace(',', '.', trim($informado));
    if (!is_numeric($valor) || $valor <= 0 || $valor > 1000000) {
        voltar(false, 'Escolha um valor para continuar.', $tipo);
    }
    $recorrencia = ($_POST['recorrencia'] ?? '') === 'mensal' ? 'mensal' : 'unica';
    $nome = $nome !== '' ? $nome : 'Anônimo';
} else {
    if ($nome === '' || $contato === '') {
        voltar(false, 'Preencha seu nome e um contato para a equipe retornar.', $tipo);
    }

    // monta a mensagem de acordo com a forma escolhida
    if ($tipo === 'voluntario') {
        $mensagem = 'Disponibilidade: ' . trim($_POST['quando'] ?? '');
        $sobre = trim($_POST['sobre'] ?? '');
        if ($sobre !== '') {
            $mensagem .= "\n" . $sobre;
        }
    } elseif ($tipo === 'itens') {
        $itens = is_array($_POST['itens'] ?? null) ? $_POST['itens'] : [];
        $mensagem = 'Itens: ' . ($itens ? implode(', ', array_map('strval', $itens)) : 'não informado');
    }
}

$stmt = $conn->prepare("
    INSERT INTO apoios (tipo, valor, recorrencia, nome, contato, mensagem, status)
    VALUES (:tipo, :valor, :recorrencia, :nome, :contato, :mensagem, 'novo')
");
$stmt->bindValue(':tipo', $tipo);
$stmt->bindValue(':valor', $valor);
$stmt->bindValue(':recorrencia', $recorrencia);
$stmt->bindValue(':nome', mb_substr($nome, 0, 120));
$stmt->bindValue(':contato', $contato !== '' ? mb_substr($contato, 0, 150) : null);
$stmt->bindValue(':mensagem', $mensagem !== '' ? mb_substr($mensagem, 0, 2000) : null);
$stmt->execute();

$_SESSION['ultimo_apoio'] = time();

voltar(true, 'Obrigado! Recebemos o seu interesse e a equipe da Equovali vai entrar em contato.', $tipo);

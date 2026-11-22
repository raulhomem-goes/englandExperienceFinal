<?php
// Código compartilhado pelos scripts do banner da página de surfe
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/database.php';

// Página para onde voltar caso o navegador não envie o Referer
const PAGINA_PADRAO = 'filesVisual.php';
const PASTA_BANNER  = __DIR__ . '/bannerVisual/';

$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function voltar(string $msg): void
{
    $pagina = PAGINA_PADRAO;
    $ref = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH);
    $base = $ref ? basename($ref) : '';
    if (preg_match('/^[A-Za-z0-9_\-]+\.php$/', $base) && $base !== basename($_SERVER['SCRIPT_NAME'])) {
        $pagina = $base;
    }
    header('Location: ../../' . $pagina . '?msg=' . $msg . '#mensagem');
    exit;
}

// Exige login, método POST e token CSRF válido
function exigirPost(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../../index.php');
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        voltar('visualbanner_erro');
    }
    // Token vazio nunca é válido (hash_equals('', '') seria true)
    $token = (string) ($_SESSION['csrf'] ?? '');
    if ($token === '' || !hash_equals($token, (string) ($_POST['csrf'] ?? ''))) {
        voltar('visualbanner_csrf');
    }
}

function removerBanner($nome): void
{
    $n = basename((string) $nome);
    if ($n !== '' && is_file(PASTA_BANNER . $n)) {
        @unlink(PASTA_BANNER . $n);
    }
}

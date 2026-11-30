<?php
/*
 * Coloque em: src/uploads/camisaHotspots.php
 *
 * POST ?acao=upload  (multipart, campo "imagem")  -> envia a foto e devolve o nome do arquivo
 * POST ?acao=salvar  (JSON {looks:[...]})          -> grava todos os looks/pontos no banco
 * Exige sessão logada e o token CSRF no cabeçalho X-CSRF-Token.
 *
 * Responde SEMPRE em JSON, mesmo em erro fatal, para o painel mostrar o motivo real.
 */
ob_start();
ini_set('display_errors', '0');
session_start();

function resp(int $code, array $dados)
{
    if (ob_get_length()) {
        ob_clean(); // descarta qualquer saída solta (avisos, espaços, BOM)
    }
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function detalhe(string $msg): string
{
    // Detalhes técnicos só para quem está logado
    return isset($_SESSION['user_id']) ? ' (' . $msg . ')' : '';
}

set_exception_handler(function ($e) {
    error_log('camisaHotspots: ' . $e->getMessage());
    resp(500, ['ok' => false, 'erro' => 'Erro interno no servidor' . detalhe($e->getMessage())]);
});

register_shutdown_function(function () {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        if (ob_get_length()) {
            ob_clean();
        }
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'erro' => 'Erro fatal no servidor' . detalhe($err['message'])], JSON_UNESCAPED_UNICODE);
    }
});

function cortar(string $s, int $n): string
{
    return function_exists('mb_substr') ? mb_substr($s, 0, $n) : substr($s, 0, $n);
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/camisaLooks.php';

if (!isset($_SESSION['user_id'])) {
    resp(401, ['ok' => false, 'erro' => 'Sessão expirada. Faça login novamente.']);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    resp(405, ['ok' => false, 'erro' => 'Método não permitido.']);
}
$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
    resp(403, ['ok' => false, 'erro' => 'Requisição inválida. Recarregue a página.']);
}

$acao = $_GET['acao'] ?? '';

// ------------------------------------------------------------------ upload
if ($acao === 'upload') {
    $f = $_FILES['imagem'] ?? null;

    if (!$f) {
        if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            resp(413, ['ok' => false, 'erro' => 'O arquivo é maior que o limite do servidor (post_max_size / upload_max_filesize no php.ini).']);
        }
        resp(400, ['ok' => false, 'erro' => 'Nenhum arquivo recebido.']);
    }

    $erros = [
        UPLOAD_ERR_INI_SIZE   => 'O arquivo é maior que o upload_max_filesize do php.ini (o padrão é 2 MB).',
        UPLOAD_ERR_FORM_SIZE  => 'O arquivo é maior que o permitido.',
        UPLOAD_ERR_PARTIAL    => 'O envio foi interrompido. Tente de novo.',
        UPLOAD_ERR_NO_FILE    => 'Nenhum arquivo recebido.',
        UPLOAD_ERR_NO_TMP_DIR => 'O servidor está sem pasta temporária para uploads.',
        UPLOAD_ERR_CANT_WRITE => 'O servidor não conseguiu gravar o arquivo no disco.',
    ];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        resp(400, ['ok' => false, 'erro' => $erros[$f['error']] ?? 'Falha no envio.']);
    }
    if ($f['size'] <= 0 || $f['size'] > 5 * 1024 * 1024) {
        resp(400, ['ok' => false, 'erro' => 'A imagem deve ter até 5 MB.']);
    }

    $info = @getimagesize($f['tmp_name']);
    $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? null;
    if (!$ext) {
        resp(400, ['ok' => false, 'erro' => 'Formato inválido. Use JPG, PNG ou WEBP.']);
    }

    if (!is_dir(CAMISA_DIR) && !@mkdir(CAMISA_DIR, 0755, true)) {
        resp(500, ['ok' => false, 'erro' => 'Não foi possível criar a pasta src/uploads/camisa/. Crie-a manualmente e libere escrita.']);
    }
    if (!is_writable(CAMISA_DIR)) {
        resp(500, ['ok' => false, 'erro' => 'A pasta src/uploads/camisa/ não tem permissão de escrita.']);
    }

    $nome = 'camisa_' . bin2hex(random_bytes(10)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], CAMISA_DIR . $nome)) {
        resp(500, ['ok' => false, 'erro' => 'Falha ao salvar o arquivo no servidor.']);
    }
    resp(200, ['ok' => true, 'imagem' => $nome, 'src' => CAMISA_URL . $nome]);
}

// ------------------------------------------------------------------ salvar
if ($acao === 'salvar') {
    $dados   = json_decode(file_get_contents('php://input'), true);
    $looksIn = $dados['looks'] ?? null;
    if (!is_array($looksIn) || !$looksIn || count($looksIn) > 20) {
        resp(400, ['ok' => false, 'erro' => 'Dados inválidos.']);
    }

    $limpos = [];
    foreach (array_values($looksIn) as $i => $l) {
        $nome = cortar(trim((string) ($l['nome'] ?? '')), 80);
        if ($nome === '') {
            $nome = 'Look ' . ($i + 1);
        }
        $img = basename((string) ($l['imagem'] ?? ''));
        if ($img !== '' && !is_file(CAMISA_DIR . $img)) {
            $img = '';
        }

        $pins = [];
        foreach (array_slice(array_values((array) ($l['pins'] ?? [])), 0, 20) as $j => $p) {
            if (!is_array($p)) {
                continue;
            }
            $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($p['id'] ?? ''));
            $pins[] = [
                'id'     => $id !== '' ? $id : 'p' . ($j + 1),
                'label'  => cortar(trim((string) ($p['label'] ?? '')), 40),
                'x'      => round(max(0, min(100, (float) ($p['x'] ?? 50))), 2),
                'y'      => round(max(0, min(100, (float) ($p['y'] ?? 50))), 2),
                'titulo' => cortar(trim((string) ($p['titulo'] ?? '')), 80),
                'texto'  => cortar(trim((string) ($p['texto'] ?? '')), 400),
            ];
        }
        $limpos[] = ['nome' => $nome, 'imagem' => $img, 'pins' => $pins];
    }

    try {
        $conexao->beginTransaction();
        $conexao->exec('DELETE FROM public.camisa_looks');
        $ins = $conexao->prepare('INSERT INTO public.camisa_looks (nome, imagem, pins, ordem) VALUES (?, ?, ?::jsonb, ?)');
        foreach ($limpos as $i => $l) {
            $ins->execute([$l['nome'], $l['imagem'], json_encode($l['pins'], JSON_UNESCAPED_UNICODE), $i]);
        }
        $conexao->commit();
    } catch (PDOException $e) {
        if ($conexao->inTransaction()) {
            $conexao->rollBack();
        }
        error_log('Erro ao salvar camisa_looks: ' . $e->getMessage());
        resp(500, ['ok' => false, 'erro' => 'Erro ao gravar no banco. A tabela camisa_looks já foi criada?' . detalhe($e->getMessage())]);
    }

    resp(200, ['ok' => true]);
}

resp(400, ['ok' => false, 'erro' => 'Ação desconhecida.']);

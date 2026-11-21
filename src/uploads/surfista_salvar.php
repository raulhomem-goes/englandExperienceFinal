<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// Página para onde voltar caso o navegador não envie o Referer
const PAGINA_PADRAO = 'filesSurfe.php';
const PASTA_UPLOAD  = __DIR__ . '/surfistas/';
const URL_UPLOAD    = './src/uploads/surfistas/';

$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function voltar(string $msg): void
{
    $pagina = PAGINA_PADRAO;
    $ref = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH);
    $base = $ref ? basename($ref) : '';
    if (preg_match('/^[A-Za-z0-9_\-]+\.php$/', $base) && $base !== basename(__FILE__)) {
        $pagina = $base;
    }
    header('Location: ../../' . $pagina . '?msg=' . $msg . '#mensagem');
    exit;
}

function removerArquivo($valor): void
{
    $nome = basename((string) $valor);
    if ($nome !== '' && is_file(PASTA_UPLOAD . $nome)) {
        @unlink(PASTA_UPLOAD . $nome);
    }
}

// Coloca o surfista na posição pedida e renumera todos (1..n) sem colidir
function reordenar(PDO $c, int $id, int $pos): void
{
    $st = $c->prepare('SELECT id FROM public.surfistas WHERE id <> :id ORDER BY posicao ASC, id ASC');
    $st->execute([':id' => $id]);
    $ids = $st->fetchAll(PDO::FETCH_COLUMN);
    $pos = max(1, min($pos, count($ids) + 1));
    array_splice($ids, $pos - 1, 0, [$id]);

    $c->exec('UPDATE public.surfistas SET posicao = posicao + 1000000');
    $up = $c->prepare('UPDATE public.surfistas SET posicao = :p WHERE id = :id');
    foreach ($ids as $i => $sid) {
        $up->execute([':p' => $i + 1, ':id' => $sid]);
    }
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    voltar('surfista_erro');
}
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    voltar('surfista_csrf');
}

$id        = (int) ($_POST['id'] ?? 0);
$nome      = trim($_POST['nome'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$posicao   = (int) ($_POST['posicao'] ?? 0);

if ($nome === '' || mb_strlen($nome) > 150 || $descricao === '' || $posicao < 1) {
    voltar('surfista_erro');
}

// Upload da imagem (obrigatório ao adicionar, opcional ao editar)
$novaImagem = null;
$arquivoNovo = null;
$f = $_FILES['imagemSurfista'] ?? null;
if ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 5 * 1024 * 1024) {
        voltar('surfista_img');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext || !@getimagesize($f['tmp_name'])) {
        voltar('surfista_img');
    }
    if (!is_dir(PASTA_UPLOAD) && !mkdir(PASTA_UPLOAD, 0755, true)) {
        error_log('Não foi possível criar ' . PASTA_UPLOAD);
        voltar('surfista_img');
    }
    $arquivoNovo = bin2hex(random_bytes(12)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], PASTA_UPLOAD . $arquivoNovo)) {
        voltar('surfista_img');
    }
    $novaImagem = URL_UPLOAD . $arquivoNovo;
}
if ($id === 0 && $novaImagem === null) {
    voltar('surfista_img');
}

$imagemAntiga = null;
try {
    $conexao->beginTransaction();

    if ($id > 0) {
        $st = $conexao->prepare('SELECT "imagemSurfista" FROM public.surfistas WHERE id = :id FOR UPDATE');
        $st->execute([':id' => $id]);
        $atual = $st->fetch(PDO::FETCH_ASSOC);
        if (!$atual) {
            throw new RuntimeException('Surfista não encontrado: ' . $id);
        }
        $imagemAntiga = $atual['imagemSurfista'];

        $sql = 'UPDATE public.surfistas SET nome = :nome, descricao = :descricao'
            . ($novaImagem ? ', "imagemSurfista" = :img' : '')
            . ' WHERE id = :id';
        $up = $conexao->prepare($sql);
        $params = [':nome' => $nome, ':descricao' => $descricao, ':id' => $id];
        if ($novaImagem) {
            $params[':img'] = $novaImagem;
        }
        $up->execute($params);
    } else {
        $ins = $conexao->prepare(
            'INSERT INTO public.surfistas (nome, descricao, "imagemSurfista", posicao)
            VALUES (:nome, :descricao, :img, (SELECT COALESCE(MAX(posicao), 0) + 1 FROM public.surfistas))
            RETURNING id'
        );
        $ins->execute([':nome' => $nome, ':descricao' => $descricao, ':img' => $novaImagem]);
        $id = (int) $ins->fetchColumn();
    }

    reordenar($conexao, $id, $posicao);
    $conexao->commit();
} catch (Throwable $e) {
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }
    if ($arquivoNovo) {
        removerArquivo($arquivoNovo);
    }
    error_log('Erro ao salvar surfista: ' . $e->getMessage());
    voltar('surfista_db');
}

// Só apaga a imagem antiga depois que tudo deu certo
if ($novaImagem && $imagemAntiga) {
    removerArquivo($imagemAntiga);
}

voltar(isset($atual) ? 'surfista_edit_ok' : 'surfista_ok');

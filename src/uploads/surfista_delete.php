<?php
<<<<<<< HEAD
// Local: src/uploads/surfista_delete.php
// Aceita o id em "delete" (botão, igual aos pontos) ou em "id".
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/surfista_ordem.php';

function voltar(string $msg): void
{
    header('Location: ../../files.php?msg=' . $msg . '#surfistas');
=======
session_start();
require_once __DIR__ . '/../../config/database.php';

// Página para onde voltar caso o navegador não envie o Referer
const PAGINA_PADRAO = 'filesSurfe.php';
const PASTA_UPLOAD  = __DIR__ . '/surfistas/';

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
>>>>>>> fea568a20735af7d6b75232f64a0fcb850f22a07
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
<<<<<<< HEAD
    voltar('surf_erro');
}
if (empty($_POST['csrf']) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    voltar('surf_csrf');
}

$id = (int) ($_POST['delete'] ?? $_POST['id'] ?? 0);
if ($id < 1) {
    voltar('surf_erro');
=======
    voltar('surfista_erro');
}
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    voltar('surfista_csrf');
}

$id = (int) ($_POST['id'] ?? 0);
if ($id < 1) {
    voltar('surfista_erro');
>>>>>>> fea568a20735af7d6b75232f64a0fcb850f22a07
}

try {
    $conexao->beginTransaction();

<<<<<<< HEAD
    $stmt = $conexao->prepare('SELECT "imagemSurfista" FROM public.surfistas WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $surfista = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$surfista) {
        $conexao->rollBack();
        voltar('surf_erro');
=======
    $st = $conexao->prepare('SELECT "imagemSurfista" FROM public.surfistas WHERE id = :id FOR UPDATE');
    $st->execute([':id' => $id]);
    $surfista = $st->fetch(PDO::FETCH_ASSOC);
    if (!$surfista) {
        $conexao->rollBack();
        voltar('surfista_erro');
>>>>>>> fea568a20735af7d6b75232f64a0fcb850f22a07
    }

    $del = $conexao->prepare('DELETE FROM public.surfistas WHERE id = :id');
    $del->execute([':id' => $id]);

<<<<<<< HEAD
    // Fecha o "buraco" na numeração das posições
    reordenarSurfistas($conexao, idsOrdenadosSurfistas($conexao));

    $conexao->commit();
} catch (PDOException $e) {
=======
    // Fecha o buraco deixado na ordem (1..n)
    $ids = $conexao->query('SELECT id FROM public.surfistas ORDER BY posicao ASC, id ASC')->fetchAll(PDO::FETCH_COLUMN);
    $conexao->exec('UPDATE public.surfistas SET posicao = posicao + 1000000');
    $up = $conexao->prepare('UPDATE public.surfistas SET posicao = :p WHERE id = :id');
    foreach ($ids as $i => $sid) {
        $up->execute([':p' => $i + 1, ':id' => $sid]);
    }

    $conexao->commit();
} catch (Throwable $e) {
>>>>>>> fea568a20735af7d6b75232f64a0fcb850f22a07
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }
    error_log('Erro ao excluir surfista: ' . $e->getMessage());
<<<<<<< HEAD
    voltar('surf_erro');
}

// Apaga o arquivo da imagem (só dentro da pasta de surfistas)
$arquivo = basename((string) $surfista['imagemSurfista']);
$caminho = __DIR__ . '/surfistas/' . $arquivo;
if ($arquivo !== '' && is_file($caminho)) {
    @unlink($caminho);
}
voltar('surf_del');
=======
    voltar('surfista_db');
}

// Remove o arquivo da imagem só depois de excluir do banco
$arquivo = basename((string) $surfista['imagemSurfista']);
if ($arquivo !== '' && is_file(PASTA_UPLOAD . $arquivo)) {
    @unlink(PASTA_UPLOAD . $arquivo);
}

voltar('surfista_del');
>>>>>>> fea568a20735af7d6b75232f64a0fcb850f22a07

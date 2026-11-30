<?php
// Local: src/uploads/surfista_salvar.php
// Adiciona (sem "id") ou edita (com "id") um surfista, mantendo as posições 1..n.
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/surfista_ordem.php';

const TAMANHO_MAX = 5 * 1024 * 1024; // 5 MB

function voltar(string $msg): void
{
    header('Location: ../../files.php?msg=' . $msg . '#surfistas');
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    voltar('surf_erro');
}
if (empty($_POST['csrf']) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    voltar('surf_csrf');
}
// Se o upload passar de post_max_size, o PHP zera $_POST e $_FILES
if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    voltar('surf_img');
}

$id        = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
$nome      = trim($_POST['nome'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$posicao   = (int) ($_POST['posicao'] ?? 0);

if ($nome === '' || mb_strlen($nome) > 150 || $descricao === '' || $posicao < 1) {
    voltar('surf_erro');
}

$pastaDestino   = __DIR__ . '/surfistas';
$caminhoPublico = './src/uploads/surfistas/';
if (!is_dir($pastaDestino) && !mkdir($pastaDestino, 0775, true)) {
    error_log('Não foi possível criar a pasta ' . $pastaDestino);
    voltar('surf_erro');
}

// ---------- Upload da imagem ----------
$novoArquivo = null;
$temUpload = isset($_FILES['imagemSurfista']) && $_FILES['imagemSurfista']['error'] !== UPLOAD_ERR_NO_FILE;

if ($temUpload) {
    $f = $_FILES['imagemSurfista'];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] <= 0 || $f['size'] > TAMANHO_MAX || !is_uploaded_file($f['tmp_name'])) {
        voltar('surf_img');
    }
    $info = @getimagesize($f['tmp_name']);
    $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if ($info === false || !isset($permitidos[$info['mime']])) {
        voltar('surf_img');
    }
    $novoArquivo = 'surfista_' . bin2hex(random_bytes(10)) . '.' . $permitidos[$info['mime']];
    if (!move_uploaded_file($f['tmp_name'], $pastaDestino . '/' . $novoArquivo)) {
        error_log('Falha ao mover o upload para ' . $pastaDestino);
        voltar('surf_img');
    }
}
if ($id === null && $novoArquivo === null) {
    voltar('surf_img'); // imagem é obrigatória ao adicionar
}

$resultado = 'surf_erro';
$antiga = '';

try {
    $conexao->beginTransaction();

    if ($id === null) {
        // ---------- ADICIONAR ----------
        $stmt = $conexao->prepare(
            'INSERT INTO public.surfistas ("imagemSurfista", nome, descricao, posicao)
             VALUES (:img, :nome, :descricao, 2000000000) RETURNING id'
        );
        $stmt->execute([
            ':img'       => $caminhoPublico . $novoArquivo,
            ':nome'      => $nome,
            ':descricao' => $descricao,
        ]);
        $alvo = (int) $stmt->fetchColumn();
        $resultado = 'surf_ok';
    } else {
        // ---------- EDITAR ----------
        $stmtAtual = $conexao->prepare('SELECT "imagemSurfista" FROM public.surfistas WHERE id = :id');
        $stmtAtual->execute([':id' => $id]);
        $atual = $stmtAtual->fetch(PDO::FETCH_ASSOC);
        if (!$atual) {
            throw new RuntimeException('Surfista não encontrado');
        }
        if ($novoArquivo !== null) {
            $stmt = $conexao->prepare('UPDATE public.surfistas SET nome = :nome, descricao = :descricao, "imagemSurfista" = :img WHERE id = :id');
            $stmt->execute([':nome' => $nome, ':descricao' => $descricao, ':img' => $caminhoPublico . $novoArquivo, ':id' => $id]);
            $antiga = basename((string) $atual['imagemSurfista']);
        } else {
            $stmt = $conexao->prepare('UPDATE public.surfistas SET nome = :nome, descricao = :descricao WHERE id = :id');
            $stmt->execute([':nome' => $nome, ':descricao' => $descricao, ':id' => $id]);
        }
        $alvo = $id;
        $resultado = 'surf_edit_ok';
    }

    // Coloca o surfista na posição pedida e renumera todos (1..n)
    $ids = idsOrdenadosSurfistas($conexao, $alvo);
    $indice = max(0, min(count($ids), $posicao - 1));
    array_splice($ids, $indice, 0, [$alvo]);
    reordenarSurfistas($conexao, $ids);

    $conexao->commit();
} catch (Throwable $e) {
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }
    error_log('Erro ao salvar surfista: ' . $e->getMessage());
    if ($novoArquivo) {
        @unlink($pastaDestino . '/' . $novoArquivo);
    }
    voltar('surf_erro');
}

// Remove a imagem antiga (se era um arquivo da pasta de surfistas)
if ($antiga !== '' && is_file($pastaDestino . '/' . $antiga)) {
    @unlink($pastaDestino . '/' . $antiga);
}
voltar($resultado);

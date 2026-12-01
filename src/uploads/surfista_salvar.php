<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
const TAMANHO_MAX = 5 * 1024 * 1024;
const PASTA_UPLOAD = __DIR__ . '/surfistas/';
const URL_UPLOAD = './src/uploads/surfistas/';
function voltar(string $msg): void
{
    header('Location: ../../files.php?msg=' . urlencode($msg) . '#surfistas');
    exit;
}
function removerImagem($valor): void
{
    $nome = basename((string) $valor);
    if ($nome !== '' && is_file(PASTA_UPLOAD . $nome)) {
        @unlink(PASTA_UPLOAD . $nome);
    }
}
function reordenar(PDO $conexao, int $id, int $posicao): void
{
    $stmt = $conexao->prepare('SELECT id FROM surfistas WHERE id <> :id ORDER BY posicao ASC, id ASC');
    $stmt->execute([':id' => $id]);
    $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $posicao = max(1, min($posicao, count($ids) + 1));
    array_splice($ids, $posicao - 1, 0, [$id]);
    $conexao->exec('UPDATE surfistas SET posicao = posicao + 1000000');
    $update = $conexao->prepare('UPDATE surfistas SET posicao = :posicao WHERE id = :id');
    foreach ($ids as $i => $sid) {
        $update->execute([
            ':posicao' => $i + 1,
            ':id' => $sid
        ]);
    }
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
if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    voltar('surf_img');
}
$id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
$nome = trim($_POST['nome'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$posicao = (int) ($_POST['posicao'] ?? 1);
if ($nome === '' || mb_strlen($nome) > 150 || $descricao === '' || $posicao < 1) {
    voltar('surf_erro');
}
if (!is_dir(PASTA_UPLOAD) && !mkdir(PASTA_UPLOAD, 0775, true)) {
    voltar('surf_erro');
}
$novoArquivo = null;
$imagemNova = null;
$imagemAntiga = null;
$upload = $_FILES['imagemSurfista'] ?? null;
$temUpload = $upload && $upload['error'] !== UPLOAD_ERR_NO_FILE;
if ($temUpload) {
    if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] <= 0 || $upload['size'] > TAMANHO_MAX || !is_uploaded_file($upload['tmp_name'])) {
        voltar('surf_img');
    }
    $info = @getimagesize($upload['tmp_name']);
    $permitidos = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];
    if ($info === false || !isset($permitidos[$info['mime']])) {
        voltar('surf_img');
    }
    $novoArquivo = 'surfista_' . bin2hex(random_bytes(10)) . '.' . $permitidos[$info['mime']];
    if (!move_uploaded_file($upload['tmp_name'], PASTA_UPLOAD . $novoArquivo)) {
        voltar('surf_img');
    }
    $imagemNova = URL_UPLOAD . $novoArquivo;
}
if ($id === null && $imagemNova === null) {
    voltar('surf_img');
}
try {
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->beginTransaction();
    if ($id !== null) {
        $stmt = $conexao->prepare('SELECT "imagemSurfista" FROM surfistas WHERE id = :id FOR UPDATE');
        $stmt->execute([':id' => $id]);
        $atual = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$atual) {
            throw new RuntimeException('Surfista não encontrado.');
        }
        $imagemAntiga = $atual['imagemSurfista'];
        if ($imagemNova !== null) {
            $stmt = $conexao->prepare('UPDATE surfistas SET nome = :nome, descricao = :descricao, "imagemSurfista" = :imagem WHERE id = :id');
            $stmt->execute([
                ':nome' => $nome,
                ':descricao' => $descricao,
                ':imagem' => $imagemNova,
                ':id' => $id
            ]);
        } else {
            $stmt = $conexao->prepare('UPDATE surfistas SET nome = :nome, descricao = :descricao WHERE id = :id');
            $stmt->execute([
                ':nome' => $nome,
                ':descricao' => $descricao,
                ':id' => $id
            ]);
        }
        $idFinal = $id;
        $resultado = 'surf_edit_ok';
    } else {
        $stmt = $conexao->prepare('INSERT INTO surfistas (nome, descricao, "imagemSurfista", posicao) VALUES (:nome, :descricao, :imagem, 2000000000) RETURNING id');
        $stmt->execute([
            ':nome' => $nome,
            ':descricao' => $descricao,
            ':imagem' => $imagemNova
        ]);
        $idFinal = (int) $stmt->fetchColumn();
        $resultado = 'surf_ok';
    }
    reordenar($conexao, $idFinal, $posicao);
    $conexao->commit();
} catch (Throwable $e) {
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }
    if ($novoArquivo !== null && is_file(PASTA_UPLOAD . $novoArquivo)) {
        @unlink(PASTA_UPLOAD . $novoArquivo);
    }
    error_log('Erro ao salvar surfista: ' . $e->getMessage());
    voltar('surf_erro');
}
if ($imagemNova !== null && $imagemAntiga !== null) {
    removerImagem($imagemAntiga);
}
voltar($resultado);

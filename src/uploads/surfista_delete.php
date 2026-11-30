<?php
// Local: src/uploads/surfista_delete.php
// Aceita o id em "delete" (botão, igual aos pontos) ou em "id".
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/surfista_ordem.php';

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

$id = (int) ($_POST['delete'] ?? $_POST['id'] ?? 0);
if ($id < 1) {
    voltar('surf_erro');
}

try {
    $conexao->beginTransaction();

    $stmt = $conexao->prepare('SELECT "imagemSurfista" FROM public.surfistas WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $surfista = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$surfista) {
        $conexao->rollBack();
        voltar('surf_erro');
    }

    $del = $conexao->prepare('DELETE FROM public.surfistas WHERE id = :id');
    $del->execute([':id' => $id]);

    // Fecha o "buraco" na numeração das posições
    reordenarSurfistas($conexao, idsOrdenadosSurfistas($conexao));

    $conexao->commit();
} catch (PDOException $e) {
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }
    error_log('Erro ao excluir surfista: ' . $e->getMessage());
    voltar('surf_erro');
}

// Apaga o arquivo da imagem (só dentro da pasta de surfistas)
$arquivo = basename((string) $surfista['imagemSurfista']);
$caminho = __DIR__ . '/surfistas/' . $arquivo;
if ($arquivo !== '' && is_file($caminho)) {
    @unlink($caminho);
}
voltar('surf_del');

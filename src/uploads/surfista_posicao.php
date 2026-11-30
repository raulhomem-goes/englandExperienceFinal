<?php
// Local: src/uploads/surfista_posicao.php
// Muda a posição de um surfista (o select de "Posição" nos cards) e renumera os demais.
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
    voltar('surf_pos_erro');
}
if (empty($_POST['csrf']) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    voltar('surf_csrf');
}

$id   = (int) ($_POST['id'] ?? 0);
$nova = (int) ($_POST['nova_posicao'] ?? 0);
if ($id < 1 || $nova < 1) {
    voltar('surf_pos_erro');
}

try {
    $conexao->beginTransaction();

    $todos = idsOrdenadosSurfistas($conexao);
    if (!in_array($id, $todos, true) || $nova > count($todos)) {
        $conexao->rollBack();
        voltar('surf_pos_erro');
    }

    $ids = idsOrdenadosSurfistas($conexao, $id);
    array_splice($ids, $nova - 1, 0, [$id]);
    reordenarSurfistas($conexao, $ids);

    $conexao->commit();
    voltar('surf_pos_ok');
} catch (PDOException $e) {
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }
    error_log('Erro ao mudar posição do surfista: ' . $e->getMessage());
    voltar('surf_pos_erro');
}

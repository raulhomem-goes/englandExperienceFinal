<?php
// Equivalente ao delete.php da home, para a página
require_once __DIR__ . '/visual_comum.php';
exigirPost();

$id = filter_input(INPUT_POST, 'delete', FILTER_VALIDATE_INT);
if (!$id) {
    voltar('visualbanner_erro');
}

try {
    $conexao->beginTransaction();

    $stmt = $conexao->prepare('SELECT nome FROM public.imagensenviadasvisual WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $arquivo = $stmt->fetchColumn();
    if (!$arquivo) {
        $conexao->rollBack();
        voltar('visualbanner_erro');
    }

    // Tira do banner e da galeria na mesma transação
    $stmt = $conexao->prepare('DELETE FROM public."imagemVisual" WHERE nome = ?');
    $stmt->execute([$arquivo]);
    $stmt = $conexao->prepare('DELETE FROM public.imagensenviadasvisual WHERE id = ?');
    $stmt->execute([$id]);

    $conexao->commit();
} catch (Throwable $e) {
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }
    error_log('Erro ao excluir imagem: ' . $e->getMessage());
    voltar('visualbanner_db');
}

// Só apaga o arquivo depois que o banco confirmou
removerBanner($arquivo);

voltar('visualbanner_del');

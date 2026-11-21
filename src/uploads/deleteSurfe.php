<?php
// Equivalente ao delete.php da home, para a página de surfe
require_once __DIR__ . '/surfe_comum.php';
exigirPost();

$id = filter_input(INPUT_POST, 'delete', FILTER_VALIDATE_INT);
if (!$id) {
    voltar('surfebanner_erro');
}

try {
    $conexao->beginTransaction();

    $stmt = $conexao->prepare('SELECT nome FROM public.imagensenviadassurfe WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $arquivo = $stmt->fetchColumn();
    if (!$arquivo) {
        $conexao->rollBack();
        voltar('surfebanner_erro');
    }

    // Tira do banner e da galeria na mesma transação
    $stmt = $conexao->prepare('DELETE FROM public."imagemSurfe" WHERE nome = ?');
    $stmt->execute([$arquivo]);
    $stmt = $conexao->prepare('DELETE FROM public.imagensenviadassurfe WHERE id = ?');
    $stmt->execute([$id]);

    $conexao->commit();
} catch (Throwable $e) {
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }
    error_log('Erro ao excluir imagem de surfe: ' . $e->getMessage());
    voltar('surfebanner_db');
}

// Só apaga o arquivo depois que o banco confirmou
removerBanner($arquivo);

voltar('surfebanner_del');

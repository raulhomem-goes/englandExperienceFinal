<?php
// Equivalente ao deletefrombanner.php da home, para a página de surfe
require_once __DIR__ . '/surfe_comum.php';
exigirPost();

$id = filter_input(INPUT_POST, 'delete', FILTER_VALIDATE_INT);
if (!$id) {
    voltar('surfebanner_erro');
}

try {
    $stmt = $conexao->prepare('DELETE FROM public."imagemSurfe" WHERE id = ?');
    $stmt->execute([$id]);
} catch (Throwable $e) {
    error_log('Erro ao tirar imagem do banner de surfe: ' . $e->getMessage());
    voltar('surfebanner_db');
}

voltar('surfebanner_tirou');

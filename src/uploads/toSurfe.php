<?php
// Equivalente ao tobanner.php da home, para a página de surfe
require_once __DIR__ . '/surfe_comum.php';
exigirPost();

$id = filter_input(INPUT_POST, 'adicionar', FILTER_VALIDATE_INT);
if (!$id) {
    voltar('surfebanner_erro');
}

try {
    $stmt = $conexao->prepare('SELECT nome FROM public.imagensenviadassurfe WHERE id = ?');
    $stmt->execute([$id]);
    $arquivo = $stmt->fetchColumn();
    if (!$arquivo) {
        voltar('surfebanner_erro');
    }

    // Só insere no banner se ainda não estiver lá
    $stmt = $conexao->prepare('SELECT id FROM public."imagemSurfe" WHERE nome = ?');
    $stmt->execute([$arquivo]);
    if (!$stmt->fetchColumn()) {
        $stmt = $conexao->prepare('INSERT INTO public."imagemSurfe" (nome, datahoraupload) VALUES (?, NOW())');
        $stmt->execute([$arquivo]);
    }
} catch (Throwable $e) {
    error_log('Erro ao adicionar ao banner de surfe: ' . $e->getMessage());
    voltar('surfebanner_db');
}

voltar('surfebanner_add_ok');

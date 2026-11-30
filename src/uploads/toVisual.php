<?php
// Equivalente ao tobanner.php da home, para a página de surfe
require_once __DIR__ . '/visual_comum.php';
exigirPost();

$id = filter_input(INPUT_POST, 'adicionar', FILTER_VALIDATE_INT);
if (!$id) {
    voltar('visualbanner_erro');
}

try {
    $stmt = $conexao->prepare('SELECT nome FROM public.imagensenviadasvisual WHERE id = ?');
    $stmt->execute([$id]);
    $arquivo = $stmt->fetchColumn();
    if (!$arquivo) {
        voltar('visualbanner_erro');
    }

    // Só insere no banner se ainda não estiver lá
    $stmt = $conexao->prepare('SELECT id FROM public."imagemVisual" WHERE nome = ?');
    $stmt->execute([$arquivo]);
    if (!$stmt->fetchColumn()) {
        $stmt = $conexao->prepare('INSERT INTO public."imagemVisual" (nome, datahoraupload) VALUES (?, NOW())');
        $stmt->execute([$arquivo]);
    }
} catch (Throwable $e) {
    error_log('Erro ao adicionar ao banner: ' . $e->getMessage());
    voltar('visualbanner_db');
}

voltar('visualbanner_add_ok');

<?php
// Tira a imagem do banner da página de identidade visual
require_once __DIR__ . '/visual_comum.php';
exigirPost();

$id = filter_input(INPUT_POST, 'delete', FILTER_VALIDATE_INT);
if (!$id) {
    voltar('visualbanner_erro');
}

try {
    $stmt = $conexao->prepare('DELETE FROM imagemvisual WHERE id = ?');
    $stmt->execute([$id]);
} catch (Throwable $e) {
    error_log('Erro ao tirar imagem do banner visual: ' . $e->getMessage());
    voltar('visualbanner_db');
}

voltar('visualbanner_tirou');

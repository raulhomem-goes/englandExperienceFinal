<?php
// Local: src/uploads/surfista_ordem.php
// Funções de ordenação usadas por surfista_salvar.php, surfista_posicao.php e surfista_delete.php.

/** IDs dos surfistas na ordem atual (posicao, id), opcionalmente sem um id. */
function idsOrdenadosSurfistas(PDO $c, ?int $excluir = null): array
{
    $ids = $c->query('SELECT id FROM public.surfistas ORDER BY posicao ASC, id ASC')->fetchAll(PDO::FETCH_COLUMN);
    $ids = array_map('intval', $ids);
    if ($excluir !== null) {
        $ids = array_values(array_filter($ids, fn($i) => $i !== $excluir));
    }
    return $ids;
}

/** Grava as posições 1..n seguindo a ordem da lista. Chamar dentro de uma transação. */
function reordenarSurfistas(PDO $c, array $ids): void
{
    // Afasta as posições antes, para nunca colidir com restrições de unicidade
    $c->exec('UPDATE public.surfistas SET posicao = posicao + 1000000');
    $st = $c->prepare('UPDATE public.surfistas SET posicao = :p WHERE id = :id');
    foreach (array_values($ids) as $i => $id) {
        $st->execute([':p' => $i + 1, ':id' => (int) $id]);
    }
}

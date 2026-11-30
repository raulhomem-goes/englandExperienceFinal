<?php
/*
 * Coloque em: config/camisaLooks.php
 * Funções compartilhadas pela página pública (identidadeVisual.php),
 * pelo painel (filesVisual.php) e pelo endpoint de gravação.
 */

const CAMISA_URL         = './src/uploads/camisa/';
const CAMISA_DIR         = __DIR__ . '/../src/uploads/camisa/';
const CAMISA_PLACEHOLDER = './assets/img/camisa-away.jpg';

/** Conteúdo inicial, usado enquanto a tabela camisa_looks estiver vazia. */
function camisaPadrao(): array
{
    return [[
        'nome'   => 'Away',
        'imagem' => '',
        'pins'   => [
            ['id' => 'gola',    'label' => 'Gola',    'x' => 50, 'y' => 19, 'titulo' => 'A gola',        'texto' => 'Acabamento em malha canelada, com detalhe de contraste.'],
            ['id' => 'estrela', 'label' => 'Estrela', 'x' => 54, 'y' => 33, 'titulo' => 'A estrela',     'texto' => 'Uma estrela acima do escudo marca os títulos conquistados.'],
            ['id' => 'escudo',  'label' => 'Escudo',  'x' => 54, 'y' => 41, 'titulo' => 'Os três leões', 'texto' => 'O escudo é o ponto de ancoragem: tudo ao redor pode mudar, mas os três leões continuam no peito.'],
            ['id' => 'estampa', 'label' => 'Estampa', 'x' => 42, 'y' => 55, 'titulo' => 'A estampa',     'texto' => 'Padrão floral em tom sobre tom, visível de perto.'],
        ],
    ]];
}

/** Caminho público da imagem (cai na imagem padrão se o arquivo não existir). */
function camisaSrc(string $imagem): string
{
    $imagem = basename($imagem);
    if ($imagem !== '' && is_file(CAMISA_DIR . $imagem)) {
        return CAMISA_URL . $imagem;
    }
    return CAMISA_PLACEHOLDER;
}

/** Lê os looks do banco; se não houver nenhum (ou a tabela não existir), usa o padrão. */
function camisaCarregarLooks(PDO $conexao): array
{
    $looks = [];
    try {
        $rows = $conexao->query('SELECT nome, imagem, pins FROM public.camisa_looks ORDER BY ordem, id')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $r) {
            $pins = json_decode((string) $r['pins'], true);
            $looks[] = [
                'nome'   => (string) $r['nome'],
                'imagem' => basename((string) $r['imagem']),
                'pins'   => is_array($pins) ? array_values($pins) : [],
            ];
        }
    } catch (PDOException $e) {
        error_log('Erro ao buscar camisa_looks: ' . $e->getMessage());
    }

    if (!$looks) {
        $looks = camisaPadrao();
    }

    foreach ($looks as &$l) {
        $l['src'] = camisaSrc($l['imagem']);
        foreach ($l['pins'] as $j => &$p) {
            $p['id'] = (string) ($p['id'] ?? ('p' . ($j + 1)));
        }
        unset($p);
    }
    unset($l);

    return $looks;
}

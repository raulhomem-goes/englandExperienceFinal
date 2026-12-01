<?php
session_start();
require_once('./config/database.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Normaliza o caminho da imagem do surfista (aceita só o nome do arquivo ou o caminho completo)
function urlImagemSurfista($v)
{
    $v = trim((string) $v);
    if ($v === '') return '';
    if (preg_match('#^(https?:)?//#', $v) || $v[0] === '/') return $v;
    if (strpos($v, '/') !== false) return './' . ltrim($v, './');
    return './src/uploads/surfistas/' . $v;
}

// Imagens do banner de surfe: todas as enviadas e a que está em destaque
$imagensSurfe = [];
$imagemSurfePrincipal = [];
try {
    $imagensSurfe = $conexao->query('SELECT id, nome FROM imagensenviadassurfe ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    $imagemSurfePrincipal = $conexao->query('SELECT id, nome FROM imagemsurfe ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar imagens do banner de surfe: " . $e->getMessage());
}

// Surfistas
$surfistas = [];
try {
    $stmtSurfistas = $conexao->query('SELECT id, imagemSurfista, nome, descricao, posicao FROM surfistas ORDER BY posicao ASC, id ASC');
    $surfistas = $stmtSurfistas->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar surfistas: " . $e->getMessage());
}
$proximaPosicaoSurfista = 1;
foreach ($surfistas as $surfista) {
    $proximaPosicaoSurfista = max($proximaPosicaoSurfista, (int) $surfista['posicao'] + 1);
}

$mensagens = [
    'surfebanner_ok'      => ['Imagem enviada com sucesso.', 'text-green-400'],
    'surfebanner_add_ok'  => ['Imagem definida como banner da página de surfe.', 'text-green-400'],
    'surfebanner_tirou'   => ['Imagem removida do banner.', 'text-green-400'],
    'surfebanner_del'     => ['Imagem excluída.', 'text-green-400'],
    'surfebanner_erro'    => ['Não foi possível concluir a ação.', 'text-rose-500'],
    'surfebanner_img'     => ['Imagem inválida. Use JPG, PNG ou WEBP de até 5 MB.', 'text-rose-500'],
    'surfebanner_csrf'    => ['Requisição inválida. Recarregue a página e tente de novo.', 'text-rose-500'],
    'surfebanner_db'      => ['Erro ao gravar no banco de dados. Tente novamente.', 'text-rose-500'],

    'surfista_ok'      => ['Surfista adicionado com sucesso.', 'text-green-400'],
    'surfista_edit_ok' => ['Surfista atualizado com sucesso.', 'text-green-400'],
    'surfista_del'     => ['Surfista removido.', 'text-green-400'],
    'surfista_erro'    => ['Não foi possível salvar. Verifique os campos.', 'text-rose-500'],
    'surfista_img'     => ['Imagem inválida. Use JPG, PNG ou WEBP de até 5 MB.', 'text-rose-500'],
    'surfista_csrf'    => ['Requisição inválida. Recarregue a página e tente de novo.', 'text-rose-500'],
    'surfista_db'      => ['Erro ao gravar no banco de dados. Tente novamente.', 'text-rose-500'],
];
$msgKey = $_GET['msg'] ?? '';
$msgAtual = $mensagens[$msgKey] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./src/output.css">
    <title>Configurar Surfe</title>
</head>

<body class="min-h-screen bg-black text-white">
    <main class="relative min-h-screen w-full flex flex-col items-center justify-center overflow-hidden py-16">
        <img src="./src/img/emfrentepraia.jpg" class="fixed inset-0 w-full h-full object-cover" alt="">
        <div class="fixed inset-0 bg-black/75 backdrop-blur-sm"></div>
        <a href="./index.php" class="absolute top-6 left-6 z-20 font-impact text-2xl text-white hover:text-rose-600 transition-colors">
            INGLATERRA
        </a>
        <div class="relative z-10 w-full max-w-7xl px-5">
            <div class="mb-12 text-center">
                <h1 class="font-impact text-6xl md:text-8xl text-white mb-3 uppercase">Surfe</h1>
                <p class="text-gray-300 text-sm md:text-base tracking-wide">Gerencie as imagens e o conteúdo do seu site.</p>
                <div class="w-20 h-1 bg-rose-600 mx-auto mt-5"></div>
            </div>

            <!-- SEÇÃO DE SURF: BANCO, BANNER E UPLOAD -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-10">

                <!-- 01: IMAGENS DO BANCO (SURF) -->
                <section class="bg-black/60 backdrop-blur-md border border-white/20 p-6 md:p-10 rounded-sm">
                    <div class="flex items-center justify-between mb-8 border-b border-white/20 pb-5">
                        <div>
                            <h2 class="font-impact text-3xl md:text-4xl text-white">IMAGENS DO BANCO (SURF)</h2>
                            <p class="text-gray-400 text-sm mt-2">Imagens de surf disponíveis para publicação.</p>
                        </div>
                        <span class="text-rose-500 font-impact text-3xl">01</span>
                    </div>

                    <?php if (!empty($imagensSurfe)) {
                        foreach ($imagensSurfe as $imgSurfe) { ?>
                            <div class="flex flex-col sm:flex-row items-center gap-5 border-b border-white/10 py-6 last:border-0">
                                <img src="./src/uploads/bannerSurfe/<?= htmlspecialchars($imgSurfe['nome'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($imgSurfe['nome'], ENT_QUOTES, 'UTF-8') ?>" class="w-full sm:w-2/5 h-48 object-cover rounded-sm">
                                <div class="flex flex-wrap justify-center sm:justify-start gap-3">
                                    <form action="./src/uploads/deleteSurfe.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta imagem? Ela também será removida do banner de surf, caso esteja sendo utilizada.');">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" name="delete" value="<?= (int) $imgSurfe['id'] ?>" class="group relative flex items-center justify-center overflow-hidden bg-rose-600 px-5 py-3 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-rose-700 hover:-translate-y-1">
                                            <span class="relative z-10">Deletar</span>
                                        </button>
                                    </form>
                                    <form action="./src/uploads/toSurfe.php" method="POST">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" name="adicionar" value="<?= (int) $imgSurfe['id'] ?>" class="group relative flex items-center justify-center overflow-hidden border border-white/40 bg-white/10 px-5 py-3 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-white hover:text-black hover:-translate-y-1">
                                            <span class="relative z-10">Adicionar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php }
                    } else { ?>
                        <p class="text-gray-400 text-center py-10">Nenhuma imagem de surf no banco de dados.</p>
                    <?php } ?>
                </section>

                <!-- 02: IMAGENS DO BANNER (SURF) -->
                <section class="bg-black/60 backdrop-blur-md border border-white/20 p-6 md:p-10 rounded-sm h-fit">
                    <div class="flex items-center justify-between mb-8 border-b border-white/20 pb-5">
                        <div>
                            <h2 class="font-impact text-3xl md:text-4xl text-white">IMAGENS DO BANNER (SURF)</h2>
                            <p class="text-gray-400 text-sm mt-2">Imagens de surf atualmente em destaque.</p>
                        </div>
                        <span class="text-rose-500 font-impact text-3xl">02</span>
                    </div>

                    <?php if (!empty($imagemSurfePrincipal)) {
                        foreach ($imagemSurfePrincipal as $principalSurfe) { ?>
                            <div class="flex flex-col sm:flex-row items-center gap-5 border-b border-white/10 py-6 last:border-0">
                                <img src="./src/uploads/bannerSurfe/<?= htmlspecialchars($principalSurfe['nome'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($principalSurfe['nome'], ENT_QUOTES, 'UTF-8') ?>" class="w-full sm:w-2/5 h-48 object-cover rounded-sm">
                                <div class="flex flex-wrap justify-center sm:justify-start gap-3">
                                    <form action="./src/uploads/deletefrombannersurfe.php" method="POST">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" name="delete" value="<?= (int) $principalSurfe['id'] ?>" class="group relative flex items-center justify-center overflow-hidden bg-rose-600 px-5 py-3 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-rose-700 hover:-translate-y-1">
                                            <span class="relative z-10">Tirar do banner</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php }
                    } else { ?>
                        <p class="text-gray-400 text-center py-10">Nenhuma imagem no banner de surf.</p>
                    <?php } ?>
                </section>

            </div>

            <!-- BOTÃO / FORMULÁRIO DE UPLOAD DE SURF -->
            <div class="grid grid-cols-1 gap-8 mt-8">
                <section class="bg-black/60 backdrop-blur-md border border-white/20 p-6 md:p-10 rounded-sm">
                    <div class="flex items-center justify-between mb-6 border-b border-white/20 pb-4">
                        <h2 class="font-impact text-2xl text-white">ENVIAR NOVA IMAGEM DE SURF</h2>
                    </div>
                    <form action="./src/uploads/uploadSurfe.php" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-end gap-4">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="flex flex-col gap-2 w-full">
                            <label for="banner-imagem-surfe" class="text-xs font-bold uppercase tracking-wider text-gray-300">Selecionar arquivo (JPG, PNG ou WEBP, até 5 MB)</label>
                            <input id="banner-imagem-surfe" type="file" name="imagem" accept="image/jpeg,image/png,image/webp" required class="bg-white/10 border border-white/30 px-4 py-2.5 text-gray-300 text-sm file:mr-4 file:border-0 file:bg-rose-600 file:px-3 file:py-2 file:text-xs file:font-bold file:uppercase file:text-white hover:file:bg-rose-700 w-full">
                        </div>
                        <button type="submit" class="group relative flex items-center justify-center bg-rose-600 px-8 py-3.5 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-rose-700 hover:-translate-y-1 whitespace-nowrap">
                            <span class="relative z-10">Enviar imagem</span>
                        </button>
                    </form>
                </section>
            </div>

            <!-- 03: surfistas -->
            <section id="surfistas" class="mt-8 bg-black/60 backdrop-blur-md border border-white/20 p-6 md:p-10 rounded-sm">
                <div class="flex items-center justify-between mb-8 border-b border-white/20 pb-5">
                    <div>
                        <h2 class="font-impact text-3xl md:text-4xl text-white">SURFISTAS</h2>
                        <p class="text-gray-400 text-sm mt-2">Adicione, edite e gerencie os surfistas exibidos na página de surfe.</p>
                    </div>
                    <span class="text-rose-500 font-impact text-3xl">03</span>
                </div>
                <!-- FORMULÁRIO DE ADIÇÃO -->
                <div class="mb-10 border border-white/10 bg-white/5 p-5 md:p-7">
                    <h3 class="font-impact text-2xl md:text-3xl mb-6">ADICIONAR SURFISTA</h3>
                    <form action="./src/uploads/surfista_salvar.php" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="flex flex-col gap-2">
                            <label for="surfista-nome" class="text-xs font-bold uppercase tracking-wider text-gray-300">Nome</label>
                            <input id="surfista-nome" type="text" name="nome" maxlength="150" required class="bg-white/10 border border-white/30 px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-rose-600" placeholder="Nome do surfista">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="surfista-posicao" class="text-xs font-bold uppercase tracking-wider text-gray-300">Posição</label>
                            <input id="surfista-posicao" type="number" name="posicao" min="1" value="<?= $proximaPosicaoSurfista ?>" required class="bg-white/10 border border-white/30 px-4 py-3 text-white focus:outline-none focus:border-rose-600">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="surfista-imagem" class="text-xs font-bold uppercase tracking-wider text-gray-300">Imagem (JPG, PNG ou WEBP, até 5 MB)</label>
                            <input id="surfista-imagem" type="file" name="imagemSurfista" accept="image/jpeg,image/png,image/webp" required class="bg-white/10 border border-white/30 px-4 py-2.5 text-gray-300 file:mr-4 file:border-0 file:bg-rose-600 file:px-4 file:py-2 file:text-xs file:font-bold file:uppercase file:text-white hover:file:bg-rose-700">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="surfista-descricao" class="text-xs font-bold uppercase tracking-wider text-gray-300">Descrição</label>
                            <textarea id="surfista-descricao" name="descricao" rows="3" required class="bg-white/10 border border-white/30 px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-rose-600" placeholder="Descrição do surfista"></textarea>
                        </div>
                        <button type="submit" class="flex items-center justify-center bg-rose-600 px-8 py-4 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-rose-700 hover:-translate-y-1">
                            Adicionar surfista
                        </button>
                    </form>
                </div>
                <!-- LISTAGEM E EDIÇÃO -->
                <?php if (!empty($surfistas)) { ?>
                    <div class="mb-6 flex items-center justify-between">
                        <h3 class="font-impact text-2xl md:text-3xl">SURFISTAS CADASTRADOS</h3>
                        <span class="text-xs uppercase tracking-wider text-gray-400"><?= count($surfistas) ?> registros</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        <?php foreach ($surfistas as $surfista) {
                            $imagemSurfistaAtual = trim($surfista['imagemSurfista'] ?? '');
                        ?>
                            <div class="flex flex-col border border-white/10 bg-white/5">
                                <?php if ($imagemSurfistaAtual !== '') { ?>
                                    <img src="<?= htmlspecialchars(urlImagemSurfista($imagemSurfistaAtual), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($surfista['nome'], ENT_QUOTES, 'UTF-8') ?>" class="w-full h-56 object-cover">
                                <?php } else { ?>
                                    <div class="w-full h-56 flex items-center justify-center bg-white/10 text-gray-400 text-sm uppercase tracking-wider">
                                        Sem imagem cadastrada
                                    </div>
                                <?php } ?>
                                <div class="p-5 flex flex-col gap-4">
                                    <div class="flex items-center justify-between">
                                        <h3 class="font-impact text-2xl text-white uppercase"><?= htmlspecialchars($surfista['nome'], ENT_QUOTES, 'UTF-8') ?></h3>
                                        <span class="font-impact text-lg text-rose-500">#<?= (int) $surfista['posicao'] ?></span>
                                    </div>
                                    <form action="./src/uploads/surfista_salvar.php" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= (int) $surfista['id'] ?>">
                                        <div class="flex flex-col gap-2">
                                            <label for="nome-<?= (int) $surfista['id'] ?>" class="text-xs font-bold uppercase tracking-wider text-gray-300">Nome</label>
                                            <input id="nome-<?= (int) $surfista['id'] ?>" type="text" name="nome" maxlength="150" value="<?= htmlspecialchars($surfista['nome'], ENT_QUOTES, 'UTF-8') ?>" required class="w-full bg-white/10 border border-white/30 px-4 py-3 text-white focus:outline-none focus:border-rose-600">
                                        </div>
                                        <div class="flex flex-col gap-2">
                                            <label for="imagem-<?= (int) $surfista['id'] ?>" class="text-xs font-bold uppercase tracking-wider text-gray-300">Substituir imagem (opcional)</label>
                                            <input id="imagem-<?= (int) $surfista['id'] ?>" type="file" name="imagemSurfista" accept="image/jpeg,image/png,image/webp" class="w-full bg-white/10 border border-white/30 px-4 py-2.5 text-gray-300 text-sm file:mr-4 file:border-0 file:bg-rose-600 file:px-3 file:py-2 file:text-xs file:font-bold file:uppercase file:text-white hover:file:bg-rose-700">
                                        </div>
                                        <div class="flex flex-col gap-2">
                                            <label for="descricao-<?= (int) $surfista['id'] ?>" class="text-xs font-bold uppercase tracking-wider text-gray-300">Descrição</label>
                                            <textarea id="descricao-<?= (int) $surfista['id'] ?>" name="descricao" rows="3" required class="w-full bg-white/10 border border-white/30 px-4 py-3 text-white text-sm focus:outline-none focus:border-rose-600"><?= htmlspecialchars($surfista['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                        </div>
                                        <div class="flex flex-col gap-2">
                                            <label for="posicao-<?= (int) $surfista['id'] ?>" class="text-xs font-bold uppercase tracking-wider text-gray-300">Posição</label>
                                            <input id="posicao-<?= (int) $surfista['id'] ?>" type="number" name="posicao" min="1" value="<?= (int) $surfista['posicao'] ?>" required class="w-full bg-white/10 border border-white/30 px-4 py-3 text-white focus:outline-none focus:border-rose-600">
                                        </div>
                                        <button type="submit" class="flex items-center justify-center bg-rose-600 px-5 py-3 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-rose-700 hover:-translate-y-1">
                                            Salvar alterações
                                        </button>
                                    </form>
                                    <form action="./src/uploads/surfista_delete.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este surfista?');">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= (int) $surfista['id'] ?>">
                                        <button type="submit" class="w-full flex items-center justify-center border border-rose-600/70 bg-transparent px-5 py-3 text-sm font-bold uppercase tracking-wider text-rose-500 transition-all duration-300 hover:bg-rose-600 hover:text-white">
                                            Excluir surfista
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <p class="text-gray-400 text-center py-10">Nenhum surfista cadastrado. Utilize o formulário acima para adicionar o primeiro.</p>
                <?php } ?>
            </section>

            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mt-10">
                <a href="files.php" class="group flex items-center justify-center border border-white/40 bg-white/10 px-8 py-4 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-white hover:text-black hover:-translate-y-1">
                    Voltar
                </a>
            </div>
        </div>
    </main>
</body>

</html>
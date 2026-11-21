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

$imagensVisual = [];
$imagemVisualPrincipal = [];
try {
    $imagensVisual = $conexao->query('SELECT id, nome FROM public.imagensenviadasvisual ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    $imagemVisualPrincipal = $conexao->query('SELECT id, nome FROM public."imagemVisual" ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar imagens do banner de surfe: " . $e->getMessage());
}

$mensagens = [
    'viusalbanner_ok'      => ['Imagem enviada com sucesso.', 'text-green-400'],
    'viusalbanner_add_ok'  => ['Imagem definida como banner da página de surfe.', 'text-green-400'],
    'viusalbanner_tirou'   => ['Imagem removida do banner.', 'text-green-400'],
    'viusalbanner_del'     => ['Imagem excluída.', 'text-green-400'],
    'viusalbanner_erro'    => ['Não foi possível concluir a ação.', 'text-rose-500'],
    'viusalbanner_img'     => ['Imagem inválida. Use JPG, PNG ou WEBP de até 5 MB.', 'text-rose-500'],
    'viusalbanner_csrf'    => ['Requisição inválida. Recarregue a página e tente de novo.', 'text-rose-500'],
    'viusalbanner_db'      => ['Erro ao gravar no banco de dados. Tente novamente.', 'text-rose-500'],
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
    <title>Configurar Visual</title>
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
                <h1 class="font-impact text-6xl md:text-8xl text-white mb-3 uppercase">Identidade Visual</h1>
                <p class="text-gray-300 text-sm md:text-base tracking-wide">Gerencie as imagens e o conteúdo do seu site.</p>
                <div class="w-20 h-1 bg-rose-600 mx-auto mt-5"></div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-10">
                <section class="bg-black/60 backdrop-blur-md border border-white/20 p-6 md:p-10 rounded-sm">
                    <div class="flex items-center justify-between mb-8 border-b border-white/20 pb-5">
                        <div>
                            <h2 class="font-impact text-3xl md:text-4xl text-white">IMAGENS DO BANCO</h2>
                            <p class="text-gray-400 text-sm mt-2">Imagens disponíveis para publicação.</p>
                        </div>
                        <span class="text-rose-500 font-impact text-3xl">01</span>
                    </div>

                    <?php if (!empty($imagensVisual)) {
                        foreach ($imagensVisual as $imgVisual) { ?>
                            <div class="flex flex-col sm:flex-row items-center gap-5 border-b border-white/10 py-6 last:border-0">
                                <img src="./src/uploads/bannerSurfe/<?= htmlspecialchars($imgVisual['nome'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($imgVisual['nome'], ENT_QUOTES, 'UTF-8') ?>" class="w-full sm:w-2/5 h-48 object-cover rounded-sm">
                                <div class="flex flex-wrap justify-center sm:justify-start gap-3">
                                    <form action="./src/uploads/deleteSurfe.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta imagem? Ela também será removida do banner de surf, caso esteja sendo utilizada.');">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" name="delete" value="<?= (int) $imgVisual['id'] ?>" class="group relative flex items-center justify-center overflow-hidden bg-rose-600 px-5 py-3 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-rose-700 hover:-translate-y-1">
                                            <span class="relative z-10">Deletar</span>
                                        </button>
                                    </form>
                                    <form action="./src/uploads/toSurfe.php" method="POST">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" name="adicionar" value="<?= (int) $imgVisual['id'] ?>" class="group relative flex items-center justify-center overflow-hidden border border-white/40 bg-white/10 px-5 py-3 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-white hover:text-black hover:-translate-y-1">
                                            <span class="relative z-10">Adicionar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php }
                    } else { ?>
                        <p class="text-gray-400 text-center py-10">Nenhuma imagem no banco de dados.</p>
                    <?php } ?>
                </section>
                <section class="bg-black/60 backdrop-blur-md border border-white/20 p-6 md:p-10 rounded-sm h-fit">
                    <div class="flex items-center justify-between mb-8 border-b border-white/20 pb-5">
                        <div>
                            <h2 class="font-impact text-3xl md:text-4xl text-white">IMAGENS DO BANNER (SURF)</h2>
                            <p class="text-gray-400 text-sm mt-2">Imagens atualmente em destaque.</p>
                        </div>
                        <span class="text-rose-500 font-impact text-3xl">02</span>
                    </div>
                    <?php if (!empty($imagemVisualPrincipal)) {
                        foreach ($imagemVisualPrincipal as $principalVisual) { ?>
                            <div class="flex flex-col sm:flex-row items-center gap-5 border-b border-white/10 py-6 last:border-0">
                                <img src="./src/uploads/bannerSurfe/<?= htmlspecialchars($principalVisual['nome'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($principalVisual['nome'], ENT_QUOTES, 'UTF-8') ?>" class="w-full sm:w-2/5 h-48 object-cover rounded-sm">
                                <div class="flex flex-wrap justify-center sm:justify-start gap-3">
                                    <form action="./src/uploads/deleteFromBannerSurfe.php" method="POST">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" name="delete" value="<?= (int) $principalVisual['id'] ?>" class="group relative flex items-center justify-center overflow-hidden bg-rose-600 px-5 py-3 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-rose-700 hover:-translate-y-1">
                                            <span class="relative z-10">Tirar do banner</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php }
                    } else { ?>
                        <p class="text-gray-400 text-center py-10">Nenhuma imagem no banner.</p>
                    <?php } ?>
                </section>
            </div>
            <div class="grid grid-cols-1 gap-8 mt-8">
                <section class="bg-black/60 backdrop-blur-md border border-white/20 p-6 md:p-10 rounded-sm">
                    <div class="flex items-center justify-between mb-6 border-b border-white/20 pb-4">
                        <h2 class="font-impact text-2xl text-white">ENVIAR NOVA IMAGEM</h2>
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
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mt-10">
                <a href="files.php" class="group flex items-center justify-center border border-white/40 bg-white/10 px-8 py-4 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-white hover:text-black hover:-translate-y-1">
                    Voltar
                </a>
            </div>
        </div>
    </main>
</body>

</html>
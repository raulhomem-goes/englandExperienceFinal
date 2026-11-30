<?php
session_start();
require_once('./config/database.php');
require_once('./config/camisaLooks.php');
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
    error_log("Erro ao buscar imagens do banner: " . $e->getMessage());
}

// Camisa interativa (looks + pontos)
$looksCamisa = camisaCarregarLooks($conexao);

$mensagens = [
    'visualbanner_ok'      => ['Imagem enviada com sucesso.', 'text-green-400'],
    'visualbanner_add_ok'  => ['Imagem definida como banner da página.', 'text-green-400'],
    'visualbanner_tirou'   => ['Imagem removida do banner.', 'text-green-400'],
    'visualbanner_del'     => ['Imagem excluída.', 'text-green-400'],
    'visualbanner_erro'    => ['Não foi possível concluir a ação.', 'text-rose-500'],
    'visualbanner_img'     => ['Imagem inválida. Use JPG, PNG ou WEBP de até 5 MB.', 'text-rose-500'],
    'visualbanner_csrf'    => ['Requisição inválida. Recarregue a página e tente de novo.', 'text-rose-500'],
    'visualbanner_db'      => ['Erro ao gravar no banco de dados. Tente novamente.', 'text-rose-500'],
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
                                <img src="./src/uploads/bannerVisual/<?= htmlspecialchars($imgVisual['nome'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($imgVisual['nome'], ENT_QUOTES, 'UTF-8') ?>" class="w-full sm:w-2/5 h-48 object-cover rounded-sm">
                                <div class="flex flex-wrap justify-center sm:justify-start gap-3">
                                    <form action="./src/uploads/deleteVisual.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta imagem? Ela também será removida do banner de surf, caso esteja sendo utilizada.');">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" name="delete" value="<?= (int) $imgVisual['id'] ?>" class="group relative flex items-center justify-center overflow-hidden bg-rose-600 px-5 py-3 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-rose-700 hover:-translate-y-1">
                                            <span class="relative z-10">Deletar</span>
                                        </button>
                                    </form>
                                    <form action="./src/uploads/toVisual.php" method="POST">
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
                                <img src="./src/uploads/bannerVisual/<?= htmlspecialchars($principalVisual['nome'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($principalVisual['nome'], ENT_QUOTES, 'UTF-8') ?>" class="w-full sm:w-2/5 h-48 object-cover rounded-sm">
                                <div class="flex flex-wrap justify-center sm:justify-start gap-3">
                                    <form action="./src/uploads/deleteFromBannerVisual.php" method="POST">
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

            <!-- ================= CAMISA INTERATIVA (editor) ================= -->
            <div class="grid grid-cols-1 gap-8 mt-8">
                <section class="bg-black/60 backdrop-blur-md border border-white/20 p-6 md:p-10 rounded-sm">
                    <div class="flex items-center justify-between mb-8 border-b border-white/20 pb-5">
                        <div>
                            <h2 class="font-impact text-3xl md:text-4xl text-white">CAMISA INTERATIVA</h2>
                            <p class="text-gray-400 text-sm mt-2">Arraste os pontos sobre a foto, edite os textos e troque a imagem. Nada vai ao ar até clicar em salvar.</p>
                        </div>
                        <span class="text-rose-500 font-impact text-3xl">03</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-[420px_minmax(0,1fr)] gap-8">
                        <!-- Palco: mesmas proporções da página pública, para os pontos caírem no mesmo lugar -->
                        <div>
                            <div id="cm-stage" class="relative w-full max-w-[420px] aspect-[4/5] mx-auto lg:mx-0 rounded-xl overflow-hidden bg-white/5 select-none touch-none">
                                <img id="cm-img" src="" alt="Camisa" class="absolute inset-0 w-full h-full object-cover pointer-events-none" draggable="false">
                            </div>
                        </div>

                        <div class="flex flex-col gap-8">
                            <!-- Fotos -->
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-gray-300 mb-3">Fotos</p>
                                <div id="cm-tabs" class="flex flex-wrap gap-2 mb-3"></div>
                                <div class="flex flex-wrap gap-2 mb-3">
                                    <button type="button" id="cm-trocar" class="border border-white/40 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-white hover:text-black">Trocar foto</button>
                                    <button type="button" id="cm-nova" class="border border-white/40 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-white hover:text-black">+ Nova foto</button>
                                    <button type="button" id="cm-rm-look" class="bg-rose-600 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-rose-700 disabled:opacity-40 disabled:cursor-not-allowed">Remover foto</button>
                                    <input id="cm-file" type="file" accept="image/jpeg,image/png,image/webp" class="hidden">
                                </div>
                                <label for="cm-nome" class="text-xs font-bold uppercase tracking-wider text-gray-300">Nome desta foto</label>
                                <input id="cm-nome" type="text" maxlength="80" class="mt-2 w-full bg-white/10 border border-white/30 px-3 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-rose-600">
                            </div>

                            <!-- Pontos -->
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-gray-300 mb-3">Pontos</p>
                                <div id="cm-chips" class="flex flex-wrap gap-2 mb-3"></div>
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <button type="button" id="cm-add" class="border border-white/40 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-white hover:text-black">+ Ponto</button>
                                    <button type="button" id="cm-del" class="bg-rose-600 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-rose-700">Remover ponto</button>
                                </div>

                                <div class="grid grid-cols-1 gap-3">
                                    <div>
                                        <label for="cm-label" class="text-xs font-bold uppercase tracking-wider text-gray-300">Nome na pílula</label>
                                        <input id="cm-label" type="text" maxlength="40" class="mt-2 w-full bg-white/10 border border-white/30 px-3 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-rose-600 disabled:opacity-40">
                                    </div>
                                    <div>
                                        <label for="cm-titulo" class="text-xs font-bold uppercase tracking-wider text-gray-300">Título</label>
                                        <input id="cm-titulo" type="text" maxlength="80" class="mt-2 w-full bg-white/10 border border-white/30 px-3 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-rose-600 disabled:opacity-40">
                                    </div>
                                    <div>
                                        <label for="cm-texto" class="text-xs font-bold uppercase tracking-wider text-gray-300">Texto</label>
                                        <textarea id="cm-texto" rows="3" maxlength="400" class="mt-2 w-full bg-white/10 border border-white/30 px-3 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-rose-600 disabled:opacity-40"></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Salvar -->
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                <button type="button" id="cm-save" class="group relative flex items-center justify-center bg-rose-600 px-8 py-3.5 text-sm font-bold uppercase tracking-wider text-white transition-all duration-300 hover:bg-rose-700 hover:-translate-y-1 whitespace-nowrap">
                                    <span class="relative z-10">Salvar alterações</span>
                                </button>
                                <p id="cm-status" class="text-sm text-gray-400"></p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <!-- ============================================================= -->

            <div class="grid grid-cols-1 gap-8 mt-8">
                <section class="bg-black/60 backdrop-blur-md border border-white/20 p-6 md:p-10 rounded-sm">
                    <div class="flex items-center justify-between mb-6 border-b border-white/20 pb-4">
                        <h2 class="font-impact text-2xl text-white">ENVIAR NOVA IMAGEM</h2>
                    </div>
                    <form action="./src/uploads/uploadVisual.php" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-end gap-4">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="flex flex-col gap-2 w-full">
                            <label for="banner-imagem-visual" class="text-xs font-bold uppercase tracking-wider text-gray-300">Selecionar arquivo (JPG, PNG ou WEBP, até 5 MB)</label>
                            <input id="banner-imagem-visual" type="file" name="imagem" accept="image/jpeg,image/png,image/webp" required class="bg-white/10 border border-white/30 px-4 py-2.5 text-gray-300 text-sm file:mr-4 file:border-0 file:bg-rose-600 file:px-3 file:py-2 file:text-xs file:font-bold file:uppercase file:text-white hover:file:bg-rose-700 w-full">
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

    <script>
        (() => {
            const CSRF = <?= json_encode($_SESSION['csrf']) ?>;
            const ENDPOINT = './src/uploads/camisaHotspots.php';
            let looks = <?= json_encode($looksCamisa, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;

            let li = 0,
                sel = null,
                dirty = false,
                drag = null,
                moved = false,
                modoArquivo = 'trocar';

            const $ = id => document.getElementById(id);
            const stage = $('cm-stage');
            const look = () => looks[li];
            const pin = () => look().pins.find(p => p.id === sel);

            const status = (txt, cls = 'text-gray-400') => {
                const s = $('cm-status');
                s.textContent = txt;
                s.className = 'text-sm ' + cls;
            };
            const touch = () => {
                dirty = true;
                status('Alterações não salvas.', 'text-amber-300');
            };

            // Lê a resposta do servidor; se não for JSON, mostra o status HTTP e um trecho do que veio.
            async function lerJson(r) {
                const txt = await r.text();
                try {
                    return JSON.parse(txt);
                } catch {
                    const resumo = txt.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim().slice(0, 200);
                    throw new Error(`Resposta inesperada do servidor (HTTP ${r.status})` +
                        (resumo ? ': ' + resumo : '. Confira se o arquivo src/uploads/camisaHotspots.php existe.'));
                }
            }

            // ---------- render ----------
            function renderTabs() {
                const box = $('cm-tabs');
                box.innerHTML = '';
                looks.forEach((lk, i) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.textContent = lk.nome || ('Foto ' + (i + 1));
                    b.className = 'px-3 py-1.5 text-xs border transition ' +
                        (i === li ? 'bg-white text-black border-white' : 'border-white/30 hover:bg-white/10');
                    b.onclick = () => {
                        li = i;
                        sel = null;
                        renderAll();
                    };
                    box.appendChild(b);
                });
                $('cm-rm-look').disabled = looks.length < 2;
            }

            function renderStage() {
                $('cm-img').src = look().src;
                stage.querySelectorAll('.pin').forEach(n => n.remove());
                look().pins.forEach((p, i) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'pin absolute -translate-x-1/2 -translate-y-1/2 w-7 h-7 rounded-full text-xs font-bold ' +
                        'flex items-center justify-center border-2 border-white shadow-lg cursor-grab active:cursor-grabbing ' +
                        (p.id === sel ? 'bg-red-600 text-white scale-125 ring-4 ring-red-600/30' : 'bg-red-700 text-white');
                    b.style.left = p.x + '%';
                    b.style.top = p.y + '%';
                    b.dataset.id = p.id;
                    b.setAttribute('aria-label', p.label);
                    b.textContent = i + 1;
                    stage.appendChild(b);
                });
            }

            function renderChips() {
                const box = $('cm-chips');
                box.innerHTML = '';
                look().pins.forEach((p, i) => {
                    const c = document.createElement('button');
                    c.type = 'button';
                    c.textContent = (i + 1) + '. ' + (p.label || 'Sem nome');
                    c.className = 'px-3 py-1.5 text-xs border transition ' +
                        (p.id === sel ? 'bg-white text-black border-white' : 'border-white/30 hover:bg-white/10');
                    c.onclick = () => {
                        sel = p.id;
                        renderStage();
                        renderChips();
                        renderFields();
                    };
                    box.appendChild(c);
                });
            }

            function renderFields() {
                const p = pin();
                [
                    ['cm-label', 'label'],
                    ['cm-titulo', 'titulo'],
                    ['cm-texto', 'texto']
                ].forEach(([id, k]) => {
                    $(id).value = p ? (p[k] ?? '') : '';
                    $(id).disabled = !p;
                });
                $('cm-del').disabled = !p;
            }

            function renderAll() {
                if (!pin()) sel = look().pins[0]?.id ?? null;
                $('cm-nome').value = look().nome;
                renderTabs();
                renderStage();
                renderChips();
                renderFields();
            }

            // ---------- arrastar pontos ----------
            stage.addEventListener('pointerdown', e => {
                const el = e.target.closest('.pin');
                if (!el) return;
                const id = el.dataset.id;
                sel = id;
                renderStage();
                renderChips();
                renderFields();
                // o elemento foi recriado: captura o ponteiro no novo
                const novo = stage.querySelector(`.pin[data-id="${CSS.escape(id)}"]`);
                if (novo) novo.setPointerCapture(e.pointerId);
                drag = id;
                moved = false;
            });

            stage.addEventListener('pointermove', e => {
                if (!drag) return;
                const r = stage.getBoundingClientRect();
                const p = look().pins.find(x => x.id === drag);
                if (!p) return;
                p.x = +Math.min(100, Math.max(0, (e.clientX - r.left) / r.width * 100)).toFixed(2);
                p.y = +Math.min(100, Math.max(0, (e.clientY - r.top) / r.height * 100)).toFixed(2);
                const el = stage.querySelector(`.pin[data-id="${CSS.escape(drag)}"]`);
                if (el) {
                    el.style.left = p.x + '%';
                    el.style.top = p.y + '%';
                }
                moved = true;
            });

            const endDrag = () => {
                if (drag && moved) touch();
                drag = null;
            };
            stage.addEventListener('pointerup', endDrag);
            stage.addEventListener('pointercancel', endDrag);

            // ---------- campos de texto ----------
            [
                ['cm-label', 'label'],
                ['cm-titulo', 'titulo'],
                ['cm-texto', 'texto']
            ].forEach(([id, k]) => {
                $(id).addEventListener('input', e => {
                    const p = pin();
                    if (!p) return;
                    p[k] = e.target.value;
                    touch();
                    if (k === 'label') {
                        renderChips();
                        stage.querySelector(`.pin[data-id="${CSS.escape(p.id)}"]`)?.setAttribute('aria-label', p.label);
                    }
                });
            });
            $('cm-nome').addEventListener('input', e => {
                look().nome = e.target.value;
                touch();
                renderTabs();
            });

            // ---------- pontos: adicionar / remover ----------
            $('cm-add').onclick = () => {
                const id = 'p' + Date.now();
                look().pins.push({
                    id,
                    label: 'Novo ponto',
                    x: 50,
                    y: 50,
                    titulo: 'Novo ponto',
                    texto: ''
                });
                sel = id;
                touch();
                renderStage();
                renderChips();
                renderFields();
            };

            $('cm-del').onclick = () => {
                const p = pin();
                if (!p || !confirm(`Remover o ponto "${p.label}"?`)) return;
                look().pins = look().pins.filter(x => x.id !== p.id);
                sel = look().pins[0]?.id ?? null;
                touch();
                renderStage();
                renderChips();
                renderFields();
            };

            // ---------- fotos: trocar / nova / remover ----------
            $('cm-trocar').onclick = () => {
                modoArquivo = 'trocar';
                $('cm-file').click();
            };
            $('cm-nova').onclick = () => {
                modoArquivo = 'nova';
                $('cm-file').click();
            };

            $('cm-file').addEventListener('change', async e => {
                const f = e.target.files[0];
                e.target.value = '';
                if (!f) return;
                status('Enviando imagem...');
                try {
                    const fd = new FormData();
                    fd.append('imagem', f);
                    const r = await fetch(ENDPOINT + '?acao=upload', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-Token': CSRF
                        },
                        body: fd
                    });
                    const j = await lerJson(r);
                    if (!r.ok || !j.ok) throw new Error(j.erro || 'Falha no envio da imagem.');

                    if (modoArquivo === 'nova') {
                        // começa com uma cópia dos pontos da foto atual
                        looks.push({
                            nome: 'Nova foto',
                            imagem: j.imagem,
                            src: j.src,
                            pins: structuredClone(look().pins)
                        });
                        li = looks.length - 1;
                        sel = null;
                    } else {
                        look().imagem = j.imagem;
                        look().src = j.src;
                    }
                    touch();
                    renderAll();
                } catch (err) {
                    status(err.message, 'text-rose-500');
                }
            });

            $('cm-rm-look').onclick = () => {
                if (looks.length < 2) return;
                if (!confirm(`Remover a foto "${look().nome}" e os pontos dela?`)) return;
                looks.splice(li, 1);
                li = Math.max(0, li - 1);
                sel = null;
                touch();
                renderAll();
            };

            // ---------- salvar ----------
            $('cm-save').onclick = async () => {
                const btn = $('cm-save');
                btn.disabled = true;
                status('Salvando...');
                try {
                    const r = await fetch(ENDPOINT + '?acao=salvar', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': CSRF
                        },
                        body: JSON.stringify({
                            looks: looks.map(({
                                nome,
                                imagem,
                                pins
                            }) => ({
                                nome,
                                imagem,
                                pins
                            }))
                        })
                    });
                    const j = await lerJson(r);
                    if (!r.ok || !j.ok) throw new Error(j.erro || 'Não foi possível salvar.');
                    dirty = false;
                    status('Salvo! A página pública já está atualizada.', 'text-green-400');
                } catch (err) {
                    status(err.message, 'text-rose-500');
                } finally {
                    btn.disabled = false;
                }
            };

            window.addEventListener('beforeunload', e => {
                if (dirty) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });

            renderAll();
        })();
    </script>
</body>

</html>

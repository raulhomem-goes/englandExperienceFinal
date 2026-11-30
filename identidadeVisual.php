<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/camisaLooks.php';

$caminhoBannerVisual = './assets/img/visualBG.jpg';
try {
    $nomeBanner = $conexao->query('SELECT nome FROM public."imagemVisual" ORDER BY id DESC LIMIT 1')->fetchColumn();
    if ($nomeBanner) {
        $nomeBanner = basename($nomeBanner);
        if (is_file(__DIR__ . '/src/uploads/bannerVisual/' . $nomeBanner)) {
            $caminhoBannerVisual = './src/uploads/bannerVisual/' . $nomeBanner;
        }
    }
} catch (PDOException $e) {
    error_log("Erro ao buscar banner: " . $e->getMessage());
}

// Camisa interativa: dados editados em filesVisual.php
$looks = camisaCarregarLooks($conexao);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.typekit.net/ghm2efo.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <link href="./src/output.css" rel="stylesheet">
    <title>IdentidadeVisual</title>
</head>

<body>
    <header>
        <nav class="px-4 lg:px-6 py-2.5">
            <div class="fixed right-10 flex flex-wrap justify-end items-center w-full max-w-screen-xl z-10">
                <div class="flex items-center lg:order-2">
                    <button data-collapse-toggle="mobile-menu-2" type="button" class="inline-flex items-center p-2 ml-1 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="mobile-menu-2" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <svg class="hidden w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
                <div class="hidden justify-between items-center w-full lg:flex lg:w-auto lg:order-1">
                    <ul class="flex flex-col mt-4 font-medium lg:flex-row lg:space-x-8 lg:mt-0">
                        <li>
                            <a href="./index.php" class="block py-2 pr-4 pl-3 bg-gradient-to-r from-rose-600 to-rose-600 bg-no-repeat bg-[length:0%_100%] !text-gray-700 transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-white">
                                <span class="transition-colors duration-700 group-hover:text-white">Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="./surfe.php" class="block py-2 pr-4 pl-3 bg-gradient-to-r from-rose-600 to-rose-600 bg-no-repeat bg-[length:0%_100%] !text-gray-700 transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-white">
                                <span class="transition-colors duration-700 group-hover:text-white">Surfe</span>
                            </a>
                        </li>
                        <li>
                            <a href="./capsulaTempo.php" class="block py-2 pr-4 pl-3 bg-gradient-to-r from-rose-600 to-rose-600 bg-no-repeat bg-[length:0%_100%] !text-gray-700 transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-white">
                                <span class="transition-colors duration-700 group-hover:text-white">Capsula do Tempo</span>
                            </a>
                        </li>
                        <li>
                            <a href="./identidadeVisual.php" class="block py-2 pr-4 pl-3 bg-gradient-to-r from-rose-600 to-rose-600 bg-no-repeat bg-[length:0%_100%] !text-gray-700 transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-white">
                                <span class="transition-colors duration-700 group-hover:text-white">Identidade Visual</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <div class="fixed inset-x-0 top-0 h-[55svh] md:inset-0 md:h-auto -z-10" id="inicio">
            <div class="fixed inset-x-0 top-0 h-[55svh] md:inset-0 md:h-auto -z-10">
                <img src="<?= htmlspecialchars($caminhoBannerVisual, ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full object-cover object-[35%_center] md:object-center" alt="">
            </div>
        </div>
        <div class="relative min-h-[55svh] md:min-h-[100svh] overflow-hidden">
            <div class="relative min-h-[55svh] md:min-h-[100svh] overflow-hidden items-center justfy-center">
                <h1 class="flex font-impact text-white text-left leading-[0.9] md:leading-none text-[10rem] md:text-[13rem] p-4 md:p-10 mt-8 md:mt-20 md:ml-10 emptyText">
                    Identidade
                </h1>
                <h1 class="flex font-impact text-white text-left leading-[0.9] md:leading-none text-[7rem] md:text-[10rem] p-4 md:p-10 md:ml-10 -mt-16">
                    Visual
                </h1>
            </div>
        </div>

        <!-- ================= CAMISA INTERATIVA ================= -->
        <section id="camisa">
            <div class="bg-black p-10">
                <p class="font-impact text-white text-left text-7xl sm:text-8xl md:text-[8rem] p-4 md:p-10 mt-10 md:mt-20 md:ml-10 mb-10 cursor-pointer flex flex-col">
                    <span class="text-lg tracking-[.3em] uppercase text-blue-200">O que faz da</span>
                    <span class="bg-gradient-to-r from-white to-white bg-no-repeat bg-[length:0%_100%] !text-white transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-blue-950 hover:emptyText">
                        <span class="transition-colors duration-700 group-hover:text-blue-950 group-hover:emptyText">Camisa um Símbolo</span>
                    </span>
                </p>

                <div class="max-w-screen-xl mx-auto grid grid-cols-1 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)] gap-10 lg:gap-16 items-center px-0 md:px-10 pb-10 text-white">

                    <!-- Área interativa -->
                    <div>
                        <div id="stage" class="relative mx-auto w-full max-w-[520px] xl:max-w-[640px] aspect-[4/5] rounded-xl overflow-hidden bg-white/5 select-none">
                            <img id="stage-img" src="" alt="Camisa" class="absolute inset-0 w-full h-full object-cover pointer-events-none" draggable="false">
                            <!-- pontos inseridos via JS -->
                        </div>

                        <!-- Seletor de fotos (só aparece se houver mais de uma) -->
                        <div id="look-list" class="flex flex-wrap justify-center gap-2 mt-4"></div>
                    </div>

                    <!-- Texto -->
                    <div>
                        <p class="text-[10px] tracking-[.3em] uppercase text-red-600 font-bold mb-4">Anatomia de uma camisa</p>
                        <h2 id="info-title" class="text-5xl md:text-6xl font-serif leading-tight mb-4"></h2>
                        <p id="info-text" class="text-sm text-slate-300 max-w-sm min-h-[4.5rem]"></p>
                        <div id="chips" class="flex flex-wrap gap-2 mt-8"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ===================================================== -->

        <section id="design">
            <div class="bg-black p-10">
                <p class="font-impact text-white text-left text-7xl sm:text-8xl md:text-[8rem] p-4 md:p-10 mt-10 md:mt-20 md:ml-10 mb-10 cursor-pointer flex flex-col">
                    <span class="text-lg tracking-[.3em] uppercase text-blue-200">O que faz da</span>
                    <span class="bg-gradient-to-r from-white to-white bg-no-repeat bg-[length:0%_100%] !text-white transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-blue-950 hover:emptyText">
                        <span class="transition-colors duration-700 group-hover:text-blue-950 group-hover:emptyText">Camisa um Símbolo</span>
                    </span>
                </p>
            </div>
        </section>
    </main>
    <?php require_once './components/footer.php' ?>

    <script>
        (() => {
            // Dados vêm do banco (editados em filesVisual.php). Aqui é só leitura.
            const looks = <?= json_encode($looks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;

            let lookIdx = 0,
                selId = null;

            const $ = id => document.getElementById(id);
            const stage = $('stage');
            const look = () => looks[lookIdx];
            const pin = () => look().pins.find(p => p.id === selId);

            function render() {
                const l = look();
                if (!l.pins.find(p => p.id === selId)) selId = l.pins[0]?.id ?? null;
                $('stage-img').src = l.src;

                // pontos sobre a imagem
                stage.querySelectorAll('.pin').forEach(n => n.remove());
                l.pins.forEach((p, i) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'pin absolute -translate-x-1/2 -translate-y-1/2 w-7 h-7 rounded-full text-xs font-bold ' +
                        'flex items-center justify-center border-2 border-white shadow-lg transition-transform cursor-pointer ' +
                        (p.id === selId ? 'bg-red-600 text-white scale-125 ring-4 ring-red-600/30' : 'bg-red-700 text-white hover:scale-110');
                    b.style.left = p.x + '%';
                    b.style.top = p.y + '%';
                    b.textContent = i + 1;
                    b.setAttribute('aria-label', p.label);
                    b.onclick = () => {
                        selId = p.id;
                        render();
                    };
                    stage.appendChild(b);
                });

                // texto
                const p = pin();
                $('info-title').textContent = p ? p.titulo : '';
                $('info-text').textContent = p ? p.texto : '';

                // pílulas
                $('chips').innerHTML = '';
                l.pins.forEach(pp => {
                    const c = document.createElement('button');
                    c.type = 'button';
                    c.textContent = pp.label;
                    c.className = 'px-4 py-2 rounded-full text-xs font-bold border transition ' +
                        (pp.id === selId ? 'bg-[#f3ede2] text-black border-[#f3ede2]' : 'border-white/50 hover:bg-white/10');
                    c.onclick = () => {
                        selId = pp.id;
                        render();
                    };
                    $('chips').appendChild(c);
                });

                // seletor de fotos
                $('look-list').innerHTML = '';
                if (looks.length > 1) looks.forEach((lk, i) => {
                    const c = document.createElement('button');
                    c.type = 'button';
                    c.textContent = lk.nome;
                    c.className = 'px-3 py-1 rounded text-xs border ' + (i === lookIdx ? 'bg-white text-black border-white' : 'border-white/30 hover:bg-white/10');
                    c.onclick = () => {
                        lookIdx = i;
                        selId = null;
                        render();
                    };
                    $('look-list').appendChild(c);
                });
            }

            render();
        })();
    </script>
</body>

</html>
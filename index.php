<?php
require_once('./config/database.php');
$sql = $conexao->prepare("SELECT nome FROM imagemprincipal ORDER BY id DESC LIMIT 1");
$sql->execute();

$imagemPrincipal = $sql->fetch(PDO::FETCH_ASSOC);
$nomeImagem = $imagemPrincipal['nome'] ?? '';
$caminhoBanner = './src/uploads/' . $nomeImagem;
if (empty($nomeImagem) || !file_exists(__DIR__ . '/src/uploads/' . $nomeImagem)) {
    $caminhoBanner = './assets/img/englandImage.png';
}

$imagemFooter = $sql->fetch(PDO::FETCH_ASSOC);
$nomeImagemFooter = $imagemFooter['nome'] ?? '';
$caminhoFooter = './src/uploads/' . $nomeImagemFooter;
if (empty($nomeImagemFooter) || !file_exists(__DIR__ . '/src/uploads/' . $nomeImagemFooter)) {
    $caminhoFooter = './assets/img/englandImage.png';
}


$pontosGaleria = [];
try {
    $stmtPontos = $conexao->query("SELECT nome, descricao, imagem, posicao FROM pontosturisticos ORDER BY posicao ASC, id ASC");
    foreach ($stmtPontos->fetchAll(PDO::FETCH_ASSOC) as $p) {
        if (is_file(__DIR__ . '/src/uploads/pontos/' . $p['imagem'])) {
            $pontosGaleria[] = [
                'nome' => $p['nome'],
                'descricao' => $p['descricao'],
                'imagem' => './src/uploads/pontos/' . $p['imagem'],
            ];
        }
    }
} catch (PDOException $e) {
    $pontosGaleria = [];
}

if (empty($pontosGaleria)) {
    $pontosGaleria = [
        ['nome' => 'Stonehenge', 'imagem' => './assets/img/horizontalImage.png', 'descricao' => 'Monumento pré-histórico localizado em Wiltshire, na Inglaterra. Formado por grandes pedras dispostas em círculos, é um dos sítios arqueológicos mais conhecidos do mundo.'],
        ['nome' => 'Big Ben', 'imagem' => './assets/img/verticalImage.jpg', 'descricao' => 'Um dos símbolos mais conhecidos de Londres. O nome Big Ben se refere ao grande sino da torre do Palácio de Westminster, às margens do rio Tâmisa.'],
        ['nome' => 'Durdle Door', 'imagem' => './assets/img/horizontalImage2.jpg', 'descricao' => 'Arco natural de pedra calcária localizado na costa de Dorset, na Inglaterra. A formação foi esculpida pela ação do mar ao longo de milhares de anos.'],
        ['nome' => 'Roman Baths', 'imagem' => './assets/img/horizontalImage3.png', 'descricao' => 'Complexo histórico de banhos termais na cidade de Bath, construído durante o período romano. O local preserva vestígios importantes da arquitetura e dos costumes da época.'],
        ['nome' => 'Windsor Castle', 'imagem' => './assets/img/horizontalImage4.jpg', 'descricao' => 'Residência real histórica localizada em Windsor, na Inglaterra. É conhecido por sua longa ligação com a monarquia britânica e por sua arquitetura imponente.'],
    ];
}

$layoutsGaleria = [
    'col-span-2 md:col-span-4 aspect-[3/2]',
    'col-span-2 md:col-span-2 aspect-[3/2] md:aspect-auto',
    'col-span-1 md:col-span-2 aspect-[3/2]',
    'col-span-1 md:col-span-2 aspect-[3/2]',
    'col-span-2 md:col-span-2 aspect-[3/2]',
];
?>

<!Doctype html>
<html lang="pt-br" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.typekit.net/ghm2efo.css">
    <link rel="stylesheet" href="./src/output.css">
    <link rel="stylesheet" href="./assets/css/style.css">
    <title>EnglandExperience</title>
</head>

<body class="bg-black">
    <header>
        <nav class="px-4 lg:px-6 py-2.5">
            <div class="fixed right-10 flex flex-wrap justify-end items-center w-full max-w-screen-xl z-10">
                <div class="flex items-center lg:order-2">
                    <button data-collapse-toggle="mobile-menu-2" type="button"
                        class="inline-flex items-center p-2 ml-1 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                        aria-controls="mobile-menu-2" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <svg class="hidden w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
                <div class="hidden justify-between items-center w-full lg:flex lg:w-auto lg:order-1">
                    <ul class="flex flex-col mt-4 font-medium lg:flex-row lg:space-x-8 lg:mt-0">
                        <li>
                            <a href="#"
                                class="block py-2 pr-4 pl-3 bg-gradient-to-r from-rose-600 to-rose-600 bg-no-repeat bg-[length:0%_100%] !text-gray-700 transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-white">
                                <span class="transition-colors duration-700 group-hover:text-white">Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="./surfe.php"
                                class="block py-2 pr-4 pl-3 bg-gradient-to-r from-rose-600 to-rose-600 bg-no-repeat bg-[length:0%_100%] !text-gray-700 transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-white">
                                <span class="transition-colors duration-700 group-hover:text-white">Surfe</span>
                            </a>
                        </li>
                        <li>
                            <a href="./capsulaTempo.php"
                                class="block py-2 pr-4 pl-3 bg-gradient-to-r from-rose-600 to-rose-600 bg-no-repeat bg-[length:0%_100%] !text-gray-700 transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-white">
                                <span class="transition-colors duration-700 group-hover:text-white">Capsula do Tempo</span>
                            </a>
                        </li>
                        <li>
                            <a href="./identidadeVisual.php"
                                class="block py-2 pr-4 pl-3 bg-gradient-to-r from-rose-600 to-rose-600 bg-no-repeat bg-[length:0%_100%] !text-gray-700 transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-white">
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
            <div class="fixed inset-x-0 top-0 h-[55svh] md:inset-0 md:h-auto -z-10" id="inicio">
                <img src="<?= htmlspecialchars($caminhoBanner) ?>"
                    class="w-full h-full object-cover object-[35%_center] md:object-center" alt="Inglaterra">
            </div>
        </div>
        <div class="relative min-h-[55svh] md:min-h-[100svh] overflow-hidden">
            <h1 class="font-impact text-white text-left leading-[0.9] md:leading-none text-[min(22vw,10rem)] md:text-[min(14vw,10rem)] p-4 md:p-10 mt-8 md:mt-20 md:ml-10">
                Ingla<span class="block md:inline">terra</span>
            </h1>
            <svg id="onda-svg" class="absolute bottom-0 left-0 block w-full pointer-events-none" viewBox="0 0 1200 200" aria-hidden="true">
                <defs>
                    <path id="onda" />
                </defs>
                <text id="txt" font-size="48" font-weight="700" fill="white">
                    <textPath id="tp" href="#onda"></textPath>
                </text>
            </svg>
        </div>
        <section id="sobre">
            <div class="bg-black p-10">
                <p class="font-impact text-white text-left text-7xl sm:text-8xl md:text-[8rem] p-4 md:p-10 mt-10 md:mt-20 md:ml-10 mb-10 cursor-pointer">
                    <span class="bg-gradient-to-r from-rose-600 to-rose-600 bg-no-repeat bg-[length:0%_100%] transition-[background-size] duration-700 hover:bg-[length:100%_100%]">
                        Sobre
                    </span>
                </p>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-8">
                    <a href="./surfe.php" class="group relative overflow-hidden">
                        <img class="w-full h-full object-cover transition duration-500 hover:scale-115" src="./assets/img/surfeCard.png" alt="">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent pointer-events-none"></div>
                        <p class="absolute bottom-0 left-0 p-4 md:p-6 font-impact text-white text-3xl md:text-6xl group-hover:text-rose-600">Surfe</p>
                    </a>
                    <a href="./capsulaTempo.php" class="group relative overflow-hidden">
                        <img class="w-full h-full object-cover transition duration-500 hover:scale-115" src="./assets/img/bigBang.jpg" alt="">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent pointer-events-none"></div>
                        <p class="absolute bottom-0 left-0 p-4 md:p-6 font-impact text-white text-3xl md:text-6xl group-hover:text-rose-600">Cápsula do Tempo</p>
                    </a>
                    <a href="./identidadeVisual.php" class="group relative overflow-hidden">
                        <img class="w-full h-full object-cover transition duration-500 hover:scale-115" src="./assets/img/futebol2.png" alt="">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent pointer-events-none"></div>
                        <p class="absolute bottom-0 left-0 p-4 md:p-6 font-impact text-white text-3xl md:text-6xl group-hover:text-rose-600">Identidade Visual</p>
                    </a>
                </div>
            </div>
        </section>
        <section id="pontosTuristicos">
            <div class="bg-orange-50 p-10">
                <p class="font-impact text-slate-800 text-left text-7xl sm:text-8xl md:text-[8rem] p-4 md:p-10 mt-10 md:mt-20 md:ml-10 mb-10 cursor-pointer">
                    <span class="bg-gradient-to-r from-blue-950 to-blue-950 bg-no-repeat bg-[length:0%_100%] !text-gray-700 transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-white">
                        <span class="transition-colors duration-700 group-hover:text-white">Pontos Turísticos</span>
                    </span>
                </p>
                <div class="relative grid grid-cols-2 gap-4 md:grid-cols-6 md:gap-8 before:fixed before:inset-0 before:z-10 before:bg-black/70 before:opacity-0 before:pointer-events-none before:transition-opacity before:duration-500 has-[.gallery-item:hover]:before:opacity-100">
                    <?php foreach ($pontosGaleria as $i => $ponto) {
                        $layout = $layoutsGaleria[$i % 5]; ?>
                        <div class="gallery-item group relative overflow-hidden <?= $layout ?> hover:z-20 cursor-pointer" role="button" tabindex="0"
                            data-nome="<?= htmlspecialchars($ponto['nome'], ENT_QUOTES, 'UTF-8') ?>"
                            data-imagem="<?= htmlspecialchars($ponto['imagem'], ENT_QUOTES, 'UTF-8') ?>"
                            data-descricao="<?= htmlspecialchars($ponto['descricao'], ENT_QUOTES, 'UTF-8') ?>"
                            onclick="abrirModal(this)"
                            onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); abrirModal(this); }">
                            <img class="w-full h-full object-cover transition duration-500 group-hover:scale-[1.15]" src="<?= htmlspecialchars($ponto['imagem'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($ponto['nome'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent pointer-events-none"></div>
                            <p class="absolute bottom-0 left-0 p-4 md:p-6 font-impact text-white text-3xl md:text-6xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"><?= htmlspecialchars($ponto['nome'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>
        <<<<<<< HEAD
            <footer>
            <div class="fixed inset-x-0 top-0 h-[55svh] md:inset-0 md:h-auto -z-10" id="inicio">
                <div class="fixed inset-x-0 top-0 h-[55svh] md:inset-0 md:h-auto -z-10 brightness-50" id="inicio">
                    <img src="<?= htmlspecialchars($caminhoFooter) ?>"
                        class="w-full h-full object-cover object-[35%_center] md:object-center" alt="Inglaterra">
                </div>
            </div>
            <div class="columns-3">

                <a href="./includes/login.php" class="text-white">Admin</a>
            </div>
            </footer>
            =======
            <?php require_once './components/footer.php' ?>
            >>>>>>> fea568a20735af7d6b75232f64a0fcb850f22a07
    </main>
    <script>
        const frase = "Mais que um país. Uma experiência inteira. Onde se encontra a cultura.";
        const separador = "\u00A0\u00A0\u00A0•\u00A0\u00A0\u00A0";
        const velocidade = 90;
        const svg = document.getElementById("onda-svg");
        const caminho = document.getElementById("onda");
        const texto = document.getElementById("txt");
        const tp = document.getElementById("tp");
        let raf = null;
        let ultimaLargura = 0;

        function iniciar() {
            cancelAnimationFrame(raf);
            const w = svg.clientWidth;
            ultimaLargura = w;
            const s = Math.min(1, Math.max(0.55, w / 1200));
            const H = 200 * s;
            svg.setAttribute("viewBox", `0 0 ${w} ${H}`);
            svg.style.height = H + "px";
            texto.setAttribute("font-size", 48 * s);
            const c = H / 2;
            const a = 60 * s;
            const passo = 300 * s;
            let d = `M0,${c} C${passo / 3},${c - a} ${(2 * passo) / 3},${c + a} ${passo},${c}`;
            for (let k = 2; k <= 80; k++) {
                d += ` S${passo * k - passo / 3},${k % 2 === 0 ? c - a : c + a} ${passo * k},${c}`;
            }
            caminho.setAttribute("d", d);
            const unidade = frase + separador;
            tp.textContent = unidade;
            const largura = texto.getComputedTextLength();
            const vezes = Math.ceil(w / largura) + 2;
            tp.textContent = unidade.repeat(vezes);
            const vel = velocidade * s;
            let inicio = null;

            function quadro(t) {
                if (inicio === null) inicio = t;
                const deslocamento = -(((t - inicio) / 1000) * vel) % largura;
                tp.setAttribute("startOffset", deslocamento);
                raf = requestAnimationFrame(quadro);
            }
            raf = requestAnimationFrame(quadro);
        }
        let timer;
        window.addEventListener("resize", () => {
            clearTimeout(timer);
            timer = setTimeout(() => {
                if (svg.clientWidth !== ultimaLargura) iniciar();
            }, 150);
        });
        document.fonts.ready.then(iniciar);
    </script>
    <div id="modal-ponto" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modal-titulo" class="fixed inset-0 z-[100] flex items-center justify-center p-4 invisible opacity-0 pointer-events-none transition-[opacity,visibility] duration-500 ease-out">
        <div id="modal-fundo" class="absolute inset-0 bg-black/80 backdrop-blur-sm cursor-pointer"></div>
        <div id="modal-conteudo" class="relative w-full max-w-5xl max-h-[90vh] overflow-y-auto bg-white rounded-lg shadow-2xl md:flex scale-95 translate-y-6 transition duration-500 ease-out">
            <button id="fechar-modal" type="button" class="absolute top-3 right-3 z-10 flex items-center justify-center w-10 h-10 rounded-full bg-black/60 text-white text-2xl leading-none cursor-pointer hover:bg-black transition-colors">
                &times;
            </button>
            <img id="modal-imagem" class="w-full md:w-3/5 object-cover" src="" alt="">
            <div class="p-6 md:p-8 md:w-2/5 flex flex-col justify-center">
                <h2 id="modal-titulo" class="font-impact text-3xl md:text-4xl mb-4"></h2>
                <p id="modal-descricao" class="text-gray-700 leading-relaxed"></p>
            </div>
        </div>
    </div>
    <script>
        const modal = document.getElementById("modal-ponto");
        const modalConteudo = document.getElementById("modal-conteudo");
        const modalTitulo = document.getElementById("modal-titulo");
        const modalImagem = document.getElementById("modal-imagem");
        const modalDescricao = document.getElementById("modal-descricao");
        const fecharModal = document.getElementById("fechar-modal");
        const modalFundo = document.getElementById("modal-fundo");
        let elementoAnterior = null;

        function abrirModal(card) {
            elementoAnterior = document.activeElement;
            modalTitulo.textContent = card.dataset.nome;
            modalImagem.src = card.dataset.imagem;
            modalImagem.alt = card.dataset.nome;
            modalDescricao.textContent = card.dataset.descricao;
            modal.classList.remove("invisible", "opacity-0", "pointer-events-none");
            modal.setAttribute("aria-hidden", "false");
            document.body.classList.add("overflow-hidden");
            requestAnimationFrame(() => {
                modalConteudo.classList.remove("scale-95", "translate-y-6");
                fecharModal.focus();
            });
        }

        function fecharModalPonto() {
            modalConteudo.classList.add("scale-95", "translate-y-6");
            modal.classList.add("opacity-0", "pointer-events-none");
            modal.setAttribute("aria-hidden", "true");
            document.body.classList.remove("overflow-hidden");
            setTimeout(() => {
                modal.classList.add("invisible");
                if (elementoAnterior) elementoAnterior.focus();
            }, 500);
        }
        fecharModal.addEventListener("click", fecharModalPonto);
        modalFundo.addEventListener("click", fecharModalPonto);
        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && !modal.classList.contains("invisible")) {
                fecharModalPonto();
            }
        });
    </script>
</body>

</html>
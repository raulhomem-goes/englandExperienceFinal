<?php
// Fotos na ordem em que aparecem (esquerda, direita, esquerda, direita...)
$fotos = [
    './assets/img/capsulaTempo/cdt1.jpg',
    './assets/img/capsulaTempo/cdt3.png',
    './assets/img/capsulaTempo/cdt2.png',
    './assets/img/capsulaTempo/cdt4.png',
    './assets/img/capsulaTempo/cdt5.png',
    './assets/img/capsulaTempo/cdt7.png',
    './assets/img/capsulaTempo/cdt8.png',
    './assets/img/capsulaTempo/cdt6.png',
];

// Nuvens que se alternam (a nuvem1 é a que você já tinha)
$nuvens = [
    './assets/img/nuvem1.png',
    './assets/img/nuvem2.jpg',
    './assets/img/nuvem1.jpg',
];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://use.typekit.net/ghm2efo.css">
    <link rel="stylesheet" href="./assets/css/capsulaTempo.css">
    <link href="./src/output.css" rel="stylesheet">
    <title>Cápsula do Tempo | EnglandExperience</title>
    <style>
        /* Céu em degradê: do azul da página até um azul mais profundo no fim */
        body {
            background: linear-gradient(to bottom, #0369a1 0%, #0284c7 40%, #075985 100%);
        }

        /* Nuvens flutuando devagar de um lado para o outro */
        @keyframes nuvem-flutua {
            from {
                transform: translateX(-18px);
            }

            to {
                transform: translateX(18px);
            }
        }

        .nuvem {
            animation: nuvem-flutua 14s ease-in-out infinite alternate;
            will-change: transform;
            pointer-events: none;
            user-select: none;
        }

        .foto {
            transition: transform 600ms ease, box-shadow 600ms ease;
        }

        .foto:hover {
            transform: translateY(-6px) scale(1.03);
        }

        @media (prefers-reduced-motion: reduce) {
            .nuvem {
                animation: none;
            }

            .foto,
            .foto:hover {
                transition: none;
                transform: none;
            }
        }
    </style>
</head>

<body>
    <header>
        <nav class="px-4 lg:px-6 py-2.5">
            <div class="fixed right-10 flex flex-wrap justify-end items-center w-full max-w-screen-xl z-30">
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
                            <a href="#" class="block py-2 pr-4 pl-3 bg-gradient-to-r from-rose-600 to-rose-600 bg-no-repeat bg-[length:0%_100%] !text-gray-700 transition-all duration-700 hover:bg-[length:100%_100%] hover:!text-white">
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

    <!-- Título fixo no fundo: as nuvens e as fotos passam por cima dele -->
    <section class="fixed inset-0 flex items-center justify-center h-screen pointer-events-none z-0" aria-hidden="false">
        <h1 class="font-impact text-neutral-50 text-5xl sm:text-7xl md:text-[8rem] text-center px-4 drop-shadow-lg">
            CÁPSULA DO TEMPO
        </h1>
    </section>

    <main class="relative z-10 overflow-x-clip">

        <!-- Primeira tela: só o título, com nuvens subindo na base para convidar à rolagem -->
        <div class="relative h-[100svh]" aria-hidden="true">
            <img src="<?= $nuvens[2] ?>" alt="" class="nuvem absolute bottom-[-4rem] -left-16 w-[75vw] max-w-3xl opacity-95" style="animation-duration: 18s;">
            <img src="<?= $nuvens[1] ?>" alt="" class="nuvem absolute bottom-[-6rem] right-[-3rem] w-[60vw] max-w-2xl opacity-95" style="animation-duration: 15s; animation-delay: -6s;">
        </div>

        <!-- Fotos + nuvens -->
        <section class="max-w-screen-xl mx-auto px-4 md:px-10 pb-32 md:pb-48 grid grid-cols-1 sm:grid-cols-2 sm:gap-x-12">
            <?php foreach ($fotos as $i => $foto):
                $par = ($i % 2 === 0);
                $nuvemTras = $nuvens[$i % count($nuvens)];
                $nuvemFrente = $nuvens[($i + 2) % count($nuvens)];
                $duracao = 12 + ($i % 4) * 3;       // 12s a 21s
                $atraso = - ($i * 2.3);              // começam em pontos diferentes
            ?>
                <figure class="relative flex <?= $par ? 'justify-start' : 'justify-end' ?> sm:justify-center py-12 md:py-20 <?= $par ? '' : 'sm:mt-32' ?>">

                    <!-- nuvem atrás da foto -->
                    <img src="<?= $nuvemTras ?>" alt="" aria-hidden="true"
                        class="nuvem absolute z-0 w-72 md:w-[26rem] h-auto <?= $par ? '-left-10 md:-left-20 top-0' : '-right-10 md:-right-20 bottom-0' ?>"
                        style="animation-duration: <?= $duracao ?>s; animation-delay: <?= $atraso ?>s;">

                    <!-- foto -->
                    <img src="<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8') ?>" alt="Cápsula do tempo, foto <?= $i + 1 ?>" loading="lazy"
                        class="foto relative z-10 w-[72%] sm:w-[85%] max-w-[25rem] h-auto rounded-sm shadow-2xl shadow-sky-950/50">

                    <!-- nuvem na frente, cobrindo um cantinho da foto (só em algumas) -->
                    <?php if ($i % 2 === 1 || $i % 4 === 0): ?>
                        <img src="<?= $nuvemFrente ?>" alt="" aria-hidden="true"
                            class="nuvem absolute z-20 w-44 md:w-64 h-auto <?= $par ? 'right-2 md:right-8 bottom-4' : 'left-2 md:left-8 top-6' ?>"
                            style="animation-duration: <?= $duracao + 5 ?>s; animation-delay: <?= $atraso - 3 ?>s;">
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
        </section>
    </main>
    <?php require_once './components/footer.php' ?>
</body>

</html>
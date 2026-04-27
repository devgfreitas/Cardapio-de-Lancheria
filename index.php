<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Lanchão do Tonhão</title>
</head>
<body>
    <?php
    
    $lanches = [
    [
        "nome" => "Big Tonhão",
        "imagem" => "assets/img/hamburguer.png",
        "preco" => "49,99",
        "preco_antigo" => "65,99"
    ],
    [
        "nome" => "Big Salada",
        "imagem" => "assets/img/bigsalada.jpg",
        "preco" => "20,99",
        "preco_antigo" => "35,99"
    ],
    [
        "nome" => "Big Freeze",
        "imagem" => "assets/img/bigfreeze.jpg",
        "preco" => "30,99",
        "preco_antigo" => "45,99"
    ],
    [
        "nome" => "Big Hot",
        "imagem" => "assets/img/bighot.jpg",
        "preco" => "15,99",
        "preco_antigo" => "20,99"
    ],
    [
        "nome" => "Big Kids",
        "imagem" => "assets/img/bigkid.jpg",
        "preco" => "35,99",
        "preco_antigo" => "40,99"
    ],
    [
        "nome" => "Big Pão",
        "imagem" => "assets/img/bigpao.jpg",
        "preco" => "5,99",
        "preco_antigo" => "9,99"
    ],
    ];

    $acompanhamentos = [
    [
        "nome" => "Big Fritas",
        "imagem" => "assets/img/bigfritas.jpg",
        "preco" => "10,99",
        "preco_antigo" => "14,99"
    ],
    [
        "nome" => "Big Nuggets",
        "imagem" => "assets/img/bignuggets.webp",
        "preco" => "9,99",
        "preco_antigo" => "12,99"
    ],
    [
        "nome" => "Big Onions",
        "imagem" => "assets/img/bigonions.jpg",
        "preco" => "7,99",
        "preco_antigo" => "11,99"
    ],
    [
        "nome" => "Big Frango",
        "imagem" => "assets/img/bigfrango.jpg",
        "preco" => "14,99",
        "preco_antigo" => "20,99"
    ],
    [
        "nome" => "Big Piscina",
        "imagem" => "assets/img/bigpiscina.jpg",
        "preco" => "4,99",
        "preco_antigo" => "7,99"
    ],
    [
        "nome" => "Big Molho",
        "imagem" => "assets/img/bigmolho.jpg",
        "preco" => "3,99",
        "preco_antigo" => "6,99"
    ],
    ];

    $bebidas = [
    [
        "nome" => "Big Coca",
        "imagem" => "assets/img/bigcoca.webp",
        "preco" => "15,99",
        "preco_antigo" => "20,99"
    ],
    [
        "nome" => "Big Sukita",
        "imagem" => "assets/img/bigsukita.webp",
        "preco" => "4,99",
        "preco_antigo" => "7,99"
    ],
    [
        "nome" => "Big Sukita Kids",
        "imagem" => "assets/img/bigsukita.webp",
        "preco" => "1,99",
        "preco_antigo" => "3,99"
    ],
    [
        "nome" => "Big Água",
        "imagem" => "assets/img/bigagua.jpg",
        "preco" => "6,99",
        "preco_antigo" => "9,99"
    ],
    [
        "nome" => "Big Suco",
        "imagem" => "assets/img/bigsuco.webp",
        "preco" => "8,99",
        "preco_antigo" => "10,99"
    ],
    [
        "nome" => "Big Pinga",
        "imagem" => "assets/img/bigpinga.webp",
        "preco" => "15,99",
        "preco_antigo" => "20,99"
    ],
    ];

    ?>
    <header class="header">
        <div class="column top">
            <img src="assets/img/logo.png" alt="logo do lanchão do tonhão">
        </div>
        <nav class="column down">
            <ul class="navlist">
                <li><a href="#">Home</a></li>
                <li><a href="#lanches">Lanches</a></li>
                <li><a href="#acompanhamentos">Acompanhamentos</a></li>
                <li><a href="#bebidas">Bebidas</a></li>
            </ul>
        </nav>
    </header>
    <main class="main">
        <h1>Cardápio</h1>
        <div class="banner">
            <img src="assets/img/banner.png" alt="banner promoções">
        </div>
    </main>
    <section class="lanches" id="lanches">
        <h2>Lanches</h2>
        <div class="box-lanches">
            <?php foreach ($lanches as $lanche): ?>
                <div class="card">
                    <img src="<?= $lanche['imagem'] ?>" alt="big hamburguer">
                    <h3><?= $lanche['nome']?></h3>
                    <p><?= $lanche['preco']?><span><?= $lanche['preco_antigo']?></span></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="acompanhamentos" id="acompanhamentos">
        <h2>Acompanhamentos</h2>
        <div class="box-acompanhamentos">
            <?php foreach ($acompanhamentos as $acompanhamento): ?>
                <div class="card">
                    <img src="<?= $acompanhamento['imagem'] ?>" alt="big hamburguer">
                    <h3><?= $acompanhamento['nome']?></h3>
                    <p><?= $acompanhamento['preco']?><span><?= $acompanhamento['preco_antigo']?></span></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="bebidas" id="bebidas">
        <h2>Bebidas</h2>
        <div class="box-bebidas">
            <?php foreach ($bebidas as $bebida): ?>
                <div class="card">
                    <img src="<?= $bebida['imagem'] ?>" alt="big hamburguer">
                    <h3><?= $bebida['nome']?></h3>
                    <p><?= $bebida['preco']?><span><?= $bebida['preco_antigo']?></span></p>
                </div>
            <?php endforeach; ?>   
        </div>
    </section>

    
</body>
</html>
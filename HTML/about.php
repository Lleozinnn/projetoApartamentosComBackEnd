<?php require_once "../PHP/sessao.php"; ?>
<!DOCTYPE html>
<html lang="PT-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/about.css">
    <link rel="stylesheet" href="../css/estiloGlobal.css">

    <title>Sobre</title>
</head>

<body>
    <?php
    include "../PHP/config.php";
    $paginaAtual = basename($_SERVER['PHP_SELF']);
    mostrarHeader($paginaAtual);
    ?>

    <main>

        <section class="sobre">
            <h1>Sobre Nós</h1>

            <article class="card">
                <h2 id="missao">Missão</h2>
                <p>
                    Oferecer aos clientes as melhores opções de apartamentos,
                    conectando conforto, qualidade e praticidade para transformar
                    a busca pelo imóvel ideal em uma experiência simples e segura.
                </p>
            </article>

            <article class="card">
                <h2 id="visao">Visão</h2>
                <p>
                    Ser referência no mercado imobiliário, reconhecida pela confiança,
                    inovação e excelência na apresentação de apartamentos que atendam
                    às necessidades e sonhos de cada cliente.
                </p>
            </article>

            <article class="card">
                <h2 id="valores">Valores</h2>
                <ul>
                    <li>Transparência em todas as negociações</li>
                    <li>Compromisso com a satisfação do cliente</li>
                    <li>Ética e responsabilidade</li>
                    <li>Qualidade e excelência no atendimento</li>
                    <li>Inovação e praticidade</li>
                    <li>Confiança e credibilidade</li>
                </ul>
            </article>

            <article class="card">
                <h2 id="projeto">Sobre o Projeto</h2>
                <p>
                    O site Apartamentos Pinnacle foi criado para facilitar a escolha
                    do apartamento ideal e ajudar usuários na busca por imóveis.
                </p>
                <p>
                    O projeto foi desenvolvido considerando a dificuldade de busca
                    por apartamentos disponíveis para venda nas regiões de
                    Santa Teresa e Santa Maria de Jetibá, no Espírito Santo.
                </p>
            </article>

            <article class="card">
                <h2 id="equipe">Membros do Grupo</h2>
                <ul>
                    <li>Fernando Gramelick</li>
                    <li>Gabriel Westfal</li>
                    <li>Leonardo Silva</li>
                </ul>
            </article>

        </section>

    </main>

    <?php mostrarFooter(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
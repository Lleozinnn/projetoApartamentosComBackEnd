<?php
require_once "../PHP/sessao.php";

$opcoesLocalidade = '<option value="" disabled selected>Escolha o Local</option>';
$opcoesLocalidade .= '<option value="Santa Teresa">Santa Teresa</option>';
$opcoesLocalidade .= '<option value="Santa Maria de Jetibá">Santa Maria de Jetibá</option>';

$opcoesNegociacao = '<option value="" disabled selected>Escolha a Negociação</option>';
$opcoesNegociacao .= '<option value="VENDA">Comprar</option>';
$opcoesNegociacao .= '<option value="ALUGUEL">Alugar</option>';

$opcoesPreco = '<option value="todos" selected>Todos</option>';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/estiloGlobal.css">
    <link rel="stylesheet" href="../css/index.css">
    <title>Pinnacle Apartamentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php
    include "../PHP/config.php";
    $paginaAtual = basename($_SERVER['PHP_SELF']);
    mostrarHeader($paginaAtual);
    ?>
    <main>
        <section id="hero">
            <article>
                <h1>Pronto para encontrar seu novo lar?</h1>
                <p>Insira as informações e buscaremos as melhores opções para você.</p>
            </article>
            <form action="rental.php" method="get">
                <select name="localidade" id="localidade" required>
                    <?php echo $opcoesLocalidade; ?>
                </select>
                <select name="negociacao" id="sltNegociacao" required>
                    <?php echo $opcoesNegociacao; ?>
                </select>
                <select name="preco" id="sltPreco" required>
                    <?php echo $opcoesPreco; ?>
                </select>
                <input type="submit" value="Buscar">
            </form>
            <a href="#beneficios">
                <img src="../assets/icons/seta-baixo.svg" alt="Ir para próxima seção">
            </a>

        </section>

        <!-- Benefícios -->
        <section id="beneficios">
            <h2>Por que escolher a Pinnacle?</h2>
            <div>
                <article>
                    <img src="../assets/pictures/card1.jpg"
                        alt="Imagem de Localização estratégica">
                    <h3>Localização privilegiada</h3>
                    <p>Apartamentos em regiões estratégicas, próximos a tudo que você precisa.</p>
                </article>
                <article>
                    <img src="../assets/pictures/card2.webp"
                        alt="Imagem de Localização estratégica">
                    <h3>Conforto e qualidade</h3>
                    <p>Imóveis selecionados com alto padrão de acabamento.</p>
                </article>
                <article>
                    <img src="../assets/pictures/card3.webp"
                        alt="Imagem de Localização estratégica">
                    <h3>Segurança garantida</h3>
                    <p>Ambientes seguros para você e sua família viverem com tranquilidade.</p>
                </article>
                <article>
                    <img src="../assets/pictures/card4.jpg"
                        alt="Imagem de Localização estratégica">
                    <h3>Atendimento personalizado</h3>
                    <p>Nossa equipe está pronta para ajudar você em todas as etapas.</p>
                </article>
            </div>
        </section>

        <!-- Sobre -->
        <section id="sobre">
            <h2>Sobre a Pinnacle</h2>
            <div>
                <article>
                    <h3>Excelência</h3>
                    <p>Procuramos ser os melhores no que fazemos.</p>
                </article>
                <article>
                    <h3>Compromisso</h3>
                    <p>Cumprimos com tudo aquilo que nos comprometemos, somos perseverantes.</p>
                </article>
                <article>
                    <h3>Segurança</h3>
                    <p>Desenvolvemos todas as nossas atividades de maneira segura.</p>
                </article>
                <article>
                    <h3>Integridade</h3>
                    <p>Atuamos com absoluta honestidade, transparência e respeito.</p>
                </article>
                <article>
                    <h3>Confiança</h3>
                    <p>Construímos relações de confiança, somos sinceros, autênticos e solidários.</p>
                </article>
                <article>
                    <h3>Responsabilidade</h3>
                    <p>Respeitamos todos os nossos grupos de interesse e somos social e ambientalmente responsáveis.</p>
                </article>
            </div>
        </section>

        <!-- Avaliações -->
        <section id="depoimentos">
            <h2>O que nossos clientes dizem</h2>
            <div>
                <article>
                    <span>&#11088; &#11088; &#11088; &#11088; &#11088;</span>
                    <img class="foto_perfil"
                        src="../assets/pictures/perfil1.avif"
                        alt="Foto Alexandre Soares">
                    <p class="comment">"Excelente atendimento e apartamentos incríveis!"</p>
                    <img src="../assets/pictures/avaliacao1.jpg" class="fotos">
                    <p class="author"><strong>- Alexandre Soares</strong></p>
                </article>
                <article>
                    <span>&#11088; &#11088; &#11088; &#11088; &#11088;</span>
                    <img class="foto_perfil"
                        src="../assets/pictures/perfil2.jpg"
                        alt="Foto Maxine Moreira">
                    <p class="comment">"Encontrei exatamente o que eu precisava com rapidez."</p>
                    <img src="../assets/pictures/avaliacao2.jpg" class="fotos">
                    <p class="author"><strong>- Maxine Moreira</strong></p>
                </article>
                <article>
                    <span>&#11088; &#11088; &#11088; &#11088; &#11088;</span>
                    <img class="foto_perfil"
                        src="../assets/pictures/perfil3.avif"
                        alt="Foto Queila Santana">
                    <p class="comment">"Qualidade e confiança do início ao fim."</p>
                    <img src="../assets/pictures/avaliacao3.jpg" class="fotos">
                    <p class="author"><strong>- Queila Santana</strong></p>
                </article>
            </div>

        </section>

        <!-- Contato -->
        <section id="newsletter">
            <article>
                <h2>Que tal receber novidades?</h2>
                <p>Depois de tudo que você viu aqui, que tal receber e-mails quando acharmos o apartamento perfeito para
                    você?</p>

            </article>
            <form action="#">
                <div>
                    <label for="inNome">Nome</label>
                    <input type="text" name="nome" id="inNome" placeholder="Como você se chama?" required
                    >
                </div>
                <div>
                    <label for="inEmail">E-mail</label>
                    <input type="email" name="email" id="inEmail" placeholder="Por onde nos falamos?" required>
                </div>
                <input type="submit" value="Pronto!">
            </form>
        </section>
    </main>
    <?php
    mostrarFooter();
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
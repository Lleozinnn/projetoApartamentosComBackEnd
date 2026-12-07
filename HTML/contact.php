<?php require_once "../PHP/sessao.php"; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/estiloGlobal.css">
    <link rel="stylesheet" href="../css/contact.css">
    <title>Time Habitare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php
    include "../PHP/config.php";
    $paginaAtual = basename($_SERVER['PHP_SELF']);
    mostrarHeader($paginaAtual);
    ?>
    <main>
        <article>
            <h1>Contatos</h1>
            <p>Aqui é possível encontrar todas as formas de entrar em contato com nosso time</p>
        </article>
        <section>
            <article class="fisico">
                <img src="../assets/gif/house.gif" alt="gif Casa Animada">
                <h2>Faça-nos uma visita</h2>
                <div>
                    <p><strong>Agência:</strong> R. POMERANA, n° 77 - São Luiz, Santa Maria de Jetibá - ES, 29645-000</p>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3749.1595264956704!2d-40.74181878745847!3d-20.00181828132533!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xb77dd92209eb3f%3A0xe5a01b0e74259f1e!2sEdif%C3%ADcio%20Pinnacle!5e0!3m2!1spt-BR!2sbr!4v1782497687398!5m2!1spt-BR!2sbr" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </article>
            <article class="digital">
                <img src="../assets/gif/globo.gif" alt="gif Globo Animado">
                <h2>Meios digitais de contato</h2>
                <div>
                    
                    <p><strong>Telefone gratuito:</strong><a href="tel:+55270800123321" title="Clique para ligar">0800 123 321</a></p>
                    <p><strong>E-mail:</strong> contato@habitare.com</p>
                    <p><strong>Chat:</strong> <a href="#" title="Clique para conversar">Abrir Chat</a></p>
                    <p><strong>WhatsApp:</strong> <a href="https://wa.me/552740028922" title="Clique para ir ao Whatsapp">(27) 4002-8922</a></p>
                </div>
                
            </article>
            <article class="redes-sociais">
                <img src="../assets/gif/person.gif" alt="gif Pessoas Animada">
                <h2>Estamos nas redes!</h2>
                <div>
                    <p><strong>Instagram:</strong> @HabitareApartamentos</p>
                    <p><strong>Facebook:</strong> Habitare Apartamentos</p>
                    <p><strong>X:</strong> @HabitareApartamentos</p>
                    <p><strong>YouTube:</strong> Habitare Apartamentos</p>
                </div>

            </article>
        </section>
    </main>
    <?php mostrarFooter(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
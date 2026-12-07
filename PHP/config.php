<?php

function mostrarHeader ($paginaAtual, $logado = null) {
    if ($logado === null) {
        $logado = isset($_SESSION['usuario']);
    }
    $administradorLogado = isset($_SESSION['usuario']['nivel'])
        && $_SESSION['usuario']['nivel'] === 'ADMINISTRADOR';

    $header = '
        <header>
            <img src="../assets/logo.png" alt="Logotipo Pinnacle Apartamentos">
            <nav>
                <ul>
                    '. criarLinkTopo("index.php", $paginaAtual, "Início") .'
                    '. criarLinkTopo("rental.php?preco=todos", $paginaAtual, "Imóveis") .'
                    '. criarLinkTopo("about.php", $paginaAtual, "Sobre") .'
                    '. criarLinkTopo("contact.php", $paginaAtual, "Contatos") .'
                </ul>
                <ul>
                    '. (!$logado ? criarLinkTopo("register.php", $paginaAtual, "Cadastro") : "") .'
                    '. (!$logado ? criarLinkTopo("login.php", $paginaAtual, "Login") : "") .'
                    '. ($logado ? criarLinkTopo("meus-apartamentos.php", $paginaAtual, "Meus apartamentos") : "") .'
                    '. ($administradorLogado ? criarLinkTopo("apartment-list.php", $paginaAtual, "Restrito") : "") .'
                    '. ($logado ? criarLinkTopo("logout.php", $paginaAtual, "Sair") : "") .'
                </ul>
            </nav>
            <div class="nav-item dropdown menu">
                <img src="../assets/icons/menu.svg" alt="Seções" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <ul class="dropdown-menu">
                <li>'. criarLinkTopo("index.php", $paginaAtual, "Início", true) .'</li>
                <li>'. criarLinkTopo("rental.php?preco=todos", $paginaAtual, "Imóveis", true) .'</li>
                <li>'. criarLinkTopo("about.php", $paginaAtual, "Sobre", true) .'</li>
                <li>'. criarLinkTopo("contact.php", $paginaAtual, "Contatos", true) .'</li>
                <li><hr class="dropdown-divider"></li>
                '. (!$logado ? '<li>'. criarLinkTopo("register.php", $paginaAtual, "Cadastro", true) .'</li>' : "") .'
                '. (!$logado ? '<li>'. criarLinkTopo("login.php", $paginaAtual, "Login", true) .'</li>' : "") .'
                <li><hr class="dropdown-divider"></li>
                '. ($logado ? '<li>'. criarLinkTopo("meus-apartamentos.php", $paginaAtual, "Meus apartamentos", true) .'</li>' : "") .'
                '. ($administradorLogado ? '<li>'. criarLinkTopo("apartment-list.php", $paginaAtual, "Restrito", true) .'</li>' : "") .'
                '. ($logado ? '<li>'. criarLinkTopo("logout.php", $paginaAtual, "Sair", true) .'</li>' : "") .'
            </ul>
            </div>
        </header>
    ';
    echo $header;
}

function mostrarFooter() {
    $footer = '
        <footer>
            <img src="../assets/logo.png" alt="Logo Pinnacle apartamentos">
            <section id="content">
                <article class="redes">
                    <h3>Nos sigam em nossas redes sociais</h3>
                    <div>
                        <img src="../assets/icons/facebook.svg" alt="Facebook">
                        <p>Pinnacle Apartamentos</p>
                    </div>
                    <div>
                        <img src="../assets/icons/youtube.svg" alt="Youtube">
                        <p>@Pinnacle</p>
                    </div>
                    <div>
                        <img src="../assets/icons/instagram.svg" alt="Instagram">
                        <p>@Pinnacle</p>
                    </div>
                    <div>
                        <img src="../assets/icons/github.svg" alt="GitHub">
                        <p><a href="https://github.com/gabrielwestfal">Gabriel Westfal</a> | <a href="https://github.com/Lleozinnn">Leonardo Beling</a></p>
                    </div>
                </article>
                <article class="contato">
                    <h3>Contate-nos</h3>
                    <div>
                        <img src="../assets/icons/phone-call.svg" alt="Telefone">
                        <p>(27) 4002 - 8922</p>
                    </div>
                    <div>
                        <img src="../assets/icons/mail.svg" alt="E-mail">
                        <p>contato@pinnacle.com</p>
                    </div>
                </article>
            </section>
            <p>© 2026 Pinnacle Apartamentos. Todos os direitos reservados.</p>
        </footer>
    ';
    echo $footer;
}

function criarLinkTopo($pagina, $paginaAtual, $textoLink, $dropdown = false) {
    $paginaPath = parse_url($pagina, PHP_URL_PATH);
    $paginaAtualPath = parse_url($paginaAtual, PHP_URL_PATH);
    $paginaAtiva = basename($paginaPath) === basename($paginaAtualPath);

    if ($dropdown) {
        $classe = $paginaAtiva ? "dropdown-item paginaAtual" : "dropdown-item";
        $link = '<a href="'. $pagina .'" class="'. $classe .'">'. $textoLink .'</a>';
    } elseif ($paginaAtiva) {
        $link = '<a href="'. $pagina .'" class="paginaAtual"><button>'. $textoLink .'</button></a>';
    } else {
        $link = '<a href="'. $pagina .'"><button>'. $textoLink .'</button></a>';
    }

    return $link;
}
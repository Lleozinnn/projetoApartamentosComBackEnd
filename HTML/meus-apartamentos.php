<?php
require_once "../PHP/sessao.php";

if (!isset($_SESSION['usuario']['cpf'])) {
    header('Location: login.php');
    exit;
}

require_once "../PHP/config.php";
require_once "../PHP/conexao.php";
require_once "../PHP/config.apartamento.php";

$paginaAtual = basename($_SERVER['PHP_SELF']);
$apartamentos = listarApartamentosDoUsuario($conn, $_SESSION['usuario']['cpf']);

if ($apartamentos === false) {
    die('Erro ao consultar seus apartamentos: ' . mysqli_error($conn));
}

$cartoesApartamentos = '';

foreach ($apartamentos as $apartamento) {
    $nome = $apartamento['nome'];
    $categoria = $apartamento['categoria'];
    $tipo = $apartamento['tipo'];
    $localidade = $apartamento['localidade'];
    $numero = $apartamento['numero'];
    $valor = $apartamento['valor'];
    $status = $apartamento['disponibilidade'] === 'ALUGADO' ? 'Alugado' : 'Reservado';

    $cartoesApartamentos .= '<article class="rental-card">
        <img src="../assets/pictures/card1.jpg" alt="Apartamento ' . $nome . '">
        <div class="card-conteudo">
            <span class="tag">' . $categoria . '</span>
            <h2>' . $nome . '</h2>
            <p class="valor">R$ ' . $valor . '</p>
            <div class="infos">
                <span>Negociação: ' . $tipo . '</span>
                <span>Localidade: ' . $localidade . '</span>
                <span>Número: ' . $numero . '</span>
                <span class="status">' . $status . '</span>
            </div>
        </div>
    </article>';
}

if ($cartoesApartamentos === '') {
    $cartoesApartamentos = '<p class="empty-message">Você ainda não possui apartamentos reservados ou alugados.</p>';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/estiloGlobal.css">
    <link rel="stylesheet" href="../css/rental.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Meus apartamentos | Habitare</title>
</head>

<body>
    <?php mostrarHeader($paginaAtual); ?>
    <main>
        <section>
            <article>
                <h1>Meus apartamentos</h1>
                <p>Acompanhe os imóveis que você alugou ou reservou.</p>
            </article>
            <div id="outAp" role="status">
                <?php echo $cartoesApartamentos; ?>
            </div>
        </section>
    </main>
    <?php mostrarFooter(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>

<?php
require_once "../PHP/sessao.php";
require_once "../PHP/config.php";
require_once "../PHP/conexao.php";
require_once "../PHP/config.apartamento.php";

$paginaAtual = basename($_SERVER['PHP_SELF']);
$negociacao = isset($_GET['negociacao']) ? $_GET['negociacao'] : 'ALUGUEL';
$localidade = isset($_GET['localidade']) ? $_GET['localidade'] : '';
$mensagem = isset($_GET['mensagem']) ? $_GET['mensagem'] : '';
$tipoMensagem = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$apartamentos = listarApartamentos($conn);

if ($apartamentos === false) {
    die('Erro ao consultar apartamentos: ' . mysqli_error($conn));
}

$cartoesApartamentos = '';

foreach ($apartamentos as $apartamento) {
    if ($apartamento['disponibilidade'] !== 'DISPONIVEL'
        || $apartamento['cpf_usuario'] !== null && $apartamento['cpf_usuario'] !== '') {
        continue;
    }

    if ($apartamento['tipo'] !== $negociacao) {
        continue;
    }

    if ($localidade !== '' && $apartamento['localidade'] !== $localidade) {
        continue;
    }

    $nome = $apartamento['nome'];
    $categoria = $apartamento['categoria'];
    $tipo = $apartamento['tipo'];
    $nomeLocalidade = $apartamento['localidade'];
    $numero = $apartamento['numero'];
    $valor = $apartamento['valor'];

    $cartoesApartamentos .= '<article class="rental-card">
        <img src="../assets/pictures/card1.jpg" alt="Apartamento ' . $nome . '">
        <div class="card-conteudo">
            <span class="tag">' . $categoria . '</span>
            <h2>' . $nome . '</h2>
            <p class="valor">R$ ' . $valor . '</p>
            <div class="infos">
                <span>Negociação: ' . $tipo . '</span>
                <span>Localidade: ' . $nomeLocalidade . '</span>
                <span>Número: ' . $numero . '</span>
                <span class="status">Disponível</span>
            </div>
            <a class="rental-contact" href="interesse-apartamento.php?id=' . $apartamento['id'] . '">Tenho interesse</a>
        </div>
    </article>';
}

if ($cartoesApartamentos === '') {
    $cartoesApartamentos = '<p class="empty-message">Nenhum apartamento disponível foi encontrado.</p>';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/estiloGlobal.css">
    <link rel="stylesheet" href="../css/rental.css">
    <title>Aluguel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php
    mostrarHeader($paginaAtual);
    ?>
    <main>
        <section>
            <article>
                <h1><?php echo $negociacao === 'VENDA' ? 'Apartamentos à venda' : 'Apartamentos para aluguel'; ?></h1>
                <p>Selecione um dos apartamentos disponíveis e entre em contato conosco</p>
            </article>
            <?php if ($mensagem !== ''): ?>
                <div id="mensagem-retorno"
                    class="alert alert-<?php echo $tipoMensagem === 'sucesso' ? 'success' : 'danger'; ?>"
                    role="alert">
                    <?php echo $mensagem; ?>
                </div>
            <?php endif; ?>
            <div id="outAp" role="status">
                <?php echo $cartoesApartamentos; ?>
            </div>
        </section>
    </main>
    <?php mostrarFooter(); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <script>
        const mensagemRetorno = document.getElementById('mensagem-retorno');
        if (mensagemRetorno) {
            setTimeout(function () {
                mensagemRetorno.remove();
            }, 10000);
        }
    </script>
</body>

</html>
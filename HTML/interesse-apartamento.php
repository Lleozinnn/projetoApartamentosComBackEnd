<?php
require_once "../PHP/sessao.php";
require_once "../PHP/config.php";
require_once "../PHP/conexao.php";
require_once "../PHP/config.apartamento.php";

if (!isset($_GET['id']) || $_GET['id'] === '') {
    header('Location: rental.php?tipo=erro&mensagem=Apartamento inválido.');
    exit;
}

$apartamentoId = $_GET['id'];

if (!isset($_SESSION['usuario']['cpf'])) {
    $_SESSION['apartamento_pendente'] = $apartamentoId;
    header('Location: login.php?mensagem=Entre na sua conta para demonstrar interesse.');
    exit;
}

$apartamento = buscarApartamentoPorId($conn, $apartamentoId);

if ($apartamento === false) {
    header('Location: rental.php?tipo=erro&mensagem=Não foi possível consultar o apartamento.');
    exit;
}

if ($apartamento === null) {
    header('Location: rental.php?tipo=erro&mensagem=Apartamento não encontrado.');
    exit;
}

$negociacao = $apartamento['tipo'];

if ($apartamento['disponibilidade'] !== 'DISPONIVEL'
    || $apartamento['cpf_usuario'] !== null) {
    header('Location: rental.php?negociacao=' . $negociacao . '&tipo=erro&mensagem=Este apartamento não está mais disponível.');
    exit;
}

if (reservarApartamento($conn, $apartamentoId, $_SESSION['usuario']['cpf'])) {
    if ($apartamento['tipo'] === 'ALUGUEL') {
        $mensagem = 'Apartamento alugado com sucesso.';
    } else {
        $mensagem = 'Apartamento reservado com sucesso.';
    }

    header('Location: rental.php?negociacao=' . $negociacao . '&tipo=sucesso&mensagem=' . $mensagem);
    exit;
}

header('Location: rental.php?negociacao=' . $negociacao . '&tipo=erro&mensagem=Não foi possível reservar o apartamento. Ele pode ter sido solicitado por outra pessoa.');
exit;

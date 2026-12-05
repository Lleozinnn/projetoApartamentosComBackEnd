<?php

// CREATE - Cadastrar um novo apartamento
function criarApartamento($conn, $categoria, $numero, $valor, $nome, $localidade, $tipo)
{
    $sql = "INSERT INTO apartamento (categoria, numero, valor, nome, localidade, tipo)
            VALUES ('$categoria', $numero, $valor, '$nome', '$localidade', '$tipo')";

    return mysqli_query($conn, $sql);
}

// READ - Listar todos os apartamentos
function listarApartamentos($conn)
{
    $sql = "SELECT apartamento.id, apartamento.categoria, apartamento.numero,
                   apartamento.valor, apartamento.nome, apartamento.localidade,
                   apartamento.tipo, apartamento.cpf_usuario,
                   usuario.nome AS nome_usuario,
                   (usuario.cpf IS NULL) AS pode_excluir
            FROM apartamento
            LEFT JOIN usuario ON apartamento.cpf_usuario = usuario.cpf
            ORDER BY apartamento.id";
    $resultado = mysqli_query($conn, $sql);

    if (!$resultado) {
        return false;
    }

    $apartamentos = [];

    while ($apartamento = mysqli_fetch_assoc($resultado)) {
        $apartamentos[] = $apartamento;
    }

    return $apartamentos;
}

// READ - Buscar um apartamento específico pelo ID
function buscarApartamentoPorId($conn, $id)
{
    $sql = "SELECT id, categoria, numero, valor, nome, localidade, tipo
            FROM apartamento
            WHERE id = $id";

    $resultado = mysqli_query($conn, $sql);

    if ($resultado) {
        return mysqli_fetch_assoc($resultado);
    }

    return null;
}

// UPDATE - Atualizar os dados de um apartamento pelo ID
function atualizarApartamento($conn, $id, $categoria, $numero, $valor, $nome, $localidade, $tipo)
{
    $sql = "UPDATE apartamento
            SET categoria = '$categoria',
                numero = $numero,
                valor = $valor,
                nome = '$nome',
                localidade = '$localidade',
                tipo = '$tipo'
            WHERE id = $id";

    return mysqli_query($conn, $sql);
}

// DELETE - Remover um apartamento pelo ID
function deletarApartamento($conn, $id)
{
    $sql = "DELETE FROM apartamento WHERE id = $id";

    return mysqli_query($conn, $sql);
}

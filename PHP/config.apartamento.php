<?php

// CREATE - Cadastrar um novo apartamento
function criarApartamento($conn, $categoria, $numero, $valor, $nome, $localidade, $tipo)
{
    $sql = "INSERT INTO apartamento (categoria, numero, valor, nome, localidade, tipo)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "sidsss", $categoria, $numero, $valor, $nome, $localidade, $tipo);
    $resultado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $resultado;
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
    $sql = "SELECT id, categoria, numero, valor, nome, localidade, tipo, cpf_usuario
            FROM apartamento
            WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return false;
    }

    $resultado = mysqli_stmt_get_result($stmt);
    $apartamento = $resultado ? mysqli_fetch_assoc($resultado) : false;
    mysqli_stmt_close($stmt);

    return $apartamento;
}

// UPDATE - Atualizar os dados de um apartamento pelo ID
function atualizarApartamento($conn, $id, $categoria, $numero, $valor, $nome, $localidade, $tipo, $cpfUsuario)
{
    $sql = "UPDATE apartamento
            SET categoria = ?,
                numero = ?,
                valor = ?,
                nome = ?,
                localidade = ?,
                tipo = ?,
                cpf_usuario = ?
            WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    if ($cpfUsuario === '') {
        $cpfUsuario = null;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sidssssi",
        $categoria,
        $numero,
        $valor,
        $nome,
        $localidade,
        $tipo,
        $cpfUsuario,
        $id
    );
    $resultado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $resultado;
}

// DELETE - Remover um apartamento pelo ID
function deletarApartamento($conn, $idInf)
{
    $id = $idInf;
    $sql = "DELETE FROM apartamento WHERE id = ? AND cpf_usuario IS NULL";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    $resultado = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
    mysqli_stmt_close($stmt);

    return $resultado;
}

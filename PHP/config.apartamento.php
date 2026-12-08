<?php
// Arquivo com o CRUD de apartamentos
// CREATE - Cadastrar um novo apartamento
function criarApartamento($conn, $categoria, $numero, $valor, $nome, $localidade, $tipo, $cpfUsuario = '')
{
    $cpfUsuario = $cpfUsuario === ''
        ? 'NULL'
        : "'$cpfUsuario'";

    $sql = "INSERT INTO apartamento (categoria, numero, valor, nome, localidade, tipo, cpf_usuario)
            VALUES ('$categoria', " . (int) $numero . ", " . (float) $valor . ", '$nome', '$localidade', '$tipo', $cpfUsuario)";

    return mysqli_query($conn, $sql);
}

// READ - Listar todos os apartamentos
function listarApartamentos($conn)
{
    $sql = "SELECT apartamento.id, apartamento.categoria, apartamento.numero,
                   apartamento.valor, apartamento.nome, apartamento.localidade,
                   apartamento.tipo, apartamento.cpf_usuario, apartamento.disponibilidade,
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
    $sql = "SELECT id, categoria, numero, valor, nome, localidade, tipo, cpf_usuario, disponibilidade
            FROM apartamento
            WHERE id = " . (int) $id;
    $resultado = mysqli_query($conn, $sql);

    if (!$resultado) {
        return false;
    }

    return mysqli_fetch_assoc($resultado);
}

// UPDATE - Atualizar os dados de um apartamento pelo ID
function atualizarApartamento($conn, $id, $categoria, $numero, $valor, $nome, $localidade, $tipo, $cpfUsuario)
{
    $cpfUsuario = $cpfUsuario === ''
        ? 'NULL'
        : "'$cpfUsuario'";

    $sql = "UPDATE apartamento
            SET categoria = '$categoria',
                numero = " . (int) $numero . ",
                valor = " . (float) $valor . ",
                nome = '$nome',
                localidade = '$localidade',
                tipo = '$tipo',
                cpf_usuario = $cpfUsuario,
                disponibilidade = IF($cpfUsuario IS NULL, 'DISPONIVEL', disponibilidade)
            WHERE id = " . (int) $id;

    return mysqli_query($conn, $sql);
}

// UPDATE - Associar um apartamento disponível ao usuário
function reservarApartamento($conn, $id, $cpfUsuario)
{
    $sql = "UPDATE apartamento
            SET cpf_usuario = '$cpfUsuario',
                disponibilidade = CASE
                    WHEN tipo = 'ALUGUEL' THEN 'ALUGADO'
                    ELSE 'RESERVADO'
                END
            WHERE id = " . (int) $id . "
                AND cpf_usuario IS NULL
                AND disponibilidade = 'DISPONIVEL'";

    $resultado = mysqli_query($conn, $sql);

    return $resultado && mysqli_affected_rows($conn) === 1;
}

// READ - Listar apartamentos reservados pelo usuário
function listarApartamentosDoUsuario($conn, $cpfUsuario)
{
    $sql = "SELECT id, categoria, numero, valor, nome, localidade, tipo, disponibilidade
            FROM apartamento
            WHERE cpf_usuario = '$cpfUsuario'
                AND disponibilidade IN ('ALUGADO', 'RESERVADO')
            ORDER BY id";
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

// DELETE - Remover um apartamento pelo ID
function deletarApartamento($conn, $idInf)
{
    $sql = "DELETE FROM apartamento WHERE id = " . (int) $idInf . " AND cpf_usuario IS NULL";
    $resultado = mysqli_query($conn, $sql);

    return $resultado && mysqli_affected_rows($conn) === 1;
}

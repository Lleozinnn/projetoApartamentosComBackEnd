<?php
// Arquivo com o crud de usuários do sistema

// CREATE - Cadastrar um novo usuário
function criarUsuario($conn, $nome, $cpf, $nivel, $senha)
{
    $sql = "INSERT INTO usuario (nome, cpf, nivel, senha)
            VALUES ('$nome', '$cpf', '$nivel', '$senha')";

    return mysqli_query($conn, $sql);
}

// READ - Listar todos os usuários
function listarUsuarios($conn)
{
    $sql = "SELECT nome, cpf, nivel FROM usuario ORDER BY nome";
    $resultado = mysqli_query($conn, $sql);

    if (!$resultado) {
        return false;
    }

    $usuarios = [];

    while ($linha = mysqli_fetch_assoc($resultado)) {
        $usuarios[] = $linha;
    }

    return $usuarios;
}

// READ - Buscar um usuário específico pelo CPF
function buscarUsuarioPorCpf($conn, $cpf)
{
    $sql = "SELECT nome, cpf, nivel, senha FROM usuario WHERE cpf = '$cpf'";
    $resultado = mysqli_query($conn, $sql);

    if (!$resultado) {
        return false;
    }

    return mysqli_fetch_assoc($resultado);
}

// Verifica se o CPF já pertence a um usuário cadastrado.
function verificarCpfCadastrado($conn, $cpf)
{
    $sql = "SELECT cpf FROM usuario WHERE cpf = '$cpf'";
    $resultado = mysqli_query($conn, $sql);

    if (!$resultado) {
        return null;
    }

    return mysqli_num_rows($resultado) > 0;
}

// UPDATE - Atualizar os dados de um usuário pelo CPF
function atualizarUsuario($conn, $cpf, $nome, $nivel, $senha = '')
{
    if ($senha !== '') {
        $sql = "UPDATE usuario
                SET nome = '$nome',
                    nivel = '$nivel',
                    senha = '$senha'
                WHERE cpf = '$cpf'";
    } else {
        $sql = "UPDATE usuario
                SET nome = '$nome',
                    nivel = '$nivel'
                WHERE cpf = '$cpf'";
    }

    return mysqli_query($conn, $sql);
}

// DELETE - Remover um usuário pelo CPF
function deletarUsuario($conn, $cpf)
{
    try {
        if (!mysqli_query($conn, 'START TRANSACTION')) {
            return false;
        }

        $sql = "UPDATE apartamento
                SET cpf_usuario = NULL,
                    disponibilidade = 'DISPONIVEL'
                WHERE cpf_usuario = '$cpf'";

        if (!mysqli_query($conn, $sql)) {
            mysqli_query($conn, 'ROLLBACK');
            return false;
        }

        $sql = "DELETE FROM usuario WHERE cpf = '$cpf'";
        $resultado = mysqli_query($conn, $sql);

        if (!$resultado || mysqli_affected_rows($conn) !== 1) {
            mysqli_query($conn, 'ROLLBACK');
            return false;
        }

        if (!mysqli_query($conn, 'COMMIT')) {
            mysqli_query($conn, 'ROLLBACK');
            return false;
        }
    } catch (mysqli_sql_exception $erro) {
        mysqli_query($conn, 'ROLLBACK');
        return false;
    }

    return true;
}

<?php

// CREATE - Cadastrar um novo usuário
function criarUsuario($conn, $nome, $cpf, $nivel, $senha)
{
    $sql = "INSERT INTO usuario (nome, cpf, nivel, senha) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "ssss", $nome, $cpf, $nivel, $senha);
    $resultado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $resultado;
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
    $sql = "SELECT nome, cpf, nivel, senha FROM usuario WHERE cpf = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "s", $cpf);

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return false;
    }

    $resultado = mysqli_stmt_get_result($stmt);
    $usuario = $resultado ? mysqli_fetch_assoc($resultado) : false;
    mysqli_stmt_close($stmt);

    return $usuario;
}

// UPDATE - Atualizar os dados de um usuário pelo CPF
function atualizarUsuario($conn, $cpf, $nome, $nivel, $senha = '')
{
    if ($senha !== '') {
        $sql = "UPDATE usuario
                SET nome = ?,
                    nivel = ?,
                    senha = ?
                WHERE cpf = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "ssss", $nome, $nivel, $senha, $cpf);
    } else {
        $sql = "UPDATE usuario
                SET nome = ?,
                    nivel = ?
                WHERE cpf = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param($stmt, "sss", $nome, $nivel, $cpf);
    }

    $resultado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $resultado;
}

// DELETE - Remover um usuário pelo CPF
function deletarUsuario($conn, $cpf)
{
    $sql = "DELETE FROM usuario WHERE cpf = '$cpf'";

    return mysqli_query($conn, $sql);
}

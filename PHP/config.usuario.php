<?php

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
    $sql = "SELECT nome, cpf, nivel, senha FROM usuario";
    $resultado = mysqli_query($conn, $sql);

    $usuarios = [];

    if ($resultado) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            $usuarios[] = $linha;
        }
    }

    return $usuarios;
}

// READ - Buscar um usuário específico pelo CPF
function buscarUsuarioPorCpf($conn, $cpf)
{
    $sql = "SELECT nome, cpf, nivel, senha FROM usuario WHERE cpf = '$cpf'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado) {
        return mysqli_fetch_assoc($resultado);
    }

    return null;
}

// UPDATE - Atualizar os dados de um usuário pelo CPF
function atualizarUsuario($conn, $cpf, $nome, $nivel, $senha)
{
    $sql = "UPDATE usuario
            SET nome = '$nome',
                nivel = '$nivel',
                senha = '$senha'
            WHERE cpf = '$cpf'";

    return mysqli_query($conn, $sql);
}

// DELETE - Remover um usuário pelo CPF
function deletarUsuario($conn, $cpf)
{
    $sql = "DELETE FROM usuario WHERE cpf = '$cpf'";

    return mysqli_query($conn, $sql);
}

<?php
// Arquivo de conexão com o banco de dados
$host = 'localhost';
$usuarioBanco = 'root';
$senhaBanco = '';
$nomeBanco = 'belingApartamentos';

$conn = mysqli_connect($host, $usuarioBanco, $senhaBanco, $nomeBanco);

if (!$conn) {
    die('Erro ao conectar com o banco de dados: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

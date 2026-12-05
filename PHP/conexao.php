<?php

$host = 'localhost';
$usuarioBanco = 'root';
$senhaBanco = '0000';
$nomeBanco = 'belingApartamentos';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $usuarioBanco, $senhaBanco, $nomeBanco);

if (!$conn) {
    die('Erro ao conectar com o banco de dados: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

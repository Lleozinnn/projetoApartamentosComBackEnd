<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function exigirAdministrador()
{
    if (!isset($_SESSION['usuario']['nivel'])) {
        header('Location: login.php');
        exit;
    }

    if ($_SESSION['usuario']['nivel'] !== 'ADMINISTRADOR') {
        header('Location: index.php');
        exit;
    }
}
